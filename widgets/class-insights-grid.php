<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

/**
 * Insights Grid — queries WordPress's own Posts + Categories. Insights is
 * the site's ordinary blog, not a separate content type (a dedicated
 * "sqcc_insight" post type shipped in earlier versions and was removed —
 * see class-seed-data.php's docblock). Featured slot = WP's native Sticky
 * Post; standfirst = native excerpt; byline = native post author; reading
 * time is computed from word count, no meta needed. One widget, three
 * modes, so the Insights page composes from separate instances rather
 * than one monolithic block.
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
		$this->add_control(
			'press_category',
			array(
				'label'       => __( 'Press releases category slug', 'sqcc-templates' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'press-releases',
				'description' => __( 'The Posts → Categories slug whose posts count as press releases in "Press & announcements" mode, and are excluded from the regular article grid.', 'sqcc-templates' ),
			)
		);
		$this->end_controls_section();
	}

	private function press_category_id( $slug ) {
		$term = get_category_by_slug( $slug );
		return $term ? (int) $term->term_id : 0;
	}

	private function reading_time( $post_id ) {
		$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );
		return max( 1, (int) round( $words / 200 ) ) . ' ' . __( 'min', 'sqcc-templates' );
	}

	private function byline( $post_id ) {
		$author = get_the_author_meta( 'display_name', get_post_field( 'post_author', $post_id ) );
		return trim( ( $author ? $author . ' · ' : '' ) . get_the_date( 'j F Y', $post_id ) . ' · ' . $this->reading_time( $post_id ) . ' ' . __( 'read', 'sqcc-templates' ) );
	}

	private function render_featured() {
		$sticky = get_option( 'sticky_posts' );
		if ( empty( $sticky ) || ! is_array( $sticky ) ) {
			return;
		}
		$q = new WP_Query(
			array(
				'post_type'      => 'post',
				'post__in'       => $sticky,
				'orderby'        => 'post__in',
				'posts_per_page' => 1,
			)
		);
		if ( ! $q->have_posts() ) {
			return;
		}
		$q->the_post();
		$id       = get_the_ID();
		$cats     = get_the_category( $id );
		$cat_name = $cats ? $cats[0]->name : '';
		?>
		<section class="sqcc sqcc-featured-article sqcc-bg-white">
			<div class="sqcc-wrap">
				<a href="<?php the_permalink(); ?>" class="sqcc-featured-main">
					<div class="sqcc-chip-row">
						<span class="sqcc-chip sqcc-chip-cat"><?php esc_html_e( 'Featured', 'sqcc-templates' ); ?></span>
						<?php if ( $cat_name ) : ?><span class="sqcc-chip"><?php echo esc_html( $cat_name ); ?></span><?php endif; ?>
					</div>
					<h3><?php the_title(); ?></h3>
					<p class="sqcc-stand"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<p class="sqcc-byline"><?php echo esc_html( $this->byline( $id ) ); ?></p>
				</a>
			</div>
		</section>
		<?php
		wp_reset_postdata();
	}

	private function render_articles( $per_page, $press_category ) {
		$cats = get_categories( array( 'hide_empty' => true, 'exclude' => array_filter( array( $this->press_category_id( $press_category ) ) ) ) );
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
							'post_type'           => 'post',
							'posts_per_page'      => (int) $per_page,
							'ignore_sticky_posts' => 1,
							'category__not_in'    => array_filter( array( $this->press_category_id( $press_category ) ) ),
						)
					);
					if ( $q->have_posts() ) :
						while ( $q->have_posts() ) : $q->the_post();
							$id       = get_the_ID();
							$cats_t   = get_the_category( $id );
							$cat_slug = $cats_t ? $cats_t[0]->slug : '';
							$cat_name = $cats_t ? $cats_t[0]->name : '';
							?>
							<a href="<?php the_permalink(); ?>" class="sqcc-card" data-cat="<?php echo esc_attr( $cat_slug ); ?>">
								<div class="sqcc-chip-row"><span class="sqcc-chip"><?php echo esc_html( $cat_name ); ?></span></div>
								<h3><?php the_title(); ?></h3>
								<p><?php echo esc_html( get_the_excerpt() ); ?></p>
								<p class="sqcc-byline"><?php echo esc_html( $this->byline( $id ) ); ?></p>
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

	private function render_press( $press_category ) {
		$q = new WP_Query(
			array(
				'post_type'      => 'post',
				'posts_per_page' => -1,
				'post_status'    => array( 'publish', 'draft' ),
				'category_name'  => $press_category,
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
						<p><?php echo esc_html( get_the_excerpt() ); ?></p></div>
					</a>
				<?php endwhile; wp_reset_postdata(); endif; ?>
			</div>
		</section>
		<?php
	}

	protected function render() {
		$s              = $this->get_settings_for_display();
		$press_category = ! empty( $s['press_category'] ) ? $s['press_category'] : 'press-releases';
		switch ( $s['mode'] ) {
			case 'featured':
				$this->render_featured();
				break;
			case 'press':
				$this->render_press( $press_category );
				break;
			default:
				$this->render_articles( $s['posts_per_page'], $press_category );
		}
	}
}
