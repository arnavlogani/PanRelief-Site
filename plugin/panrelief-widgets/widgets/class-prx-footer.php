<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

class PRX_Footer_Widget extends PRX_Base_Widget {

	public function get_name() {
		return 'prx-footer';
	}

	public function get_title() {
		return 'PanRelief Footer';
	}

	public function get_icon() {
		return 'eicon-footer';
	}

	protected function register_controls() {
		$W = '{{WRAPPER}} .prx';

		$this->start_controls_section( 's_brand', array( 'label' => 'Logo & description' ) );
		$this->add_control( 'logo', array(
			'label'   => 'Logo image',
			'type'    => Controls_Manager::MEDIA,
			'default' => array( 'url' => 'https://demo-ontech.cc/panrelief/wp-content/uploads/2026/11/logo.png' ),
		) );
		$this->text( 'logo_text', 'Site name (alt text / text logo)', 'PanRelief' );
		$this->link( 'logo_link', 'Logo link', self::u( '/' ) );
		$this->text( 'desc', 'Description', 'A community food pantry using data to find the Long Island neighborhoods with the most need, and getting food there first.', 'textarea' );
		$this->add_control( 'show_btn', array( 'label' => 'Show button', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->text( 'btn_text', 'Button text', 'Learn more', 'text', array( 'condition' => array( 'show_btn' => 'yes' ) ) );
		$this->add_control( 'btn_link', array( 'label' => 'Button link', 'type' => Controls_Manager::URL, 'default' => array( 'url' => self::u( '/about-us/' ) ), 'dynamic' => array( 'active' => true ), 'condition' => array( 'show_btn' => 'yes' ) ) );
		$this->add_control( 'btn_icon', array( 'label' => 'Button icon', 'type' => Controls_Manager::SELECT, 'default' => 'plus', 'options' => prx_icon_choices(), 'condition' => array( 'show_btn' => 'yes' ) ) );
		$this->add_control( 'show_search', array( 'label' => 'Show search', 'type' => Controls_Manager::SWITCHER, 'default' => '', 'return_value' => 'yes', 'separator' => 'before' ) );
		$this->text( 'search_ph', 'Search placeholder', 'Search...', 'text', array( 'condition' => array( 'show_search' => 'yes' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 's_links', array( 'label' => 'Useful links' ) );
		$this->text( 'links_title', 'Title', 'Useful links' );
		$this->link_repeater( 'links', 'Links', array(
			'Gap Map'      => self::u( '/gap-map/' ),
			'Donate'       => self::u( '/donate/' ),
			'Volunteer'    => self::u( '/volunteer/' ),
			'About & Team' => self::u( '/about-us/' ),
		) );
		$this->add_control( 'links_rows', array( 'label' => 'Links per column', 'type' => Controls_Manager::NUMBER, 'default' => 2, 'min' => 1, 'max' => 30 ) );
		$this->end_controls_section();

		$this->start_controls_section( 's_follow', array( 'label' => 'Contact box (right)' ) );
		$this->add_control( 'show_follow', array( 'label' => 'Show box', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->text( 'follow_title', 'Title', 'Contact us' );
		$this->text( 'follow_text', 'Text', 'Questions, drives, partnerships or press! Reach us in any of these ways.', 'textarea' );
		$this->text( 'follow_btn', 'Button text (empty = no button)', 'Contact us' );
		$this->add_control( 'follow_link', array( 'label' => 'Button link', 'type' => Controls_Manager::URL, 'default' => array( 'url' => '/contact-us/' ) ) );
		$this->social_repeater( 'socials', 'Icons (email, phone, social)', array(
			array( 'network' => 'email', 'label' => 'Email us', 'link' => array( 'url' => 'mailto:panreliefofficial@gmail.com' ) ),
			array( 'network' => 'phone', 'label' => 'Call us', 'link' => array( 'url' => 'tel:+10000000000' ) ),
			array( 'network' => 'linkedin', 'label' => 'LinkedIn', 'link' => array( 'url' => '#', 'is_external' => true ) ),
		) );
		$this->end_controls_section();

		$this->start_controls_section( 's_bottom', array( 'label' => 'Bottom bar' ) );
		$this->text( 'legal', 'Left text', 'PanRelief is a registered 501(c)(3) nonprofit organization. EIN: 93-4716020. © {year} All rights reserved.', 'textarea', array( 'description' => '{year} = current year.' ) );
		$this->text( 'contact', 'Right text', '<a href="mailto:panreliefofficial@gmail.com">panreliefofficial@gmail.com</a> · Long Island, NY', 'textarea', array( 'description' => 'Simple HTML allowed (links, bold).' ) );
		$this->end_controls_section();

		/* style */
		$this->start_controls_section( 'st_main', array( 'label' => 'Colours & typography', 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->color( 'c_bg', 'Background', '#FFFBEC', array( '{{WRAPPER}} .prx-footer' => 'background-color: {{VALUE}};' ) );
		$this->color( 'c_pattern', 'Pattern colour', '#F6EACB', array( '{{WRAPPER}} .prx-footer' => '--prx-footer-pattern: {{VALUE}};' ) );
		$this->color( 'c_text', 'Text colour', '#3A2B1F', array( '{{WRAPPER}} .prx-footer, {{WRAPPER}} .prx-footer h4' => 'color: {{VALUE}};' ) );
		$this->color( 'c_link', 'Link colour', '#D14D7E', array( "$W .prx-footer__links a, $W .prx-footer__bottom a" => 'color: {{VALUE}};' ) );
		$this->typo( 't_links', 'Links typography', "$W .prx-footer__links a" );
		$this->typo( 't_title', 'Titles typography', "$W .prx-footer h4" );
		$this->color( 'c_btn', 'Button colour', '#D14D7E', array( "$W .prx-footer__btn" => 'background: {{VALUE}};' ) );
		$this->color( 'c_follow', 'Contact box background', '#F2D57C', array( "$W .prx-footer__follow" => 'background: {{VALUE}};' ) );
		$this->end_controls_section();
	}

	protected function render() {
		if ( function_exists( 'prx_is_duplicate_hf' ) && prx_is_duplicate_hf() ) {
			$editing = class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->editor && \Elementor\Plugin::$instance->editor->is_edit_mode();
			if ( $editing ) {
				echo '<div style="padding:14px 18px;background:#FFF3C4;border:1px dashed #D14D7E;font:14px/1.4 sans-serif;color:#3A2B1F">PanRelief footer is shown site-wide from <b>Settings &gt; PanRelief</b>, so this copy is hidden on the live page. You can delete this widget.</div>';
			}
			return;
		}
		$s     = $this->get_settings_for_display();
		$legal = str_replace( '{year}', gmdate( 'Y' ), $s['legal'] );
		?>
		<footer class="prx prx-footer" data-prx="footer">
			<div class="prx-footer__pattern" aria-hidden="true"></div>
			<div class="prx-wrap">
				<div class="prx-footer__grid<?php echo 'yes' === $s['show_follow'] ? '' : ' no-follow'; ?>">
					<div class="prx-footer__brand">
						<?php prx_logo( $s['logo'], $s['logo_text'], $s['logo_link'], 'prx-footer__logo' ); ?>
						<?php if ( '' !== $s['desc'] ) : ?><p><?php echo esc_html( $s['desc'] ); ?></p><?php endif; ?>
						<?php if ( 'yes' === $s['show_btn'] && '' !== $s['btn_text'] ) : ?>
							<a class="prx-btn prx-btn--rose prx-footer__btn"<?php echo prx_link_attrs( $s['btn_link'] ); // phpcs:ignore ?>><?php echo 'none' !== $s['btn_icon'] ? prx_svg( $s['btn_icon'] ) : ''; // phpcs:ignore ?><span><?php echo esc_html( $s['btn_text'] ); ?></span></a>
						<?php endif; ?>
						<?php
						if ( 'yes' === $s['show_search'] ) {
							prx_search_form( $s['search_ph'] );
						}
						?>
					</div>
					<div class="prx-footer__links">
						<?php if ( '' !== $s['links_title'] ) : ?><h4><?php echo esc_html( $s['links_title'] ); ?></h4><?php endif; ?>
						<ul style="--prx-rows:<?php echo (int) max( 1, (int) $s['links_rows'] ); ?>">
							<?php foreach ( (array) $s['links'] as $it ) : ?>
								<li><a<?php echo prx_link_attrs( $it['link'] ); // phpcs:ignore ?>><?php echo esc_html( $it['text'] ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</div>
					<?php if ( 'yes' === $s['show_follow'] ) : ?>
						<div class="prx-footer__follow">
							<h4><?php echo esc_html( $s['follow_title'] ); ?></h4>
							<p><?php echo esc_html( $s['follow_text'] ); ?></p>
							<?php
							foreach ( (array) $s['socials'] as $so ) {
								$u = (string) ( $so['link']['url'] ?? '' );
								if ( 0 === strpos( $u, 'mailto:' ) ) {
									echo '<p class="prx-footer__mail"><a href="' . esc_url( $u ) . '">' . esc_html( substr( $u, 7 ) ) . '</a></p>';
									break;
								}
							}
							$ph = (string) prx_opt( 'phone' );
							if ( '' !== $ph ) {
								echo '<p class="prx-footer__mail"><a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $ph ) ) . '">' . esc_html( $ph ) . '</a></p>';
							}
							?>
							<div class="prx-footer__fbtm">
								<?php if ( '' !== trim( (string) ( $s['follow_btn'] ?? 'Contact us' ) ) ) : ?>
									<a class="prx-btn prx-btn--rose prx-footer__cbtn"<?php echo prx_link_attrs( $s['follow_link'] ?? array(), home_url( '/contact-us/' ) ); // phpcs:ignore ?>><?php echo prx_svg( 'soc_email' ); // phpcs:ignore ?><span><?php echo esc_html( $s['follow_btn'] ?? 'Contact us' ); ?></span></a>
								<?php endif; ?>
								<?php prx_socials( $s['socials'] ); ?>
							</div>
						</div>
					<?php endif; ?>
				</div>
				<div class="prx-footer__bottom">
					<p><?php echo prx_inline( $legal ); // phpcs:ignore ?><?php $pp = function_exists( 'get_privacy_policy_url' ) ? get_privacy_policy_url() : ''; if ( $pp ) : ?> <a class="prx-footer__pp" href="<?php echo esc_url( $pp ); ?>"><?php esc_html_e( 'Privacy Policy', 'panrelief-widgets' ); ?></a><?php endif; ?></p>
					<p><?php echo prx_inline( $s['contact'] ); // phpcs:ignore ?></p>
				</div>
			</div>
		</footer>
		<?php
	}
}
