<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

class PRX_Donate_Widget extends PRX_Base_Widget {

	public function get_name() {
		return 'prx-donate';
	}

	public function get_title() {
		return 'PanRelief Donate Section';
	}

	public function get_icon() {
		return 'eicon-price-table';
	}

	protected function register_controls() {
		$W = '{{WRAPPER}} .prx';

		$this->start_controls_section( 's_copy', array( 'label' => 'Heading, text & buttons' ) );
		$this->text( 'title', 'Heading', 'You have the power to make a' );
		$this->text( 'title_hl', 'Highlighted word (end of heading)', 'difference' );
		$this->text( 'text', 'Text', 'Every dollar is sent where the gap map says it’s needed most. Help a Long Island family put food on the table today.', 'textarea' );
		$r = new Repeater();
		$r->add_control( 'text', array( 'label' => 'Text', 'type' => Controls_Manager::TEXT, 'default' => 'Donate', 'label_block' => true ) );
		$r->add_control( 'link', array( 'label' => 'Link', 'type' => Controls_Manager::URL, 'default' => array( 'url' => '#' ), 'dynamic' => array( 'active' => true ) ) );
		$r->add_control( 'style', array( 'label' => 'Style', 'type' => Controls_Manager::SELECT, 'default' => 'rose', 'options' => array( 'rose' => 'Pink (dark)', 'pink' => 'Pink (light)', 'dark' => 'Brown' ) ) );
		$r->add_control( 'icon', array( 'label' => 'Icon', 'type' => Controls_Manager::SELECT, 'default' => 'hand', 'options' => prx_icon_choices() ) );
		$this->add_control( 'buttons', array(
			'label'       => 'Buttons',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ text }}}',
			'default'     => array(
				array( 'text' => 'Make a single donation', 'link' => array( 'url' => self::u( '/donate/?type=single' ) ), 'style' => 'rose', 'icon' => 'hand' ),
				array( 'text' => 'Make a monthly donation', 'link' => array( 'url' => self::u( '/donate/?type=monthly' ) ), 'style' => 'dark', 'icon' => 'hand' ),
			),
		) );
		$this->add_control( 'flowers', array( 'label' => 'Flowers on the left edge', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes', 'separator' => 'before' ) );
		$this->end_controls_section();

		$this->start_controls_section( 's_card', array( 'label' => 'Where your money’s going' ) );
		$this->add_control( 'show_card', array( 'label' => 'Show card', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'card_type', array(
			'label'   => 'Card type',
			'type'    => Controls_Manager::SELECT,
			'default' => 'counter',
			'options' => array( 'counter' => 'Money raised counter', 'chart' => 'Where your money’s going (chart)' ),
		) );
		$this->text( 'cnt_title', 'Counter: title', 'Our latest drive', 'text', array( 'condition' => array( 'card_type' => 'counter' ) ) );
		$this->text( 'cnt_sub', 'Counter: line above the amount', 'Together, our community raised', 'text', array( 'condition' => array( 'card_type' => 'counter' ) ) );
		$this->add_control( 'cnt_amount', array( 'label' => 'Counter: amount raised', 'type' => Controls_Manager::NUMBER, 'default' => 12723, 'condition' => array( 'card_type' => 'counter' ) ) );
		$this->add_control( 'cnt_cur', array( 'label' => 'Counter: currency symbol', 'type' => Controls_Manager::TEXT, 'default' => '$', 'condition' => array( 'card_type' => 'counter' ) ) );
		$this->text( 'cnt_for', 'Counter: line under the amount (bold)', 'for families in Nizamuddin West, India', 'text', array( 'condition' => array( 'card_type' => 'counter' ) ) );
		$this->text( 'cnt_note', 'Counter: small line', 'our biggest drive yet', 'text', array( 'condition' => array( 'card_type' => 'counter' ) ) );
		$this->add_control( 'cnt_goal', array( 'label' => 'Counter: goal (0 = hide the bar)', 'type' => Controls_Manager::NUMBER, 'default' => 10000, 'condition' => array( 'card_type' => 'counter' ) ) );
		$this->text( 'cnt_goal_lbl', 'Counter: goal label', 'Goal:', 'text', array( 'condition' => array( 'card_type' => 'counter' ) ) );
		$this->text( 'cnt_pct_lbl', 'Counter: percent label', 'of goal', 'text', array( 'condition' => array( 'card_type' => 'counter' ) ) );
		$this->text( 'card_title', 'Card title', 'Where your money’s going' );
		$this->text( 'legend_title', 'Legend title', 'In every $1 we spend:' );
		$r = new Repeater();
		$r->add_control( 'value', array( 'label' => 'Percent', 'type' => Controls_Manager::NUMBER, 'default' => 10, 'min' => 0, 'max' => 100 ) );
		$r->add_control( 'label', array( 'label' => 'Label', 'type' => Controls_Manager::TEXTAREA, 'default' => '<b>10¢</b> on something', 'description' => 'Use <b>…</b> for bold.' ) );
		$r->add_control( 'color', array( 'label' => 'Colour', 'type' => Controls_Manager::COLOR, 'default' => '#E08FAA' ) );
		$r->add_control( 'shape', array( 'label' => 'Legend icon', 'type' => Controls_Manager::SELECT, 'default' => 'leaf', 'options' => array( 'leaf' => 'Leaf', 'star' => 'Star', 'chevron' => 'Chevron', 'dot' => 'Dot' ) ) );
		$this->add_control( 'chart', array(
			'label'       => 'Chart slices',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ value }}}%',
			'default'     => array(
				array( 'value' => 89, 'label' => '<b>89¢</b> on food and community programmes', 'color' => '#E08FAA', 'shape' => 'leaf' ),
				array( 'value' => 7, 'label' => '<b>7¢</b> on support costs', 'color' => '#B9D3EF', 'shape' => 'star' ),
				array( 'value' => 4, 'label' => '<b>4¢</b> on fundraising', 'color' => '#C94F7C', 'shape' => 'chevron' ),
			),
		) );
		$this->add_control( 'chart_icon', array( 'label' => 'Wheat icon in the middle', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->add_control( 'chart_anim', array( 'label' => 'Animate chart on scroll', 'type' => Controls_Manager::SWITCHER, 'default' => '', 'return_value' => 'yes' ) );
		$this->end_controls_section();

		$this->start_controls_section( 's_dyk', array( 'label' => 'Did you know?' ) );
		$this->add_control( 'show_dyk', array( 'label' => 'Show box', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'return_value' => 'yes' ) );
		$this->text( 'dyk_title', 'Title', 'Did you know?' );
		$r = new Repeater();
		$r->add_control( 'amount', array( 'label' => 'Amount', 'type' => Controls_Manager::TEXT, 'default' => '$10' ) );
		$r->add_control( 'text', array( 'label' => 'Text', 'type' => Controls_Manager::TEXTAREA, 'default' => 'could help a family' ) );
		$this->add_control( 'dyk', array(
			'label'       => 'Items',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $r->get_controls(),
			'title_field' => '{{{ amount }}}',
			'default'     => array(
				array( 'amount' => '$18', 'text' => 'could provide a family with a week of fresh fruit and vegetables' ),
				array( 'amount' => '$64', 'text' => 'could fund a hands-on nutrition and cooking class for local parents' ),
				array( 'amount' => '$182', 'text' => 'could stock a family’s pantry with staples for a whole month' ),
			),
		) );
		$this->end_controls_section();

		/* style */
		$this->start_controls_section( 'st_main', array( 'label' => 'Section', 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->color( 'c_bg', 'Background', '#F2D57C', array( '{{WRAPPER}} .prx-donate' => 'background-color: {{VALUE}}; --prx-sun: {{VALUE}};' ) );
		$this->color( 'c_diag', 'Diagonal light shape', 'rgba(255,240,180,0.55)', array( "$W .prx-donate__bg" => 'background: {{VALUE}};' ) );
		$this->color( 'c_title', 'Heading colour', '#3A2B1F', array( "$W .prx-donate__copy h2" => 'color: {{VALUE}};' ) );
		$this->color( 'c_hl', 'Highlighted word colour', '#D14D7E', array( "$W .prx-donate__copy h2 em" => 'color: {{VALUE}};' ) );
		$this->typo( 't_title', 'Heading typography', "$W .prx-donate__copy h2" );
		$this->color( 'c_text', 'Text colour', '#3A2B1F', array( "$W .prx-donate__copy p, $W .prx-dyk, $W .prx-donate__cardin" => 'color: {{VALUE}};' ) );
		$this->typo( 't_text', 'Text typography', "$W .prx-donate__copy p" );
		$this->add_responsive_control( 'pad', array(
			'label'      => 'Padding',
			'type'       => Controls_Manager::DIMENSIONS,
			'size_units' => array( 'px', 'em', 'vw' ),
			'selectors'  => array( '{{WRAPPER}} .prx-donate' => 'padding: {{TOP}}{{UNIT}} 0 {{BOTTOM}}{{UNIT}} 0;' ),
		) );
		$this->end_controls_section();

		$this->start_controls_section( 'st_btn', array( 'label' => 'Buttons', 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->color( 'c_rose', 'Pink (dark) button', '#D14D7E', array( "$W .prx-donate__btns .prx-btn--rose" => 'background: {{VALUE}};' ) );
		$this->color( 'c_pink', 'Pink (light) button', '#F48BA6', array( "$W .prx-donate__btns .prx-btn--pink" => 'background: {{VALUE}};' ) );
		$this->color( 'c_dark', 'Brown button', '#3A2B1F', array( "$W .prx-donate__btns .prx-btn--dark" => 'background: {{VALUE}};' ) );
		$this->typo( 't_btn', 'Typography', "$W .prx-donate__btns .prx-btn" );
		$this->end_controls_section();

		$this->start_controls_section( 'st_card', array( 'label' => 'Card & “Did you know?”', 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->color( 'c_card_frame', 'Card outer frame', '#FBEFC6', array( "$W .prx-donate__card" => 'background: {{VALUE}};' ) );
		$this->color( 'c_card_bg', 'Card background', '#FFFBEC', array( "$W .prx-donate__cardin" => 'background: {{VALUE}};' ) );
		$this->color( 'c_card_border', 'Card border', '#3A2B1F', array( "$W .prx-donate__cardin" => 'border-color: {{VALUE}};' ) );
		$this->typo( 't_card', 'Card title typography', "$W .prx-donate__cardin h3" );
		$this->color( 'c_track', 'Chart empty ring', '#F3E6C4', array( "$W .prx-donut .prx-track" => 'stroke: {{VALUE}};' ) );
		$this->color( 'c_dyk_border', '“Did you know?” border', '#D14D7E', array( "$W .prx-dyk" => 'border-color: {{VALUE}};' ) );
		$this->color( 'c_dyk_amount', 'Amount colour', '#D14D7E', array( "$W .prx-dyk b" => 'color: {{VALUE}};' ) );
		$this->typo( 't_dyk_amount', 'Amount typography', "$W .prx-dyk b" );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
		<section class="prx prx-donate" data-prx="donate" data-anim="<?php echo 'yes' === $s['chart_anim'] ? '1' : '0'; ?>">
			<div class="prx-donate__bg" aria-hidden="true"></div>
			<?php if ( 'yes' === $s['flowers'] ) : ?>
				<div class="prx-donate__flowers" aria-hidden="true"><?php echo prx_svg( 'cl_side' ); // phpcs:ignore ?></div>
			<?php endif; ?>
			<div class="prx-wrap">
				<div class="prx-donate__grid<?php echo 'yes' === $s['show_card'] ? '' : ' no-card'; ?>">
					<div class="prx-donate__copy">
						<h2><?php echo esc_html( $s['title'] ); ?><?php if ( '' !== $s['title_hl'] ) : ?> <em><?php echo esc_html( $s['title_hl'] ); ?></em><?php endif; ?></h2>
						<?php if ( '' !== $s['text'] ) : ?><p><?php echo esc_html( $s['text'] ); ?></p><?php endif; ?>
						<?php if ( ! empty( $s['buttons'] ) ) : ?>
							<div class="prx-donate__btns">
								<?php foreach ( $s['buttons'] as $b ) : ?>
									<a class="prx-btn prx-btn--<?php echo esc_attr( $b['style'] ); ?>"<?php echo prx_link_attrs( $b['link'] ); // phpcs:ignore ?>><?php echo 'none' !== $b['icon'] ? prx_svg( $b['icon'] ) : ''; // phpcs:ignore ?><span><?php echo esc_html( $b['text'] ); ?></span></a>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
					<?php if ( 'yes' === $s['show_card'] && 'chart' !== ( $s['card_type'] ?? 'counter' ) ) : ?>
						<?php
						$amt  = (float) $s['cnt_amount'];
						$goal = (float) $s['cnt_goal'];
						$pct  = $goal > 0 ? round( $amt / $goal * 100 ) : 0;
						$cur  = (string) $s['cnt_cur'];
						?>
						<div class="prx-donate__card prx-cnt">
							<div class="prx-donate__cardin prx-cnt__in">
								<span class="prx-cnt__fl1" aria-hidden="true"><i class="prx-k prx-k--leaf"></i><i class="prx-k prx-k--flower"></i></span>
								<span class="prx-cnt__fl2" aria-hidden="true"></span>
								<h3><?php echo esc_html( $s['cnt_title'] ); ?></h3>
								<?php if ( '' !== $s['cnt_sub'] ) : ?><p class="prx-cnt__sub"><?php echo esc_html( $s['cnt_sub'] ); ?></p><?php endif; ?>
								<p class="prx-cnt__amt"><sup><?php echo esc_html( $cur ); ?></sup><b data-count="<?php echo esc_attr( $amt ); ?>"><?php echo esc_html( number_format_i18n( $amt ) ); ?></b></p>
								<?php if ( '' !== $s['cnt_for'] ) : ?><p class="prx-cnt__for"><?php echo esc_html( $s['cnt_for'] ); ?></p><?php endif; ?>
								<?php if ( '' !== $s['cnt_note'] ) : ?><p class="prx-cnt__note"><?php echo esc_html( $s['cnt_note'] ); ?></p><?php endif; ?>
								<?php if ( $goal > 0 ) : ?>
									<div class="prx-cnt__bar" role="img" aria-label="<?php echo esc_attr( $pct . '% ' . $s['cnt_pct_lbl'] ); ?>"><span style="--w:<?php echo esc_attr( min( 100, $pct ) ); ?>%"></span></div>
									<div class="prx-cnt__meta"><span><?php echo esc_html( $s['cnt_goal_lbl'] . ' ' . $cur . number_format_i18n( $goal ) ); ?></span><span><?php echo esc_html( $pct . '% ' . $s['cnt_pct_lbl'] ); ?></span></div>
								<?php endif; ?>
							</div>
						</div>
					<?php elseif ( 'yes' === $s['show_card'] ) : ?>
						<div class="prx-donate__card">
							<div class="prx-donate__cardin">
								<h3><?php echo esc_html( $s['card_title'] ); ?></h3>
								<div class="prx-donate__chart">
									<div class="prx-donut">
										<svg viewBox="0 0 120 120" aria-hidden="true">
											<circle class="prx-track" cx="60" cy="60" r="44" fill="none" stroke="#F3E6C4" stroke-width="22"/>
											<?php
											$offset = 0;
											$C      = 2 * M_PI * 44;
											foreach ( (array) $s['chart'] as $sl ) {
												$v   = max( 0, min( 100, (float) $sl['value'] ) );
												$len = $C * $v / 100;
												printf(
													'<circle class="prx-seg" cx="60" cy="60" r="44" fill="none" stroke="%1$s" stroke-width="22" data-v="%2$s" data-o="%3$s" style="stroke-dasharray:%4$.2f %5$.2f;stroke-dashoffset:%6$.2f"/>',
													esc_attr( $sl['color'] ),
													esc_attr( $v ),
													esc_attr( $offset ),
													$len,
													$C - $len + 1,
													-$C * $offset / 100
												);
												$offset += $v;
											}
											?>
										</svg>
										<?php if ( 'yes' === $s['chart_icon'] ) : ?><span class="prx-donut__icon"><?php echo prx_svg( 'wheat' ); // phpcs:ignore ?></span><?php endif; ?>
									</div>
									<div class="prx-donate__legend">
										<?php if ( '' !== $s['legend_title'] ) : ?><p class="prx-legend__t"><?php echo esc_html( $s['legend_title'] ); ?></p><?php endif; ?>
										<ul>
											<?php foreach ( (array) $s['chart'] as $sl ) : ?>
												<li><i class="prx-k prx-k--<?php echo esc_attr( $sl['shape'] ); ?>" style="background:<?php echo esc_attr( $sl['color'] ); ?>"></i><span><?php echo prx_inline( $sl['label'] ); // phpcs:ignore ?></span></li>
											<?php endforeach; ?>
										</ul>
									</div>
								</div>
							</div>
						</div>
					<?php endif; ?>
				</div>
				<?php if ( 'yes' === $s['show_dyk'] && ! empty( $s['dyk'] ) ) : ?>
					<div class="prx-dyk">
						<h3><span><?php echo esc_html( $s['dyk_title'] ); ?></span></h3>
						<ul style="--prx-cols:<?php echo (int) count( $s['dyk'] ); ?>">
							<?php foreach ( $s['dyk'] as $d ) : ?>
								<li><b><?php echo esc_html( $d['amount'] ); ?></b><span><?php echo esc_html( $d['text'] ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
