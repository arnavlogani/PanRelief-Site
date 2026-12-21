<?php
/**
 * Page definitions used by the installer. Every page is built from PanRelief widgets,
 * so all text, images, links and colours stay editable in Elementor.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function prx_rows( $rows ) {
	foreach ( $rows as $i => $r ) {
		$rows[ $i ]['_id'] = substr( md5( wp_json_encode( $r ) . $i ), 0, 7 );
	}
	return $rows;
}

function prx_l( $path ) {
	if ( '' === $path ) {
		return array( 'url' => '', 'is_external' => '', 'nofollow' => '' );
	}
	return array( 'url' => ( 0 === strpos( $path, 'http' ) || 0 === strpos( $path, '#' ) || 0 === strpos( $path, 'mailto:' ) || 0 === strpos( $path, 'tel:' ) ) ? $path : home_url( $path ), 'is_external' => '', 'nofollow' => '' );
}

function prx_btn( $text, $path, $style = 'rose', $icon = 'none' ) {
	return array( 'text' => $text, 'link' => prx_l( $path ), 'style' => $style, 'icon' => $icon );
}

function prx_img( $file ) {
	return array( 'url' => PRX_URL . 'assets/img/' . $file, 'id' => '' );
}

function prx_photo( $id ) {
	return array( 'url' => PRX_URL . 'assets/photos/full/' . $id . '.jpg', 'id' => '' );
}

function prx_gallery_items() {
	$caps = array(
		'Temple food drives' => 'Food drive at Asa’Mai Hindu Temple, Hicksville',
		'Island Harvest'     => 'Delivering donations with Island Harvest',
		'Community events'   => 'PanRelief at a community event',
	);
	$special = array(
		'p28' => 'The PanRelief gap map – food insecurity by ZIP code',
		'p65' => 'Recognized where our drives began – 2024',
		'p66' => 'Helping keep the shelves stocked with Island Harvest',
		'p67' => 'Two summers in Noida with the Om Foundation',
		'p15' => 'Receiving recognition from Island Harvest',
	);
	$list = json_decode( '{"p01": "Temple food drives", "p02": "Temple food drives", "p04": "Temple food drives", "p05": "Temple food drives", "p06": "Temple food drives", "p07": "Temple food drives", "p08": "Temple food drives", "p09": "Temple food drives", "p10": "Temple food drives", "p11": "Temple food drives", "p12": "Temple food drives", "p26": "Island Harvest", "p13": "Island Harvest", "p14": "Island Harvest", "p15": "Island Harvest", "p16": "Island Harvest", "p17": "Island Harvest", "p18": "Island Harvest", "p19": "Island Harvest", "p20": "Island Harvest", "p21": "Island Harvest", "p23": "Island Harvest", "p24": "Island Harvest", "p25": "Island Harvest", "p29": "Community events", "p30": "Community events", "p31": "Community events", "p32": "Community events", "p33": "Community events", "p34": "Community events", "p35": "Community events", "p36": "Community events", "p37": "Community events", "p38": "Community events", "p39": "Community events", "p40": "Community events", "p41": "Community events", "p42": "Community events", "p43": "Community events", "p44": "Community events", "p45": "Community events", "p46": "Community events", "p47": "Community events", "p48": "Community events", "p49": "Community events", "p50": "Community events", "p51": "Community events", "p52": "Community events", "p53": "Community events", "p54": "Community events", "p55": "Community events", "p56": "Community events", "p57": "Community events", "p58": "Community events", "p59": "Community events", "p60": "Community events", "p61": "Community events", "p62": "Community events", "p28": "Highlights", "p65": "Highlights", "p66": "Highlights", "p67": "Highlights"}', true );
	$order = array( 'Temple food drives', 'Island Harvest', 'Community events', 'Highlights' );
	$out = array();
	foreach ( $order as $c ) {
		foreach ( $list as $id => $cat ) {
			if ( $cat !== $c ) {
				continue;
			}
			$out[] = array( 'image' => prx_photo( $id ), 'caption' => isset( $special[ $id ] ) ? $special[ $id ] : ( isset( $caps[ $c ] ) ? $caps[ $c ] : '' ), 'cat' => $c );
		}
	}
	return prx_rows( $out );
}

function prx_pages_def() {
	$cta_help = array( 'prx-cta', array(
		'title'    => 'Ready to help a',
		'title_hl' => 'neighbour?',
		'intro'    => 'Every can, every hour and every dollar goes where the gap map says it’s needed most.',
		'buttons'  => prx_rows( array( prx_btn( 'Donate', '/donate/', 'rose', 'hand' ), prx_btn( 'Volunteer', '/volunteer/', 'dark' ) ) ),
		'bg'       => 'cream',
		'box'      => 'sun',
	) );

	return array(

		/* ------------------------------------------------ HOME */
		'home' => array(
			'title'   => 'Home',
			'widgets' => array( array( 'prx-hero' ), array( 'prx-gap' ), array( 'prx-impact' ), array( 'prx-donate' ) ),
		),

		/* ------------------------------------------------ ABOUT */
		'about-us' => array(
			'title'   => 'About us',
			'widgets' => array(
				array( 'prx-story', array(
					'eyebrow'  => 'About us',
					'title'    => 'Why',
					'title_hl' => 'PanRelief?',
					'intro'    => '<p>On Long Island, hunger is hidden in plain sight. Some neighborhoods have plenty of food support while others, often just a few miles away, have almost none.</p><p>The key to closing that gap is knowing exactly where it is.</p>',
					'image'    => prx_photo( 'p70' ),
					'split'    => '<p>PanRelief is a community food pantry that uses data to find the neighborhoods with the <strong>most need</strong> and the <strong>least supply</strong>, and gets <strong>food there first</strong>.</p><p>We run <strong>food drives</strong> and partner with <strong>local volunteers</strong> so every donation goes where the gap map says it’s <strong>needed most</strong>.</p>',
					'poster'   => prx_photo( 'p71' ),
					'video'    => '',
					'close_title'    => 'Why',
					'close_title_hl' => 'PanRelief?',
					'closing'  => '<p>We started in <strong>March 2020</strong>, leaving groceries at neighbors’ doors during the pandemic. Our first drive was held on the steps of <strong>Asa’Mai Hindu Temple</strong> in Hicksville; since then we’ve run <strong>10+ drives</strong>, delivered <strong>4,380 pounds of food</strong>, and raised <strong>$12,723</strong>.</p><p>With <strong>20+ volunteers</strong> and a <strong>ZIP-code-level gap map</strong>, we’re building a data-driven way to make sure help reaches every Long Island neighborhood.</p>',
					'show_news' => '',
				) ),
				array( 'prx-team' ),
				array( 'prx-newsletter' ),
				array( 'prx-impact' ),
			),
		),

		/* ------------------------------------------------ GAP MAP (migrated from the gap map repo) */
		'gap-map' => array(
			'title'   => 'Gap Map',
			'widgets' => array(
				array( 'prx-gap-map' ),
				array( 'prx-cta', array(
					'title'    => 'Help close the',
					'title_hl' => 'gap',
					'intro'    => 'Your gift or your time goes straight to the communities the map says need it most.',
					'buttons'  => prx_rows( array( prx_btn( 'Donate', '/donate/', 'rose', 'hand' ), prx_btn( 'Volunteer', '/volunteer/', 'dark' ) ) ),
					'bg'       => 'cream',
					'box'      => 'sun',
				) ),
			),
		),

		/* ------------------------------------------------ VOLUNTEER (client redesign, volunteer.zip) */
		'volunteer' => array(
			'title'   => 'Volunteer',
			'widgets' => array(
				array( 'prx-volunteer-full' ),
			),
		),

		/* ------------------------------------------------ DONATE (client redesign, repo donate/) */
		'donate' => array(
			'title'   => 'Donate',
			'widgets' => array(
				array( 'prx-donate-full' ),
			),
		),

		/* ------------------------------------------------ WHAT'S NEW */
		'whats-new' => array(
			'title'   => 'What’s new?',
			'widgets' => array(
				array( 'prx-page-hero', array(
					'eyebrow'  => 'What’s new?',
					'title'    => 'News &',
					'title_hl' => 'stories',
					'intro'    => 'Updates from PanRelief and the communities we serve.',
				) ),
				array( 'prx-posts', array( 'title' => '', 'title_hl' => '', 'count' => 9, 'bg' => 'white' ) ),
				array( 'prx-cta', array(
					'title'    => 'Have a story to',
					'title_hl' => 'share?',
					'intro'    => 'Tell us about a food drive, a partnership or a neighbour who made a difference.',
					'buttons'  => prx_rows( array( prx_btn( 'Contact us', '/contact-us/', 'rose' ) ) ),
					'bg'       => 'cream',
					'box'      => 'sun',
				) ),
			),
		),

		/* ------------------------------------------------ FAQS */
		'faqs' => array(
			'title'   => 'FAQs',
			'widgets' => array(
				array( 'prx-page-hero', array(
					'eyebrow'  => 'FAQs',
					'title'    => 'Frequently asked',
					'title_hl' => 'questions',
					'intro'    => 'Can’t find your answer? Get in touch and we’ll help.',
					'buttons'  => prx_rows( array( prx_btn( 'Contact us', '/contact-us/', 'rose' ) ) ),
				) ),
				array( 'prx-faq', array(
					'title'    => '',
					'title_hl' => '',
					'intro'    => '',
					'buttons'  => array(),
					'side'     => 'stack',
					'items'    => prx_rows( array(
						array( 'q' => 'What is PanRelief?', 'a' => '<p>PanRelief is a Long Island community food pantry that uses data to find the neighbourhoods with the most need and the least supply, and gets food there first.</p>' ),
						array( 'q' => 'What is the gap map?', 'a' => '<p>The gap map compares need with the food support already available, ZIP code by ZIP code. Seven need indicators, weighted with what residents tell us, show where the gap is widest. <a href="' . esc_url( home_url( '/gap-map/' ) ) . '">Learn more</a>.</p>' ),
						array( 'q' => 'How does PanRelief decide where food goes?', 'a' => '<p>We follow our <a href="' . esc_url( home_url( '/gap-map/' ) ) . '">gap map</a>: the ZIP codes where need is highest and food support is lowest get food first. If you need food today, dial 211 for free, confidential help.</p>' ),
						array( 'q' => 'How can I help?', 'a' => '<p>You can <a href="' . esc_url( home_url( '/volunteer/' ) ) . '">volunteer</a>, run a food drive or <a href="' . esc_url( home_url( '/donate/' ) ) . '">make a donation</a>.</p>' ),
						array( 'q' => 'Where does my donation go?', 'a' => '<p>89¢ of every $1 we spend goes to food and community programmes, 7¢ to support costs and 4¢ to fundraising.</p>' ),
						array( 'q' => 'How do I contact you?', 'a' => '<p>Email <a href="mailto:panreliefofficial@gmail.com">panreliefofficial@gmail.com</a> or use the form on our <a href="' . esc_url( home_url( '/contact-us/' ) ) . '">contact page</a>.</p>' ),
					) ),
					'bg'       => 'white',
				) ),
				$cta_help,
			),
		),

		/* ------------------------------------------------ GALLERY */
		'gallery' => array(
			'title'   => 'Gallery',
			'widgets' => array(
				array( 'prx-page-hero', array(
					'eyebrow'  => 'Gallery',
					'title'    => 'Moments from',
					'title_hl' => 'our work',
					'intro'    => 'Food drives, deliveries and community events across Long Island. Click any photo to see it full size.',
				) ),
				array( 'prx-gallery', array(
					'title'    => '',
					'title_hl' => '',
					'items'    => prx_gallery_items(),
					'bg'       => 'white',
				) ),
				array( 'prx-cta', array(
					'title'    => 'Want to be in the next',
					'title_hl' => 'photo?',
					'intro'    => 'Join a food drive, volunteer with us or help us reach more families.',
					'buttons'  => prx_rows( array( prx_btn( 'Volunteer', '/volunteer/', 'rose', 'heart' ), prx_btn( 'Donate', '/donate/', 'dark', 'hand' ) ) ),
					'bg'       => 'cream',
					'box'      => 'sun',
				) ),
			),
		),

		/* ------------------------------------------------ CONTACT */
		'contact-us' => array(
			'title'   => 'Contact us',
			'widgets' => array(
				array( 'prx-page-hero', array(
					'eyebrow'  => 'Contact us',
					'title'    => 'Get in',
					'title_hl' => 'touch',
					'intro'    => '',
				) ),
				array( 'prx-contact', array(
					'title'    => 'We’d love to',
					'title_hl' => 'hear from you',
					'intro'    => 'Send us a message and our team will get back to you.',
					'details'  => prx_rows( array(
						array( 'icon' => 'soc_email', 'label' => 'Email', 'value' => 'panreliefofficial@gmail.com', 'link' => prx_l( 'mailto:panreliefofficial@gmail.com' ) ),
						array( 'icon' => 'pin', 'label' => 'Where we work', 'value' => 'Long Island, NY', 'link' => prx_l( '' ) ),
						array( 'icon' => 'soc_phone', 'label' => 'Phone', 'value' => '516-310-1466', 'link' => prx_l( 'tel:+15163101466' ) ),
					) ),
					'bg'       => 'white',
				) ),
			),
		),

		/* ------------------------------------------------ PRIVACY POLICY */
		'privacy-policy' => array(
			'title'   => 'Privacy Policy',
			'widgets' => array(
				array( 'prx-page-hero', array(
					'eyebrow'  => 'Legal',
					'title'    => 'Privacy',
					'title_hl' => 'policy',
					'intro'    => 'How PanRelief collects, uses and protects your information.',
				) ),
				array( 'prx-richtext', array(
					'body' => '<p><em>Last updated: December 2026</em></p>'
						. '<h2>Who we are</h2><p>PanRelief is a registered 501(c)(3) nonprofit food pantry serving Long Island, New York (EIN 93-4716020). You can reach us at <a href="mailto:panreliefofficial@gmail.com">panreliefofficial@gmail.com</a>.</p>'
						. '<h2>What we collect</h2><p>We only collect what you choose to send us: your name, email address, phone number and message when you use our contact or volunteer forms, and your name and email address when you join our newsletter.</p>'
						. '<h2>Donations</h2><p>Donations are processed by our payment provider (for example Stripe). We never see or store your full card details. The provider shares your name, email and the amount with us so we can thank you and send a receipt.</p>'
						. '<h2>How we use it</h2><p>We use your information only to reply to you, to organize volunteers and food drives, to send newsletters you asked for and to keep donation records required by law. We never sell or rent your information.</p>'
						. '<h2>Cookies</h2><p>Our website uses only the cookies it needs to work. We do not use advertising cookies.</p>'
						. '<h2>Your choices</h2><p>You can unsubscribe from our emails at any time, or ask us to see, correct or delete the information we hold about you by emailing <a href="mailto:panreliefofficial@gmail.com">panreliefofficial@gmail.com</a>.</p>',
				) ),
			),
		),

		/* ------------------------------------------------ MEDIA */
		'media' => array(
			'title'   => 'Media',
			'widgets' => array(
				array( 'prx-page-hero', array(
					'eyebrow'  => 'Media',
					'title'    => 'Media &',
					'title_hl' => 'press',
					'intro'    => 'Resources for journalists and partners writing about PanRelief.',
				) ),
				array( 'prx-cards', array(
					'title'    => 'Press',
					'title_hl' => 'resources',
					'cols'     => '3',
					'cols_mobile' => '1',
					'items'    => prx_rows( array(
						array( 'icon' => 'flower', 'title' => 'Logo & brand', 'text' => 'Our logo files and brand colours for print and online use.', 'link_text' => 'Request the press kit', 'link' => prx_l( '/contact-us/' ) ),
						array( 'icon' => 'leaf', 'title' => 'Fact sheet', 'text' => 'Key facts and figures about PanRelief and the gap map.', 'link_text' => 'Ask for the fact sheet', 'link' => prx_l( '/contact-us/' ) ),
						array( 'icon' => 'star', 'title' => 'Photos', 'text' => 'Photos from our food drives, deliveries and community events.', 'link_text' => 'Open the gallery', 'link' => prx_l( '/gallery/' ) ),
					) ),
					'bg'       => 'white',
				) ),
				array( 'prx-split', array(
					'title'    => 'Media',
					'title_hl' => 'enquiries',
					'body'     => '<p>For interviews, comment or more information about PanRelief and the gap map, please get in touch with our team.</p>',
					'buttons'  => prx_rows( array( prx_btn( 'Contact us', '/contact-us/', 'rose' ), prx_btn( 'View photo gallery', '/gallery/', 'line', 'arrow' ) ) ),
					'image'    => prx_photo( 'p05' ),
					'shape'    => 'rounded',
					'side'     => 'left',
					'bg'       => 'cream',
				) ),
				array( 'prx-posts', array( 'title' => 'In the', 'title_hl' => 'news', 'count' => 3, 'paged' => '', 'bg' => 'white' ) ),
			),
		),
	);
}
