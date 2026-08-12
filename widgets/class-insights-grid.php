<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

/**
 * Insights Grid — queries the sqcc_insight CPT: manually-pinned featured
 * article, category filter chips (client-side, via frontend.js), the
 * three-column card grid, and (in "press" mode) the reverse-chronological
 * press list. One widget, two modes, so the Insights page composes from
 * two instances rather than one monolithic block.
 */
class SQCC_Widget_Insights_Grid extends SQCC_Widget_Base {

	public function get_name() { return 'sqcc_insights_grid'; }
	public function get_title() { return __( 'SQCC Insights Grid', 'sqcc-templates' ); }
	public function get_icon() { return 'eicon-post-list'; }

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'sqcc-templates' ) ) );
		$this->add_control(
			'mode',
			array(
				'label'   => __( 'Mode', 'sqcc-templates' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'articles',
				'options' => array(
					'featured' => __( 'Featured article only', 'sqcc-templates' ),
					'articles' => __( 'Filter chips + article grid', 'sqcc-templates' ),
					'press'    => __( 'Press & announcements list', 'sqcc-templates' ),
				),
			)
		);
		$this->add_control( 'posts_per_page', array( 'label' => __( 'Articles to show', 'sqcc-templates' ), 'type' => Controls_Manager::NUMBER, 'default' => 9 ) );
		$this->end_controls_section();
	}

	private function reading_meta( $post_id ) {
		$read   = get_post_meta( $post_id, '_sqcc_reading_time', true );
		$byline = get_post_meta( $post_id, '_sqcc_byline_name', true );
		return trim( ( $byline ? $byline . ' · ' : '' ) . get_the_date( 'j F Y', $post_id ) . ( $read ? ' · ' . $read . ' read' : '' ) );
	}

	private function render_featured() {
		$q = new WP_Query(
			array(
				'post_type'      => SQCC_Templates_CPT_Insight::POST_TYPE,
				'posts_per_page' => 1,
				'meta_key'       => '_sqcc_featured',
				'meta_value'     => '1',
			)
		);
		if ( ! $q->have_posts() ) {
			return;
		}
		$q->the_post();
		$id      = get_the_ID();
		$cats    = get_the_terms( $id, SQCC_Templates_CPT_Insight::TAXONOMY );
		$cat_name = ( $cats && ! is_wp_error( $cats ) ) ? $cats[0]->name : '';
		$stand   = get_post_meta( $id, '_sqcc_standfirst', true );
		$keynums = get_post_meta( $id, '_sqcc_keynums', true );
		?>
		<section class="sqcc sqcc-featured-article sqcc-bg-white">
			<div class="sqcc-wrap sqcc-featured-grid">
				<a href="<?php the_permalink(); ?>" class="sqcc-featured-main">
					<div class="sqcc-chip-row">
						<span class="sqcc-chip sqcc-chip-cat"><?php esc_html_e( 'Featured', 'sqcc-templates' ); ?></span>
						<?php if ( $cat_name ) : ?><span class="sqcc-chip"><?php echo esc_html( $cat_name ); ?></span><?php endif; ?>
					</div>
					<h3><?php the_title(); ?></h3>
					<p class="sqcc-stand"><?php echo esc_html( $stand ); ?></p>
					<p class="sqcc-byline"><?php echo esc_html( $this->reading_meta( $id ) ); ?></p>
				</a>
				<?php if ( is_array( $keynums ) && $keynums ) : ?>
				<div class="sqcc-featured-side">
					<h4><?php esc_html_e( 'By the numbers', 'sqcc-templates' ); ?></h4>
					<?php foreach ( $keynums as $n ) : ?>
						<div class="sqcc-keynum"><b><?php echo esc_html( $n[0] ); ?></b><span><?php echo esc_html( $n[1] ); ?></span></div>
					<?php endforeach; ?>
				</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
		wp_reset_postdata();
	}

	private function render_articles( $per_page ) {
		$cats = get_terms( array( 'taxonomy' => SQCC_Templates_CPT_Insight::TAXONOMY, 'hide_empty' => true ) );
		?>
		<section class="sqcc sqcc-insights-grid sqcc-bg-paper">
			<div class="sqcc-wrap">
				<div class="sqcc-section-head"><h2><?php esc_html_e( 'Analysis & news', 'sqcc-templates' ); ?></h2></div>
				<div class="sqcc-filters">
					<button type="button" class="sqcc-filt" data-cat="all" aria-pressed="true"><?php esc_html_e( 'All', 'sqcc-templates' ); ?></button>
					<?php foreach ( $cats as $cat ) : ?>
						<button type="button" class="sqcc-filt" data-cat="<?php echo esc_attr( $cat->slug ); ?>" aria-pressed="false"><?php echo esc_html( $cat->name ); ?></button>
					<?php endforeach; ?>
				</div>
				<div class="sqcc-card-grid sqcc-cols-3">
					<?php
					$q = new WP_Query(
						array(
							'post_type'      => SQCC_Templates_CPT_Insight::POST_TYPE,
							'posts_per_page' => (int) $per_page,
							'meta_query'     => array(
								array( 'key' => '_sqcc_featured', 'compare' => 'NOT EXISTS' ),
							),
							'tax_query'      => array(
								array( 'taxonomy' => SQCC_Templates_CPT_Insight::TAXONOMY, 'field' => 'slug', 'terms' => 'press-releases', 'operator' => 'NOT IN' ),
							),
						)
					);
					if ( $q->have_posts() ) :
						while ( $q->have_posts() ) : $q->the_post();
							$id      = get_the_ID();
							$stand   = get_post_meta( $id, '_sqcc_standfirst', true );
							$cats_t  = get_the_terms( $id, SQCC_Templates_CPT_Insight::TAXONOMY );
							$cat_slug = ( $cats_t && ! is_wp_error( $cats_t ) ) ? $cats_t[0]->slug : '';
							$cat_name = ( $cats_t && ! is_wp_error( $cats_t ) ) ? $cats_t[0]->name : '';
							?>
							<a href="<?php the_permalink(); ?>" class="sqcc-card" data-cat="<?php echo esc_attr( $cat_slug ); ?>">
								<div class="sqcc-chip-row"><span class="sqcc-chip"><?php echo esc_html( $cat_name ); ?></span></div>
								<h3><?php the_title(); ?></h3>
								<p><?php echo esc_html( $stand ); ?></p>
								<p class="sqcc-byline"><?php echo esc_html( $this->reading_meta( $id ) ); ?></p>
							</a>
							<?php
						endwhile;
						wp_reset_postdata();
					else :
						echo '<div class="sqcc-empty">' . esc_html__( 'Nothing filed yet — subscribe below and we\'ll tell you when there is.', 'sqcc-templates' ) . '</div>';
					endif;
					?>
				</div>
			</div>
		</section>
		<?php
	}

	private function render_press() {
		$q = new WP_Query(
			array(
				'post_type'      => SQCC_Templates_CPT_Insight::POST_TYPE,
				'posts_per_page' => -1,
				'post_status'    => array( 'publish', 'draft' ),
				'tax_query'      => array(
					array( 'taxonomy' => SQCC_Templates_CPT_Insight::TAXONOMY, 'field' => 'slug', 'terms' => 'press-releases' ),
				),
			)
		);
		?>
		<section class="sqcc sqcc-press-list sqcc-bg-white">
			<div class="sqcc-wrap">
				<div class="sqcc-section-head"><h2><?php esc_html_e( 'Press & announcements', 'sqcc-templates' ); ?></h2></div>
				<?php if ( $q->have_posts() ) : while ( $q->have_posts() ) : $q->the_post(); $id = get_the_ID(); ?>
					<a href="<?php the_permalink(); ?>" class="sqcc-press-item">
						<time><?php echo esc_html( get_the_date( 'j F Y', $id ) ); ?></time>
						<div><h3><?php the_title(); ?><?php if ( 'draft' === get_post_status( $id ) ) : ?> <span class="sqcc-draft-flag">DRAFT — pending sign-off</span><?php endif; ?></h3>
						<p><?php echo esc_html( get_post_meta( $id, '_sqcc_standfirst', true ) ); ?></p></div>
					</a>
				<?php endwhile; wp_reset_postdata(); endif; ?>
			</div>
		</section>
		<?php
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		switch ( $s['mode'] ) {
			case 'featured':
				$this->render_featured();
				break;
			case 'press':
				$this->render_press();
				break;
			default:
				$this->render_articles( $s['posts_per_page'] );
		}
	}
}
