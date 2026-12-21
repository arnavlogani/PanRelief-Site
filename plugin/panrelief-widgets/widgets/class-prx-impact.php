<?php
/**
 * "What we've done" – dark impact section with a photo collage behind five stat cards
 * (food delivered, biggest drive, volunteers, food drives, students served).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

class PRX_Impact_Widget extends PRX_Base_Widget {
	public function get_name() { return 'prx-impact'; }
	public function get_title() { return 'PanRelief What We’ve Done'; }
	public function get_icon() { return 'eicon-counter'; }

	protected function register_controls() {
		$this->start_controls_section( 's_h', array( 'label' => 'Heading' ) );
		$this->text( 'eyebrow', 'Small label', 'Since March 2020' );
		$this->text( 'title', 'Heading', 'What we’ve' );
		$this->text( 'title_hl', 'Highlighted word', 'done' );
		$this->add_control( 'photos', array( 'label' => 'Background photos (empty = drive photos)', 'type' => Controls_Manager::GALLERY, 'default' => array() ) );
		$this->end_controls_section();

		$this->start_controls_section( 's_f', array( 'label' => 'Card 1 – Food delivered' ) );
		$this->text( 'f_label', 'Label', 'Food delivered' );
		$this->add_control( 'f_num', array( 'label' => 'Number', 'type' => Controls_Manager::NUMBER, 'default' => 4380 ) );
		$this->text( 'f_unit', 'Unit', 'lbs' );
		$this->text( 'f_text', 'Text (use <strong> for bold)', 'That’s over <strong>2 tons</strong> of food for Long Island families.', 'textarea' );
		$this->add_control( 'f_per', array( 'label' => 'One can icon = how many', 'type' => Controls_Manager::NUMBER, 'default' => 100 ) );
		$this->text( 'f_key', 'Icon legend', '= about 100 lbs' );
		$this->end_controls_section();

		$this->start_controls_section( 's_d', array( 'label' => 'Card 2 – Biggest drive' ) );
		$this->text( 'd_label', 'Label', 'Our biggest drive raised' );
		$this->add_control( 'd_num', array( 'label' => 'Amount raised', 'type' => Controls_Manager::NUMBER, 'default' => 12723 ) );
		$this->add_control( 'd_goal', array( 'label' => 'Goal', 'type' => Controls_Manager::NUMBER, 'default' => 10000 ) );
		$this->text( 'd_cur', 'Currency', '$' );
		$this->text( 'd_text', 'Text ({goal} = the goal)', 'for families in Nizamuddin West, India. Goal: {goal}.', 'textarea' );
		$this->end_controls_section();

		$this->start_controls_section( 's_v', array( 'label' => 'Card 3 – Volunteers' ) );
		$this->text( 'v_label', 'Label', 'Volunteers' );
		$this->add_control( 'v_num', array( 'label' => 'Number', 'type' => Controls_Manager::NUMBER, 'default' => 20 ) );
		$this->text( 'v_suf', 'Suffix', '+' );
		$this->text( 'v_text', 'Text', 'sorting, packing and delivering' );
		$this->end_controls_section();

		$this->start_controls_section( 's_r', array( 'label' => 'Card 4 – Food drives' ) );
		$this->text( 'r_label', 'Label', 'Food drives' );
		$this->add_control( 'r_num', array( 'label' => 'Number', 'type' => Controls_Manager::NUMBER, 'default' => 10 ) );
		$this->text( 'r_suf', 'Suffix', '+' );
		$this->text( 'r_text', 'Text', 'starting at Asa’Mai Hindu Temple in Hicksville' );
		$this->end_controls_section();

		$this->start_controls_section( 's_s', array( 'label' => 'Card 5 – Students served' ) );
		$this->text( 's_label', 'Label', 'Students served' );
		$this->add_control( 's_num', array( 'label' => 'Number', 'type' => Controls_Manager::NUMBER, 'default' => 375 ) );
		$this->text( 's_suf', 'Suffix', '+' );
		$this->text( 's_text', 'Text', 'in Noida, India' );
		$this->end_controls_section();

		$this->start_controls_section( 'st', array( 'label' => 'Colours', 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->color( 'c_bg', 'Background', '#2E2118', array( '{{WRAPPER}} .prx.prx-impact' => 'background-color: {{VALUE}};' ) );
		$this->color( 'c_h', 'Heading', '#FFFFFF', array( '{{WRAPPER}} .prx .prx-impact__h' => 'color: {{VALUE}};' ) );
		$this->color( 'c_hl', 'Highlighted word', '#F48BA6', array( '{{WRAPPER}} .prx .prx-impact__h em' => 'color: {{VALUE}};' ) );
		$this->typo( 't_h', 'Heading typography', '{{WRAPPER}} .prx .prx-impact__h' );
		$this->end_controls_section();
	}

	private static function num( $n, $suf = '', $pre = '' ) {
		$n = (float) $n;
		return '<span class="prx-impact__n">' . ( '' !== $pre ? '<sup class="is-pre">' . esc_html( $pre ) . '</sup>' : '' ) . '<b data-count="' . esc_attr( $n ) . '">' . esc_html( number_format_i18n( $n ) ) . '</b>' . ( '' !== $suf ? '<sup>' . esc_html( $suf ) . '</sup>' : '' ) . '</span>';
	}

	private static function can( $i ) {
		$c = array( '#C2406F', '#F2CF55', '#7A2448', '#A9C8EC' );
		$k = $c[ ( $i * 7 + intdiv( $i, 15 ) ) % 4 ];
		return '<i style="--d:' . ( $i * 18 ) . 'ms"><svg viewBox="0 0 20 26" aria-hidden="true"><rect x="2" y="3" width="16" height="21" rx="3" fill="' . $k . '"/><rect x="1" y="1" width="18" height="4" rx="2" fill="' . $k . '" opacity=".75"/><rect x="2" y="10" width="16" height="7" fill="#FFF9D9" opacity=".9"/><path d="M6 13.5q2-2 4 0t4 0" stroke="' . $k . '" stroke-width="1.4" fill="none"/></svg></i>';
	}

	private static function person( $i ) {
		$c = array( '#F2CF55', '#F48BA6', '#8DB3E2', '#FFF9D9', '#C2406F' );
		$k = $c[ ( $i * 3 + intdiv( $i, 7 ) ) % 5 ];
		return '<i style="--d:' . ( $i * 35 ) . 'ms"><svg viewBox="0 0 24 30" aria-hidden="true"><circle cx="12" cy="7" r="5.5" fill="' . $k . '"/><path d="M2 30v-6a10 10 0 0 1 20 0v6z" fill="' . $k . '"/></svg></i>';
	}

	protected function render() {
		$s      = $this->get_settings_for_display();
		$photos = array();
		foreach ( (array) $s['photos'] as $p ) {
			if ( ! empty( $p['url'] ) ) {
				$photos[] = $p['url'];
			}
		}
		if ( ! $photos ) {
			for ( $i = 1; $i <= 12; $i++ ) {
				$photos[] = PRX_URL . sprintf( 'assets/impact/bg%02d.jpg', $i );
			}
		}
		$cur   = $s['d_cur'];
		$raise = (float) $s['d_num'];
		$goal  = max( 1, (float) $s['d_goal'] );
		$pct   = (int) round( $raise / $goal * 100 );
		$cans  = max( 1, min( 80, (int) round( (float) $s['f_num'] / max( 1, (float) $s['f_per'] ) ) ) );
		$ppl   = max( 1, min( 40, (int) $s['v_num'] ) );
		$pins  = max( 2, min( 20, (int) $s['r_num'] ) );
		?>
		<section class="prx prx-impact" data-prx="impact">
			<div class="prx-impact__bg" aria-hidden="true">
				<div class="prx-impact__tiles">
					<?php for ( $i = 0; $i < 24; $i++ ) : ?>
						<span style="background-image:url('<?php echo esc_url( $photos[ $i % count( $photos ) ] ); ?>')"></span>
					<?php endfor; ?>
				</div>
			</div>
			<div class="prx-impact__fl prx-impact__fl--l" aria-hidden="true"><?php echo prx_svg( 'cl_left' ); // phpcs:ignore ?></div>
			<div class="prx-impact__fl prx-impact__fl--r" aria-hidden="true"><?php echo prx_svg( 'cl_right' ); // phpcs:ignore ?></div>
			<div class="prx-wrap prx-impact__in">
				<div class="prx-impact__head" data-rv>
					<?php if ( '' !== $s['eyebrow'] ) : ?><p class="prx-impact__eb"><?php echo esc_html( $s['eyebrow'] ); ?></p><?php endif; ?>
					<h2 class="prx-impact__h"><?php echo esc_html( $s['title'] ); ?> <em><?php echo esc_html( $s['title_hl'] ); ?></em></h2>
				</div>
				<div class="prx-impact__grid">
					<article class="prx-impact__c prx-impact__c--food" data-rv>
						<p class="prx-impact__lbl"><?php echo esc_html( $s['f_label'] ); ?></p>
						<p class="prx-impact__big"><?php echo self::num( $s['f_num'] ); // phpcs:ignore ?><span class="prx-impact__unit"><?php echo esc_html( $s['f_unit'] ); ?></span></p>
						<p class="prx-impact__txt"><?php echo prx_inline( $s['f_text'] ); // phpcs:ignore ?></p>
						<div class="prx-impact__cans" aria-hidden="true"><?php for ( $i = 0; $i < $cans; $i++ ) { echo self::can( $i ); } // phpcs:ignore ?></div>
						<?php if ( '' !== $s['f_key'] ) : ?><p class="prx-impact__key"><?php echo self::can( 0 ); // phpcs:ignore ?><span><?php echo esc_html( $s['f_key'] ); ?></span></p><?php endif; ?>
					</article>
					<article class="prx-impact__c prx-impact__c--drive" data-rv style="--rd:.08s">
						<div class="prx-impact__ring<?php echo $pct > 100 ? ' is-over' : ''; ?>" style="--p:<?php echo esc_attr( $pct > 100 ? min( 100, $pct - 100 ) : $pct ); ?>" aria-hidden="true">
							<svg viewBox="0 0 100 100"><circle cx="50" cy="50" r="43" class="bg"/><circle cx="50" cy="50" r="43" class="fg" pathLength="100"/></svg>
							<span><b><?php echo esc_html( $pct ); ?>%</b><small><?php esc_html_e( 'of goal', 'panrelief-widgets' ); ?></small></span>
						</div>
						<p class="prx-impact__lbl"><?php echo esc_html( $s['d_label'] ); ?></p>
						<p class="prx-impact__big"><?php echo self::num( $raise, '', $cur ); // phpcs:ignore ?></p>
						<p class="prx-impact__txt"><?php echo esc_html( str_replace( '{goal}', $cur . number_format_i18n( $goal ), $s['d_text'] ) ); ?></p>
					</article>
					<article class="prx-impact__c prx-impact__c--vol" data-rv style="--rd:.16s">
						<p class="prx-impact__lbl"><?php echo esc_html( $s['v_label'] ); ?></p>
						<p class="prx-impact__big"><?php echo self::num( $s['v_num'], $s['v_suf'] ); // phpcs:ignore ?></p>
						<div class="prx-impact__ppl" aria-hidden="true"><?php for ( $i = 0; $i < $ppl; $i++ ) { echo self::person( $i ); } // phpcs:ignore ?><i class="is-more" style="--d:<?php echo (int) ( $ppl * 35 ); ?>ms">+</i></div>
						<p class="prx-impact__txt"><?php echo esc_html( $s['v_text'] ); ?></p>
					</article>
					<article class="prx-impact__c prx-impact__c--drives" data-rv style="--rd:.1s">
						<p class="prx-impact__lbl"><?php echo esc_html( $s['r_label'] ); ?></p>
						<p class="prx-impact__big"><?php echo self::num( $s['r_num'], $s['r_suf'] ); // phpcs:ignore ?></p>
						<div class="prx-impact__route" aria-hidden="true">
							<svg viewBox="0 0 340 40" preserveAspectRatio="none"><path pathLength="100" d="M6 30 C 40 34, 50 18, 80 26 S 130 34, 160 22 S 210 10, 240 22 S 300 34, 334 24"/></svg>
							<div class="prx-impact__pins">
								<?php for ( $i = 0; $i < $pins; $i++ ) : $x = 2 + ( 96 * $i / ( $pins - 1 ) ); ?>
									<i style="left:<?php echo esc_attr( round( $x, 2 ) ); ?>%;top:62%;--d:<?php echo (int) ( 300 + $i * 90 ); ?>ms"><svg viewBox="0 0 16 20"><path d="M8 19.5s-6.5-6.4-6.5-11a6.5 6.5 0 0 1 13 0c0 4.6-6.5 11-6.5 11z" fill="#7A2448"/><circle cx="8" cy="8.2" r="2.4" fill="#F2CF55"/></svg></i>
								<?php endfor; ?>
							</div>
						</div>
						<p class="prx-impact__txt"><?php echo esc_html( $s['r_text'] ); ?></p>
					</article>
					<article class="prx-impact__c prx-impact__c--stu" data-rv style="--rd:.18s">
						<p class="prx-impact__lbl"><?php echo esc_html( $s['s_label'] ); ?></p>
						<p class="prx-impact__big"><?php echo self::num( $s['s_num'], $s['s_suf'] ); // phpcs:ignore ?></p>
						<p class="prx-impact__txt prx-impact__geo"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="12" cy="12" r="9.5"/><path d="M2.5 12h19M12 2.5c2.6 2.6 3.9 5.8 3.9 9.5S14.6 18.9 12 21.5C9.4 18.9 8.1 15.7 8.1 12S9.4 5.1 12 2.5z"/></svg><span><?php echo esc_html( $s['s_text'] ); ?></span></p>
					</article>
				</div>
			</div>
		</section>
		<?php
	}
}
