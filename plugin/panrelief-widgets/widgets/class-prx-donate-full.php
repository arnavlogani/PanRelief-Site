<?php
/**
 * Donate page (client redesign from the repo's donate/ folder): hero, gift picker with impact panel,
 * where your gift goes, latest drive, your gift in action, other ways to give, FAQ and closing CTA.
 * Markup in /donate/, behaviour in assets/donate/.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

class PRX_Donate_Full_Widget extends PRX_Base_Widget {
	public function get_name() { return 'prx-donate-full'; }
	public function get_title() { return 'PanRelief Donate Page (full)'; }
	public function get_icon() { return 'eicon-paypal-button'; }

	public function get_style_depends() {
		return array( 'prx-fonts', 'prx-widgets', 'prx-donate' );
	}

	public function get_script_depends() {
		return array( 'prx-gsap', 'prx-scrolltrigger', 'prx-widgets', 'prx-gapmap-data', 'prx-donate' );
	}

	protected function register_controls() {
		$this->start_controls_section( 's_p', array( 'label' => 'Payment' ) );
		$this->add_control( 'pay_once', array( 'label' => 'One-time payment link', 'type' => Controls_Manager::TEXT, 'default' => '', 'label_block' => true, 'description' => 'Empty = the link in Settings › PanRelief. Stripe Payment Link / PayPal / Givebutter / Zeffy. Use {amount} where the amount goes.' ) );
		$this->add_control( 'pay_monthly', array( 'label' => 'Monthly payment link', 'type' => Controls_Manager::TEXT, 'default' => '', 'label_block' => true ) );
		$this->text( 'btn', 'Button text', 'Donate {amount}' );
		$this->end_controls_section();
		$this->start_controls_section( 's_l', array( 'label' => 'Links' ) );
		foreach ( array( 'gap_url' => array( '“Gap map” links', '/gap-map/' ), 'vol_url' => array( '“Volunteer” links', '/volunteer/' ), 'gal_url' => array( '“View gallery” link', '/gallery/' ), 'con_url' => array( '“Contact” links', '/contact-us/' ) ) as $k => $d ) {
			$this->add_control( $k, array( 'label' => $d[0], 'type' => Controls_Manager::TEXT, 'default' => $d[1], 'label_block' => true ) );
		}
		$this->add_control( 'note', array(
			'type'            => Controls_Manager::RAW_HTML,
			'raw'             => 'Page text lives in the plugin folder <code>donate/</code> (hero.html, main.html). Preview the page to see the animations.',
			'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
		) );
		$this->end_controls_section();
	}

	private static function file( $name ) {
		return (string) @file_get_contents( PRX_DIR . 'donate/' . $name ); // phpcs:ignore
	}

	private static function url( $u ) {
		$u = trim( (string) $u );
		return ( '' !== $u && '/' === $u[0] ) ? home_url( $u ) : $u;
	}

	protected function render() {
		$s    = $this->get_settings_for_display();
		$once = '' !== trim( $s['pay_once'] ) ? trim( $s['pay_once'] ) : (string) prx_opt( 'pay_once' );
		$mon  = '' !== trim( $s['pay_monthly'] ) ? trim( $s['pay_monthly'] ) : (string) prx_opt( 'pay_monthly' );
		$html = self::file( 'hero.html' ) . self::file( 'main.html' );
		$gap  = esc_url( self::url( $s['gap_url'] ) );
		$vol  = esc_url( self::url( $s['vol_url'] ) );

		$html = strtr( $html, array(
			'{{PETALS}}'        => prx_petals_svg(),
			'{{FLOWERS_BL}}'    => self::file( 'flowers-bl.svg' ),
			'{{FLOWERS_BR}}'    => self::file( 'flowers-br.svg' ),
			'{{FLOWERS_CARD}}'  => self::file( 'flowers-card.svg' ),
			'src="assets/img/'  => 'src="' . esc_url( PRX_URL . 'assets/donate/img/' ),
			'href="../volunteer/index.html"' => 'href="' . $vol . '"',
			'href="../index.html"' => 'href="' . $gap . '"',
			'href="https://demo-ontech.cc/h2livingwater/gallery/"'    => 'href="' . esc_url( self::url( $s['gal_url'] ) ) . '"',
			'href="https://demo-ontech.cc/h2livingwater/contact-us/"' => 'href="' . esc_url( self::url( $s['con_url'] ) ) . '"',
		) );
		// any other link to the old demo copy -> this site
		$html = preg_replace( '#https?://demo-ontech\.cc/h2livingwater/#', esc_url( home_url( '/' ) ), $html );

		// Payment links + a button label that already shows the pre-selected amount.
		$def = 64;
		if ( preg_match( '#class="prx-dform__amt is-on" data-a="([0-9.]+)"#', $html, $m ) ) {
			$def = (float) $m[1];
		}
		$label = str_replace( '{amount}', '$' . number_format_i18n( $def ), $s['btn'] );
		$html  = preg_replace(
			'#<form class="prx-dform" data-once="[^"]*" data-monthly="[^"]*" data-cur="\$" data-btn="[^"]*"#',
			'<form class="prx-dform" data-once="' . esc_attr( $once ) . '" data-monthly="' . esc_attr( $mon ) . '" data-cur="$" data-btn="' . esc_attr( $s['btn'] ) . '" data-fallback="' . esc_attr( self::url( $s['con_url'] ) ) . '"',
			$html,
			1
		);
		$html = str_replace( '<span>Donate {amount}</span>', '<span>' . esc_html( $label ) . '</span>', $html );
		if ( '' === $once && current_user_can( 'edit_posts' ) ) {
			$html = str_replace( '<p class="prx-dform__note">', '<p class="prx-dform__warn">Admin note (only you see this): add your Stripe Payment Link in Settings › PanRelief so the Donate button takes payments. Until then it opens the Contact page.</p><p class="prx-dform__note">', $html );
		}
		echo '<div class="prx-donate-wrap">' . $html . '</div>'; // phpcs:ignore -- trusted plugin markup
	}
}
