<?php
/**
 * Full-page Donate and Volunteer layouts: a large photo on one side that stays
 * in place while the form scrolls on the other side (stacked on phones).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

abstract class PRX_Side_Photo_Base extends PRX_Base_Widget {

	protected function photo_controls( $default_img, $caption ) {
		$this->start_controls_section( 's_photo', array( 'label' => 'Photo side' ) );
		$this->add_control( 'photo', array( 'label' => 'Photo', 'type' => Controls_Manager::MEDIA, 'default' => array( 'url' => PRX_URL . 'assets/photos/full/' . $default_img . '.jpg' ) ) );
		$this->add_control( 'photo_pos', array( 'label' => 'Photo focus', 'type' => Controls_Manager::SELECT, 'default' => 'center center', 'options' => array( 'center center' => 'Center', 'center top' => 'Top', 'center bottom' => 'Bottom', 'left center' => 'Left', 'right center' => 'Right' ), 'selectors' => array( '{{WRAPPER}} .prx .prx-sp__media img' => 'object-position: {{VALUE}};' ) ) );
		$this->text( 'caption', 'Caption on the photo (optional)', $caption );
		$this->add_control( 'side', array( 'label' => 'Photo side', 'type' => Controls_Manager::SELECT, 'default' => 'left', 'options' => array( 'left' => 'Left', 'right' => 'Right' ) ) );
		$this->add_control( 'flowers', array( 'label' => 'Flowers on the photo', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'st', array( 'label' => 'Colours', 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->color( 'c_bg', 'Form side background', '#FFFBEC', array( '{{WRAPPER}} .prx .prx-sp__panel' => 'background-color: {{VALUE}};' ) );
		$this->color( 'c_h', 'Heading colour', '#3A2B1F', array( '{{WRAPPER}} .prx .prx-sp__h' => 'color: {{VALUE}};' ) );
		$this->color( 'c_hl', 'Highlighted word colour', '#D14D7E', array( '{{WRAPPER}} .prx .prx-sp__h em' => 'color: {{VALUE}};' ) );
		$this->typo( 't_h', 'Heading typography', '{{WRAPPER}} .prx .prx-sp__h' );
		$this->end_controls_section();
	}

	protected function open( $s, $name, $prx ) {
		$img = prx_media_url( $s['photo'] );
		echo '<section id="' . ( 'volunteer' === $name ? 'signup' : 'give' ) . '" class="prx prx-sp prx-sp--' . esc_attr( $name ) . ' is-' . esc_attr( $s['side'] ) . '" data-prx="' . esc_attr( $prx ) . '">';
		echo '<div class="prx-sp__media">';
		if ( $img ) {
			echo '<img src="' . esc_url( $img ) . '" alt="' . esc_attr( prx_alt( $s['photo'] ) ) . '">';
		}
		if ( '' !== ( $s['caption'] ?? '' ) ) {
			echo '<p class="prx-sp__cap">' . esc_html( $s['caption'] ) . '</p>';
		}
		if ( 'yes' === ( $s['flowers'] ?? '' ) ) {
			echo '<div class="prx-sp__fl" aria-hidden="true">' . prx_svg( 'cl_left' ) . '</div>'; // phpcs:ignore
		}
		echo '</div><div class="prx-sp__panel"><div class="prx-sp__in">';
	}

	protected function close() {
		echo '</div></div></section>';
	}

	protected function head( $s ) {
		if ( '' !== ( $s['pill'] ?? '' ) ) {
			echo '<p class="prx-sp__pill">' . esc_html( $s['pill'] ) . '</p>';
		}
		echo '<h1 class="prx-sp__h">' . esc_html( $s['title'] ) . ( '' !== ( $s['title_hl'] ?? '' ) ? ' <em>' . esc_html( $s['title_hl'] ) . '</em>' : '' ) . '</h1>';
		if ( '' !== ( $s['intro'] ?? '' ) ) {
			echo '<p class="prx-sp__intro">' . prx_inline( $s['intro'] ) . '</p>'; // phpcs:ignore
		}
	}
}

/* =====================================================================
 * Donate page
 * ===================================================================== */
class PRX_Donate_Page_Widget extends PRX_Side_Photo_Base {
	public function get_name() { return 'prx-donate-page'; }
	public function get_title() { return 'PanRelief Donate Page'; }
	public function get_icon() { return 'eicon-paypal-button'; }

	protected function register_controls() {
		$this->start_controls_section( 's_c', array( 'label' => 'Heading' ) );
		$this->text( 'pill', 'Label', 'Donate' );
		$this->text( 'title', 'Heading', 'Make a' );
		$this->text( 'title_hl', 'Highlighted word', 'donation' );
		$this->text( 'intro', 'Intro', 'Every dollar is sent where the gap map says it’s needed most. Help a Long Island family put food on the table today.', 'textarea' );
		$this->end_controls_section();

		$this->start_controls_section( 's_a', array( 'label' => 'Amounts' ) );
		$this->text( 'once', 'One-time label', 'Once' );
		$this->text( 'monthly', 'Monthly label', 'Monthly' );
		$r = new Repeater();
		$r->add_control( 'amount', array( 'label' => 'Amount', 'type' => Controls_Manager::NUMBER, 'default' => 25 ) );
		$r->add_control( 'impact', array( 'label' => 'What it does', 'type' => Controls_Manager::TEXT, 'default' => '', 'label_block' => true ) );
		$this->add_control( 'amounts', array(
			'label'       => 'Amounts',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '${{{ amount }}}',
			'default'     => array(
				array( 'amount' => 18, 'impact' => 'could provide a family with a week of fresh fruit and vegetables' ),
				array( 'amount' => 64, 'impact' => 'could fund a hands-on nutrition and cooking class for local parents' ),
				array( 'amount' => 182, 'impact' => 'could stock a family’s pantry with staples for a whole month' ),
			),
		) );
		$this->add_control( 'default_i', array( 'label' => 'Pre-selected amount (position)', 'type' => Controls_Manager::NUMBER, 'default' => 2, 'min' => 1 ) );
		$this->add_control( 'currency', array( 'label' => 'Currency symbol', 'type' => Controls_Manager::TEXT, 'default' => '$' ) );
		$this->add_control( 'custom', array( 'label' => 'Allow another amount', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->text( 'btn', 'Button text', 'Donate {amount}' );
		$this->end_controls_section();

		$this->start_controls_section( 's_p', array( 'label' => 'Payment' ) );
		$this->add_control( 'pay_once', array( 'label' => 'One-time payment link', 'type' => Controls_Manager::TEXT, 'default' => '', 'label_block' => true, 'description' => 'Stripe / PayPal / Givebutter / Zeffy link. Use {amount} where the amount goes.' ) );
		$this->add_control( 'pay_monthly', array( 'label' => 'Monthly payment link', 'type' => Controls_Manager::TEXT, 'default' => '', 'label_block' => true ) );
		$this->add_control( 'shortcode', array( 'label' => 'Or a donation form shortcode', 'type' => Controls_Manager::TEXT, 'default' => '', 'label_block' => true, 'description' => 'e.g. GiveWP. Replaces the amount picker.' ) );
		$this->end_controls_section();

		$this->start_controls_section( 's_t', array( 'label' => 'Below the button' ) );
		$r = new Repeater();
		$r->add_control( 'text', array( 'label' => 'Text', 'type' => Controls_Manager::TEXT, 'default' => '', 'label_block' => true ) );
		$this->add_control( 'trust', array(
			'label'       => 'Trust points',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ text }}}',
			'default'     => array(
				array( 'text' => 'PanRelief is a registered 501(c)(3) nonprofit · EIN 93-4716020' ),
				array( 'text' => 'Donations are tax-deductible to the extent allowed by law' ),
				array( 'text' => 'Every gift goes where the gap map says it’s needed most' ),
			),
		) );
		$this->text( 'other_title', 'Other ways to give: title', 'Other ways to give' );
		$this->text( 'other', 'Other ways to give: text', '<p>Prefer to give food? Run a food drive at your school, workplace or place of worship. Questions about giving? Email <a href="mailto:panreliefofficial@gmail.com">panreliefofficial@gmail.com</a>.</p>', 'wysiwyg' );
		$this->end_controls_section();

		$this->photo_controls( 'p17', '' );
	}

	protected function render() {
		$s   = $this->get_settings_for_display();
		$cur = $s['currency'];
		$def = max( 1, (int) $s['default_i'] ) - 1;
		$this->open( $s, 'donate', 'donate-form' );
		$this->head( $s );
		if ( '' !== trim( $s['shortcode'] ) ) {
			echo '<div class="prx-sp__sc">' . do_shortcode( $s['shortcode'] ) . '</div>'; // phpcs:ignore
		} else {
			echo '<form class="prx-dform prx-sp__form" data-once="' . esc_attr( '' !== $s['pay_once'] ? $s['pay_once'] : prx_opt( 'pay_once' ) ) . '" data-monthly="' . esc_attr( '' !== $s['pay_monthly'] ? $s['pay_monthly'] : prx_opt( 'pay_monthly' ) ) . '" data-cur="' . esc_attr( $cur ) . '" data-btn="' . esc_attr( $s['btn'] ) . '" onsubmit="return false">';
			echo '<div class="prx-dform__freq prx-sp__freq" role="radiogroup"><button type="button" class="is-on" data-f="once" aria-pressed="true">' . esc_html( $s['once'] ) . '</button><button type="button" data-f="monthly" aria-pressed="false">' . esc_html( $s['monthly'] ) . '</button></div>';
			echo '<p class="prx-sp__label">' . esc_html__( 'Choose an amount', 'panrelief-widgets' ) . '</p><div class="prx-dform__amts">';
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
			if ( '' === $s['pay_once'] && current_user_can( 'edit_posts' ) ) {
				echo '<p class="prx-dform__warn">' . esc_html__( 'Admin note: add your payment link in this widget (Content → Payment) to make the button work.', 'panrelief-widgets' ) . '</p>';
			}
			echo '</form>';
		}
		if ( ! empty( $s['trust'] ) ) {
			echo '<ul class="prx-ticks prx-sp__trust">';
			foreach ( $s['trust'] as $t ) {
				echo '<li>' . prx_svg( 'check' ) . '<span>' . esc_html( $t['text'] ) . '</span></li>'; // phpcs:ignore
			}
			echo '</ul>';
		}
		if ( '' !== trim( wp_strip_all_tags( (string) $s['other'] ) ) ) {
			echo '<div class="prx-sp__other"><h2>' . esc_html( $s['other_title'] ) . '</h2><div class="prx-rich">' . wp_kses_post( $s['other'] ) . '</div></div>';
		}
		$this->close();
	}
}

/* =====================================================================
 * Volunteer page
 * ===================================================================== */
class PRX_Volunteer_Page_Widget extends PRX_Side_Photo_Base {
	public function get_name() { return 'prx-volunteer-page'; }
	public function get_title() { return 'PanRelief Volunteer Page'; }
	public function get_icon() { return 'eicon-person'; }

	protected function register_controls() {
		$this->start_controls_section( 's_c', array( 'label' => 'Heading' ) );
		$this->text( 'pill', 'Label', 'Volunteer' );
		$this->text( 'title', 'Heading', 'Give an hour,' );
		$this->text( 'title_hl', 'Highlighted words', 'feed a neighbor.' );
		$this->text( 'intro', 'Intro', 'Our 20+ volunteers sort and pack food, run drives, deliver to drop sites and help keep the gap map up to date. No experience needed — pick what suits you and we’ll be in touch.', 'textarea' );
		$this->end_controls_section();

		$this->start_controls_section( 's_r', array( 'label' => 'Ways to help' ) );
		$this->text( 'roles_title', 'Title', 'How would you like to help?' );
		$r = new Repeater();
		$r->add_control( 'role', array( 'label' => 'Role', 'type' => Controls_Manager::TEXT, 'default' => 'Role', 'label_block' => true ) );
		$r->add_control( 'desc', array( 'label' => 'Short description', 'type' => Controls_Manager::TEXT, 'default' => '', 'label_block' => true ) );
		$this->add_control( 'roles', array(
			'label'       => 'Roles',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ role }}}',
			'default'     => array(
				array( 'role' => 'Sort & pack', 'desc' => 'Prepare food at our drives' ),
				array( 'role' => 'Drive & deliver', 'desc' => 'Get food to drop sites' ),
				array( 'role' => 'Run a food drive', 'desc' => 'At school, work or a place of worship' ),
				array( 'role' => 'Data & mapping', 'desc' => 'Help keep the gap map up to date' ),
			),
		) );
		$this->end_controls_section();

		$this->start_controls_section( 's_f', array( 'label' => 'Form' ) );
		$this->text( 'avail_title', 'Availability question', 'When are you usually free?' );
		$this->add_control( 'avail', array( 'label' => 'Availability options (one per line)', 'type' => Controls_Manager::TEXTAREA, 'default' => "Weekdays\nWeekday evenings\nWeekends\nSummer / school breaks\nFlexible" ) );
		$this->text( 'btn', 'Button text', 'Sign me up' );
		$this->text( 'ok', 'Thank-you message', 'Thank you for signing up! We’ll be in touch soon.' );
		$this->text( 'subject', 'Email subject', 'New volunteer sign-up' );
		$this->add_control( 'shortcode', array( 'label' => 'Or a form shortcode', 'type' => Controls_Manager::TEXT, 'default' => '', 'label_block' => true ) );
		$this->add_control( 'f_note', array( 'type' => Controls_Manager::RAW_HTML, 'raw' => 'Sign-ups are emailed to the address in <b>Settings &gt; PanRelief</b>.', 'content_classes' => 'elementor-panel-alert elementor-panel-alert-info' ) );
		$this->end_controls_section();

		$this->photo_controls( 'p11', '' );
	}

	protected function render() {
		$s   = $this->get_settings_for_display();
		$wid = $this->get_id();
		$this->open( $s, 'volunteer', 'volunteer-page' );
		$this->head( $s );
		echo '<div class="prx-sp__formwrap" id="prx-form-' . esc_attr( $wid ) . '">';
		if ( '' !== trim( $s['shortcode'] ) ) {
			echo do_shortcode( $s['shortcode'] ); // phpcs:ignore
		} else {
			$sent = isset( $_GET['prx_sent'] ) ? sanitize_key( $_GET['prx_sent'] ) : ''; // phpcs:ignore
			if ( $sent === $wid ) {
				echo '<div class="prx-form__ok" role="status">' . prx_svg( 'check' ) . '<p>' . esc_html( $s['ok'] ) . '</p></div>'; // phpcs:ignore
			} else {
				if ( 'err' === $sent ) {
					echo '<p class="prx-form__err" role="alert">' . esc_html__( 'Please fill in your name and a valid email.', 'panrelief-widgets' ) . '</p>';
				}
				$avail = array_filter( array_map( 'trim', explode( "\n", (string) $s['avail'] ) ) );
				?>
				<form class="prx-form prx-vform" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="prx_contact">
					<input type="hidden" name="prx_wid" value="<?php echo esc_attr( $wid ); ?>">
					<input type="hidden" name="prx_back" value="<?php echo esc_attr( remove_query_arg( 'prx_sent' ) ); ?>">
					<input type="hidden" name="prx_subject" value="<?php echo esc_attr( $s['subject'] ); ?>">
					<input type="hidden" name="prx_message" value="Volunteer sign-up">
					<?php wp_nonce_field( 'prx_contact', 'prx_nonce' ); ?>
					<div class="prx-form__hp" aria-hidden="true"><label>Leave empty<input type="text" name="prx_website" tabindex="-1" autocomplete="off"></label></div>
					<fieldset class="prx-vform__roles">
						<legend><?php echo esc_html( $s['roles_title'] ); ?></legend>
						<?php foreach ( (array) $s['roles'] as $i => $r ) : ?>
							<label class="prx-chip"><input type="checkbox" name="prx_roles[]" value="<?php echo esc_attr( $r['role'] ); ?>"><span><b><?php echo esc_html( $r['role'] ); ?></b><?php if ( '' !== $r['desc'] ) : ?><small><?php echo esc_html( $r['desc'] ); ?></small><?php endif; ?></span><i aria-hidden="true"><?php echo prx_svg( 'check' ); // phpcs:ignore ?></i></label>
						<?php endforeach; ?>
					</fieldset>
					<div class="prx-form__row">
						<label><span><?php esc_html_e( 'Your name', 'panrelief-widgets' ); ?> *</span><input type="text" name="prx_name" required autocomplete="name"></label>
						<label><span><?php esc_html_e( 'Email', 'panrelief-widgets' ); ?> *</span><input type="email" name="prx_email" required autocomplete="email"></label>
					</div>
					<div class="prx-form__row">
						<label><span><?php esc_html_e( 'Phone', 'panrelief-widgets' ); ?></span><input type="tel" name="prx_phone" autocomplete="tel"></label>
						<?php if ( $avail ) : ?>
							<label><span><?php echo esc_html( $s['avail_title'] ); ?></span><select name="prx_topic"><?php foreach ( $avail as $a ) { echo '<option>' . esc_html( $a ) . '</option>'; } ?></select></label>
						<?php endif; ?>
					</div>
					<label><span><?php esc_html_e( 'Anything else we should know? (optional)', 'panrelief-widgets' ); ?></span><textarea name="prx_note" rows="3"></textarea></label>
					<button type="submit" class="prx-btn prx-btn--rose prx-form__submit"><span><?php echo esc_html( $s['btn'] ); ?></span><?php echo prx_svg( 'arrow' ); // phpcs:ignore ?></button>
				</form>
				<?php
			}
		}
		echo '</div>';
		$this->close();
	}
}
