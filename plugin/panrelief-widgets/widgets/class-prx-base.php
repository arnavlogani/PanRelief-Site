<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;

abstract class PRX_Base_Widget extends \Elementor\Widget_Base {

	public function get_categories() {
		return array( 'panrelief' );
	}

	public function get_style_depends() {
		return array( 'prx-fonts', 'prx-widgets' );
	}

	public function get_script_depends() {
		return array( 'prx-gsap', 'prx-scrolltrigger', 'prx-widgets' );
	}

	public function get_keywords() {
		return array( 'panrelief', 'prx' );
	}

	/* ---------- control helpers ---------- */

	protected function text( $id, $label, $default, $type = 'text', $extra = array() ) {
		$map = array(
			'text'     => Controls_Manager::TEXT,
			'textarea' => Controls_Manager::TEXTAREA,
			'wysiwyg'  => Controls_Manager::WYSIWYG,
		);
		$this->add_control( $id, array_merge( array(
			'label'       => $label,
			'type'        => $map[ $type ],
			'default'     => $default,
			'label_block' => true,
			'dynamic'     => array( 'active' => true ),
		), $extra ) );
	}

	protected function link( $id, $label, $url ) {
		$this->add_control( $id, array(
			'label'   => $label,
			'type'    => Controls_Manager::URL,
			'default' => array( 'url' => $url ),
			'dynamic' => array( 'active' => true ),
		) );
	}

	protected function color( $id, $label, $default, $selectors ) {
		$this->add_control( $id, array(
			'label'     => $label,
			'type'      => Controls_Manager::COLOR,
			'default'   => $default,
			'selectors' => $selectors,
		) );
	}

	protected function typo( $id, $label, $selector ) {
		$this->add_group_control( Group_Control_Typography::get_type(), array(
			'name'     => $id,
			'label'    => $label,
			'selector' => $selector,
		) );
	}

	protected function heading( $id, $label ) {
		$this->add_control( $id, array(
			'label'     => $label,
			'type'      => Controls_Manager::HEADING,
			'separator' => 'before',
		) );
	}

	protected function social_repeater( $id, $label, $defaults = null ) {
		$r = new Repeater();
		$r->add_control( 'network', array(
			'label'   => 'Network',
			'type'    => Controls_Manager::SELECT,
			'default' => 'facebook',
			'options' => array(
				'facebook'  => 'Facebook',
				'instagram' => 'Instagram',
				'youtube'   => 'YouTube',
				'linkedin'  => 'LinkedIn',
				'tiktok'    => 'TikTok',
				'email'     => 'Email',
				'phone'     => 'Phone',
			),
		) );
		$r->add_control( 'label', array(
			'label'       => 'Label (for screen readers)',
			'type'        => Controls_Manager::TEXT,
			'default'     => '',
		) );
		$r->add_control( 'link', array(
			'label'   => 'Link',
			'type'    => Controls_Manager::URL,
			'default' => array( 'url' => '#', 'is_external' => true ),
		) );
		if ( null === $defaults ) {
			$defaults = array();
			foreach ( array( 'facebook', 'instagram', 'youtube', 'linkedin', 'tiktok' ) as $n ) {
				$defaults[] = array( 'network' => $n, 'link' => array( 'url' => '#', 'is_external' => true ) );
			}
		}
		$this->add_control( $id, array(
			'label'       => $label,
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'default'     => $defaults,
			'title_field' => '{{{ network }}}',
		) );
	}

	protected function link_repeater( $id, $label, $items ) {
		$r = new Repeater();
		$r->add_control( 'text', array(
			'label'       => 'Text',
			'type'        => Controls_Manager::TEXT,
			'default'     => 'Link',
			'label_block' => true,
		) );
		$r->add_control( 'link', array(
			'label'   => 'Link',
			'type'    => Controls_Manager::URL,
			'default' => array( 'url' => '#' ),
			'dynamic' => array( 'active' => true ),
		) );
		$defaults = array();
		foreach ( $items as $text => $url ) {
			$defaults[] = array( 'text' => $text, 'link' => array( 'url' => $url ) );
		}
		$this->add_control( $id, array(
			'label'       => $label,
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'default'     => $defaults,
			'title_field' => '{{{ text }}}',
		) );
	}


	/* ---------- shared section helpers (inner pages) ---------- */

	protected function head_controls( $title, $hl = '', $intro = '', $eyebrow = '' ) {
		$this->text( 'eyebrow', 'Small label above heading', $eyebrow );
		$this->text( 'title', 'Heading', $title );
		$this->text( 'title_hl', 'Highlighted words (end of heading)', $hl );
		$this->text( 'intro', 'Intro text', $intro, 'textarea' );
		$this->add_control( 'head_align', array(
			'label'   => 'Heading alignment',
			'type'    => Controls_Manager::CHOOSE,
			'default' => 'left',
			'options' => array(
				'left'   => array( 'title' => 'Left', 'icon' => 'eicon-text-align-left' ),
				'center' => array( 'title' => 'Center', 'icon' => 'eicon-text-align-center' ),
			),
		) );
	}

	protected function render_head( $s, $tag = 'h2' ) {
		$has = ( '' !== ( $s['title'] ?? '' ) ) || ( '' !== ( $s['intro'] ?? '' ) ) || ( '' !== ( $s['eyebrow'] ?? '' ) );
		if ( ! $has ) {
			return;
		}
		$align = ( 'center' === ( $s['head_align'] ?? 'left' ) ) ? ' is-center' : '';
		echo '<div class="prx-head' . esc_attr( $align ) . '" data-rv>';
		if ( '' !== ( $s['eyebrow'] ?? '' ) ) {
			echo '<p class="prx-eyebrow">' . esc_html( $s['eyebrow'] ) . '</p>';
		}
		if ( '' !== ( $s['title'] ?? '' ) ) {
			echo '<' . $tag . ' class="prx-h">' . esc_html( $s['title'] ); // phpcs:ignore
			if ( '' !== ( $s['title_hl'] ?? '' ) ) {
				echo ' <em>' . esc_html( $s['title_hl'] ) . '</em>';
			}
			echo '</' . $tag . '>'; // phpcs:ignore
		}
		if ( '' !== ( $s['intro'] ?? '' ) ) {
			echo '<p class="prx-intro">' . prx_inline( $s['intro'] ) . '</p>'; // phpcs:ignore
		}
		echo '</div>';
	}

	protected function buttons_repeater( $id, $defaults ) {
		$r = new Repeater();
		$r->add_control( 'text', array( 'label' => 'Text', 'type' => Controls_Manager::TEXT, 'default' => 'Button', 'label_block' => true ) );
		$r->add_control( 'link', array( 'label' => 'Link', 'type' => Controls_Manager::URL, 'default' => array( 'url' => '#' ), 'dynamic' => array( 'active' => true ) ) );
		$r->add_control( 'style', array( 'label' => 'Style', 'type' => Controls_Manager::SELECT, 'default' => 'rose', 'options' => array( 'rose' => 'Pink (dark)', 'pink' => 'Pink (light)', 'dark' => 'Brown', 'line' => 'Outline' ) ) );
		$r->add_control( 'icon', array( 'label' => 'Icon', 'type' => Controls_Manager::SELECT, 'default' => 'none', 'options' => prx_icon_choices() ) );
		$this->add_control( $id, array(
			'label'       => 'Buttons',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ text }}}',
			'default'     => $defaults,
		) );
	}

	protected function render_buttons( $items, $class = '' ) {
		if ( empty( $items ) ) {
			return;
		}
		echo '<div class="prx-btns ' . esc_attr( $class ) . '">';
		foreach ( $items as $b ) {
			if ( '' === ( $b['text'] ?? '' ) ) {
				continue;
			}
			$ic   = ( isset( $b['icon'] ) && 'none' !== $b['icon'] && '' !== $b['icon'] ) ? $b['icon'] : prx_auto_icon( $b['link']['url'] ?? '' );
			$icon = $ic ? prx_svg( $ic ) : '';
			echo '<a class="prx-btn prx-btn--' . esc_attr( $b['style'] ?? 'rose' ) . '"' . prx_link_attrs( $b['link'] ) . '>' . $icon . '<span>' . esc_html( $b['text'] ) . '</span></a>'; // phpcs:ignore
		}
		echo '</div>';
	}

	protected function section_style( $default_bg = 'cream' ) {
		$this->start_controls_section( 'st_section', array( 'label' => 'Section', 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'bg', array(
			'label'   => 'Background',
			'type'    => Controls_Manager::SELECT,
			'default' => $default_bg,
			'options' => array(
				'cream'  => 'Cream',
				'white'  => 'Off-white',
				'sun'    => 'Yellow',
				'sky'    => 'Light blue',
				'pink'   => 'Light pink',
				'rose'   => 'Pink (dark)',
				'brown'  => 'Brown',
				'custom' => 'Custom colour',
			),
		) );
		$this->add_control( 'bg_custom', array(
			'label'     => 'Custom colour',
			'type'      => Controls_Manager::COLOR,
			'condition' => array( 'bg' => 'custom' ),
			'selectors' => array( '{{WRAPPER}} .prx.prx-sec' => 'background-color: {{VALUE}};' ),
		) );
		$this->add_control( 'anchor', array( 'label' => 'Section ID (for #links)', 'type' => Controls_Manager::TEXT, 'default' => '', 'description' => 'e.g. signup → link to #signup' ) );
		$this->add_control( 'pattern', array( 'label' => 'Faint flower pattern', 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes' ) );
		$this->add_responsive_control( 'sec_pad', array(
			'label'      => 'Padding (top / bottom)',
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => array( 'px', 'vw', 'em' ),
			'allowed_dimensions' => array( 'top', 'bottom' ),
			'selectors'  => array( '{{WRAPPER}} .prx.prx-sec' => 'padding-top: {{TOP}}{{UNIT}}; padding-bottom: {{BOTTOM}}{{UNIT}};' ),
		) );
		$this->color( 'c_h', 'Heading colour', '', array( '{{WRAPPER}} .prx .prx-h' => 'color: {{VALUE}};' ) );
		$this->color( 'c_hl', 'Highlighted words colour', '', array( '{{WRAPPER}} .prx .prx-h em' => 'color: {{VALUE}};' ) );
		$this->typo( 't_h', 'Heading typography', '{{WRAPPER}} .prx .prx-h' );
		$this->color( 'c_tx', 'Text colour', '', array( '{{WRAPPER}} .prx .prx-intro, {{WRAPPER}} .prx .prx-rich' => 'color: {{VALUE}};' ) );
		$this->typo( 't_tx', 'Text typography', '{{WRAPPER}} .prx .prx-intro, {{WRAPPER}} .prx .prx-rich' );
		$this->end_controls_section();
	}

	protected function sec_open( $s, $name, $extra = '' ) {
		$bg  = $s['bg'] ?? 'cream';
		$pat = ( 'yes' === ( $s['pattern'] ?? '' ) ) ? ' has-pattern' : '';
		$anchor = isset( $s['anchor'] ) && '' !== $s['anchor'] ? ' id="' . esc_attr( sanitize_title( $s['anchor'] ) ) . '"' : '';
		echo '<section' . $anchor . ' class="prx prx-sec prx-sec--' . esc_attr( $bg ) . esc_attr( $pat ) . ' prx-' . esc_attr( $name ) . ' ' . esc_attr( $extra ) . '" data-prx="' . esc_attr( $name ) . '">'; // phpcs:ignore
		if ( $pat ) {
			echo '<div class="prx-sec__pattern" aria-hidden="true"></div>';
		}
		echo '<div class="prx-wrap">';
	}

	protected function sec_close() {
		echo '</div></section>';
	}

	protected static function items( $rows ) {
		foreach ( $rows as $i => $r ) {
			$rows[ $i ]['_id'] = substr( md5( serialize( $r ) . $i ), 0, 7 );
		}
		return $rows;
	}

	/** Site-relative default URL. */
	protected static function u( $path ) {
		return function_exists( 'home_url' ) ? home_url( $path ) : $path;
	}
}
