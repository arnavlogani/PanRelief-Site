<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

class PRX_Gap_Widget extends PRX_Base_Widget {

	public function get_name() {
		return 'prx-gap';
	}

	public function get_title() {
		return 'PanRelief Gap Map & Stats';
	}

	public function get_icon() {
		return 'eicon-google-maps';
	}

	protected function register_controls() {
		$W = '{{WRAPPER}} .prx';

		$this->start_controls_section( 's_head', array( 'label' => 'Heading & text' ) );
		$this->text( 'h_1', 'Heading line 1', 'We believe' );
		$this->text( 'h_2', 'Heading line 2 (highlighted)', 'a gap map' );
		$this->text( 'h_3', 'Heading line 3', 'is the answer' );
		$this->text( 'lead', 'Paragraph', 'We don’t guess where hunger is. <strong>We map it, ZIP code by ZIP code.</strong> Seven need indicators, weighted with what residents tell us, point us to the Long Island communities with the most need and the least supply. That’s where the food goes first.', 'wysiwyg' );
		$this->end_controls_section();

		$this->start_controls_section( 's_stats', array( 'label' => 'Stats' ) );
		$r = new Repeater();
		$r->add_control( 'number', array( 'label' => 'Number', 'type' => Controls_Manager::NUMBER, 'default' => 100 ) );
		$r->add_control( 'prefix', array( 'label' => 'Prefix (e.g. $)', 'type' => Controls_Manager::TEXT, 'default' => '' ) );
		$r->add_control( 'suffix', array( 'label' => 'Suffix (e.g. +)', 'type' => Controls_Manager::TEXT, 'default' => '+' ) );
		$r->add_control( 'label', array( 'label' => 'Label', 'type' => Controls_Manager::TEXTAREA, 'default' => 'Label', 'description' => 'Use <br> for a line break.' ) );
		$r->add_control( 'big', array( 'label' => 'Featured (big & coloured)', 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes' ) );
		$this->add_control( 'stats', array(
			'label'       => 'Stats',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ prefix }}}{{{ number }}}{{{ suffix }}}',
			'default'     => array(
				array( 'number' => 175, 'suffix' => '', 'label' => 'Long Island ZIP code<br>areas ranked by need' ),
				array( 'number' => 290212, 'suffix' => '', 'label' => '<strong>adults facing food insecurity</strong>', 'big' => 'yes' ),
				array( 'number' => 412, 'suffix' => '', 'label' => 'food pantries<br>mapped' ),
			),
		) );
		$this->end_controls_section();

		$this->start_controls_section( 's_btn', array( 'label' => 'Button under the stats' ) );
		$this->text( 'btn_text', 'Button text (empty = no button)', 'Explore the gap map' );
		$this->add_control( 'btn_link', array( 'label' => 'Button link', 'type' => Controls_Manager::URL, 'default' => array( 'url' => '/gap-map/' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 's_bg', array( 'label' => 'Background map' ) );
		$this->add_control( 'bg_style', array(
			'label'   => 'Background style',
			'type'    => Controls_Manager::SELECT,
			'default' => 'illus',
			'options' => array(
				'illus' => 'Illustrated Long Island map',
				'image' => 'Blurred map image (old look)',
			),
		) );
		$this->add_control( 'ill_map', array(
			'label'       => 'Illustrated map image',
			'type'        => Controls_Manager::MEDIA,
			'default'     => array( 'url' => PRX_URL . 'assets/img/li-need-map.svg' ),
			'description' => 'The coloured Long Island need map. Swap it for your own image if needed.',
			'condition'   => array( 'bg_style' => 'illus' ),
		) );
		$this->text( 'ill_less', 'Legend: low end', 'Less need', 'text', array( 'condition' => array( 'bg_style' => 'illus' ) ) );
		$this->text( 'ill_more', 'Legend: high end', 'More need', 'text', array( 'condition' => array( 'bg_style' => 'illus' ) ) );
		$this->text( 'ill_sound', 'Water label (top)', 'Long Island Sound', 'text', array( 'condition' => array( 'bg_style' => 'illus' ) ) );
		$this->text( 'ill_ocean', 'Water label (bottom)', 'Atlantic Ocean', 'text', array( 'condition' => array( 'bg_style' => 'illus' ) ) );
		$this->add_control( 'ill_deco', array( 'label' => 'Show compass, sparkles & flowers', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes', 'condition' => array( 'bg_style' => 'illus' ) ) );
		$this->add_control( 'map', array(
			'label'     => 'Map image',
			'type'      => Controls_Manager::MEDIA,
			'default'   => array( 'url' => PRX_URL . 'assets/img/gap-map.svg' ),
			'condition' => array( 'bg_style' => 'image' ),
		) );
		$this->add_control( 'blur', array(
			'label'     => 'Blur',
			'type'      => Controls_Manager::SLIDER,
			'range'     => array( 'px' => array( 'min' => 0, 'max' => 20 ) ),
			'default'   => array( 'size' => 7, 'unit' => 'px' ),
			'selectors' => array( "$W .prx-gap__map" => 'filter: blur({{SIZE}}px) saturate(1.05);' ),
			'condition' => array( 'bg_style' => 'image' ),
		) );
		$this->add_control( 'overlap', array(
			'label'        => 'Slide over the hero video',
			'type'         => Controls_Manager::SWITCHER,
			'default'      => 'yes',
			'return_value' => 'yes',
			'description'  => 'Turn OFF if this widget is not placed right after the PanRelief Hero.',
			'separator'    => 'before',
		) );
		$this->add_control( 'animate', array(
			'label'        => 'Swap paragraph for stats on scroll',
			'type'         => Controls_Manager::SWITCHER,
			'default'      => 'yes',
			'return_value' => 'yes',
			'description'  => 'OFF = paragraph and stats are shown one under the other.',
		) );
		$this->add_control( 'show_down', array( 'label' => 'Show scroll-down button', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->end_controls_section();

		/* style */
		$this->start_controls_section( 'st_c', array( 'label' => 'Colours & typography', 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->color( 'c_bg', 'Background colour', '#DCE8F2', array( '{{WRAPPER}} .prx-gap' => 'background-color: {{VALUE}};' ) );
		$this->color( 'c_bg_ill', 'Background colour', '#FFF5D3', array( '{{WRAPPER}} .prx-gap.is-illus' => 'background-color: {{VALUE}};' ) );
		$this->color( 'c_wash', 'Map overlay colour', 'rgba(236,243,250,0.45)', array( "$W .prx-gap__wash" => 'background: {{VALUE}};' ) );
		$this->color( 'c_h', 'Heading colour', '#141414', array( "$W .prx-gap__title" => 'color: {{VALUE}};' ) );
		$this->color( 'c_h2', 'Highlighted line colour', '#F6CF4E', array( "$W .prx-gap__hl" => 'background: none; -webkit-text-fill-color: {{VALUE}}; color: {{VALUE}};' ) );
		$this->color( 'c_h2_ill', 'Highlighted line colour', '#D14D7E', array( "$W.is-illus .prx-gap__hl" => 'background: none; -webkit-text-fill-color: {{VALUE}}; color: {{VALUE}};' ) );
		foreach ( array( 'c_bg', 'c_wash', 'c_h2' ) as $c ) {
			$this->update_control( $c, array( 'condition' => array( 'bg_style' => 'image' ) ) );
		}
		foreach ( array( 'c_bg_ill', 'c_h2_ill' ) as $c ) {
			$this->update_control( $c, array( 'condition' => array( 'bg_style' => 'illus' ) ) );
		}
		$this->typo( 't_h', 'Heading typography', "$W .prx-gap__title" );
		$this->color( 'c_p', 'Paragraph colour', '#3A2B1F', array( "$W .prx-gap__lead" => 'color: {{VALUE}};' ) );
		$this->color( 'c_strong', 'Paragraph bold text colour', '#D14D7E', array( "$W .prx-gap__lead strong, $W .prx-gap__lead b" => 'color: {{VALUE}};' ) );
		$this->typo( 't_p', 'Paragraph typography', "$W .prx-gap__lead, $W .prx-gap__lead p" );
		$this->color( 'c_num', 'Number colour', '#3A2B1F', array( "$W .prx-num" => 'color: {{VALUE}};' ) );
		$this->color( 'c_num_big', 'Featured number colour', '#D14D7E', array( "$W .prx-gap__stats li.is-big .prx-num" => 'color: {{VALUE}};' ) );
		$this->typo( 't_num', 'Number typography', "$W .prx-num" );
		$this->color( 'c_lbl', 'Label colour', '#3A2B1F', array( "$W .prx-lbl" => 'color: {{VALUE}};' ) );
		$this->typo( 't_lbl', 'Label typography', "$W .prx-lbl" );
		$this->end_controls_section();
	}

	protected function render() {
		$s       = $this->get_settings_for_display();
		$editing = class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->editor && \Elementor\Plugin::$instance->editor->is_edit_mode();
		$static  = $editing || 'yes' !== $s['animate'];
		$cls     = 'prx prx-gap' . ( $static ? ' is-static' : '' ) . ( ( 'yes' === $s['overlap'] && ! $editing ) ? ' is-overlap' : '' );
		$illus   = 'image' !== ( $s['bg_style'] ?? 'illus' );
		$cls    .= $illus ? ' is-illus' : '';
		$map     = prx_media_url( $s['map'], PRX_URL . 'assets/img/gap-map.svg' );
		$layer   = $illus ? $this->illus_layer( $s ) : '';
		?>
		<section class="<?php echo esc_attr( $cls ); ?>" data-prx="gap">
			<div class="prx-gap__stage">
				<?php echo $layer; // phpcs:ignore -- plugin markup, labels escaped in illus_layer() ?>
				<?php if ( ! $illus ) : ?>
				<div class="prx-gap__map" aria-hidden="true" style="background-image:url('<?php echo esc_url( $map ); ?>')"></div>
				<div class="prx-gap__wash" aria-hidden="true"></div>
				<?php endif; ?>
				<div class="prx-gap__content prx-wrap">
					<h2 class="prx-gap__title"><span><?php echo esc_html( $s['h_1'] ); ?></span><span class="prx-gap__hl"><?php echo esc_html( $s['h_2'] ); ?></span><span><?php echo esc_html( $s['h_3'] ); ?></span></h2>
					<div class="prx-gap__swap">
						<div class="prx-gap__lead"><?php echo wp_kses_post( $s['lead'] ); ?></div>
						<?php if ( ! empty( $s['stats'] ) ) : ?>
							<ul class="prx-gap__stats" style="--prx-cols:<?php echo (int) count( $s['stats'] ); ?>">
								<?php foreach ( $s['stats'] as $st ) : ?>
									<li class="<?php echo 'yes' === ( $st['big'] ?? '' ) ? 'is-big' : ''; ?>">
										<span class="prx-num"><?php echo esc_html( $st['prefix'] ); ?><b data-count="<?php echo esc_attr( (float) $st['number'] ); ?>"><?php echo esc_html( number_format_i18n( (float) $st['number'] ) ); ?></b><?php if ( '' !== $st['suffix'] ) : ?><sup><?php echo esc_html( $st['suffix'] ); ?></sup><?php endif; ?></span>
										<span class="prx-lbl"><?php echo prx_inline( $st['label'] ); // phpcs:ignore ?></span>
									</li>
								<?php endforeach; ?>
								<?php if ( '' !== trim( (string) ( $s['btn_text'] ?? '' ) ) ) : ?>
									<li class="prx-gap__cta"><a class="prx-btn prx-btn--dark"<?php echo prx_link_attrs( $s['btn_link'] ?? array(), home_url( '/gap-map/' ) ); // phpcs:ignore ?>><?php echo prx_svg( 'map' ); // phpcs:ignore ?><span><?php echo esc_html( $s['btn_text'] ); ?></span></a></li>
								<?php endif; ?>
							</ul>
						<?php endif; ?>
					</div>
				</div>
				<?php if ( 'yes' === $s['show_down'] && ! $static ) : ?>
					<button class="prx-gap__down" type="button" aria-label="<?php esc_attr_e( 'Scroll down', 'panrelief-widgets' ); ?>"><?php echo prx_svg( 'down' ); // phpcs:ignore ?></button>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}

	/** Illustrated Long Island need map layer (Iteration 5). */
	private function illus_layer( $s ) {
		$html = (string) @file_get_contents( PRX_DIR . 'includes/gap-illus.html' ); // phpcs:ignore
		if ( '' === $html ) {
			return '';
		}
		$t = function ( $k, $def ) use ( $s ) {
			$v = isset( $s[ $k ] ) ? trim( (string) $s[ $k ] ) : '';
			return esc_html( '' !== $v ? $v : $def );
		};
		$html = strtr( $html, array(
			'{MAP}'   => esc_url( prx_media_url( $s['ill_map'] ?? array(), PRX_URL . 'assets/img/li-need-map.svg' ) ),
			'{LESS}'  => $t( 'ill_less', 'Less need' ),
			'{MORE}'  => $t( 'ill_more', 'More need' ),
			'{SOUND}' => $t( 'ill_sound', 'Long Island Sound' ),
			'{OCEAN}' => $t( 'ill_ocean', 'Atlantic Ocean' ),
		) );
		if ( 'yes' !== ( $s['ill_deco'] ?? 'yes' ) ) {
			$html = str_replace( 'class="prx-gill"', 'class="prx-gill is-plain"', $html );
		}
		return $html;
	}
}
