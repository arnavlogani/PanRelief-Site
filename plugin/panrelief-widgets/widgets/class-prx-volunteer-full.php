<?php
/**
 * Volunteer page (redesign supplied by the client in volunteer.zip):
 * hero with photo collage, ways to help, join, how to join, our story timeline,
 * live sign-up form, FAQ and closing CTA. Markup in /volunteer/, behaviour in assets/volunteer/.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

class PRX_Volunteer_Full_Widget extends PRX_Base_Widget {
	public function get_name() { return 'prx-volunteer-full'; }
	public function get_title() { return 'PanRelief Volunteer Page (full)'; }
	public function get_icon() { return 'eicon-person'; }

	public function get_style_depends() {
		return array( 'prx-fonts', 'prx-widgets', 'prx-volunteer' );
	}

	public function get_script_depends() {
		return array( 'prx-gsap', 'prx-scrolltrigger', 'prx-widgets', 'prx-gapmap-data', 'prx-volunteer' );
	}

	protected function register_controls() {
		$this->start_controls_section( 's_c', array( 'label' => 'Volunteer page' ) );
		$this->text( 'subject', 'Email subject for sign-ups', 'New volunteer sign-up' );
		$this->add_control( 'gap_url', array( 'label' => '“Gap map” link', 'type' => Controls_Manager::TEXT, 'default' => '/gap-map/', 'label_block' => true ) );
		$this->add_control( 'donate_url', array( 'label' => '“Donate” link', 'type' => Controls_Manager::TEXT, 'default' => '/donate/', 'label_block' => true ) );
		$this->add_control( 'note', array(
			'type'            => Controls_Manager::RAW_HTML,
			'raw'             => 'Page text lives in the plugin folder <code>volunteer/</code> (hero.html, main.html). Sign-ups are emailed to the address in <b>Settings &gt; PanRelief</b>. Preview the page to see the animations.',
			'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
		) );
		$this->end_controls_section();
	}

	private static function file( $name ) {
		return (string) @file_get_contents( PRX_DIR . 'volunteer/' . $name ); // phpcs:ignore
	}

	private static function url( $u ) {
		$u = trim( (string) $u );
		return ( '' !== $u && '/' === $u[0] ) ? home_url( $u ) : $u;
	}

	protected function render() {
		$s    = $this->get_settings_for_display();
		$wid  = $this->get_id();
		$sent = isset( $_GET['prx_sent'] ) ? sanitize_key( wp_unslash( $_GET['prx_sent'] ) ) : ''; // phpcs:ignore
		$html = self::file( 'hero.html' ) . self::file( 'main.html' );

		$html = strtr( $html, array(
			'{{PETALS}}'                 => prx_petals_svg(),
			'{{FLOWERS_BL}}'             => self::file( 'flowers-bl.svg' ),
			'{{FLOWERS_BR}}'             => self::file( 'flowers-br.svg' ),
			'src="assets/img/'           => 'src="' . esc_url( PRX_URL . 'assets/volunteer/img/' ),
			'href="../donate/index.html"' => 'href="' . esc_url( self::url( $s['donate_url'] ) ) . '"',
			'href="../index.html"'       => 'href="' . esc_url( self::url( $s['gap_url'] ) ) . '"',
		) );

		// Live form: this site's handler, this widget's id, a fresh nonce.
		$html = preg_replace( '#action="[^"]*admin-post\.php"#', 'action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"', $html, 1 );
		$html = preg_replace( '#name="prx_wid" value="[^"]*"#', 'name="prx_wid" value="' . esc_attr( $wid ) . '"', $html, 1 );
		$html = preg_replace( '#name="prx_back" value="[^"]*"#', 'name="prx_back" value="' . esc_attr( remove_query_arg( 'prx_sent' ) ) . '"', $html, 1 );
		$html = preg_replace( '#name="prx_subject" value="[^"]*"#', 'name="prx_subject" value="' . esc_attr( $s['subject'] ) . '"', $html, 1 );
		$html = preg_replace( '#<input type="hidden" id="prx_nonce"[^>]*/>\s*<input type="hidden" name="_wp_http_referer"[^>]*/>#', wp_nonce_field( 'prx_contact', 'prx_nonce', true, false ), $html, 1 );
		$html = preg_replace( '#id="prx-form-[a-z0-9]+"#', 'id="prx-form-' . esc_attr( $wid ) . '"', $html, 1 );

		if ( $sent === $wid ) {
			$html = str_replace( '<div class="prx-form__ok vo-ok" id="vo-ok" hidden>', '<div class="prx-form__ok vo-ok" id="vo-ok" role="status">', $html );
			$html = preg_replace( '#<form class="prx-form"#', '<form class="prx-form" hidden', $html, 1 );
		} elseif ( 'err' === $sent ) {
			$html = str_replace( '<p class="vo-form__sum" id="vo-form-sum" aria-live="assertive"></p>', '<p class="vo-form__sum prx-form__err" id="vo-form-sum" role="alert">' . esc_html__( 'Please fill in your name, a valid email and a message.', 'panrelief-widgets' ) . '</p>', $html );
		}

		echo '<div class="prx-volunteer-wrap">' . $html . '</div>'; // phpcs:ignore -- trusted plugin markup
	}
}
