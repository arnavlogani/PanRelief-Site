<?php
/**
 * Inner-page section widgets.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

/* =====================================================================
 * Page hero (inner pages)
 * ===================================================================== */
class PRX_Page_Hero_Widget extends PRX_Base_Widget {
	public function get_name() { return 'prx-page-hero'; }
	public function get_title() { return 'PanRelief Page Banner'; }
	public function get_icon() { return 'eicon-banner'; }

	protected function register_controls() {
		$this->start_controls_section( 's_c', array( 'label' => 'Content' ) );
		$this->text( 'eyebrow', 'Small label above heading', 'About us' );
		$this->text( 'title', 'Heading', 'Food where it’s needed,' );
		$this->text( 'title_hl', 'Highlighted words (end of heading)', 'first.' );
		$this->text( 'intro', 'Intro text', 'A short introduction to this page.', 'textarea' );
		$this->buttons_repeater( 'buttons', array() );
		$this->add_control( 'image', array( 'label' => 'Image (right side, optional)', 'type' => Controls_Manager::MEDIA, 'default' => array( 'url' => '' ), 'separator' => 'before' ) );
		$this->add_control( 'flowers', array( 'label' => 'Flowers', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'st', array( 'label' => 'Banner', 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'bg', array(
			'label'   => 'Background',
			'type'    => Controls_Manager::SELECT,
			'default' => 'petals',
			'options' => array( 'petals' => 'Animated petals (same as Home)', 'image' => 'Background image', 'pattern' => 'Yellow flower pattern', 'sun' => 'Yellow', 'sky' => 'Light blue', 'cream' => 'Cream', 'pink' => 'Light pink' ),
		) );
		$this->add_control( 'bg_image', array( 'label' => 'Background image', 'type' => Controls_Manager::MEDIA, 'default' => array( 'url' => PRX_URL . 'assets/img/hero-bg.jpg' ), 'condition' => array( 'bg' => 'image' ) ) );
		$this->color( 'c_h', 'Heading colour', '', array( '{{WRAPPER}} .prx .prx-h' => 'color: {{VALUE}};' ) );
		$this->color( 'c_hl', 'Highlighted words colour', '', array( '{{WRAPPER}} .prx .prx-h em' => 'color: {{VALUE}};' ) );
		$this->typo( 't_h', 'Heading typography', '{{WRAPPER}} .prx .prx-h' );
		$this->typo( 't_tx', 'Intro typography', '{{WRAPPER}} .prx .prx-intro' );
		$this->add_responsive_control( 'min_h', array(
			'label'     => 'Minimum height',
			'type'      => Controls_Manager::SLIDER,
			'size_units'=> array( 'px', 'vh' ),
			'range'     => array( 'px' => array( 'min' => 200, 'max' => 1000 ), 'vh' => array( 'min' => 20, 'max' => 100 ) ),
			'selectors' => array( '{{WRAPPER}} .prx.prx-phero' => 'min-height: {{SIZE}}{{UNIT}};' ),
		) );
		$this->end_controls_section();
	}

	protected function render() {
		$s   = $this->get_settings_for_display();
		$img = prx_media_url( $s['image'] );
		$bg  = $s['bg'];
		$style = '';
		if ( 'image' === $bg ) {
			$style = ' style="background-image:url(\'' . esc_url( prx_media_url( $s['bg_image'], PRX_URL . 'assets/img/hero-bg.jpg' ) ) . '\')"';
		}
		echo '<section class="prx prx-phero prx-phero--' . esc_attr( $bg ) . ( $img ? ' has-img' : '' ) . '" data-prx="page-hero"' . $style . '>'; // phpcs:ignore
		if ( 'pattern' === $bg ) {
			echo '<div class="prx-phero__pattern" aria-hidden="true"></div>';
		} elseif ( 'petals' === $bg ) {
			echo '<div class="prx-phero__petals is-anim" aria-hidden="true">' . prx_petals_svg() . '</div>'; // phpcs:ignore
		}
		if ( 'yes' === $s['flowers'] ) {
			echo '<div class="prx-phero__flowers" aria-hidden="true">' . prx_svg( 'cl_right' ) . '</div>'; // phpcs:ignore
		}
		echo '<div class="prx-wrap prx-phero__in">';
		echo '<div class="prx-phero__copy">';
		$s['head_align'] = $img ? 'left' : 'center';
		$this->render_head( $s, 'h1' );
		$this->render_buttons( $s['buttons'], ( $img ? '' : 'is-center' ) );
		echo '</div>';
		if ( $img ) {
			echo '<figure class="prx-phero__img" data-rv><img src="' . esc_url( $img ) . '" alt="' . esc_attr( prx_alt( $s['image'] ?? array() ) ) . '"></figure>';
		}
		echo '</div></section>';
	}
}

/* =====================================================================
 * Text + image
 * ===================================================================== */
class PRX_Split_Widget extends PRX_Base_Widget {
	public function get_name() { return 'prx-split'; }
	public function get_title() { return 'PanRelief Text + Image'; }
	public function get_icon() { return 'eicon-image-box'; }

	protected function register_controls() {
		$this->start_controls_section( 's_c', array( 'label' => 'Content' ) );
		$this->text( 'eyebrow', 'Small label above heading', '' );
		$this->text( 'title', 'Heading', 'Our story' );
		$this->text( 'title_hl', 'Highlighted words (end of heading)', '' );
		$this->text( 'body', 'Text', '<p>Write your text here.</p>', 'wysiwyg' );
		$r = new Repeater();
		$r->add_control( 'text', array( 'label' => 'Text', 'type' => Controls_Manager::TEXT, 'default' => 'List item', 'label_block' => true ) );
		$this->add_control( 'list', array( 'label' => 'Tick list (optional)', 'type' => Controls_Manager::REPEATER, 'fields' => $r->get_controls(), 'title_field' => '{{{ text }}}', 'default' => array() ) );
		$this->buttons_repeater( 'buttons', array() );
		$this->end_controls_section();

		$this->start_controls_section( 's_img', array( 'label' => 'Image' ) );
		$this->add_control( 'image', array( 'label' => 'Image', 'type' => Controls_Manager::MEDIA, 'default' => array( 'url' => PRX_URL . 'assets/img/gap-map.svg' ) ) );
		$this->add_control( 'side', array( 'label' => 'Image side', 'type' => Controls_Manager::SELECT, 'default' => 'right', 'options' => array( 'right' => 'Right', 'left' => 'Left' ) ) );
		$this->add_control( 'shape', array( 'label' => 'Image shape', 'type' => Controls_Manager::SELECT, 'default' => 'rounded', 'options' => array( 'rounded' => 'Rounded', 'arch' => 'Arch', 'oval' => 'Oval', 'framed' => 'Framed card' ) ) );
		$this->add_control( 'flowers', array( 'label' => 'Flowers beside image', 'type' => Controls_Manager::SWITCHER, 'default' => '', 'return_value' => 'yes' ) );
		$this->end_controls_section();
		$this->section_style( 'cream' );
	}

	protected function render() {
		$s   = $this->get_settings_for_display();
		$img = prx_media_url( $s['image'] );
		$this->sec_open( $s, 'split', 'is-img-' . $s['side'] . ( $img ? '' : ' no-img' ) );
		echo '<div class="prx-split__grid">';
		echo '<div class="prx-split__copy">';
		$this->render_head( $s );
		if ( '' !== trim( (string) $s['body'] ) ) {
			echo '<div class="prx-rich" data-rv>' . wp_kses_post( $s['body'] ) . '</div>';
		}
		if ( ! empty( $s['list'] ) ) {
			echo '<ul class="prx-ticks" data-rv>';
			foreach ( $s['list'] as $li ) {
				echo '<li>' . prx_svg( 'check' ) . '<span>' . prx_inline( $li['text'] ) . '</span></li>'; // phpcs:ignore
			}
			echo '</ul>';
		}
		$this->render_buttons( $s['buttons'] );
		echo '</div>';
		if ( $img ) {
			echo '<figure class="prx-split__img is-' . esc_attr( $s['shape'] ) . '" data-rv>';
			if ( 'yes' === $s['flowers'] ) {
				echo prx_svg( 'cl_side' ); // phpcs:ignore
			}
			echo '<img src="' . esc_url( $img ) . '" alt="' . esc_attr( prx_alt( $s['image'] ?? array() ) ) . '" loading="lazy" decoding="async"></figure>';
		}
		echo '</div>';
		$this->sec_close();
	}
}

/* =====================================================================
 * Cards grid
 * ===================================================================== */
class PRX_Cards_Widget extends PRX_Base_Widget {
	public function get_name() { return 'prx-cards'; }
	public function get_title() { return 'PanRelief Cards'; }
	public function get_icon() { return 'eicon-gallery-grid'; }

	protected function register_controls() {
		$this->start_controls_section( 's_c', array( 'label' => 'Heading' ) );
		$this->head_controls( 'How we work', '', '' );
		$this->end_controls_section();

		$this->start_controls_section( 's_i', array( 'label' => 'Cards' ) );
		$r = new Repeater();
		$r->add_control( 'icon', array( 'label' => 'Icon', 'type' => Controls_Manager::SELECT, 'default' => 'leaf', 'options' => array( 'leaf' => 'Leaf', 'star' => 'Star', 'flower' => 'Flower', 'heart' => 'Heart', 'pin' => 'Map pin', 'number' => 'Number', 'image' => 'Image', 'none' => 'None' ) ) );
		$r->add_control( 'image', array( 'label' => 'Image', 'type' => Controls_Manager::MEDIA, 'condition' => array( 'icon' => 'image' ) ) );
		$r->add_control( 'title', array( 'label' => 'Title', 'type' => Controls_Manager::TEXT, 'default' => 'Card title', 'label_block' => true ) );
		$r->add_control( 'text', array( 'label' => 'Text', 'type' => Controls_Manager::TEXTAREA, 'default' => 'Card text.' ) );
		$r->add_control( 'link_text', array( 'label' => 'Link text', 'type' => Controls_Manager::TEXT, 'default' => '' ) );
		$r->add_control( 'link', array( 'label' => 'Link', 'type' => Controls_Manager::URL, 'default' => array( 'url' => '' ), 'dynamic' => array( 'active' => true ) ) );
		$this->add_control( 'items', array(
			'label'       => 'Cards',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => array(
				array( 'icon' => 'leaf', 'title' => 'Card one', 'text' => 'Card text.' ),
				array( 'icon' => 'star', 'title' => 'Card two', 'text' => 'Card text.' ),
				array( 'icon' => 'flower', 'title' => 'Card three', 'text' => 'Card text.' ),
			),
		) );
		$opts = array( '1' => '1', '2' => '2', '3' => '3', '4' => '4' );
		$this->add_control( 'cols', array( 'label' => 'Columns (desktop)', 'type' => Controls_Manager::SELECT, 'default' => '3', 'options' => $opts ) );
		$this->add_control( 'cols_tablet', array( 'label' => 'Columns (tablet)', 'type' => Controls_Manager::SELECT, 'default' => '2', 'options' => $opts ) );
		$this->add_control( 'cols_mobile', array( 'label' => 'Columns (mobile)', 'type' => Controls_Manager::SELECT, 'default' => '1', 'options' => $opts ) );
		$this->add_control( 'card_style', array( 'label' => 'Card style', 'type' => Controls_Manager::SELECT, 'default' => 'outline', 'options' => array( 'outline' => 'Outlined', 'filled' => 'Filled', 'plain' => 'Plain (no box)' ) ) );
		$this->end_controls_section();
		$this->section_style( 'white' );

		$this->start_controls_section( 'st_cards', array( 'label' => 'Cards', 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->color( 'c_card', 'Card background', '', array( '{{WRAPPER}} .prx .prx-card' => 'background-color: {{VALUE}};' ) );
		$this->color( 'c_border', 'Card border', '', array( '{{WRAPPER}} .prx .prx-card' => 'border-color: {{VALUE}};' ) );
		$this->color( 'c_icon', 'Icon colour', '', array( '{{WRAPPER}} .prx .prx-card__ic' => 'color: {{VALUE}};' ) );
		$this->typo( 't_title', 'Card title typography', '{{WRAPPER}} .prx .prx-card h3' );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$this->sec_open( $s, 'cards', 'is-' . $s['card_style'] );
		$this->render_head( $s );
		echo '<div class="prx-cards__grid" style="--c:' . (int) $s['cols'] . ';--ct:' . (int) $s['cols_tablet'] . ';--cm:' . (int) $s['cols_mobile'] . '">';
		$n = 0;
		foreach ( (array) $s['items'] as $it ) {
			$n++;
			$url  = ! empty( $it['link']['url'] ) ? $it['link'] : null;
			echo '<article class="prx-card" data-rv style="--d:' . esc_attr( ( ( $n - 1 ) % 4 ) * 0.08 ) . 's">';
			$ic = $it['icon'];
			if ( 'image' === $ic && ! empty( $it['image']['url'] ) ) {
				echo '<div class="prx-card__img"><img src="' . esc_url( $it['image']['url'] ) . '" alt="' . esc_attr( prx_alt( $it['image'], (string) ( $it['title'] ?? '' ) ) ) . '""" loading="lazy" decoding="async"></div>';
			} elseif ( 'number' === $ic ) {
				echo '<span class="prx-card__ic is-num">' . esc_html( str_pad( $n, 2, '0', STR_PAD_LEFT ) ) . '</span>';
			} elseif ( in_array( $ic, array( 'heart', 'pin' ), true ) ) {
				echo '<span class="prx-card__ic">' . prx_svg( $ic ) . '</span>'; // phpcs:ignore
			} elseif ( 'none' !== $ic ) {
				echo '<span class="prx-card__ic"><i class="prx-k prx-k--' . esc_attr( $ic ) . '"></i></span>';
			}
			echo '<h3>' . esc_html( $it['title'] ) . '</h3>';
			if ( '' !== $it['text'] ) {
				echo '<p>' . prx_inline( $it['text'] ) . '</p>'; // phpcs:ignore
			}
			if ( $url && '' !== $it['link_text'] ) {
				echo '<a class="prx-more"' . prx_link_attrs( $url ) . '><span>' . esc_html( $it['link_text'] ) . '</span>' . prx_svg( 'arrow' ) . '</a>'; // phpcs:ignore
			}
			echo '</article>';
		}
		echo '</div>';
		$this->sec_close();
	}
}

/* =====================================================================
 * Steps
 * ===================================================================== */
class PRX_Steps_Widget extends PRX_Base_Widget {
	public function get_name() { return 'prx-steps'; }
	public function get_title() { return 'PanRelief Steps'; }
	public function get_icon() { return 'eicon-number-field'; }

	protected function register_controls() {
		$this->start_controls_section( 's_c', array( 'label' => 'Heading' ) );
		$this->head_controls( 'How it works', '', '' );
		$this->end_controls_section();
		$this->start_controls_section( 's_i', array( 'label' => 'Steps' ) );
		$r = new Repeater();
		$r->add_control( 'title', array( 'label' => 'Title', 'type' => Controls_Manager::TEXT, 'default' => 'Step', 'label_block' => true ) );
		$r->add_control( 'text', array( 'label' => 'Text', 'type' => Controls_Manager::TEXTAREA, 'default' => 'Describe this step.' ) );
		$this->add_control( 'items', array(
			'label'       => 'Steps',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => array(
				array( 'title' => 'Step one', 'text' => 'Describe this step.' ),
				array( 'title' => 'Step two', 'text' => 'Describe this step.' ),
				array( 'title' => 'Step three', 'text' => 'Describe this step.' ),
			),
		) );
		$this->end_controls_section();
		$this->section_style( 'sun' );
		$this->start_controls_section( 'st_n', array( 'label' => 'Numbers', 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->color( 'c_num', 'Number colour', '', array( '{{WRAPPER}} .prx .prx-step__n' => 'color: {{VALUE}}; border-color: {{VALUE}};' ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$this->sec_open( $s, 'steps' );
		$this->render_head( $s );
		echo '<ol class="prx-steps__list" style="--prx-cols:' . (int) max( 1, min( 4, count( (array) $s['items'] ) ) ) . '">';
		$n = 0;
		foreach ( (array) $s['items'] as $it ) {
			$n++;
			echo '<li class="prx-step" data-rv style="--d:' . esc_attr( ( $n - 1 ) * 0.1 ) . 's"><span class="prx-step__n">' . (int) $n . '</span><h3>' . esc_html( $it['title'] ) . '</h3><p>' . prx_inline( $it['text'] ) . '</p></li>'; // phpcs:ignore
		}
		echo '</ol>';
		$this->sec_close();
	}
}

/* =====================================================================
 * FAQ accordion
 * ===================================================================== */
class PRX_Faq_Widget extends PRX_Base_Widget {
	public function get_name() { return 'prx-faq'; }
	public function get_title() { return 'PanRelief FAQ'; }
	public function get_icon() { return 'eicon-accordion'; }

	protected function register_controls() {
		$this->start_controls_section( 's_c', array( 'label' => 'Heading' ) );
		$this->head_controls( 'Questions', 'answered', 'Can’t find what you’re looking for? Our team is happy to help.' );
		$this->buttons_repeater( 'buttons', array( array( 'text' => 'Contact us', 'link' => array( 'url' => self::u( '/contact-us/' ) ), 'style' => 'rose', 'icon' => 'arrow' ) ) );
		$this->end_controls_section();
		$this->start_controls_section( 's_i', array( 'label' => 'Questions' ) );
		$r = new Repeater();
		$r->add_control( 'q', array( 'label' => 'Question', 'type' => Controls_Manager::TEXT, 'default' => 'Question?', 'label_block' => true ) );
		$r->add_control( 'a', array( 'label' => 'Answer', 'type' => Controls_Manager::WYSIWYG, 'default' => '<p>Answer.</p>' ) );
		$this->add_control( 'items', array(
			'label'       => 'Questions',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ q }}}',
			'default'     => array( array( 'q' => 'Question one?', 'a' => '<p>Answer.</p>' ), array( 'q' => 'Question two?', 'a' => '<p>Answer.</p>' ) ),
		) );
		$this->add_control( 'first_open', array( 'label' => 'First question open', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'side', array( 'label' => 'Layout', 'type' => Controls_Manager::SELECT, 'default' => 'side', 'options' => array( 'side' => 'Heading left, questions right', 'stack' => 'Heading on top' ) ) );
		$this->end_controls_section();
		$this->section_style( 'cream' );
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$this->sec_open( $s, 'faq', 'is-' . $s['side'] );
		echo '<div class="prx-faq__grid">';
		echo '<div class="prx-faq__side">';
		$this->render_head( $s );
		$this->render_buttons( $s['buttons'] ?? array(), 'stack' === $s['side'] && 'center' === ( $s['head_align'] ?? '' ) ? 'is-center' : '' );
		echo '</div>';
		echo '<div class="prx-faq__list">';
		$i = 0;
		foreach ( (array) $s['items'] as $it ) {
			$open = ( 0 === $i && 'yes' === $s['first_open'] ) ? ' open' : '';
			echo '<details class="prx-acc" data-rv' . $open . '><summary><span>' . esc_html( $it['q'] ) . '</span><i aria-hidden="true"></i></summary><div class="prx-acc__a prx-rich">' . wp_kses_post( $it['a'] ) . '</div></details>'; // phpcs:ignore
			$i++;
		}
		echo '</div></div>';
		$this->sec_close();
	}
}

/* =====================================================================
 * Call to action band
 * ===================================================================== */
class PRX_Cta_Widget extends PRX_Base_Widget {
	public function get_name() { return 'prx-cta'; }
	public function get_title() { return 'PanRelief Call to Action'; }
	public function get_icon() { return 'eicon-call-to-action'; }

	protected function register_controls() {
		$this->start_controls_section( 's_c', array( 'label' => 'Content' ) );
		$this->text( 'title', 'Heading', 'Ready to help a neighbour?' );
		$this->text( 'title_hl', 'Highlighted words (end of heading)', '' );
		$this->text( 'intro', 'Text', 'Every can, every hour and every dollar goes where the gap map says it’s needed most.', 'textarea' );
		$this->buttons_repeater( 'buttons', array(
			array( 'text' => 'Donate', 'link' => array( 'url' => self::u( '/donate/' ) ), 'style' => 'rose', 'icon' => 'hand' ),
			array( 'text' => 'Volunteer', 'link' => array( 'url' => self::u( '/volunteer/' ) ), 'style' => 'dark', 'icon' => 'none' ),
		) );
		$this->add_control( 'flowers', array( 'label' => 'Flowers', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->end_controls_section();
		$this->section_style( 'cream' );
		$this->start_controls_section( 'st_box', array( 'label' => 'Box', 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'box', array( 'label' => 'Box colour', 'type' => Controls_Manager::SELECT, 'default' => 'sun', 'options' => array( 'sun' => 'Yellow', 'pink' => 'Light pink', 'rose' => 'Pink (dark)', 'brown' => 'Brown', 'sky' => 'Light blue' ) ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$this->sec_open( $s, 'cta' );
		echo '<div class="prx-cta__box prx-box--' . esc_attr( $s['box'] ) . '" data-rv>';
		if ( 'yes' === $s['flowers'] ) {
			echo '<div class="prx-cta__fl" aria-hidden="true">' . prx_svg( 'cl_card' ) . '</div>'; // phpcs:ignore
		}
		$s['head_align'] = 'center';
		$s['eyebrow']    = '';
		$this->render_head( $s );
		$this->render_buttons( $s['buttons'], 'is-center' );
		echo '</div>';
		$this->sec_close();
	}
}

/* =====================================================================
 * Contact details + form
 * ===================================================================== */
class PRX_Contact_Widget extends PRX_Base_Widget {
	public function get_name() { return 'prx-contact'; }
	public function get_title() { return 'PanRelief Contact & Form'; }
	public function get_icon() { return 'eicon-form-horizontal'; }

	protected function register_controls() {
		$this->start_controls_section( 's_c', array( 'label' => 'Heading & details' ) );
		$this->head_controls( 'Get in', 'touch', 'Questions, food drives, partnerships or press — we’d love to hear from you.' );
		$r = new Repeater();
		$r->add_control( 'icon', array( 'label' => 'Icon', 'type' => Controls_Manager::SELECT, 'default' => 'soc_email', 'options' => array( 'soc_email' => 'Email', 'soc_phone' => 'Phone', 'pin' => 'Location', 'clock' => 'Hours', 'soc_linkedin' => 'LinkedIn', 'soc_instagram' => 'Instagram', 'soc_facebook' => 'Facebook' ) ) );
		$r->add_control( 'label', array( 'label' => 'Label', 'type' => Controls_Manager::TEXT, 'default' => 'Email' ) );
		$r->add_control( 'value', array( 'label' => 'Value', 'type' => Controls_Manager::TEXT, 'default' => 'panreliefofficial@gmail.com', 'label_block' => true ) );
		$r->add_control( 'link', array( 'label' => 'Link (optional)', 'type' => Controls_Manager::URL, 'default' => array( 'url' => '' ) ) );
		$this->add_control( 'details', array(
			'label'       => 'Contact details',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ label }}}',
			'default'     => array(
				array( 'icon' => 'soc_email', 'label' => 'Email', 'value' => 'panreliefofficial@gmail.com', 'link' => array( 'url' => 'mailto:panreliefofficial@gmail.com' ) ),
				array( 'icon' => 'pin', 'label' => 'Where we work', 'value' => 'Long Island, NY', 'link' => array( 'url' => '' ) ),
			),
		) );
		$this->end_controls_section();

		$this->start_controls_section( 's_f', array( 'label' => 'Form' ) );
		$this->add_control( 'show_form', array( 'label' => 'Show form', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->text( 'form_title', 'Form title', 'Send us a message' );
		$this->text( 'form_subject', 'Email subject', 'New message from the PanRelief website' );
		$this->add_control( 'topics', array(
			'label'       => 'Topics (one per line, optional)',
			'type'        => Controls_Manager::TEXTAREA,
			'default'     => '',
		) );
		$this->text( 'form_btn', 'Button text', 'Send message' );
		$this->text( 'form_ok', 'Success message', 'Thank you! Your message has been sent — we’ll get back to you soon.' );
		$this->add_control( 'form_note', array(
			'type'            => Controls_Manager::RAW_HTML,
			'raw'             => 'Messages are emailed to the address set in <b>Settings &gt; PanRelief</b> (default: the site admin email).',
			'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
		) );
		$this->add_control( 'shortcode', array( 'label' => 'Or use a form shortcode', 'type' => Controls_Manager::TEXT, 'default' => '', 'description' => 'e.g. a Contact Form 7 / WPForms shortcode. Replaces the built-in form.', 'label_block' => true ) );
		$this->end_controls_section();
		$this->section_style( 'white' );
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$this->sec_open( $s, 'contact' );
		echo '<div class="prx-contact__grid' . ( 'yes' === $s['show_form'] ? '' : ' no-form' ) . '">';
		echo '<div class="prx-contact__info">';
		$this->render_head( $s );
		echo '<ul class="prx-contact__list" data-rv>';
		foreach ( (array) $s['details'] as $d ) {
			$val = esc_html( $d['value'] );
			if ( ! empty( $d['link']['url'] ) ) {
				$val = '<a' . prx_link_attrs( $d['link'] ) . '>' . $val . '</a>';
			}
			echo '<li><span class="prx-contact__ic">' . prx_svg( $d['icon'] ) . '</span><span><b>' . esc_html( $d['label'] ) . '</b>' . $val . '</span></li>'; // phpcs:ignore
		}
		echo '</ul></div>';
		if ( 'yes' === $s['show_form'] ) {
			echo '<div class="prx-form-card" data-rv id="prx-form-' . esc_attr( $this->get_id() ) . '">';
			if ( '' !== $s['form_title'] ) {
				echo '<h3>' . esc_html( $s['form_title'] ) . '</h3>';
			}
			if ( '' !== trim( $s['shortcode'] ) ) {
				echo do_shortcode( $s['shortcode'] ); // phpcs:ignore
			} else {
				prx_contact_form( $s, $this->get_id() );
			}
			echo '</div>';
		}
		echo '</div>';
		$this->sec_close();
	}
}

/* =====================================================================
 * Find food locator
 * ===================================================================== */
class PRX_Locator_Widget extends PRX_Base_Widget {
	public function get_name() { return 'prx-locator'; }
	public function get_title() { return 'PanRelief Find Food Locator'; }
	public function get_icon() { return 'eicon-map-pin'; }

	protected function register_controls() {
		$this->start_controls_section( 's_c', array( 'label' => 'Heading & search' ) );
		$this->head_controls( 'Food near', 'you', 'Search by town or ZIP code. Every location is free and open to anyone who needs food.' );
		$this->text( 'search_ph', 'Search placeholder', 'Enter your town or ZIP code' );
		$this->text( 'empty', 'No results text', 'No locations match that search yet. Try a nearby town, or call 211 for help finding food today.' );
		$this->add_control( 'show_map', array( 'label' => 'Show map', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->end_controls_section();

		$this->start_controls_section( 's_i', array( 'label' => 'Locations' ) );
		$r = new Repeater();
		$r->add_control( 'name', array( 'label' => 'Name', 'type' => Controls_Manager::TEXT, 'default' => 'Pantry location', 'label_block' => true ) );
		$r->add_control( 'address', array( 'label' => 'Full address', 'type' => Controls_Manager::TEXT, 'default' => '', 'label_block' => true ) );
		$r->add_control( 'town', array( 'label' => 'Town', 'type' => Controls_Manager::TEXT, 'default' => '' ) );
		$r->add_control( 'zip', array( 'label' => 'ZIP code', 'type' => Controls_Manager::TEXT, 'default' => '' ) );
		$r->add_control( 'days', array( 'label' => 'Opening days & hours', 'type' => Controls_Manager::TEXT, 'default' => '', 'label_block' => true ) );
		$r->add_control( 'phone', array( 'label' => 'Phone', 'type' => Controls_Manager::TEXT, 'default' => '' ) );
		$r->add_control( 'tags', array( 'label' => 'Tags (comma separated)', 'type' => Controls_Manager::TEXT, 'default' => '', 'description' => 'e.g. Fresh produce, Halal, Delivery', 'label_block' => true ) );
		$r->add_control( 'note', array( 'label' => 'Note', 'type' => Controls_Manager::TEXTAREA, 'default' => '' ) );
		$this->add_control( 'items', array(
			'label'       => 'Locations',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ name }}}',
			'default'     => array(),
		) );
		$this->end_controls_section();
		$this->section_style( 'white' );
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$items = (array) $s['items'];
		$first = '';
		foreach ( $items as $it ) {
			if ( '' !== $it['address'] ) {
				$first = $it['address'];
				break;
			}
		}
		$this->sec_open( $s, 'locator' );
		$this->render_head( $s );
		echo '<div class="prx-loc" data-rv>';
		echo '<div class="prx-loc__bar"><label class="screen-reader-text" for="prx-loc-' . esc_attr( $this->get_id() ) . '">' . esc_html( $s['search_ph'] ) . '</label>';
		echo '<span class="prx-loc__sic">' . prx_svg( 'search' ) . '</span><input id="prx-loc-' . esc_attr( $this->get_id() ) . '" class="prx-loc__q" type="search" placeholder="' . esc_attr( $s['search_ph'] ) . '" autocomplete="postal-code"><span class="prx-loc__count" aria-live="polite"></span></div>'; // phpcs:ignore
		echo '<div class="prx-loc__grid' . ( 'yes' === $s['show_map'] && $first ? '' : ' no-map' ) . '">';
		echo '<ul class="prx-loc__list">';
		foreach ( $items as $i => $it ) {
			$hay  = strtolower( implode( ' ', array( $it['name'], $it['address'], $it['town'], $it['zip'], $it['tags'] ) ) );
			$maps = $it['address'] ? 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $it['address'] ) : '';
			echo '<li class="prx-loc__item' . ( 0 === $i ? ' is-active' : '' ) . '" data-hay="' . esc_attr( $hay ) . '" data-addr="' . esc_attr( $it['address'] ) . '" tabindex="0">';
			echo '<h3>' . esc_html( $it['name'] ) . '</h3>';
			if ( $it['address'] ) {
				echo '<p class="prx-loc__row">' . prx_svg( 'pin' ) . '<span>' . esc_html( $it['address'] ) . '</span></p>'; // phpcs:ignore
			}
			if ( $it['days'] ) {
				echo '<p class="prx-loc__row">' . prx_svg( 'clock' ) . '<span>' . esc_html( $it['days'] ) . '</span></p>'; // phpcs:ignore
			}
			if ( $it['phone'] ) {
				echo '<p class="prx-loc__row">' . prx_svg( 'soc_phone' ) . '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $it['phone'] ) ) . '">' . esc_html( $it['phone'] ) . '</a></p>'; // phpcs:ignore
			}
			if ( $it['note'] ) {
				echo '<p class="prx-loc__note">' . esc_html( $it['note'] ) . '</p>';
			}
			$tags = array_filter( array_map( 'trim', explode( ',', (string) $it['tags'] ) ) );
			if ( $tags ) {
				echo '<p class="prx-loc__tags">';
				foreach ( $tags as $t ) {
					echo '<span>' . esc_html( $t ) . '</span>';
				}
				echo '</p>';
			}
			if ( $maps ) {
				echo '<a class="prx-more" href="' . esc_url( $maps ) . '" target="_blank" rel="noopener"><span>' . esc_html__( 'Get directions', 'panrelief-widgets' ) . '</span>' . prx_svg( 'arrow' ) . '</a>'; // phpcs:ignore
			}
			echo '</li>';
		}
		echo '</ul>';
		echo '<p class="prx-loc__empty" hidden>' . esc_html( $s['empty'] ) . '</p>';
		if ( 'yes' === $s['show_map'] && $first ) {
			echo '<div class="prx-loc__map"><iframe title="' . esc_attr__( 'Map', 'panrelief-widgets' ) . '" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://maps.google.com/maps?q=' . rawurlencode( $first ) . '&amp;z=13&amp;output=embed"></iframe></div>'; // phpcs:ignore
		}
		echo '</div></div>';
		$this->sec_close();
	}
}

/* =====================================================================
 * Latest posts
 * ===================================================================== */
class PRX_Posts_Widget extends PRX_Base_Widget {
	public function get_name() { return 'prx-posts'; }
	public function get_title() { return 'PanRelief Latest News'; }
	public function get_icon() { return 'eicon-posts-grid'; }

	protected function register_controls() {
		$this->start_controls_section( 's_c', array( 'label' => 'Content' ) );
		$this->head_controls( 'Latest from', 'PanRelief', '' );
		$this->add_control( 'count', array( 'label' => 'Number of posts', 'type' => Controls_Manager::NUMBER, 'default' => 6, 'min' => 1, 'max' => 24 ) );
		$this->add_control( 'cat', array( 'label' => 'Category slug (optional)', 'type' => Controls_Manager::TEXT, 'default' => '' ) );
		$this->add_control( 'paged', array( 'label' => 'Show pagination', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->text( 'more', 'Read more text', 'Read more' );
		$this->text( 'empty', 'Text when there are no posts', 'News and updates are on their way — check back soon.' );
		$this->end_controls_section();
		$this->section_style( 'white' );
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$paged = max( 1, (int) ( isset( $_GET['prx_page'] ) ? $_GET['prx_page'] : 1 ) ); // phpcs:ignore
		$args  = array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => max( 1, (int) $s['count'] ), 'paged' => $paged, 'ignore_sticky_posts' => true );
		if ( '' !== trim( $s['cat'] ) ) {
			$args['category_name'] = sanitize_title( $s['cat'] );
		}
		$q = new WP_Query( $args );
		$this->sec_open( $s, 'posts' );
		$this->render_head( $s );
		if ( $q->have_posts() ) {
			echo '<div class="prx-posts__grid">';
			$i = 0;
			while ( $q->have_posts() ) {
				$q->the_post();
				$img  = get_the_post_thumbnail_url( get_the_ID(), 'large' );
				$cats = get_the_category();
				echo '<article class="prx-post" data-rv style="--d:' . esc_attr( ( $i % 3 ) * 0.08 ) . 's"><a class="prx-post__img" href="' . esc_url( get_permalink() ) . '">';
				if ( $img ) {
					echo '<img src="' . esc_url( $img ) . '" alt="' . esc_attr( get_the_title() ) . '" loading="lazy" decoding="async">';
				} else {
					echo '<span class="prx-post__ph" aria-hidden="true">' . prx_svg( 'wheat' ) . '</span>'; // phpcs:ignore
				}
				echo '</a><div class="prx-post__body">';
				echo '<p class="prx-post__meta">' . esc_html( get_the_date() ) . ( $cats ? ' · ' . esc_html( $cats[0]->name ) : '' ) . '</p>';
				echo '<h3><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h3>';
				echo '<p>' . esc_html( wp_trim_words( get_the_excerpt(), 22 ) ) . '</p>';
				echo '<a class="prx-more" href="' . esc_url( get_permalink() ) . '"><span>' . esc_html( $s['more'] ) . '</span>' . prx_svg( 'arrow' ) . '</a>'; // phpcs:ignore
				echo '</div></article>';
				$i++;
			}
			echo '</div>';
			if ( 'yes' === $s['paged'] && $q->max_num_pages > 1 ) {
				echo '<nav class="prx-pager">';
				for ( $p = 1; $p <= $q->max_num_pages; $p++ ) {
					echo '<a class="' . ( $p === $paged ? 'is-on' : '' ) . '" href="' . esc_url( add_query_arg( 'prx_page', $p ) ) . '">' . (int) $p . '</a>';
				}
				echo '</nav>';
			}
			wp_reset_postdata();
		} else {
			echo '<p class="prx-intro">' . esc_html( $s['empty'] ) . '</p>';
		}
		$this->sec_close();
	}
}

/* =====================================================================
 * Rich text
 * ===================================================================== */
class PRX_Richtext_Widget extends PRX_Base_Widget {
	public function get_name() { return 'prx-richtext'; }
	public function get_title() { return 'PanRelief Text Block'; }
	public function get_icon() { return 'eicon-text'; }

	protected function register_controls() {
		$this->start_controls_section( 's_c', array( 'label' => 'Content' ) );
		$this->head_controls( '', '', '' );
		$this->text( 'body', 'Text', '<p>Your text here.</p>', 'wysiwyg' );
		$this->add_control( 'narrow', array( 'label' => 'Narrow reading width', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->end_controls_section();
		$this->section_style( 'white' );
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$this->sec_open( $s, 'richtext', 'yes' === $s['narrow'] ? 'is-narrow' : '' );
		$this->render_head( $s );
		echo '<div class="prx-rich" data-rv>' . wp_kses_post( $s['body'] ) . '</div>';
		$this->sec_close();
	}
}

/* =====================================================================
 * Donation form (amount picker → payment link or shortcode)
 * ===================================================================== */
class PRX_Donate_Form_Widget extends PRX_Base_Widget {
	public function get_name() { return 'prx-donate-form'; }
	public function get_title() { return 'PanRelief Donation Form'; }
	public function get_icon() { return 'eicon-price-list'; }

	protected function register_controls() {
		$this->start_controls_section( 's_c', array( 'label' => 'Content' ) );
		$this->head_controls( 'Choose your', 'gift', 'Every dollar is sent where the gap map says it’s needed most.' );
		$r = new Repeater();
		$r->add_control( 'amount', array( 'label' => 'Amount', 'type' => Controls_Manager::NUMBER, 'default' => 25 ) );
		$r->add_control( 'impact', array( 'label' => 'What it does', 'type' => Controls_Manager::TEXT, 'default' => '', 'label_block' => true ) );
		$this->add_control( 'amounts', array(
			'label'       => 'Amounts',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '${{{ amount }}}',
			'default'     => array(
				array( 'amount' => 18, 'impact' => 'A week of fresh fruit and vegetables for a family' ),
				array( 'amount' => 64, 'impact' => 'A hands-on nutrition and cooking class for local parents' ),
				array( 'amount' => 182, 'impact' => 'A family’s pantry stocked with staples for a month' ),
			),
		) );
		$this->add_control( 'default_i', array( 'label' => 'Pre-selected amount (position)', 'type' => Controls_Manager::NUMBER, 'default' => 2, 'min' => 1 ) );
		$this->add_control( 'currency', array( 'label' => 'Currency symbol', 'type' => Controls_Manager::TEXT, 'default' => '$' ) );
		$this->add_control( 'custom', array( 'label' => 'Allow custom amount', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->text( 'once', 'One-time label', 'Give once' );
		$this->text( 'monthly', 'Monthly label', 'Give monthly' );
		$this->text( 'btn', 'Button text', 'Donate {amount}' );
		$this->text( 'note', 'Small print under button', 'PanRelief is a registered 501(c)(3) nonprofit. Donations are tax-deductible to the extent allowed by law.', 'textarea' );
		$this->end_controls_section();

		$this->start_controls_section( 's_p', array( 'label' => 'Payment' ) );
		$this->add_control( 'pay_once', array(
			'label'       => 'One-time payment link',
			'type'        => Controls_Manager::TEXT,
			'default'     => '',
			'label_block' => true,
			'description' => 'Your Stripe / PayPal / Givebutter / Zeffy link. Use {amount} where the amount should go, e.g. https://example.com/donate?amount={amount}',
		) );
		$this->add_control( 'pay_monthly', array( 'label' => 'Monthly payment link', 'type' => Controls_Manager::TEXT, 'default' => '', 'label_block' => true, 'description' => 'Leave empty to use the one-time link with &frequency=monthly.' ) );
		$this->add_control( 'shortcode', array( 'label' => 'Or use a donation form shortcode', 'type' => Controls_Manager::TEXT, 'default' => '', 'description' => 'e.g. a GiveWP form shortcode. Replaces the amount picker.', 'label_block' => true ) );
		$this->end_controls_section();

		$this->start_controls_section( 's_side', array( 'label' => 'Side panel' ) );
		$this->text( 'side_title', 'Title', 'Other ways to give' );
		$r = new Repeater();
		$r->add_control( 'text', array( 'label' => 'Text', 'type' => Controls_Manager::TEXT, 'default' => '', 'label_block' => true ) );
		$this->add_control( 'side_list', array(
			'label'       => 'List',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ text }}}',
			'default'     => array(
				array( 'text' => 'Run a food drive at school, work or your place of worship' ),
				array( 'text' => 'Ask your employer to match your gift' ),
				array( 'text' => 'Give your time as a volunteer' ),
			),
		) );
		$this->end_controls_section();
		$this->section_style( 'sun' );
	}

	protected function render() {
		$s   = $this->get_settings_for_display();
		$cur = $s['currency'];
		$def = max( 1, (int) $s['default_i'] ) - 1;
		$this->sec_open( $s, 'donate-form' );
		echo '<div class="prx-dform__grid">';
		echo '<div class="prx-dform__card" data-rv>';
		$this->render_head( $s );
		if ( '' !== trim( $s['shortcode'] ) ) {
			echo do_shortcode( $s['shortcode'] ); // phpcs:ignore
		} else {
			$once = '' !== $s['pay_once'] ? $s['pay_once'] : prx_opt( 'pay_once' );
			$mon  = '' !== $s['pay_monthly'] ? $s['pay_monthly'] : prx_opt( 'pay_monthly' );
			echo '<form class="prx-dform" data-once="' . esc_attr( $once ) . '" data-monthly="' . esc_attr( $mon ) . '" data-cur="' . esc_attr( $cur ) . '" data-btn="' . esc_attr( $s['btn'] ) . '" onsubmit="return false">';
			echo '<div class="prx-dform__freq" role="radiogroup"><button type="button" class="is-on" data-f="once" aria-pressed="true">' . esc_html( $s['once'] ) . '</button><button type="button" data-f="monthly" aria-pressed="false">' . esc_html( $s['monthly'] ) . '</button></div>';
			echo '<div class="prx-dform__amts">';
			foreach ( (array) $s['amounts'] as $i => $a ) {
				$on = ( $i === $def ) ? ' is-on' : '';
				echo '<button type="button" class="prx-dform__amt' . $on . '" data-a="' . esc_attr( (float) $a['amount'] ) . '" data-impact="' . esc_attr( $a['impact'] ) . '" aria-pressed="' . ( $on ? 'true' : 'false' ) . '">' . esc_html( $cur . number_format_i18n( (float) $a['amount'] ) ) . '</button>'; // phpcs:ignore
			}
			echo '</div>';
			if ( 'yes' === $s['custom'] ) {
				echo '<label class="prx-dform__custom"><span>' . esc_html( $cur ) . '</span><input type="number" min="1" step="1" inputmode="numeric" placeholder="' . esc_attr__( 'Other amount', 'panrelief-widgets' ) . '"></label>';
			}
			echo '<p class="prx-dform__impact" aria-live="polite"></p>';
			echo '<a class="prx-btn prx-btn--rose prx-dform__go" href="#">' . prx_svg( 'hand' ) . '<span>' . esc_html( $s['btn'] ) . '</span></a>'; // phpcs:ignore
			if ( '' === $once && current_user_can( 'edit_posts' ) ) {
				echo '<p class="prx-dform__warn">' . esc_html__( 'Admin note: add your payment link in this widget (Content → Payment) to make the button work.', 'panrelief-widgets' ) . '</p>';
			}
			if ( '' !== $s['note'] ) {
				echo '<p class="prx-dform__note">' . esc_html( $s['note'] ) . '</p>';
			}
			echo '</form>';
		}
		echo '</div>';
		if ( ! empty( $s['side_list'] ) ) {
			echo '<aside class="prx-dform__side" data-rv style="--d:.12s">' . prx_svg( 'cl_card' ); // phpcs:ignore
			echo '<h3>' . esc_html( $s['side_title'] ) . '</h3><ul class="prx-ticks">';
			foreach ( $s['side_list'] as $li ) {
				echo '<li>' . prx_svg( 'check' ) . '<span>' . prx_inline( $li['text'] ) . '</span></li>'; // phpcs:ignore
			}
			echo '</ul></aside>';
		}
		echo '</div>';
		$this->sec_close();
	}
}


/* =====================================================================
 * Photo gallery with filters + lightbox
 * ===================================================================== */
class PRX_Gallery_Widget extends PRX_Base_Widget {
	public function get_name() { return 'prx-gallery'; }
	public function get_title() { return 'PanRelief Photo Gallery'; }
	public function get_icon() { return 'eicon-gallery-masonry'; }

	protected function register_controls() {
		$this->start_controls_section( 's_c', array( 'label' => 'Heading' ) );
		$this->head_controls( 'Moments from', 'our work', '' );
		$this->add_control( 'filters', array( 'label' => 'Show category filters', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->text( 'all_label', '“All” filter text', 'All photos' );
		$this->end_controls_section();

		$this->start_controls_section( 's_i', array( 'label' => 'Photos' ) );
		$r = new Repeater();
		$r->add_control( 'image', array( 'label' => 'Image', 'type' => Controls_Manager::MEDIA, 'default' => array( 'url' => '' ) ) );
		$r->add_control( 'caption', array( 'label' => 'Caption', 'type' => Controls_Manager::TEXT, 'default' => '', 'label_block' => true ) );
		$r->add_control( 'cat', array( 'label' => 'Category', 'type' => Controls_Manager::TEXT, 'default' => '', 'description' => 'Photos with the same category are grouped in the filter.' ) );
		$this->add_control( 'items', array(
			'label'       => 'Photos',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ cat }}} – {{{ caption }}}',
			'default'     => array(),
		) );
		$this->add_control( 'add_note', array(
			'type'            => Controls_Manager::RAW_HTML,
			'raw'             => 'Tip: “Add Item” → choose an image from the Media Library, add a caption and a category.',
			'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
		) );
		$opts = array( '2' => '2', '3' => '3', '4' => '4', '5' => '5' );
		$this->add_control( 'cols', array( 'label' => 'Columns (desktop)', 'type' => Controls_Manager::SELECT, 'default' => '4', 'options' => $opts, 'separator' => 'before' ) );
		$this->add_control( 'cols_tablet', array( 'label' => 'Columns (tablet)', 'type' => Controls_Manager::SELECT, 'default' => '3', 'options' => $opts ) );
		$this->add_control( 'cols_mobile', array( 'label' => 'Columns (mobile)', 'type' => Controls_Manager::SELECT, 'default' => '2', 'options' => array( '1' => '1', '2' => '2' ) ) );
		$this->end_controls_section();
		$this->section_style( 'white' );
	}

	private static function thumb( $img ) {
		$url = $img['url'] ?? '';
		if ( ! empty( $img['id'] ) && function_exists( 'wp_get_attachment_image_url' ) ) {
			$t = wp_get_attachment_image_url( (int) $img['id'], 'medium_large' );
			if ( $t ) {
				return $t;
			}
		}
		if ( false !== strpos( $url, '/assets/photos/full/' ) ) {
			return str_replace( '/assets/photos/full/', '/assets/photos/thumb/', $url );
		}
		return $url;
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$items = array_values( array_filter( (array) $s['items'], function ( $it ) { return ! empty( $it['image']['url'] ); } ) );
		$cats  = array();
		foreach ( $items as $it ) {
			$c = trim( (string) $it['cat'] );
			if ( '' !== $c && ! in_array( $c, $cats, true ) ) {
				$cats[] = $c;
			}
		}
		$this->sec_open( $s, 'gallery' );
		$this->render_head( $s );
		if ( 'yes' === $s['filters'] && count( $cats ) > 1 ) {
			echo '<div class="prx-gal__filters" role="tablist"><button type="button" class="is-on" data-cat="">' . esc_html( $s['all_label'] ) . ' <small>' . count( $items ) . '</small></button>';
			foreach ( $cats as $c ) {
				$n = 0;
				foreach ( $items as $it ) {
					$n += ( trim( $it['cat'] ) === $c ) ? 1 : 0;
				}
				echo '<button type="button" data-cat="' . esc_attr( sanitize_title( $c ) ) . '">' . esc_html( $c ) . ' <small>' . (int) $n . '</small></button>';
			}
			echo '</div>';
		}
		echo '<div class="prx-gal__grid" style="--c:' . (int) $s['cols'] . ';--ct:' . (int) $s['cols_tablet'] . ';--cm:' . (int) $s['cols_mobile'] . '">';
		foreach ( $items as $i => $it ) {
			$full = $it['image']['url'];
			$cap  = (string) $it['caption'];
			echo '<figure class="prx-gal__item" data-cat="' . esc_attr( sanitize_title( trim( (string) $it['cat'] ) ) ) . '">';
			echo '<a href="' . esc_url( $full ) . '" class="prx-gal__link" data-full="' . esc_url( $full ) . '" data-caption="' . esc_attr( $cap ) . '" aria-label="' . esc_attr( $cap ? $cap : __( 'Open photo', 'panrelief-widgets' ) ) . '">';
			echo '<img src="' . esc_url( self::thumb( $it['image'] ) ) . '" alt="' . esc_attr( $cap ) . '" loading="lazy" decoding="async">';
			echo '<span class="prx-gal__zoom" aria-hidden="true">' . prx_svg( 'plus' ) . '</span>'; // phpcs:ignore
			if ( $cap ) {
				echo '<figcaption>' . esc_html( $cap ) . '</figcaption>';
			}
			echo '</a></figure>';
		}
		echo '</div>';
		if ( ! $items ) {
			echo '<p class="prx-intro">' . esc_html__( 'Add photos to this gallery in Elementor (Content → Photos).', 'panrelief-widgets' ) . '</p>';
		}
		$this->sec_close();
	}
}
