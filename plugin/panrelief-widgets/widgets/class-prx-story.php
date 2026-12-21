<?php
/**
 * "Why PanRelief?" story page (About us) – layout modelled on a long-form
 * story page: dark intro with big text, image + text, video card, then the
 * page turns light for the closing text and a newsletter box.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

class PRX_Story_Widget extends PRX_Base_Widget {
	public function get_name() { return 'prx-story'; }
	public function get_title() { return 'PanRelief Story Page (About)'; }
	public function get_icon() { return 'eicon-post-content'; }

	protected function register_controls() {
		$tip = 'Text in <b>bold</b> is shown in colour (pink, yellow, blue in turn).';

		$this->start_controls_section( 's_hero', array( 'label' => 'Top (title)' ) );
		$this->text( 'eyebrow', 'Label', 'About us' );
		$this->text( 'title', 'Title', 'Why' );
		$this->text( 'title_hl', 'Highlighted title', 'PanRelief?' );
		$this->add_control( 'bg_video', array( 'label' => 'Background video URL (.mp4, optional)', 'type' => Controls_Manager::TEXT, 'default' => 'https://demo-ontech.cc/panrelief/wp-content/uploads/2026/11/panrelief_best_of_1080p.mp4', 'label_block' => true ) );
		$this->add_control( 'bg_video_op', array( 'label' => 'Background video visibility', 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 0, 'max' => 1, 'step' => 0.05 ) ), 'default' => array( 'size' => 0.22 ), 'selectors' => array( '{{WRAPPER}} .prx .prx-story__bgv' => 'opacity: {{SIZE}};' ) ) );
		$this->add_control( 'show_scroll', array( 'label' => 'Show “Scroll” label', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'flowers', array( 'label' => 'Flowers fixed in the bottom-left corner', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->end_controls_section();

		$this->start_controls_section( 's_intro', array( 'label' => 'Big intro text' ) );
		$this->text( 'intro', 'Text', '<p>On Long Island, hunger is hidden in plain sight. Some neighborhoods have plenty of food support while others, often just a few miles away, have almost none.</p><p>The key to closing that gap is knowing exactly where it is.</p>', 'wysiwyg', array( 'description' => $tip ) );
		$this->end_controls_section();

		$this->start_controls_section( 's_split', array( 'label' => 'Image + text' ) );
		$this->add_control( 'image', array( 'label' => 'Image', 'type' => Controls_Manager::MEDIA, 'default' => array( 'url' => PRX_URL . 'assets/photos/full/p10.jpg' ) ) );
		$this->text( 'split', 'Text', '<p>PanRelief is a community food pantry that uses data to find the neighborhoods with the <strong>most need</strong> and the <strong>least supply</strong>, and gets <strong>food there first</strong>.</p>', 'wysiwyg', array( 'description' => $tip ) );
		$this->end_controls_section();

		$this->start_controls_section( 's_video', array( 'label' => 'Video card' ) );
		$this->add_control( 'show_video', array( 'label' => 'Show video card', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'poster', array( 'label' => 'Cover image', 'type' => Controls_Manager::MEDIA, 'default' => array( 'url' => PRX_URL . 'assets/photos/full/p05.jpg' ) ) );
		$this->add_control( 'video', array( 'label' => 'Video (YouTube / Vimeo link or .mp4 URL)', 'type' => Controls_Manager::TEXT, 'default' => '', 'label_block' => true, 'description' => 'Leave empty until the video is ready – the card shows without a play button.' ) );
		$this->text( 'video_title', 'Title on the card', 'Why PanRelief?' );
		$this->text( 'video_btn', 'Play button text', 'Play full video' );
		$this->end_controls_section();

		$this->start_controls_section( 's_close', array( 'label' => 'Closing text (light part)' ) );
		$this->text( 'close_title', 'Heading', 'Why' );
		$this->text( 'close_title_hl', 'Highlighted heading words', 'PanRelief?' );
		$this->text( 'closing', 'Text', '<p>Our drives began at the doors of <strong>Asa’Mai Hindu Temple</strong> in Hicksville.</p>', 'wysiwyg', array( 'description' => $tip ) );
		$this->end_controls_section();

		$this->start_controls_section( 's_news', array( 'label' => 'Newsletter box' ) );
		$this->add_control( 'show_news', array( 'label' => 'Show newsletter box', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->text( 'news_title', 'Title', 'Sign up for updates' );
		$this->text( 'news_text', 'Text', 'Subscribe to our newsletter to stay up to date with our latest news and food drives.', 'textarea' );
		$this->text( 'news_btn', 'Button text', 'Subscribe' );
		$this->text( 'news_consent', 'Consent text', 'I agree to receive emails from PanRelief' );
		$this->text( 'news_ok', 'Thank-you message', 'Thank you for subscribing!' );
		$this->add_control( 'news_shortcode', array( 'label' => 'Or use a newsletter shortcode (Mailchimp, etc.)', 'type' => Controls_Manager::TEXT, 'default' => '', 'label_block' => true ) );
		$this->add_control( 'news_note', array( 'type' => Controls_Manager::RAW_HTML, 'raw' => 'Sign-ups are emailed to the address in <b>Settings &gt; PanRelief</b>.', 'content_classes' => 'elementor-panel-alert elementor-panel-alert-info' ) );
		$this->end_controls_section();

		/* style */
		$this->start_controls_section( 'st', array( 'label' => 'Colours & text', 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->color( 'c_dark', 'Dark background', '#2E2118', array( '{{WRAPPER}} .prx-story' => '--st-dark: {{VALUE}};' ) );
		$this->color( 'c_light', 'Light background (closing part)', '#FFFBEC', array( '{{WRAPPER}} .prx-story' => '--st-light: {{VALUE}};' ) );
		$this->color( 'c_tx', 'Text on dark', '#FFF7DA', array( '{{WRAPPER}} .prx-story' => '--st-tx: {{VALUE}};' ) );
		$this->color( 'c_tx2', 'Text on light', '#3A2B1F', array( '{{WRAPPER}} .prx-story' => '--st-tx2: {{VALUE}};' ) );
		$this->color( 'c_h1', 'Highlight 1', '#F48BA6', array( '{{WRAPPER}} .prx-story' => '--st-h1: {{VALUE}};' ) );
		$this->color( 'c_h2', 'Highlight 2', '#F6CF4E', array( '{{WRAPPER}} .prx-story' => '--st-h2: {{VALUE}};' ) );
		$this->color( 'c_h3', 'Highlight 3', '#A9CBEF', array( '{{WRAPPER}} .prx-story' => '--st-h3: {{VALUE}};' ) );
		$this->color( 'c_frame', 'Video frame colour', '#D14D7E', array( '{{WRAPPER}} .prx-story' => '--st-frame: {{VALUE}};' ) );
		$this->typo( 't_title', 'Title typography', '{{WRAPPER}} .prx .prx-story__title' );
		$this->typo( 't_big', 'Big text typography', '{{WRAPPER}} .prx .prx-story__big' );
		$this->end_controls_section();
	}

	private static function embed( $url ) {
		if ( preg_match( '~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([\w-]{6,})~', $url, $m ) ) {
			return 'https://www.youtube.com/embed/' . $m[1] . '?autoplay=1&rel=0';
		}
		if ( preg_match( '~vimeo\.com/(?:video/)?(\d+)~', $url, $m ) ) {
			return 'https://player.vimeo.com/video/' . $m[1] . '?autoplay=1';
		}
		return '';
	}

	protected function render() {
		$s      = $this->get_settings_for_display();
		$img    = prx_media_url( $s['image'] );
		$poster = prx_media_url( $s['poster'] );
		$video  = trim( (string) $s['video'] );
		$embed  = $video ? self::embed( $video ) : '';
		?>
		<section class="prx prx-story" data-prx="story">
			<?php if ( 'yes' === $s['flowers'] ) : ?>
				<div class="prx-story__flwrap" aria-hidden="true"><div class="prx-story__fl"><?php echo prx_svg( 'cl_left' ); // phpcs:ignore ?></div></div>
			<?php endif; ?>

			<div class="prx-story__hero">
				<?php
				$bgv_set = trim( (string) $s['bg_video'] );
				$bgv_web = '' !== $bgv_set ? prx_web_video( $bgv_set ) : null;
				$bgv     = $bgv_web ? $bgv_web['land'] : ( '' !== $bgv_set ? prx_local_video( $bgv_set ) : '' );
				if ( '' !== $bgv ) :
					/* loaded by panrelief.js only when the section is near the screen */
					?>
					<video class="prx-story__bgv" data-src="<?php echo esc_url( $bgv ); ?>"<?php echo $bgv_web ? ' data-src-portrait="' . esc_url( $bgv_web['port'] ) . '" poster="' . esc_url( $bgv_web['poster'] ) . '"' : ''; ?> muted loop playsinline preload="none" aria-hidden="true"></video>
				<?php else : /* no video on this site yet: slow moving photo background instead */ ?>
					<div class="prx-story__bgv prx-story__bgs" aria-hidden="true">
						<?php for ( $i = 1; $i <= 6; $i++ ) : ?>
							<span style="background-image:url('<?php echo esc_url( PRX_URL . sprintf( 'assets/impact/bg%02d.jpg', $i * 2 - 1 ) ); ?>');animation-delay:<?php echo (int) ( ( $i - 1 ) * 6 - 36 ); ?>s"></span>
						<?php endfor; ?>
					</div>
				<?php endif; ?>
				<div class="prx-wrap prx-story__heroin">
					<?php if ( '' !== $s['eyebrow'] ) : ?><p class="prx-story__pill"><?php echo esc_html( $s['eyebrow'] ); ?></p><?php endif; ?>
					<h1 class="prx-story__title"><?php echo esc_html( $s['title'] ); ?> <em><?php echo esc_html( $s['title_hl'] ); ?></em></h1>
				</div>
				<?php if ( 'yes' === $s['show_scroll'] ) : ?><span class="prx-story__scroll" aria-hidden="true">Scroll</span><?php endif; ?>
			</div>

			<?php if ( '' !== trim( wp_strip_all_tags( (string) $s['intro'] ) ) ) : ?>
				<div class="prx-wrap prx-story__block"><div class="prx-story__big is-narrow" data-rv><?php echo wp_kses_post( $s['intro'] ); ?></div></div>
			<?php endif; ?>

			<div class="prx-wrap prx-story__block">
				<div class="prx-story__split<?php echo $img ? '' : ' no-img'; ?>">
					<?php if ( $img ) : ?><figure class="prx-story__img" data-rv><img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( prx_alt( $s['image'] ?? array() ) ); ?>" loading="lazy"></figure><?php endif; ?>
					<div class="prx-story__big" data-rv style="--d:.1s"><?php echo wp_kses_post( $s['split'] ); ?></div>
				</div>
			</div>

			<?php if ( 'yes' === $s['show_video'] ) : ?>
				<div class="prx-wrap prx-story__block">
					<div class="prx-story__vcard" data-rv>
						<span class="prx-story__vframe" aria-hidden="true"></span>
						<div class="prx-story__vin"<?php echo $poster ? ' style="background-image:url(\'' . esc_url( $poster ) . '\')"' : ''; ?>>
							<?php if ( $video ) : ?>
								<button type="button" class="prx-story__play" data-embed="<?php echo esc_attr( $embed ); ?>" data-src="<?php echo esc_attr( $embed ? '' : $video ); ?>"><?php echo prx_svg( 'play' ); // phpcs:ignore ?><span><?php echo esc_html( $s['video_btn'] ); ?></span></button>
							<?php endif; ?>
							<h3><?php echo esc_html( $s['video_title'] ); ?></h3>
						</div>
					</div>
				</div>
			<?php endif; ?>

			<div class="prx-story__light" data-light>
				<?php if ( '' !== trim( wp_strip_all_tags( (string) $s['closing'] ) ) ) : ?>
					<div class="prx-wrap prx-story__block"><div class="prx-story__big is-narrow" data-rv>
						<?php if ( '' !== ( $s['close_title'] ?? '' ) || '' !== ( $s['close_title_hl'] ?? '' ) ) : ?>
							<h2 class="prx-story__h2"><?php echo esc_html( $s['close_title'] ); ?> <em><?php echo esc_html( $s['close_title_hl'] ); ?></em></h2>
						<?php endif; ?>
						<?php echo wp_kses_post( $s['closing'] ); ?>
					</div></div>
				<?php endif; ?>
				<?php if ( 'yes' === $s['show_news'] ) : ?>
					<div class="prx-wrap prx-story__block is-news">
						<div class="prx-news" data-rv id="prx-news-<?php echo esc_attr( $this->get_id() ); ?>">
							<div class="prx-news__copy"><h3><?php echo esc_html( $s['news_title'] ); ?></h3><p><?php echo esc_html( $s['news_text'] ); ?></p></div>
							<div class="prx-news__form">
								<?php
								if ( '' !== trim( $s['news_shortcode'] ) ) {
									echo do_shortcode( $s['news_shortcode'] ); // phpcs:ignore
								} else {
									prx_newsletter_form( $s, $this->get_id() );
								}
								?>
							</div>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
