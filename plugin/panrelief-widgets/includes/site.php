<?php
/**
 * Site features: global header/footer, contact form, settings page, page installer.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------------------------------------------------------------------
 * Settings
 * ------------------------------------------------------------------- */
function prx_opt( $key, $default = '' ) {
	$o = get_option( 'prx_settings', array() );
	if ( '' === $default && 'phone' === $key ) {
		$default = '516-310-1466'; // PanRelief's number (from the client, Dec 2026)
	}
	return isset( $o[ $key ] ) && '' !== $o[ $key ] ? $o[ $key ] : $default;
}

/* ---------------------------------------------------------------------
 * Global header & footer (Elementor templates rendered on every page)
 * ------------------------------------------------------------------- */
function prx_global_enabled() {
	return '1' === (string) prx_opt( 'global_hf', '1' ) && did_action( 'elementor/loaded' );
}

function prx_skip_global() {
	if ( is_admin() ) {
		return true;
	}
	if ( is_singular( 'elementor_library' ) ) {
		return true;
	}
	if ( isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore
		$id = (int) $_GET['elementor-preview']; // phpcs:ignore
		if ( in_array( $id, array( (int) get_option( 'prx_header_tpl' ), (int) get_option( 'prx_footer_tpl' ) ), true ) ) {
			return true;
		}
	}
	return false;
}

$GLOBALS['prx_in_global'] = false;

function prx_print_tpl( $opt ) {
	$id = (int) get_option( $opt );
	if ( ! $id || 'publish' !== get_post_status( $id ) || ! class_exists( '\Elementor\Plugin' ) ) {
		return;
	}
	$GLOBALS['prx_in_global'] = true;
	echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $id, true ); // phpcs:ignore
	$GLOBALS['prx_in_global'] = false;
}

/**
 * When the global header/footer is on, a header/footer widget placed inside a page is not printed again.
 */
function prx_is_duplicate_hf() {
	if ( ! function_exists( 'get_option' ) || ! prx_global_enabled() || ! empty( $GLOBALS['prx_in_global'] ) ) {
		return false;
	}
	if ( ! get_option( 'prx_header_tpl' ) ) {
		return false;
	}
	if ( is_singular( 'elementor_library' ) ) {
		return false;
	}
	return true;
}

$GLOBALS['prx_hf_printed'] = array( 'h' => false, 'f' => false );

function prx_print_header() {
	if ( $GLOBALS['prx_hf_printed']['h'] || ! prx_global_enabled() || prx_skip_global() ) {
		return;
	}
	$GLOBALS['prx_hf_printed']['h'] = true;
	prx_print_tpl( 'prx_header_tpl' );
}

function prx_print_footer() {
	if ( $GLOBALS['prx_hf_printed']['f'] || ! prx_global_enabled() || prx_skip_global() ) {
		return;
	}
	$GLOBALS['prx_hf_printed']['f'] = true;
	prx_print_tpl( 'prx_footer_tpl' );
}

// Elementor Canvas pages.
add_action( 'elementor/page_templates/canvas/before_content', 'prx_print_header', 5 );
add_action( 'elementor/page_templates/canvas/after_content', 'prx_print_footer', 5 );
// All other pages (posts, archives, theme templates).
add_action( 'wp_body_open', 'prx_print_header', 5 );
add_action( 'wp_footer', 'prx_print_footer', 1 );

add_filter( 'body_class', function ( $c ) {
	if ( prx_global_enabled() && ! prx_skip_global() ) {
		$c[] = 'prx-global-hf';
		if ( ! is_page_template( 'elementor_canvas' ) ) {
			$c[] = 'prx-theme-page';
		}
	}
	return $c;
} );

// Browser tab titles: never add the tagline, so the homepage tab is just "PanRelief"
// (inner pages stay "Donate – PanRelief").
add_filter( 'document_title_parts', function ( $parts ) {
	unset( $parts['tagline'] );
	return $parts;
} );

// Flag JS support before first paint, so scroll scenes can reserve their full height up
// front (see "Scroll scenes" in panrelief.css) and the page never grows under the reader.
add_action( 'wp_head', function () {
	echo "<script>document.documentElement.classList.add('prx-js')</script>\n";
}, 1 );

// Hide the theme's own header/footer when ours is active, and make room for the fixed header.
add_action( 'wp_head', function () {
	if ( ! prx_global_enabled() || prx_skip_global() ) {
		return;
	}
	echo '<style id="prx-global-hf">body.prx-global-hf #site-header,body.prx-global-hf .site-header:not(.prx-header),body.prx-global-hf #site-footer,body.prx-global-hf .site-footer:not(.prx-footer),body.prx-global-hf #masthead,body.prx-global-hf #colophon{display:none!important}body.prx-theme-page{background:#FFFBEC}body.prx-theme-page #content,body.prx-theme-page .site-main,body.prx-theme-page main#content{padding-top:120px;padding-bottom:80px}body.prx-theme-page .site-main{max-width:820px;margin-left:auto;margin-right:auto;padding-left:24px;padding-right:24px;font-family:Figtree,system-ui,sans-serif;color:#3A2B1F}body.prx-theme-page .site-main h1,body.prx-theme-page .site-main .entry-title{font-family:Figtree,system-ui,sans-serif;font-weight:500;font-size:clamp(34px,4vw,56px);line-height:1.08;letter-spacing:-.02em;color:#3A2B1F}body.prx-theme-page .site-main a{color:#D14D7E}</style>';
}, 50 );

// Make sure our styles load on theme (non-Elementor) pages too.
add_action( 'wp_enqueue_scripts', function () {
	if ( prx_global_enabled() && ! prx_skip_global() ) {
		wp_enqueue_style( 'prx-widgets' );
		wp_enqueue_script( 'prx-widgets' );
		if ( class_exists( '\Elementor\Plugin' ) ) {
			foreach ( array( 'prx_header_tpl', 'prx_footer_tpl' ) as $o ) {
				$id = (int) get_option( $o );
				if ( $id && class_exists( '\Elementor\Core\Files\CSS\Post' ) ) {
					\Elementor\Core\Files\CSS\Post::create( $id )->enqueue();
				}
			}
		}
	}
}, 20 );

/* ---------------------------------------------------------------------
 * Contact form
 * ------------------------------------------------------------------- */
function prx_contact_form( $s, $wid ) {
	$sent  = isset( $_GET['prx_sent'] ) ? sanitize_key( $_GET['prx_sent'] ) : ''; // phpcs:ignore
	$topics = array_filter( array_map( 'trim', explode( "\n", (string) ( $s['topics'] ?? '' ) ) ) );
	if ( $sent === $wid ) {
		echo '<div class="prx-form__ok" role="status">' . prx_svg( 'check' ) . '<p>' . esc_html( $s['form_ok'] ) . '</p></div>'; // phpcs:ignore
		return;
	}
	if ( 'err' === $sent ) {
		echo '<p class="prx-form__err" role="alert">' . esc_html__( 'Sorry, something went wrong. Please check the fields and try again, or email us directly.', 'panrelief-widgets' ) . '</p>';
	}
	$back = remove_query_arg( 'prx_sent' );
	?>
	<form class="prx-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="prx_contact">
		<input type="hidden" name="prx_wid" value="<?php echo esc_attr( $wid ); ?>">
		<input type="hidden" name="prx_back" value="<?php echo esc_attr( $back ); ?>">
		<input type="hidden" name="prx_subject" value="<?php echo esc_attr( $s['form_subject'] ); ?>">
		<?php wp_nonce_field( 'prx_contact', 'prx_nonce' ); ?>
		<div class="prx-form__hp" aria-hidden="true"><label>Leave empty<input type="text" name="prx_website" tabindex="-1" autocomplete="off"></label></div>
		<div class="prx-form__row">
			<label><span><?php esc_html_e( 'Your name', 'panrelief-widgets' ); ?> *</span><input type="text" name="prx_name" required autocomplete="name"></label>
			<label><span><?php esc_html_e( 'Email', 'panrelief-widgets' ); ?> *</span><input type="email" name="prx_email" required autocomplete="email"></label>
		</div>
		<div class="prx-form__row">
			<label><span><?php esc_html_e( 'Phone', 'panrelief-widgets' ); ?></span><input type="tel" name="prx_phone" autocomplete="tel"></label>
			<?php if ( $topics ) : ?>
				<label><span><?php esc_html_e( 'Topic', 'panrelief-widgets' ); ?></span><select name="prx_topic"><?php foreach ( $topics as $t ) { echo '<option>' . esc_html( $t ) . '</option>'; } ?></select></label>
			<?php endif; ?>
		</div>
		<label><span><?php esc_html_e( 'Message', 'panrelief-widgets' ); ?> *</span><textarea name="prx_message" rows="5" required></textarea></label>
		<button type="submit" class="prx-btn prx-btn--rose prx-form__submit"><span><?php echo esc_html( $s['form_btn'] ); ?></span><?php echo prx_svg( 'arrow' ); // phpcs:ignore ?></button>
	</form>
	<?php
}

function prx_handle_contact() {
	$back = isset( $_POST['prx_back'] ) ? esc_url_raw( wp_unslash( $_POST['prx_back'] ) ) : home_url( '/' );
	$back = wp_validate_redirect( $back, home_url( '/' ) );
	$wid  = isset( $_POST['prx_wid'] ) ? sanitize_key( $_POST['prx_wid'] ) : '';
	$ok   = isset( $_POST['prx_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['prx_nonce'] ) ), 'prx_contact' );
	if ( ! empty( $_POST['prx_website'] ) ) { // honeypot
		wp_safe_redirect( add_query_arg( 'prx_sent', $wid, $back ) . '#prx-form-' . $wid );
		exit;
	}
	$name  = sanitize_text_field( wp_unslash( $_POST['prx_name'] ?? '' ) );
	$email = sanitize_email( wp_unslash( $_POST['prx_email'] ?? '' ) );
	$phone = sanitize_text_field( wp_unslash( $_POST['prx_phone'] ?? '' ) );
	$topic = sanitize_text_field( wp_unslash( $_POST['prx_topic'] ?? '' ) );
	$msg   = sanitize_textarea_field( wp_unslash( $_POST['prx_message'] ?? '' ) );
	$roles = isset( $_POST['prx_roles'] ) ? array_map( 'sanitize_text_field', (array) wp_unslash( $_POST['prx_roles'] ) ) : array();
	$note  = sanitize_textarea_field( wp_unslash( $_POST['prx_note'] ?? '' ) );
	if ( $roles ) {
		$msg .= "\n\nWants to help with: " . implode( ', ', $roles );
	}
	if ( $note ) {
		$msg .= "\n\nNote: " . $note;
	}
	$subj  = sanitize_text_field( wp_unslash( $_POST['prx_subject'] ?? 'Website message' ) );
	if ( ! $ok || ! $name || ! is_email( $email ) || ! $msg ) {
		wp_safe_redirect( add_query_arg( 'prx_sent', 'err', $back ) . '#prx-form-' . $wid );
		exit;
	}
	$to   = prx_opt( 'contact_email', get_option( 'admin_email' ) );
	$body = "Name: $name\nEmail: $email\nPhone: $phone\n" . ( $roles ? 'Availability' : 'Topic' ) . ": $topic\nPage: $back\n\n$msg\n";
	wp_mail( $to, $subj . ( $topic ? " – $topic" : '' ), $body, array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );
	wp_safe_redirect( add_query_arg( 'prx_sent', $wid, $back ) . '#prx-form-' . $wid );
	exit;
}
add_action( 'admin_post_prx_contact', 'prx_handle_contact' );

/* Newsletter sign-up (emailed to the site contact address) */
function prx_newsletter_form( $s, $wid ) {
	$sent = isset( $_GET['prx_sub'] ) ? sanitize_key( $_GET['prx_sub'] ) : ''; // phpcs:ignore
	if ( $sent === $wid ) {
		echo '<div class="prx-form__ok" role="status">' . prx_svg( 'check' ) . '<p>' . esc_html( $s['news_ok'] ) . '</p></div>'; // phpcs:ignore
		return;
	}
	?>
	<form class="prx-news__f" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="prx_news">
		<input type="hidden" name="prx_wid" value="<?php echo esc_attr( $wid ); ?>">
		<input type="hidden" name="prx_back" value="<?php echo esc_attr( remove_query_arg( 'prx_sub' ) ); ?>">
		<?php wp_nonce_field( 'prx_news', 'prx_nonce' ); ?>
		<div class="prx-form__hp" aria-hidden="true"><label>Leave empty<input type="text" name="prx_website" tabindex="-1" autocomplete="off"></label></div>
		<label class="screen-reader-text" for="prxn-n-<?php echo esc_attr( $wid ); ?>">Name</label>
		<input id="prxn-n-<?php echo esc_attr( $wid ); ?>" type="text" name="prx_name" placeholder="<?php esc_attr_e( 'Name*', 'panrelief-widgets' ); ?>" required autocomplete="name">
		<label class="screen-reader-text" for="prxn-e-<?php echo esc_attr( $wid ); ?>">Email</label>
		<input id="prxn-e-<?php echo esc_attr( $wid ); ?>" type="email" name="prx_email" placeholder="<?php esc_attr_e( 'Email*', 'panrelief-widgets' ); ?>" required autocomplete="email">
		<label class="prx-news__ok"><input type="checkbox" name="prx_ok" value="1" required> <span><?php echo esc_html( $s['news_consent'] ); ?></span></label>
		<button type="submit" class="prx-btn prx-btn--rose"><span><?php echo esc_html( $s['news_btn'] ); ?></span></button>
	</form>
	<?php
}

function prx_handle_news() {
	$back = isset( $_POST['prx_back'] ) ? esc_url_raw( wp_unslash( $_POST['prx_back'] ) ) : home_url( '/' );
	$back = wp_validate_redirect( $back, home_url( '/' ) );
	$wid  = isset( $_POST['prx_wid'] ) ? sanitize_key( $_POST['prx_wid'] ) : '';
	$ok   = isset( $_POST['prx_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['prx_nonce'] ) ), 'prx_news' );
	$name  = sanitize_text_field( wp_unslash( $_POST['prx_name'] ?? '' ) );
	$email = sanitize_email( wp_unslash( $_POST['prx_email'] ?? '' ) );
	if ( $ok && empty( $_POST['prx_website'] ) && $name && is_email( $email ) ) {
		$list   = (array) get_option( 'prx_subscribers', array() );
		$list[] = array( 'name' => $name, 'email' => $email, 'date' => current_time( 'mysql' ) );
		update_option( 'prx_subscribers', array_slice( $list, -5000 ), false );
		wp_mail( prx_opt( 'contact_email', get_option( 'admin_email' ) ), 'New newsletter sign-up', "Name: $name\nEmail: $email\n", array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );
	}
	wp_safe_redirect( add_query_arg( 'prx_sub', $wid, $back ) . '#prx-news-' . $wid );
	exit;
}
add_action( 'admin_post_prx_news', 'prx_handle_news' );
add_action( 'admin_post_nopriv_prx_news', 'prx_handle_news' );
add_action( 'admin_post_nopriv_prx_contact', 'prx_handle_contact' );

/* ---------------------------------------------------------------------
 * Admin page: Settings > PanRelief
 * ------------------------------------------------------------------- */
add_action( 'admin_menu', function () {
	add_options_page( 'PanRelief', 'PanRelief', 'manage_options', 'panrelief', 'prx_admin_page' );
} );

add_filter( 'plugin_action_links_' . plugin_basename( PRX_FILE ), function ( $l ) {
	array_unshift( $l, '<a href="' . esc_url( admin_url( 'options-general.php?page=panrelief' ) ) . '">Pages &amp; settings</a>' );
	return $l;
} );

function prx_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$msg = '';
	if ( isset( $_POST['prx_do'] ) && check_admin_referer( 'prx_admin' ) ) {
		if ( 'save' === $_POST['prx_do'] ) {
			$o                  = get_option( 'prx_settings', array() );
			$o['contact_email'] = sanitize_email( wp_unslash( $_POST['contact_email'] ?? '' ) );
			$o['global_hf']     = ! empty( $_POST['global_hf'] ) ? '1' : '0';
			$o['phone']         = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
			$o['linkedin']      = esc_url_raw( wp_unslash( $_POST['linkedin'] ?? '' ) );
			$o['instagram']     = esc_url_raw( wp_unslash( $_POST['instagram'] ?? '' ) );
			$o['pay_once']      = esc_url_raw( wp_unslash( $_POST['pay_once'] ?? '' ) );
			$o['pay_monthly']   = esc_url_raw( wp_unslash( $_POST['pay_monthly'] ?? '' ) );
			update_option( 'prx_settings', $o );
			$msg = 'Settings saved.';
		} elseif ( 'install' === $_POST['prx_do'] ) {
			$r   = prx_install_pages( ! empty( $_POST['overwrite'] ), ! empty( $_POST['front'] ), ! empty( $_POST['overwrite_home'] ) );
			$msg = sprintf( 'Done: %d pages created, %d updated, %d left as they were.', $r['created'], $r['updated'], $r['skipped'] );
		}
	}
	$pages = prx_pages_def();
	?>
	<div class="wrap">
		<h1>PanRelief – pages &amp; settings</h1>
		<?php if ( $msg ) : ?><div class="notice notice-success"><p><?php echo esc_html( $msg ); ?></p></div><?php endif; ?>
		<?php if ( ! did_action( 'elementor/loaded' ) ) : ?><div class="notice notice-error"><p>Elementor must be active.</p></div><?php endif; ?>

		<h2>1. Create the website pages</h2>
		<p>Creates every PanRelief page with its content (fully editable in Elementor), the global header &amp; footer, links them together and sets the Home page.</p>
		<form method="post">
			<?php wp_nonce_field( 'prx_admin' ); ?>
			<input type="hidden" name="prx_do" value="install">
			<p><label><input type="checkbox" name="front" value="1" checked> Use the PanRelief “Home” page as the website front page</label></p>
			<p><label><input type="checkbox" name="overwrite" value="1"> Overwrite the other pages that already exist (your edits on those pages will be replaced) – <b>Home is not touched</b></label></p>
			<p><label><input type="checkbox" name="overwrite_home" value="1"> Also overwrite the Home page</label></p>
			<?php submit_button( 'Create / update pages' ); ?>
		</form>
		<table class="widefat striped" style="max-width:720px">
			<thead><tr><th>Page</th><th>Status</th><th></th></tr></thead>
			<tbody>
			<?php foreach ( $pages as $slug => $p ) : $ex = get_page_by_path( $slug ); ?>
				<tr><td><?php echo esc_html( $p['title'] ); ?> <code>/<?php echo esc_html( $slug ); ?>/</code></td>
				<td><?php echo $ex ? esc_html( get_post_status( $ex ) ) : '—'; ?></td>
				<td><?php if ( $ex ) : ?><a href="<?php echo esc_url( get_permalink( $ex ) ); ?>" target="_blank">View</a> · <a href="<?php echo esc_url( admin_url( 'post.php?post=' . $ex->ID . '&action=elementor' ) ); ?>">Edit with Elementor</a><?php endif; ?></td></tr>
			<?php endforeach; ?>
			<?php foreach ( array( 'prx_header_tpl' => 'Header (global)', 'prx_footer_tpl' => 'Footer (global)' ) as $o => $t ) : $id = (int) get_option( $o ); ?>
				<tr><td><?php echo esc_html( $t ); ?></td><td><?php echo $id ? esc_html( get_post_status( $id ) ) : '—'; ?></td>
				<td><?php if ( $id ) : ?><a href="<?php echo esc_url( admin_url( 'post.php?post=' . $id . '&action=elementor' ) ); ?>">Edit with Elementor</a><?php endif; ?></td></tr>
			<?php endforeach; ?>
			</tbody>
		</table>

		<?php $subs = (array) get_option( 'prx_subscribers', array() ); if ( $subs ) : ?>
		<h2 style="margin-top:32px">Newsletter sign-ups (<?php echo count( $subs ); ?>)</h2>
		<textarea readonly rows="6" class="large-text code"><?php foreach ( array_reverse( $subs ) as $r ) { echo esc_textarea( $r['email'] . ', ' . $r['name'] . ', ' . $r['date'] ) . "\n"; } ?></textarea>
		<?php endif; ?>

		<h2 style="margin-top:32px">2. Settings</h2>
		<form method="post">
			<?php wp_nonce_field( 'prx_admin' ); ?>
			<input type="hidden" name="prx_do" value="save">
			<table class="form-table">
				<tr><th>Contact form messages go to</th><td><input type="email" class="regular-text" name="contact_email" value="<?php echo esc_attr( prx_opt( 'contact_email', get_option( 'admin_email' ) ) ); ?>"></td></tr>
				<tr><th>Phone number</th><td><input type="text" class="regular-text" name="phone" value="<?php echo esc_attr( prx_opt( 'phone' ) ); ?>" placeholder="+1 516 555 0123"><p class="description">Used by the phone icons in the menu and footer. Empty = the phone icon is hidden.</p></td></tr>
				<tr><th>LinkedIn page</th><td><input type="url" class="regular-text" name="linkedin" value="<?php echo esc_attr( prx_opt( 'linkedin' ) ); ?>" placeholder="https://www.linkedin.com/company/…"><p class="description">Empty = the LinkedIn icon is hidden.</p></td></tr>
				<tr><th>Instagram page</th><td><input type="url" class="regular-text" name="instagram" value="<?php echo esc_attr( prx_opt( 'instagram' ) ); ?>"></td></tr>
				<tr><th>Donation link – one-time</th><td><input type="url" class="large-text" name="pay_once" value="<?php echo esc_attr( prx_opt( 'pay_once' ) ); ?>" placeholder="https://donate.stripe.com/…"><p class="description">Stripe Payment Link (or PayPal / Givebutter / Zeffy). Add <code>{amount}</code> where the amount goes, if your provider supports it. Used by every Donate button and form.</p></td></tr>
				<tr><th>Donation link – monthly</th><td><input type="url" class="large-text" name="pay_monthly" value="<?php echo esc_attr( prx_opt( 'pay_monthly' ) ); ?>" placeholder="https://donate.stripe.com/…"><p class="description">Stripe Payment Link for a recurring (subscription) price. Empty = the one-time link is used.</p></td></tr>
				<tr><th>Global header &amp; footer</th><td><label><input type="checkbox" name="global_hf" value="1" <?php checked( '1', (string) prx_opt( 'global_hf', '1' ) ); ?>> Show the PanRelief header &amp; footer on every page</label><p class="description">Turn off only if you use Elementor Pro Theme Builder for header/footer instead.</p></td></tr>
			</table>
			<?php submit_button( 'Save settings' ); ?>
		</form>
	</div>
	<?php
}

/* ---------------------------------------------------------------------
 * Installer
 * ------------------------------------------------------------------- */
function prx_el_id() {
	return substr( md5( wp_generate_uuid4() ), 0, 7 );
}

function prx_el_tree( $widgets ) {
	$zero = array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true );
	$out  = array();
	foreach ( $widgets as $w ) {
		$out[] = array(
			'id'       => prx_el_id(),
			'elType'   => 'container',
			'isInner'  => false,
			'settings' => array(
				'content_width' => 'full',
				'padding'       => $zero,
				'margin'        => $zero,
				'flex_gap'      => array( 'unit' => 'px', 'size' => 0, 'column' => '0', 'row' => '0', 'isLinked' => true ),
			),
			'elements' => array(
				array(
					'id'         => prx_el_id(),
					'elType'     => 'widget',
					'widgetType' => $w[0],
					'isInner'    => false,
					'settings'   => isset( $w[1] ) ? $w[1] : array(),
					'elements'   => array(),
				),
			),
		);
	}
	return $out;
}

function prx_save_elementor( $post_id, $widgets, $template = 'elementor_canvas', $type = 'wp-page' ) {
	$data = prx_el_tree( $widgets );
	update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $post_id, '_elementor_template_type', $type );
	update_post_meta( $post_id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.25.0' );
	update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
	update_post_meta( $post_id, '_elementor_page_settings', array( 'hide_title' => 'yes' ) );
	if ( $template ) {
		update_post_meta( $post_id, '_wp_page_template', $template );
	}
	delete_post_meta( $post_id, '_elementor_css' );
}

/**
 * A page counts as "untouched" when it was made by this plugin and nobody has edited it since.
 */
function prx_page_untouched( $post ) {
	$data = (string) get_post_meta( $post->ID, '_elementor_data', true );
	if ( false === strpos( $data, '"widgetType":"prx-' ) ) {
		return false;
	}
	$ts = get_post_meta( $post->ID, '_prx_ts', true );
	if ( $ts ) {
		return $ts === $post->post_modified_gmt;
	}
	return $post->post_modified_gmt === $post->post_date_gmt;
}

/**
 * Keep payment links / shortcodes the admin already entered when a page is rebuilt.
 */
function prx_carry_settings( $old_json, $widgets ) {
	$keys  = array( 'pay_once', 'pay_monthly', 'shortcode' );
	$found = array();
	$walk  = function ( $els ) use ( &$walk, &$found, $keys ) {
		foreach ( (array) $els as $el ) {
			if ( isset( $el['widgetType'] ) && in_array( $el['widgetType'], array( 'prx-donate-form', 'prx-donate-page' ), true ) ) {
				foreach ( $keys as $k ) {
					if ( ! empty( $el['settings'][ $k ] ) && empty( $found[ $k ] ) ) {
						$found[ $k ] = $el['settings'][ $k ];
					}
				}
			}
			if ( ! empty( $el['elements'] ) ) {
				$walk( $el['elements'] );
			}
		}
	};
	$walk( json_decode( is_string( $old_json ) ? $old_json : '', true ) );
	if ( ! $found ) {
		return $widgets;
	}
	foreach ( $widgets as $i => $w ) {
		if ( in_array( $w[0], array( 'prx-donate-form', 'prx-donate-page' ), true ) ) {
			$widgets[ $i ][1] = array_merge( isset( $w[1] ) ? $w[1] : array(), $found );
		}
	}
	return $widgets;
}

/**
 * Pages the client asked to have rebuilt, once per release (old layout is kept in _prx_backup_data).
 */
function prx_forced_redesigns() {
	return array(
		'prx_redesign_150' => array( 'gap-map', 'donate', 'volunteer' ),
		'prx_redesign_152' => array( 'volunteer' ),
		'prx_redesign_153' => array( 'donate', 'contact-us' ),
		'prx_redesign_163' => array( 'contact-us' ),
	);
}

/** Walk Elementor data and call $fn on every widget of a type (by reference). */
function prx_el_walk( &$els, $type, $fn ) {
	$found = false;
	foreach ( $els as &$el ) {
		if ( isset( $el['widgetType'] ) && $type === $el['widgetType'] ) {
			$fn( $el );
			$found = true;
		}
		if ( ! empty( $el['elements'] ) && prx_el_walk( $el['elements'], $type, $fn ) ) {
			$found = true;
		}
	}
	unset( $el );
	return $found;
}

/** Index of the top-level block that holds a widget type, or -1. */
function prx_el_top_index( $els, $type ) {
	foreach ( $els as $i => $el ) {
		$one = array( $el );
		if ( prx_el_walk( $one, $type, function () {} ) ) {
			return $i;
		}
	}
	return -1;
}

/**
 * Iteration 6 (Dec 2026) changes made on pages the plugin does not overwrite:
 * Home gets the new gap-map stats + "What we've done" below it, About swaps the repeated
 * donate block for "What we've done". Only those widgets are touched; the rest of the page stays.
 */
function prx_migrate_153() {
	if ( get_option( 'prx_mig_153' ) ) {
		return;
	}
	update_option( 'prx_mig_153', 1 );

	// Contact page was set as the "Posts page", so it showed the blog (Archives / Hello world!).
	$contact = get_page_by_path( 'contact-us' );
	foreach ( array( 'page_for_posts' ) as $opt ) {
		$pid = (int) get_option( $opt );
		if ( $pid && ( ( $contact && $pid === $contact->ID ) || get_post_meta( $pid, '_prx_ts', true ) ) ) {
			update_option( $opt, 0 );
		}
	}
	// WordPress' sample post.
	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
	if ( $hello && 'publish' === $hello->post_status ) {
		wp_trash_post( $hello->ID );
	}
	$sample = get_page_by_path( 'sample-page' );
	if ( $sample && false === strpos( (string) get_post_meta( $sample->ID, '_elementor_data', true ), 'prx-' ) ) {
		wp_trash_post( $sample->ID );
	}
	$pp = get_page_by_path( 'privacy-policy' );
	if ( $pp && 'publish' === $pp->post_status ) {
		update_option( 'wp_page_for_privacy_policy', $pp->ID );
	}

	$impact = array(
		'id'       => prx_el_id(),
		'elType'   => 'widget',
		'widgetType' => 'prx-impact',
		'isInner'  => false,
		'settings' => array(),
		'elements' => array(),
	);

	// Home: gap-map numbers + button, then "What we've done" right below.
	$home = (int) get_option( 'page_on_front' );
	if ( ! $home ) {
		$hp   = get_page_by_path( 'home' );
		$home = $hp ? $hp->ID : 0;
	}
	if ( $home ) {
		$data = json_decode( (string) get_post_meta( $home, '_elementor_data', true ), true );
		if ( is_array( $data ) ) {
			update_post_meta( $home, '_prx_backup_data_153', wp_slash( wp_json_encode( $data ) ) );
			$ok = prx_el_walk( $data, 'prx-gap', function ( &$el ) {
				$el['settings']['stats'] = array(
					array( '_id' => prx_el_id(), 'number' => 175, 'suffix' => '', 'prefix' => '', 'label' => 'Long Island ZIP code<br>areas ranked by need' ),
					array( '_id' => prx_el_id(), 'number' => 290212, 'suffix' => '', 'prefix' => '', 'label' => '<strong>adults facing food insecurity</strong>', 'big' => 'yes' ),
					array( '_id' => prx_el_id(), 'number' => 412, 'suffix' => '', 'prefix' => '', 'label' => 'food pantries<br>mapped' ),
				);
				$el['settings']['btn_text'] = 'Explore the gap map';
				$el['settings']['btn_link'] = array( 'url' => home_url( '/gap-map/' ), 'is_external' => '', 'nofollow' => '' );
			} );
			$tmp = $data;
			if ( $ok && ! prx_el_walk( $tmp, 'prx-impact', function () {} ) ) {
				$at  = prx_el_top_index( $data, 'prx-gap' );
				$new = prx_el_tree( array( array( 'prx-impact' ) ) );
				array_splice( $data, $at + 1, 0, $new );
			}
			update_post_meta( $home, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
			delete_post_meta( $home, '_elementor_css' );
		}
	}

	// About: the homepage donate block is replaced by "What we've done".
	$about = get_page_by_path( 'about-us' );
	if ( $about ) {
		$data = json_decode( (string) get_post_meta( $about->ID, '_elementor_data', true ), true );
		if ( is_array( $data ) ) {
			$tmp = $data;
			if ( ! prx_el_walk( $tmp, 'prx-impact', function () {} ) ) {
				update_post_meta( $about->ID, '_prx_backup_data_153', wp_slash( wp_json_encode( $data ) ) );
				$swapped = prx_el_walk( $data, 'prx-donate', function ( &$el ) {
					$el['widgetType'] = 'prx-impact';
					$el['settings']   = array();
				} );
				if ( ! $swapped ) {
					$data = array_merge( $data, prx_el_tree( array( array( 'prx-impact' ) ) ) );
				}
				update_post_meta( $about->ID, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
				delete_post_meta( $about->ID, '_elementor_css' );
			}
		}
	}
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
}

function prx_install_pages( $overwrite = false, $front = true, $overwrite_home = false, $auto = false ) {
	$res = array( 'created' => 0, 'updated' => 0, 'skipped' => 0 );

	// Pretty permalinks are needed for /find-food/ style links.
	if ( '' === (string) get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		flush_rewrite_rules( false );
	}

	// Global header & footer templates.
	foreach ( array( 'prx_header_tpl' => array( 'PanRelief Header (global)', 'prx-header' ), 'prx_footer_tpl' => array( 'PanRelief Footer (global)', 'prx-footer' ) ) as $opt => $def ) {
		$id = (int) get_option( $opt );
		if ( ! $id || ! get_post( $id ) ) {
			$id = wp_insert_post( array( 'post_type' => 'elementor_library', 'post_status' => 'publish', 'post_title' => $def[0] ) );
			if ( $id && ! is_wp_error( $id ) ) {
				prx_save_elementor( $id, array( array( $def[1] ) ), '', 'section' );
				wp_set_object_terms( $id, 'section', 'elementor_library_type' );
				update_option( $opt, $id );
				$res['created']++;
			}
		} elseif ( $overwrite ) {
			prx_save_elementor( $id, array( array( $def[1] ) ), '', 'section' );
			$res['updated']++;
		}
	}

	foreach ( prx_pages_def() as $slug => $p ) {
		$ex = get_page_by_path( $slug );
		if ( $ex && 'trash' === $ex->post_status ) {
			$ex = null;
		}
		$empty_draft = $ex && 'publish' !== $ex->post_status && ! get_post_meta( $ex->ID, '_elementor_data', true );
		$is_home     = ( 'home' === $slug );
		// v1.5.0 redesign of these pages was requested by the client: replace them once (old layout is backed up).
		$force = false;
		foreach ( prx_forced_redesigns() as $opt => $slugs ) {
			if ( $auto && $ex && in_array( $slug, $slugs, true ) && ! get_option( $opt ) ) {
				$force = true;
			}
		}
		if ( 'privacy-policy' === $slug && $ex && 'publish' !== $ex->post_status ) {
			$force = true; // WordPress' unpublished sample privacy page
		}
		$may_replace = $empty_draft || $force
			|| ( $is_home ? $overwrite_home : ( $overwrite || ( $auto && $ex && prx_page_untouched( $ex ) ) ) );
		if ( $ex && ! $may_replace ) {
			$res['skipped']++;
			$id = $ex->ID;
		} else {
			$args = array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $p['title'], 'post_name' => $slug, 'post_content' => '' );
			if ( $ex ) {
				$old = get_post_meta( $ex->ID, '_elementor_data', true );
				if ( $old ) {
					update_post_meta( $ex->ID, '_prx_backup_data', wp_slash( $old ) );
					$p['widgets'] = prx_carry_settings( $old, $p['widgets'] );
				}
				$args['ID'] = $ex->ID;
				$id         = wp_update_post( $args );
				$res['updated']++;
			} else {
				$id = wp_insert_post( $args );
				$res['created']++;
			}
			if ( $id && ! is_wp_error( $id ) ) {
				prx_save_elementor( $id, $p['widgets'] );
				clean_post_cache( $id );
				update_post_meta( $id, '_prx_ts', get_post_field( 'post_modified_gmt', $id ) );
			}
		}
		if ( 'home' === $slug && $front && $id ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $id );
		}
	}

	foreach ( array_keys( prx_forced_redesigns() ) as $opt ) {
		update_option( $opt, 1 );
	}
	prx_migrate_153();

	// Pages that were removed from the site (moved to the Trash, can be restored).
	foreach ( array( 'find-food' ) as $gone ) {
		$old = get_page_by_path( $gone );
		if ( $old && 'trash' !== $old->post_status ) {
			if ( (int) get_option( 'page_on_front' ) !== (int) $old->ID ) {
				wp_trash_post( $old->ID );
			}
		}
	}

	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	update_option( 'prx_installed', PRX_VERSION );
	return $res;
}

// First run (fresh install or update from an older version): create missing pages automatically.
add_action( 'admin_init', function () {
	if ( PRX_VERSION !== get_option( 'prx_installed' ) && did_action( 'elementor/loaded' ) && current_user_can( 'manage_options' ) ) {
		$front = ( 'page' !== get_option( 'show_on_front' ) ) || ! get_option( 'page_on_front' );
		// New pages are created; pages made by the plugin that were never edited get the new version; Home and edited pages are kept.
		prx_install_pages( false, $front, false, true );
		set_transient( 'prx_installed_notice', 1, 120 );
	}
} );
add_action( 'admin_notices', function () {
	if ( get_transient( 'prx_installed_notice' ) ) {
		delete_transient( 'prx_installed_notice' );
		echo '<div class="notice notice-success is-dismissible"><p><strong>PanRelief ' . esc_html( PRX_VERSION ) . ':</strong> pages are up to date (Home and pages you edited were left as they are). <a href="' . esc_url( admin_url( 'options-general.php?page=panrelief' ) ) . '">See all pages</a> · <a href="' . esc_url( home_url( '/' ) ) . '" target="_blank">View site</a></p></div>';
	}
} );
