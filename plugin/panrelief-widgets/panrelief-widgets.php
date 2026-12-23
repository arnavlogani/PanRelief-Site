<?php
/**
 * Plugin Name:       PanRelief Widgets for Elementor
 * Description:       Complete PanRelief website for Elementor: editable widgets, all pages (created & linked automatically), global header & footer, contact form and donation picker. See Settings > PanRelief.
 * Version:           1.6.7
 * Author:            DeveloperOnTime
 * Text Domain:       panrelief-widgets
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Elementor tested up to: 3.25
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PRX_VERSION', '1.6.7' );
define( 'PRX_FILE', __FILE__ );
define( 'PRX_DIR', plugin_dir_path( __FILE__ ) );
define( 'PRX_URL', plugin_dir_url( __FILE__ ) );

require_once PRX_DIR . 'includes/svg.php';
require_once PRX_DIR . 'includes/helpers.php';
require_once PRX_DIR . 'includes/pages.php';
require_once PRX_DIR . 'includes/site.php';

/**
 * Admin notice if Elementor is missing.
 */
add_action( 'admin_notices', function () {
	if ( did_action( 'elementor/loaded' ) ) {
		return;
	}
	echo '<div class="notice notice-warning"><p><strong>PanRelief Widgets</strong> needs the <strong>Elementor</strong> plugin to be installed and active.</p></div>';
} );

/**
 * Assets.
 */
add_action( 'wp_enqueue_scripts', 'prx_register_assets', 5 );
add_action( 'elementor/frontend/after_register_scripts', 'prx_register_assets' );
add_action( 'elementor/frontend/after_register_styles', 'prx_register_assets' );
function prx_register_assets() {
	if ( wp_style_is( 'prx-widgets', 'registered' ) ) {
		return;
	}
	wp_register_style( 'prx-fonts', 'https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&display=swap', array(), null );
	wp_register_style( 'prx-widgets', PRX_URL . 'assets/css/panrelief.css', array( 'prx-fonts' ), PRX_VERSION );
	wp_register_script( 'prx-gsap', PRX_URL . 'assets/vendor/gsap.min.js', array(), '3.15.1', true );
	wp_register_script( 'prx-scrolltrigger', PRX_URL . 'assets/vendor/ScrollTrigger.min.js', array( 'prx-gsap' ), '3.15.1', true );
	wp_register_style( 'prx-gapmap', PRX_URL . 'assets/gapmap/gap-map.css', array( 'prx-widgets' ), PRX_VERSION );
	wp_register_script( 'prx-gapmap-data', PRX_URL . 'assets/gapmap/gap-map-data.js', array(), PRX_VERSION, true );
	wp_register_script( 'prx-gapmap', PRX_URL . 'assets/gapmap/gap-map.js', array( 'prx-gapmap-data' ), PRX_VERSION, true );
	wp_register_style( 'prx-gapdash', PRX_URL . 'assets/gapmap/gap-dash.css', array( 'prx-gapmap' ), PRX_VERSION );
	wp_register_script( 'prx-gapdash', PRX_URL . 'assets/gapmap/gap-dash.js', array( 'prx-gapmap-data', 'prx-gapmap' ), PRX_VERSION, true );
	wp_register_style( 'prx-volunteer', PRX_URL . 'assets/volunteer/volunteer.css', array( 'prx-widgets' ), PRX_VERSION );
	wp_register_script( 'prx-volunteer', PRX_URL . 'assets/volunteer/volunteer.js', array( 'prx-widgets', 'prx-gapmap-data' ), PRX_VERSION, true );
	wp_register_style( 'prx-donate', PRX_URL . 'assets/donate/donate.css', array( 'prx-widgets' ), PRX_VERSION );
	wp_register_script( 'prx-donate', PRX_URL . 'assets/donate/donate.js', array( 'prx-widgets', 'prx-gapmap-data' ), PRX_VERSION, true );
	wp_register_script( 'prx-widgets', PRX_URL . 'assets/js/panrelief.js', array( 'prx-gsap', 'prx-scrolltrigger' ), PRX_VERSION, true );
}

/**
 * Widget category + widgets.
 */
add_action( 'elementor/elements/categories_registered', function ( $elements_manager ) {
	$elements_manager->add_category( 'panrelief', array(
		'title' => esc_html__( 'PanRelief', 'panrelief-widgets' ),
		'icon'  => 'fa fa-leaf',
	) );
} );

add_action( 'elementor/widgets/register', function ( $widgets_manager ) {
	require_once PRX_DIR . 'widgets/class-prx-base.php';
	$widgets = array(
		'header' => 'PRX_Header_Widget',
		'hero'   => 'PRX_Hero_Widget',
		'gap'    => 'PRX_Gap_Widget',
		'donate' => 'PRX_Donate_Widget',
		'footer' => 'PRX_Footer_Widget',
	);
	foreach ( $widgets as $file => $class ) {
		require_once PRX_DIR . 'widgets/class-prx-' . $file . '.php';
		$widgets_manager->register( new $class() );
	}
	require_once PRX_DIR . 'widgets/class-prx-sections.php';
	require_once PRX_DIR . 'widgets/class-prx-story.php';
	require_once PRX_DIR . 'widgets/class-prx-team.php';
	require_once PRX_DIR . 'widgets/class-prx-gapmap.php';
	require_once PRX_DIR . 'widgets/class-prx-forms.php';
	require_once PRX_DIR . 'widgets/class-prx-volunteer-full.php';
	require_once PRX_DIR . 'widgets/class-prx-donate-full.php';
	require_once PRX_DIR . 'widgets/class-prx-impact.php';
	foreach ( array( 'PRX_Page_Hero_Widget', 'PRX_Split_Widget', 'PRX_Cards_Widget', 'PRX_Steps_Widget', 'PRX_Faq_Widget', 'PRX_Cta_Widget', 'PRX_Contact_Widget', 'PRX_Locator_Widget', 'PRX_Posts_Widget', 'PRX_Richtext_Widget', 'PRX_Donate_Form_Widget', 'PRX_Gallery_Widget', 'PRX_Story_Widget', 'PRX_Team_Widget', 'PRX_Newsletter_Widget', 'PRX_Gap_Map_Widget', 'PRX_Donate_Page_Widget', 'PRX_Volunteer_Page_Widget', 'PRX_Volunteer_Full_Widget', 'PRX_Donate_Full_Widget', 'PRX_Impact_Widget' ) as $class ) {
		$widgets_manager->register( new $class() );
	}
} );

/**
 * Make the widgets look right inside the editor panel list.
 */
add_action( 'elementor/editor/after_enqueue_styles', function () {
	echo '<style>.elementor-panel-category-panrelief .elementor-element .icon{color:#D14D7E}</style>';
} );
