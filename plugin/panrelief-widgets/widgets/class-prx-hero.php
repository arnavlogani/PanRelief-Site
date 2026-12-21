<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

class PRX_Hero_Widget extends PRX_Base_Widget {

	public function get_name() {
		return 'prx-hero';
	}

	public function get_title() {
		return 'PanRelief Hero (scroll zoom video)';
	}

	public function get_icon() {
		return 'eicon-video-camera';
	}

	protected function register_controls() {
		$W = '{{WRAPPER}} .prx';

		$this->start_controls_section( 's_q', array( 'label' => 'Question (first screen)' ) );
		$this->text( 'q_before', 'Text before highlighted word', 'What if there was a data driven' );
		$this->text( 'q_word', 'Highlighted word', 'solution' );
		$this->text( 'q_after', 'Text after highlighted word', 'to food insecurity?' );
		$this->add_control( 'q_letter', array(
			'label'       => 'Video letter (position in word)',
			'type'        => Controls_Manager::NUMBER,
			'default'     => 0,
			'min'         => 0,
			'max'         => 30,
			'description' => '0 = automatic (the last “o” of the word). Otherwise 1 = first letter, 2 = second letter…',
		) );
		$this->add_control( 'show_down', array( 'label' => 'Show scroll-down button', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->end_controls_section();

		$this->start_controls_section( 's_video', array( 'label' => 'Video' ) );
		$this->add_control( 'video_src', array(
			'label'   => 'Video source',
			'type'    => Controls_Manager::SELECT,
			'default' => 'url',
			'options' => array( 'url' => 'Video URL (.mp4)', 'media' => 'Media Library' ),
		) );
		$this->add_control( 'video_url', array(
			'label'       => 'Video URL',
			'type'        => Controls_Manager::TEXT,
			'default'     => '',
			'description' => 'Empty = the PanRelief video that ships with the plugin (720p, plus a lighter portrait cut for phones). To use another video, upload it to the Media Library (720p, under ~8 MB) and paste its URL here.',
			'label_block' => true,
			'dynamic'     => array( 'active' => true ),
			'condition'   => array( 'video_src' => 'url' ),
		) );
		$this->add_control( 'video_media', array(
			'label'       => 'Choose video',
			'type'        => Controls_Manager::MEDIA,
			'media_types' => array( 'video' ),
			'condition'   => array( 'video_src' => 'media' ),
		) );
		$this->add_control( 'video_mobile', array(
			'label'       => 'Phone video URL (portrait, optional)',
			'type'        => Controls_Manager::TEXT,
			'default'     => '',
			'description' => 'Only for a custom video above. A 9:16 cut, about 540×960, used on portrait screens.',
			'label_block' => true,
		) );
		$this->add_control( 'poster', array(
			'label'       => 'Poster image (shown while video loads)',
			'type'        => Controls_Manager::MEDIA,
			'description' => 'Optional. Best as the video’s first frame, so the switch to video is invisible.',
		) );
		$this->end_controls_section();

		$this->start_controls_section( 's_believe', array( 'label' => 'Text over the video' ) );
		$this->text( 'b_1', 'Line 1', 'We believe' );
		$this->text( 'b_2', 'Line 2 (highlighted)', 'a gap map' );
		$this->text( 'b_3', 'Line 3', 'is the answer' );
		$this->add_control( 'typewriter', array( 'label' => 'Typewriter effect', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'flowers', array( 'label' => 'Flowers in bottom corners', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->end_controls_section();

		$this->start_controls_section( 's_anim', array( 'label' => 'Animation' ) );
		$this->add_control( 'speed', array(
			'label'       => 'Scroll length',
			'type'        => Controls_Manager::SLIDER,
			'range'       => array( 'px' => array( 'min' => 0.8, 'max' => 3, 'step' => 0.1 ) ),
			'default'     => array( 'size' => 0.9 ),
			'description' => 'Higher = the zoom needs more scrolling (slower).',
		) );
		$this->add_control( 'overlap', array(
			'label'        => 'Next section slides over the video',
			'type'         => Controls_Manager::SWITCHER,
			'default'      => 'yes',
			'return_value' => 'yes',
			'description'  => 'Keep ON when the “PanRelief Gap Map” widget comes right after this one.',
		) );
		$this->add_control( 'editor_note', array(
			'type'            => Controls_Manager::RAW_HTML,
			'raw'             => 'Tip: inside the Elementor editor the hero is shown in its final state (video + text) so it is easy to edit. Preview the page to see the scroll animation.',
			'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
		) );
		$this->end_controls_section();

		/* ---------------- Style ---------------- */
		$this->start_controls_section( 'st_bg', array( 'label' => 'Background & pattern', 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'bg_type', array(
			'label'   => 'Background type',
			'type'    => Controls_Manager::SELECT,
			'default' => 'petals',
			'options' => array( 'petals' => 'Animated petals (sharp, colour editable)', 'image' => 'Image', 'pattern' => 'Flower pattern tile' ),
		) );
		$this->add_control( 'bg_image', array(
			'label'     => 'Background image',
			'type'      => Controls_Manager::MEDIA,
			'default'   => array( 'url' => PRX_URL . 'assets/img/hero-bg.jpg' ),
			'condition' => array( 'bg_type' => 'image' ),
		) );
		$this->add_responsive_control( 'bg_pos', array(
			'label'     => 'Image position',
			'type'      => Controls_Manager::SELECT,
			'default'   => 'center center',
			'options'   => array( 'center center' => 'Center', 'top center' => 'Top', 'bottom center' => 'Bottom' ),
			'selectors' => array( '{{WRAPPER}} .prx .prx-hero__pattern.is-image' => 'background-position: {{VALUE}};' ),
			'condition' => array( 'bg_type' => 'image' ),
		) );
		$this->color( 'c_bg', 'Background colour', '#FEF9DC', array( '{{WRAPPER}} .prx-hero' => '--prx-hero-bg: {{VALUE}};' ) );
		$this->add_control( 'c_petal', array( 'label' => 'Petal colour', 'type' => Controls_Manager::COLOR, 'default' => '#EFD77D', 'selectors' => array( '{{WRAPPER}} .prx-hero' => '--prx-petal: {{VALUE}};' ), 'condition' => array( 'bg_type' => 'petals' ) ) );
		$this->add_control( 'petal_anim', array( 'label' => 'Animate petals', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes', 'condition' => array( 'bg_type' => 'petals' ) ) );
		$this->add_control( 'c_pattern', array( 'label' => 'Pattern colour', 'type' => Controls_Manager::COLOR, 'default' => '#F3D36B', 'selectors' => array( '{{WRAPPER}} .prx-hero' => '--prx-pattern: {{VALUE}};' ), 'condition' => array( 'bg_type' => 'pattern' ) ) );
		$this->add_responsive_control( 'pattern_size', array(
			'label'      => 'Pattern size',
			'type'       => Controls_Manager::SLIDER,
			'size_units' => array( 'px' ),
			'range'      => array( 'px' => array( 'min' => 200, 'max' => 1200 ) ),
			'selectors'  => array( '{{WRAPPER}} .prx-hero' => '--prx-pattern-size: {{SIZE}}{{UNIT}};' ),
			'condition'  => array( 'bg_type' => 'pattern' ),
		) );
		$this->add_control( 'shade', array(
			'label'     => 'Video darkness',
			'type'      => Controls_Manager::SLIDER,
			'range'     => array( 'px' => array( 'min' => 0, 'max' => 1, 'step' => 0.05 ) ),
			'default'   => array( 'size' => 1 ),
			'selectors' => array( "$W .prx-hero__shade" => '--prx-shade: {{SIZE}};' ),
		) );
		$this->end_controls_section();

		$this->start_controls_section( 'st_q', array( 'label' => 'Question text', 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->color( 'c_q', 'Text colour', '#3A2B1F', array( '{{WRAPPER}} .prx-hero' => '--prx-q-color: {{VALUE}};' ) );
		$this->typo( 't_q', 'Typography', "$W .prx-hero__q h2" );
		$this->color( 'c_word', 'Highlighted word colour', '#D14D7E', array( "$W .prx-sol" => 'color: {{VALUE}};' ) );
		$this->typo( 't_word', 'Highlighted word typography', "$W .prx-sol" );
		$this->color( 'c_down_bg', 'Scroll button background', '#3A2B1F', array( "$W .prx-hero__down" => 'background: {{VALUE}};' ) );
		$this->color( 'c_down_tx', 'Scroll button arrow', '#FFF7DA', array( "$W .prx-hero__down" => 'color: {{VALUE}};' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'st_b', array( 'label' => 'Text over the video', 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->color( 'c_b', 'Text colour', '#FFFDF6', array( "$W .prx-hero__believe h1" => 'color: {{VALUE}};' ) );
		$this->color( 'c_b2', 'Highlighted line colour', '#F48BA6', array( "$W .prx-ln--hl" => 'color: {{VALUE}};' ) );
		$this->typo( 't_b', 'Typography', "$W .prx-hero__believe h1" );
		$this->end_controls_section();
	}

	/**
	 * Split the highlighted word and insert the video ring.
	 */
	private function word_html( $word, $pos ) {
		$chars = preg_split( '//u', $word, -1, PREG_SPLIT_NO_EMPTY );
		$n     = count( $chars );
		$idx   = -1;
		if ( $pos > 0 && $pos <= $n ) {
			$idx = $pos - 1;
		} else {
			for ( $i = $n - 1; $i >= 0; $i-- ) {
				if ( 'o' === strtolower( $chars[ $i ] ) ) {
					$idx = $i;
					break;
				}
			}
		}
		$ring = '<span class="prx-o" aria-hidden="true"></span>';
		if ( $idx < 0 ) {
			return esc_html( $word ) . $ring;
		}
		$before = esc_html( implode( '', array_slice( $chars, 0, $idx ) ) );
		$after  = esc_html( implode( '', array_slice( $chars, $idx + 1 ) ) );
		return $before . $ring . '<span class="screen-reader-text">' . esc_html( $chars[ $idx ] ) . '</span>' . $after;
	}

	protected function render() {
		$s       = $this->get_settings_for_display();
		$chosen  = 'media' === $s['video_src'] ? prx_media_url( $s['video_media'] ) : $s['video_url'];
		$web     = prx_web_video( $chosen );
		$video   = $web ? $web['land'] : prx_local_video( $chosen );
		$video_p = $web ? $web['port'] : trim( (string) ( $s['video_mobile'] ?? '' ) );
		$poster  = prx_media_url( $s['poster'], $web ? $web['poster'] : PRX_URL . 'assets/photos/full/p01.jpg' );
		$speed   = isset( $s['speed']['size'] ) ? (float) $s['speed']['size'] : 0.9;
		$overlap = 'yes' === $s['overlap'];
		$editing = class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->editor && \Elementor\Plugin::$instance->editor->is_edit_mode();
		$classes = 'prx prx-hero' . ( $editing ? ' is-static is-editor' : '' );
		// Scroll length in screens, reserved in CSS from first paint (must match CONTENT in panrelief.js).
		$len = round( 3.3 * $speed + ( $overlap ? 1 : 0 ), 3 );
		?>
		<section class="<?php echo esc_attr( $classes ); ?>" data-prx="hero" data-speed="<?php echo esc_attr( $speed ); ?>" data-overlap="<?php echo $overlap ? '1' : '0'; ?>" data-typewriter="<?php echo 'yes' === $s['typewriter'] ? '1' : '0'; ?>" style="--prx-scene-len:<?php echo esc_attr( $len ); ?>">
			<div class="prx-hero__stage">
				<?php
				$bg = 'image' === $s['bg_type'] ? prx_media_url( $s['bg_image'], PRX_URL . 'assets/img/hero-bg.jpg' ) : '';
				if ( 'petals' === $s['bg_type'] ) {
					echo '<div class="prx-hero__pattern is-petals' . ( 'yes' === $s['petal_anim'] ? ' is-anim' : '' ) . '" aria-hidden="true">' . prx_petals_svg() . '</div>'; // phpcs:ignore
				} elseif ( $bg ) {
					echo '<div class="prx-hero__pattern is-image" aria-hidden="true" style="background-image:url(\'' . esc_url( $bg ) . '\')"></div>';
				} else {
					echo '<div class="prx-hero__pattern" aria-hidden="true"></div>';
				}
				?>
				<div class="prx-hero__vid" aria-hidden="true">
					<?php if ( $video ) : ?>
						<video data-src="<?php echo esc_url( $video ); ?>"<?php echo $video_p ? ' data-src-portrait="' . esc_url( $video_p ) . '"' : ''; ?><?php echo $poster ? ' poster="' . esc_url( $poster ) . '"' : ''; ?> muted loop playsinline preload="none"></video>
					<?php elseif ( $poster ) : ?>
						<img src="<?php echo esc_url( $poster ); ?>" alt="<?php esc_attr_e( 'PanRelief volunteers packing food', 'panrelief-widgets' ); ?>">
					<?php endif; ?>
					<div class="prx-hero__shade"></div>
				</div>
				<div class="prx-hero__q">
					<h2><?php echo esc_html( $s['q_before'] ); ?> <span class="prx-sol"><?php echo $this->word_html( $s['q_word'], (int) $s['q_letter'] ); // phpcs:ignore ?></span> <?php echo esc_html( $s['q_after'] ); ?></h2>
				</div>
				<div class="prx-hero__believe">
					<h1><span class="prx-ln"><?php echo esc_html( $s['b_1'] ); ?></span><span class="prx-ln prx-ln--hl"><?php echo esc_html( $s['b_2'] ); ?></span><span class="prx-ln"><?php echo esc_html( $s['b_3'] ); ?></span></h1>
				</div>
				<?php if ( 'yes' === $s['flowers'] ) : ?>
					<div class="prx-hero__flowers" aria-hidden="true"><?php echo prx_svg( 'cl_left' ) . prx_svg( 'cl_right' ); // phpcs:ignore ?></div>
				<?php endif; ?>
				<?php if ( 'yes' === $s['show_down'] ) : ?>
					<button class="prx-hero__down" type="button" aria-label="<?php esc_attr_e( 'Scroll down', 'panrelief-widgets' ); ?>"><?php echo prx_svg( 'down' ); // phpcs:ignore ?></button>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
