<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

/**
 * Hero — split (image) or centered (image as full-bleed background),
 * eyebrow + headline (with optional gold-accent phrase) + sub-headline +
 * up to 2 buttons + optional micro-line + optional stat-strip slot
 * directly underneath (UAE/Phuket9/Roadshows all pair a hero with a
 * 4-across proof band immediately below it).
 */
class SQCC_Widget_Hero extends SQCC_Widget_Base {

	public function get_name() { return 'sqcc_hero'; }
	public function get_title() { return __( 'SQCC Hero', 'sqcc-templates' ); }
	public function get_icon() { return 'eicon-slider-album'; }

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'sqcc-templates' ) ) );

		$this->add_control(
			'layout',
			array(
				'label'   => __( 'Layout', 'sqcc-templates' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'centered',
				'options' => array(
					'centered' => __( 'Centered, full-bleed background image', 'sqcc-templates' ),
					'left'     => __( 'Left-aligned text, full-bleed background image (phuket9.png style)', 'sqcc-templates' ),
					'split'    => __( 'Split, image right', 'sqcc-templates' ),
				),
			)
		);
		$this->add_control( 'bg_image', array( 'label' => __( 'Background / side image', 'sqcc-templates' ), 'type' => Controls_Manager::MEDIA ) );
		$this->add_heading_controls( 'head' );
		$this->add_control( 'search_bar', array( 'label' => __( 'Show property search bar (home only)', 'sqcc-templates' ), 'type' => Controls_Manager::SWITCHER, 'default' => '' ) );

		$repeater = new Repeater();
		$repeater->add_control( 'text', array( 'label' => __( 'Text', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$repeater->add_control( 'link', array( 'label' => __( 'Link', 'sqcc-templates' ), 'type' => Controls_Manager::URL, 'default' => array( 'url' => '#' ) ) );
		$repeater->add_control( 'style', array( 'label' => __( 'Style', 'sqcc-templates' ), 'type' => Controls_Manager::SELECT, 'default' => 'primary', 'options' => array( 'primary' => __( 'Primary (gold)', 'sqcc-templates' ), 'secondary' => __( 'Secondary (outline)', 'sqcc-templates' ) ) ) );
		$this->add_control(
			'buttons',
			array(
				'label'   => __( 'Buttons', 'sqcc-templates' ),
				'type'    => Controls_Manager::REPEATER,
				'fields'  => $repeater->get_controls(),
				'default' => array(
					array( 'text' => 'Primary action', 'style' => 'primary' ),
				),
				'title_field' => '{{{ text }}}',
			)
		);
		$this->add_control( 'micro_line', array( 'label' => __( 'Micro-line under buttons', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$layout_class = 'sqcc-hero-' . esc_attr( $s['layout'] );
		$bg_url = ! empty( $s['bg_image']['url'] ) ? $s['bg_image']['url'] : '';
		$has_bg = in_array( $s['layout'], array( 'centered', 'left' ), true );
		$style  = ( $has_bg && $bg_url ) ? ' style="background-image:linear-gradient(180deg, rgba(13,27,62,.55), rgba(13,27,62,.78)), url(' . esc_url( $bg_url ) . ')"' : '';
		?>
		<section class="sqcc sqcc-hero <?php echo $layout_class; ?> sqcc-bg-navy"<?php echo $style; // phpcs:ignore -- trusted, escaped above ?>>
			<div class="sqcc-wrap sqcc-hero-grid">
				<div class="sqcc-hero-copy">
					<?php $this->render_heading( $s, 'head', 'h1' ); ?>
					<?php if ( ! empty( $s['buttons'] ) ) : ?>
						<div class="sqcc-hero-btns">
							<?php foreach ( $s['buttons'] as $btn ) :
								$class = 'primary' === $btn['style'] ? 'sqcc-btn sqcc-btn-primary' : 'sqcc-btn sqcc-btn-secondary';
								$this->render_button( $btn['text'], $btn['link'], $class );
							endforeach; ?>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $s['micro_line'] ) ) : ?>
						<p class="sqcc-hero-micro"><?php echo esc_html( $s['micro_line'] ); ?></p>
					<?php endif; ?>
					<?php if ( 'yes' === $s['search_bar'] ) : ?>
						<div class="sqcc-hero-search">
							<span><?php esc_html_e( 'All Locations', 'sqcc-templates' ); ?></span>
							<span><?php esc_html_e( 'Bedrooms', 'sqcc-templates' ); ?></span>
							<button type="button" class="sqcc-btn sqcc-btn-primary"><?php esc_html_e( 'Search', 'sqcc-templates' ); ?></button>
						</div>
					<?php endif; ?>
				</div>
				<?php if ( 'split' === $s['layout'] ) : ?>
					<div class="sqcc-hero-media"><?php $this->render_media( $s['bg_image'], __( 'Hero image', 'sqcc-templates' ) ); ?></div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
