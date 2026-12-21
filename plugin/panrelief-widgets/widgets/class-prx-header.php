<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

class PRX_Header_Widget extends PRX_Base_Widget {

	public function get_name() {
		return 'prx-header';
	}

	public function get_title() {
		return 'PanRelief Header & Menu';
	}

	public function get_icon() {
		return 'eicon-header';
	}

	protected function register_controls() {
		$W = '{{WRAPPER}} .prx';

		/* ---------------- Logo ---------------- */
		$this->start_controls_section( 's_logo', array( 'label' => 'Logo' ) );
		$this->add_control( 'logo', array(
			'label'   => 'Logo image',
			'type'    => Controls_Manager::MEDIA,
			'default' => array( 'url' => 'https://demo-ontech.cc/panrelief/wp-content/uploads/2026/11/logo.png' ),
		) );
		$this->text( 'logo_text', 'Site name (alt text / text logo)', 'PanRelief' );
		$this->link( 'logo_link', 'Logo link', self::u( '/' ) );
		$this->add_control( 'logo_invert', array(
			'label'        => 'Turn logo white over the video',
			'type'         => Controls_Manager::SWITCHER,
			'default'      => 'yes',
			'return_value' => 'yes',
		) );
		$this->add_responsive_control( 'logo_h', array(
			'label'      => 'Logo height',
			'type'       => Controls_Manager::SLIDER,
			'size_units' => array( 'px' ),
			'range'      => array( 'px' => array( 'min' => 20, 'max' => 90 ) ),
			'selectors'  => array( '{{WRAPPER}} .prx .prx-header__logo img, {{WRAPPER}} .prx .prx-menu__logo img' => 'height: {{SIZE}}{{UNIT}};' ),
		) );
		$this->end_controls_section();

		/* ---------------- Header buttons ---------------- */
		$this->start_controls_section( 's_btns', array( 'label' => 'Header buttons' ) );
		$r = new Repeater();
		$r->add_control( 'text', array( 'label' => 'Text', 'type' => Controls_Manager::TEXT, 'default' => 'Donate' ) );
		$r->add_control( 'link', array( 'label' => 'Link', 'type' => Controls_Manager::URL, 'default' => array( 'url' => '#' ), 'dynamic' => array( 'active' => true ) ) );
		$r->add_control( 'icon', array( 'label' => 'Icon', 'type' => Controls_Manager::SELECT, 'default' => 'hand', 'options' => prx_icon_choices() ) );
		$r->add_control( 'mobile_accent', array( 'label' => 'Highlight on mobile bar', 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes' ) );
		$this->add_control( 'buttons', array(
			'label'       => 'Buttons',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ text }}}',
			'default'     => array(
				array( 'text' => 'Gap Map', 'link' => array( 'url' => self::u( '/gap-map/' ) ), 'icon' => 'map' ),
				array( 'text' => 'Donate', 'link' => array( 'url' => self::u( '/donate/' ) ), 'icon' => 'hand', 'mobile_accent' => 'yes' ),
			),
		) );
		$this->end_controls_section();

		/* ---------------- Menu ---------------- */
		$this->start_controls_section( 's_menu', array( 'label' => 'Drop-down menu' ) );
		$this->link_repeater( 'menu_items', 'Menu links', array(
			'Gap Map'      => self::u( '/gap-map/' ),
			'Volunteer'    => self::u( '/volunteer/' ),
			'Donate'       => self::u( '/donate/' ),
			'About & Team' => self::u( '/about-us/' ),
		) );
		$this->add_control( 'menu_rows', array(
			'label'   => 'Links per column',
			'type'    => Controls_Manager::NUMBER,
			'default' => 2,
			'min'     => 1,
			'max'     => 20,
		) );
		$this->add_control( 'show_search', array( 'label' => 'Show search', 'type' => Controls_Manager::SWITCHER, 'default' => '', 'return_value' => 'yes', 'separator' => 'before' ) );
		$this->buttons_repeater( 'menu_buttons', array(
			array( 'text' => 'Learn more', 'link' => array( 'url' => self::u( '/about-us/' ) ), 'style' => 'rose', 'icon' => 'plus' ),
			array( 'text' => 'Gap Map', 'link' => array( 'url' => self::u( '/gap-map/' ) ), 'style' => 'pink', 'icon' => 'map' ),
			array( 'text' => 'Contact us', 'link' => array( 'url' => self::u( '/contact-us/' ) ), 'style' => 'dark', 'icon' => 'soc_email' ),
		) );
		$this->text( 'search_ph', 'Search placeholder', 'Search...', 'text', array( 'condition' => array( 'show_search' => 'yes' ) ) );
		$this->link_repeater( 'small_links', 'Small links', array() );
		$this->social_repeater( 'socials', 'Icons (LinkedIn, email, phone)', array(
			array( 'network' => 'linkedin', 'label' => 'LinkedIn', 'link' => array( 'url' => '#', 'is_external' => true ) ),
			array( 'network' => 'email', 'label' => 'Email us', 'link' => array( 'url' => 'mailto:panreliefofficial@gmail.com' ) ),
			array( 'network' => 'phone', 'label' => 'Call us', 'link' => array( 'url' => 'tel:+10000000000' ) ),
		) );
		$this->text( 'close_text', 'Close tab text', 'Close' );
		$this->end_controls_section();

		$this->start_controls_section( 's_card', array( 'label' => 'Menu donate card' ) );
		$this->add_control( 'show_card', array( 'label' => 'Show card', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->text( 'card_title', 'Title', 'Support PanRelief' );
		$this->text( 'card_text', 'Text', 'Help us put healthy food on the table for Long Island families by donating today.', 'textarea' );
		$this->text( 'card_btn', 'Button text', 'Donate' );
		$this->link( 'card_link', 'Button link', self::u( '/donate/' ) );
		$this->add_control( 'card_flowers', array( 'label' => 'Flowers on top', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->end_controls_section();

		/* ---------------- Style ---------------- */
		$this->start_controls_section( 'st_header', array( 'label' => 'Header', 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->color( 'c_tab', 'Menu tab colour', '#F48BA6', array( "$W .prx-header__menu .prx-tab" => 'fill: {{VALUE}};' ) );
		$this->color( 'c_burger', 'Menu icon colour', '#3A2B1F', array( "$W .prx-burger i" => 'background: {{VALUE}};' ) );
		$this->color( 'c_btn_bg', 'Button background', '#F48BA6', array( "$W .prx-hbtn" => 'background: {{VALUE}};' ) );
		$this->color( 'c_btn_tx', 'Button text', '#3A2B1F', array( "$W .prx-hbtn" => 'color: {{VALUE}};' ) );
		$this->color( 'c_btn_bg_h', 'Button background (hover)', '#F7A9BC', array( "$W .prx-hbtn:hover" => 'background: {{VALUE}};' ) );
		$this->color( 'c_btn_acc', 'Mobile highlighted button', '#D14D7E', array( "$W .prx-hbtn.is-accent" => '--prx-acc: {{VALUE}};' ) );
		$this->typo( 't_btn', 'Button typography', "$W .prx-hbtn" );
		$this->end_controls_section();

		$this->start_controls_section( 'st_menu', array( 'label' => 'Menu', 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->color( 'c_menu_bg', 'Menu background (also Close tab)', '#FFF9D9', array( $W => '--prx-menu-bg: {{VALUE}};' ) );
		$this->color( 'c_menu_tx', 'Menu text', '#3A2B1F', array( $W => '--prx-menu-tx: {{VALUE}};' ) );
		$this->color( 'c_menu_hv', 'Link hover / underline', '#D14D7E', array( $W => '--prx-menu-hv: {{VALUE}};' ) );
		$this->typo( 't_menu', 'Menu links typography', "$W .prx-menu__nav a" );
		$this->color( 'c_card_bg', 'Card background', '#F8DE8B', array( $W => '--prx-menu-card: {{VALUE}};' ) );
		$this->color( 'c_card_title', 'Card title', '#D14D7E', array( "$W .prx-menu__card h3" => 'color: {{VALUE}};' ) );
		$this->end_controls_section();
	}

	protected function render() {
		if ( function_exists( 'prx_is_duplicate_hf' ) && prx_is_duplicate_hf() ) {
			$editing = class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->editor && \Elementor\Plugin::$instance->editor->is_edit_mode();
			if ( $editing ) {
				echo '<div style="padding:14px 18px;background:#FFF3C4;border:1px dashed #D14D7E;font:14px/1.4 sans-serif;color:#3A2B1F">PanRelief header is shown site-wide from <b>Settings &gt; PanRelief</b>, so this copy is hidden on the live page. You can delete this widget.</div>';
			}
			return;
		}
		$s   = $this->get_settings_for_display();
		$id  = $this->get_id();
		$mid = 'prx-menu-' . $id;
		$inv = ( 'yes' === $s['logo_invert'] ) ? ' prx-logo-invert' : '';
		$rows = max( 1, (int) $s['menu_rows'] );
		?>
		<div class="prx prx-header<?php echo esc_attr( $inv ); ?>" data-prx="header" data-menu="<?php echo esc_attr( $mid ); ?>">
			<?php prx_logo( $s['logo'], $s['logo_text'], $s['logo_link'], 'prx-header__logo' ); ?>
			<button class="prx-header__menu" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr( $mid ); ?>" aria-label="<?php esc_attr_e( 'Open main menu', 'panrelief-widgets' ); ?>">
				<svg class="prx-tab" viewBox="0 0 240 62" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0H240C214 0 204 62 120 62C36 62 26 0 0 0Z"/></svg>
				<span class="prx-burger" aria-hidden="true"><i></i><i></i><i></i></span>
			</button>
			<?php if ( ! empty( $s['buttons'] ) ) : ?>
				<div class="prx-header__cta">
					<?php foreach ( $s['buttons'] as $b ) : ?>
						<a class="prx-btn prx-btn--pink prx-hbtn<?php echo 'yes' === ( $b['mobile_accent'] ?? '' ) ? ' is-accent' : ''; ?>"<?php echo prx_link_attrs( $b['link'] ); // phpcs:ignore ?>><?php echo 'none' !== $b['icon'] ? prx_svg( $b['icon'] ) : ''; // phpcs:ignore ?><span><?php echo esc_html( $b['text'] ); ?></span></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="prx prx-menu" id="<?php echo esc_attr( $mid ); ?>" aria-hidden="true">
				<div class="prx-menu__shade" data-close></div>
				<div class="prx-menu__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Main menu', 'panrelief-widgets' ); ?>">
					<div class="prx-menu__inner prx-wrap<?php echo 'yes' === $s['show_card'] ? '' : ' no-card'; ?>">
						<div class="prx-menu__main">
							<?php prx_logo( $s['logo'], $s['logo_text'], $s['logo_link'], 'prx-menu__logo' ); ?>
							<nav class="prx-menu__nav" aria-label="<?php esc_attr_e( 'Main', 'panrelief-widgets' ); ?>">
								<ul style="--prx-rows:<?php echo (int) $rows; ?>">
									<?php foreach ( (array) $s['menu_items'] as $it ) : ?>
										<li><a<?php echo prx_link_attrs( $it['link'] ); // phpcs:ignore ?>><?php echo esc_html( $it['text'] ); ?></a></li>
									<?php endforeach; ?>
								</ul>
							</nav>
							<div class="prx-menu__foot">
								<?php
								if ( 'yes' === $s['show_search'] ) {
									prx_search_form( $s['search_ph'], 'prx-search--dark' );
								}
								// Contact us button in the menu (replaces the small email icon)
								$mb  = (array) ( $s['menu_buttons'] ?? array() );
								$has = false;
								foreach ( $mb as $b ) {
									if ( false !== strpos( (string) ( $b['link']['url'] ?? '' ), 'contact' ) ) {
										$has = true;
									}
								}
								if ( ! $has ) {
									$mb[] = array( 'text' => 'Contact us', 'link' => array( 'url' => home_url( '/contact-us/' ) ), 'style' => 'dark', 'icon' => 'soc_email' );
								}
								$this->render_buttons( $mb, 'prx-menu__btns' );
								$soc = array_values( array_filter( (array) $s['socials'], function ( $x ) {
									return 'email' !== ( $x['network'] ?? '' );
								} ) );
								?>
								<div class="prx-menu__meta">
									<?php if ( ! empty( $s['small_links'] ) ) : ?>
										<div class="prx-menu__small">
											<?php foreach ( $s['small_links'] as $it ) : ?>
												<a<?php echo prx_link_attrs( $it['link'] ); // phpcs:ignore ?>><?php echo esc_html( $it['text'] ); ?></a>
											<?php endforeach; ?>
										</div>
									<?php endif; ?>
									<?php prx_socials( $soc ); ?>
								</div>
							</div>
						</div>
						<?php if ( 'yes' === $s['show_card'] ) : ?>
							<aside class="prx-menu__card">
								<?php echo 'yes' === $s['card_flowers'] ? prx_svg( 'cl_card' ) : ''; // phpcs:ignore ?>
								<h3><?php echo esc_html( $s['card_title'] ); ?></h3>
								<p><?php echo esc_html( $s['card_text'] ); ?></p>
								<a class="prx-btn prx-btn--pink"<?php echo prx_link_attrs( $s['card_link'] ); // phpcs:ignore ?>><?php echo prx_svg( 'hand' ); // phpcs:ignore ?><span><?php echo esc_html( $s['card_btn'] ); ?></span></a>
							</aside>
						<?php endif; ?>
					</div>
					<button class="prx-menu__close" type="button" data-close aria-label="<?php esc_attr_e( 'Close menu', 'panrelief-widgets' ); ?>">
						<svg class="prx-tab" viewBox="0 0 360 74" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0H360C322 0 300 74 180 74C60 74 38 0 0 0Z"/></svg>
						<?php echo prx_svg( 'cl_tab' ); // phpcs:ignore ?>
						<span><?php echo esc_html( $s['close_text'] ); ?></span>
					</button>
				</div>
			</div>
		</div>
		<?php
	}
}
