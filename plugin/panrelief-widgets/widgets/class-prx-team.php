<?php
/**
 * Team section and stand-alone newsletter box.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

class PRX_Team_Widget extends PRX_Base_Widget {
	public function get_name() { return 'prx-team'; }
	public function get_title() { return 'PanRelief Team'; }
	public function get_icon() { return 'eicon-person'; }

	protected function register_controls() {
		$this->start_controls_section( 's_c', array( 'label' => 'Text' ) );
		$this->text( 'pill', 'Label', 'Our people' );
		$this->text( 'title', 'Heading', 'Meet our' );
		$this->text( 'title_hl', 'Highlighted heading word', 'team' );
		$this->text( 'hint', 'Scroll hint', 'Scroll to meet everyone' );
		$this->text( 'text', 'Paragraph', 'PanRelief is run by a small team of friends and neighbors from Hicksville, now spread between Long Island and college campuses, who handle everything from food drives and drop-site pickups to building the gap map, with 20+ volunteers behind them.', 'textarea' );
		$this->end_controls_section();

		$this->start_controls_section( 's_p', array( 'label' => 'People' ) );
		$r = new Repeater();
		$r->add_control( 'photo', array( 'label' => 'Headshot', 'type' => Controls_Manager::MEDIA, 'default' => array( 'url' => '' ) ) );
		$r->add_control( 'name', array( 'label' => 'Name', 'type' => Controls_Manager::TEXT, 'default' => 'Team member', 'label_block' => true ) );
		$r->add_control( 'role', array( 'label' => 'Role', 'type' => Controls_Manager::TEXT, 'default' => 'Role', 'label_block' => true ) );
		$this->add_control( 'people', array(
			'label'       => 'People',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ name }}}',
			'default'     => array(
				array( 'name' => 'Arnav Logani', 'role' => 'Founder' ),
				array( 'name' => 'Derek Lock', 'role' => 'Marketing Head' ),
				array( 'name' => 'Timothy Woong', 'role' => 'Treasurer' ),
				array( 'name' => 'Marco (“Sas”) Sison', 'role' => 'Data Scientist' ),
				array( 'name' => 'Sarah Borman', 'role' => 'Health Coordinator' ),
				array( 'name' => 'Luka Mani', 'role' => 'Nutrition Coordinator', 'photo' => array( 'url' => PRX_URL . 'assets/team/luka-mani.jpg' ) ),
			),
		) );
		$this->add_control( 'p_note', array( 'type' => Controls_Manager::RAW_HTML, 'raw' => 'Without a headshot, the circle shows the person’s initials.', 'content_classes' => 'elementor-panel-alert elementor-panel-alert-info' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'st', array( 'label' => 'Colours & text', 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->color( 'c_bg', 'Background', '#FFFBEC', array( '{{WRAPPER}} .prx.prx-team' => 'background-color: {{VALUE}};' ) );
		$this->color( 'c_h', 'Heading colour', '#3A2B1F', array( '{{WRAPPER}} .prx .prx-team__h' => 'color: {{VALUE}};' ) );
		$this->color( 'c_hl', 'Highlighted word colour', '#D14D7E', array( '{{WRAPPER}} .prx .prx-team__h em' => 'color: {{VALUE}};' ) );
		$this->color( 'c_role', 'Role colour', '#D14D7E', array( '{{WRAPPER}} .prx .prx-team__p p' => 'color: {{VALUE}};' ) );
		$this->typo( 't_h', 'Heading typography', '{{WRAPPER}} .prx .prx-team__h' );
		$this->typo( 't_tx', 'Paragraph typography', '{{WRAPPER}} .prx .prx-team__txt' );
		$this->end_controls_section();
	}

	private static function initials( $name ) {
		$parts = preg_split( '/\s+/', trim( preg_replace( '/\([^)]*\)|[^\p{L}\s]/u', '', (string) $name ) ) );
		$out   = '';
		foreach ( array_slice( $parts, 0, 2 ) as $p ) {
			$out .= function_exists( 'mb_substr' ) ? mb_substr( $p, 0, 1 ) : substr( $p, 0, 1 );
		}
		return strtoupper( $out );
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
		<section class="prx prx-team" data-prx="team">
			<div class="prx-team__pat" aria-hidden="true"></div>
			<div class="prx-team__stage">
				<div class="prx-team__track">
					<div class="prx-team__copy" data-rv>
						<?php if ( '' !== $s['pill'] ) : ?><p class="prx-team__pill"><?php echo esc_html( $s['pill'] ); ?></p><?php endif; ?>
						<h2 class="prx-team__h"><?php echo esc_html( $s['title'] ); ?> <em><?php echo esc_html( $s['title_hl'] ); ?></em></h2>
						<?php if ( '' !== $s['text'] ) : ?><p class="prx-team__txt"><?php echo esc_html( $s['text'] ); ?></p><?php endif; ?>
						<?php if ( '' !== ( $s['hint'] ?? '' ) ) : ?><p class="prx-team__hint"><span><?php echo esc_html( $s['hint'] ); ?></span><?php echo prx_svg( 'arrow' ); // phpcs:ignore ?></p><?php endif; ?>
					</div>
					<div class="prx-team__people">
						<?php foreach ( (array) $s['people'] as $i => $p ) : $ph = prx_media_url( $p['photo'] ?? '' ); ?>
							<div class="prx-team__p">
								<div class="prx-team__ph"><?php if ( $ph ) : ?><img src="<?php echo esc_url( $ph ); ?>" alt="<?php echo esc_attr( $p['name'] ); ?>" loading="lazy"><?php else : ?><span aria-hidden="true"><?php echo esc_html( self::initials( $p['name'] ) ); ?></span><?php endif; ?></div>
								<h3><?php echo esc_html( $p['name'] ); ?></h3>
								<?php if ( '' !== $p['role'] ) : ?><p><?php echo esc_html( $p['role'] ); ?></p><?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="prx-team__bar" aria-hidden="true"><i></i></div>
			</div>
		</section>
		<?php
	}
}

class PRX_Newsletter_Widget extends PRX_Base_Widget {
	public function get_name() { return 'prx-newsletter'; }
	public function get_title() { return 'PanRelief Newsletter Box'; }
	public function get_icon() { return 'eicon-mail'; }

	protected function register_controls() {
		$this->start_controls_section( 's_news', array( 'label' => 'Newsletter box' ) );
		$this->text( 'news_title', 'Title', 'Sign up for updates' );
		$this->text( 'news_text', 'Text', 'Subscribe to our newsletter to stay up to date with our latest news and food drives.', 'textarea' );
		$this->text( 'news_btn', 'Button text', 'Subscribe' );
		$this->text( 'news_consent', 'Consent text', 'I agree to receive emails from PanRelief' );
		$this->text( 'news_ok', 'Thank-you message', 'Thank you for subscribing!' );
		$this->add_control( 'news_shortcode', array( 'label' => 'Or use a newsletter shortcode (Mailchimp, etc.)', 'type' => Controls_Manager::TEXT, 'default' => '', 'label_block' => true ) );
		$this->add_control( 'news_note', array( 'type' => Controls_Manager::RAW_HTML, 'raw' => 'Sign-ups are emailed to the address in <b>Settings &gt; PanRelief</b> and listed there too.', 'content_classes' => 'elementor-panel-alert elementor-panel-alert-info' ) );
		$this->end_controls_section();
		$this->start_controls_section( 'st', array( 'label' => 'Colours', 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->color( 'c_bg', 'Section background', '#FFFBEC', array( '{{WRAPPER}} .prx.prx-newsletter' => 'background-color: {{VALUE}};' ) );
		$this->color( 'c_box', 'Box background', '#F6ECCD', array( '{{WRAPPER}} .prx .prx-news' => 'background-color: {{VALUE}};' ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
		<section class="prx prx-newsletter" data-prx="newsletter">
			<div class="prx-wrap">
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
		</section>
		<?php
	}
}
