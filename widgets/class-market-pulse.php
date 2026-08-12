<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

/**
 * Market Pulse — the Insights page's signature data widget: two market
 * columns (UAE / Thailand), each a repeatable stat list with a
 * period-on-period delta, plus an "as at" date and a sources line.
 * Defaults seeded from SQCC Insights Page.html's figures (as at 4 August
 * 2026) — editable in the panel so it doesn't go stale (see the mockup's
 * own editor-note: "a market-pulse widget showing old data is worse than
 * no widget at all").
 */
class SQCC_Widget_Market_Pulse extends SQCC_Widget_Base {

	public function get_name() { return 'sqcc_market_pulse'; }
	public function get_title() { return __( 'SQCC Market Pulse', 'sqcc-templates' ); }
	public function get_icon() { return 'eicon-price-list'; }

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'sqcc-templates' ) ) );

		$this->add_control( 'as_at', array( 'label' => __( '"As at" date', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT, 'default' => 'As at 4 August 2026' ) );

		$stat_repeater = new Repeater();
		$stat_repeater->add_control( 'label', array( 'label' => __( 'Label', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$stat_repeater->add_control( 'value', array( 'label' => __( 'Value', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$stat_repeater->add_control( 'delta', array( 'label' => __( 'Delta note (e.g. "▼ 31% YoY")', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$stat_repeater->add_control( 'direction', array( 'label' => __( 'Direction', 'sqcc-templates' ), 'type' => Controls_Manager::SELECT, 'default' => 'flat', 'options' => array( 'up' => 'Up', 'down' => 'Down', 'flat' => 'Flat' ) ) );

		$this->add_control( 'uae_label', array( 'label' => __( 'Column 1 label', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT, 'default' => 'United Arab Emirates' ) );
		$this->add_control(
			'uae_stats',
			array(
				'label'       => __( 'Column 1 stats', 'sqcc-templates' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $stat_repeater->get_controls(),
				'title_field' => '{{{ label }}}',
				'default'     => array(
					array( 'label' => 'Dubai residential transactions, Q2 2026', 'value' => '34,850', 'delta' => '▼ 31% YoY', 'direction' => 'down' ),
					array( 'label' => 'Residential transaction value, Q2 2026', 'value' => 'AED 84.9bn', 'delta' => '▼ 45% YoY', 'direction' => 'down' ),
					array( 'label' => 'Average residential price', 'value' => 'AED 1,841', 'delta' => 'per sq ft', 'direction' => 'flat' ),
					array( 'label' => 'Off-plan share of home sales, H1 2026', 'value' => '71%', 'delta' => '▲ dominant', 'direction' => 'up' ),
					array( 'label' => 'Average apartment gross yield', 'value' => '7.15%', 'delta' => 'villas 4.98%', 'direction' => 'flat' ),
					array( 'label' => 'New homes delivered, H1 2026', 'value' => '24,800', 'delta' => '▲ 37.6% YoY', 'direction' => 'up' ),
				),
			)
		);

		$this->add_control( 'th_label', array( 'label' => __( 'Column 2 label', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT, 'default' => 'Thailand & Phuket' ) );
		$this->add_control(
			'th_stats',
			array(
				'label'       => __( 'Column 2 stats', 'sqcc-templates' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $stat_repeater->get_controls(),
				'title_field' => '{{{ label }}}',
				'default'     => array(
					array( 'label' => 'Thailand international arrivals, 2025', 'value' => '32.9m', 'delta' => '▼ 7.2% YoY', 'direction' => 'down' ),
					array( 'label' => 'Arrivals, 1 Jan – 4 Jul 2026', 'value' => '16.21m', 'delta' => '▼ 3.1% YoY', 'direction' => 'down' ),
					array( 'label' => 'Phuket international arrivals, 2025', 'value' => '10.47m', 'delta' => '▼ 5.4% YoY', 'direction' => 'down' ),
					array( 'label' => 'Median Phuket condominium price', 'value' => '฿144,000', 'delta' => 'per sq m', 'direction' => 'flat' ),
					array( 'label' => 'New condo supply forecast, 2026', 'value' => '6–8k', 'delta' => '▼ from ~25k over 2 yrs', 'direction' => 'down' ),
					array( 'label' => 'Branded residence units, Phuket', 'value' => '3,465', 'delta' => '▲ largest in Asia', 'direction' => 'up' ),
				),
			)
		);

		$this->add_control(
			'sources',
			array(
				'label'   => __( 'Sources line', 'sqcc-templates' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => 'Sources: Dubai Land Department; Cavendish Maxwell; Springfield Properties Q2 2026; Engel & Völkers; Thailand Ministry of Tourism & Sports; Tourism Authority of Thailand; C9 Hotelworks; Colliers Thailand. Figures are the most recent published at the date shown and are reported, not modelled. Reviewed quarterly.',
			)
		);

		$this->end_controls_section();
	}

	private function render_column( $label, $stats ) {
		echo '<div class="sqcc-pulse-col"><div class="sqcc-pulse-label">' . esc_html( $label ) . '</div>';
		foreach ( $stats as $stat ) {
			echo '<div class="sqcc-pulse-stat"><span class="sqcc-pulse-stat-label">' . esc_html( $stat['label'] ) . '</span><span class="sqcc-pulse-stat-val">' . esc_html( $stat['value'] ) . '<span class="sqcc-pulse-delta sqcc-delta-' . esc_attr( $stat['direction'] ) . '">' . esc_html( $stat['delta'] ) . '</span></span></div>';
		}
		echo '</div>';
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo '<section class="sqcc sqcc-market-pulse sqcc-bg-white"><div class="sqcc-wrap">';
		echo '<div class="sqcc-pulse-head"><h2>' . esc_html__( 'Market pulse', 'sqcc-templates' ) . '</h2><span class="sqcc-pulse-asat">' . esc_html( $s['as_at'] ) . '</span></div>';
		echo '<div class="sqcc-pulse-grid">';
		$this->render_column( $s['uae_label'], $s['uae_stats'] );
		$this->render_column( $s['th_label'], $s['th_stats'] );
		echo '</div>';
		if ( ! empty( $s['sources'] ) ) {
			echo '<p class="sqcc-pulse-foot">' . esc_html( $s['sources'] ) . '</p>';
		}
		echo '</div></section>';
	}
}
