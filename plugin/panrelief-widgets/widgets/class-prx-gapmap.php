<?php
/**
 * Gap Map page (migrated from the panrelief-gap-map-site repository):
 * fullscreen hero, need map explorer, ZIP breakdown, donor tool preview, "how it was built".
 * Markup lives in /gapmap/hero.html and /gapmap/main.html, behaviour in assets/gapmap/.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

class PRX_Gap_Map_Widget extends PRX_Base_Widget {
	public function get_name() { return 'prx-gap-map'; }
	public function get_title() { return 'PanRelief Gap Map (interactive)'; }
	public function get_icon() { return 'eicon-google-maps'; }

	public function get_style_depends() {
		return array( 'prx-fonts', 'prx-widgets', 'prx-gapmap', 'prx-gapdash' );
	}

	public function get_script_depends() {
		return array( 'prx-gsap', 'prx-scrolltrigger', 'prx-widgets', 'prx-gapmap-data', 'prx-gapmap', 'prx-gapdash' );
	}

	protected function register_controls() {
		$this->start_controls_section( 's_c', array( 'label' => 'Gap Map' ) );
		$this->text( 'eyebrow', 'Hero label', 'The Gap Map' );
		$this->text( 'title', 'Hero title', 'We don’t guess where hunger is.' );
		$this->text( 'title_hl', 'Hero title (highlighted)', 'We map it.' );
		$this->add_control( 'github', array( 'label' => '“Methodology & code” link', 'type' => Controls_Manager::TEXT, 'default' => 'https://github.com/arnavlogani/gap-map', 'label_block' => true ) );
		$this->add_control( 'show_hero', array( 'label' => 'Show the fullscreen hero', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'note', array(
			'type'            => Controls_Manager::RAW_HTML,
			'raw'             => 'The map, numbers and ZIP data come from the gap map files (plugin folder <code>gapmap/</code> and <code>assets/gapmap/</code>). Preview the page to use the interactive map.',
			'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
		) );
		$this->end_controls_section();
	}

	private static function file( $name ) {
		return (string) @file_get_contents( PRX_DIR . 'gapmap/' . $name ); // phpcs:ignore
	}

	protected function render() {
		$s    = $this->get_settings_for_display();
		$hero = self::file( 'hero.html' );
		$main = self::file( 'main.html' );
		$rep  = array(
			'{{PETALS}}'     => prx_petals_svg(),
			'{{FLOWERS_BL}}' => prx_svg( 'cl_left' ),
			'{{FLOWERS_BR}}' => prx_svg( 'cl_right' ),
			'src="assets/img/' => 'src="' . esc_url( PRX_URL . 'assets/gapmap/img/' ),
			'https://github.com/arnavlogani/gap-map' => esc_url( $s['github'] ),
		);
		$hero = strtr( $hero, $rep );
		$main = strtr( $main, $rep );
		$hero = str_replace(
			array( '>The Gap Map</p>', 'We don’t guess where hunger is. <em>We map it.</em>' ),
			array( '>' . esc_html( $s['eyebrow'] ) . '</p>', esc_html( $s['title'] ) . ' <em>' . esc_html( $s['title_hl'] ) . '</em>' ),
			$hero
		);
		echo '<div class="prx-gapmap-wrap" data-prx="gap-map">';
		if ( 'yes' === $s['show_hero'] ) {
			echo $hero; // phpcs:ignore -- trusted plugin markup
		}
		echo $main; // phpcs:ignore -- trusted plugin markup
		echo '</div>';
	}
}
