<?php
/**
 * Inline SVG icons and decorative flower clusters (original artwork).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function prx_svg( $name ) {
	static $svg = null;
	if ( null === $svg ) {
		$svg = array(
			'wheat' => <<<'SVG'
<svg viewBox="0 0 24 32" fill="currentColor" aria-hidden="true"><path d="M11.2 31.5V9.8h1.6v21.7z"/><path transform="translate(12 24) rotate(0)" d="M0 0C3 -1.5 5 -4.5 4.8 -8.2C1.8 -6.8 -.3 -3.6 0 0Z"/><path transform="translate(12 18) rotate(0)" d="M0 0C3 -1.5 5 -4.5 4.8 -8.2C1.8 -6.8 -.3 -3.6 0 0Z"/><path transform="translate(12 12) rotate(0)" d="M0 0C3 -1.5 5 -4.5 4.8 -8.2C1.8 -6.8 -.3 -3.6 0 0Z"/><path transform="translate(12 24) scale(-1 1)" d="M0 0C3 -1.5 5 -4.5 4.8 -8.2C1.8 -6.8 -.3 -3.6 0 0Z"/><path transform="translate(12 18) scale(-1 1)" d="M0 0C3 -1.5 5 -4.5 4.8 -8.2C1.8 -6.8 -.3 -3.6 0 0Z"/><path transform="translate(12 12) scale(-1 1)" d="M0 0C3 -1.5 5 -4.5 4.8 -8.2C1.8 -6.8 -.3 -3.6 0 0Z"/><path d="M12 0C14.2 2.4 14.2 6.4 12 9C9.8 6.4 9.8 2.4 12 0Z"/></svg>
SVG
,
			'search' => <<<'SVG'
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5L21 21"/></svg>
SVG
,
			'hand' => <<<'SVG'
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 14h3v7H2z"/><path d="M5 15.5h3.5l3.2 1.2a1.6 1.6 0 0 1-1 3L8 19.2"/><path d="M11.5 18.8l5.6-2.4a1.7 1.7 0 0 1 1.6 3L12 22H5"/><path d="M15.5 3.2c1-1.3 3.4-1.1 3.8.9.4 2-2.2 3.9-3.8 5.1-1.6-1.2-4.2-3.1-3.8-5.1.4-2 2.8-2.2 3.8-.9z"/></svg>
SVG
,
			'down' => <<<'SVG'
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v16M5 13l7 7 7-7"/></svg>
SVG
,
			'cl_left' => <<<'SVG'
<svg class="prx-cl prx-cl--bl" viewBox="0 0 420 360" aria-hidden="true" focusable="false"><g class="prx-fl" transform="translate(40 120) rotate(60)"><g class="prx-fl__in"><path fill="#F48BA6" d="M0 -45.0 C 27.9 -20.25 27.9 20.25 0 45.0 C -27.9 20.25 -27.9 -20.25 0 -45.0Z"/></g></g><g class="prx-fl" transform="translate(70 40) rotate(15)"><g class="prx-fl__in"><g fill="#F6CF4E"><path transform="rotate(0)" d="M0 0 C 16.56 -11.5 15.18 -34.5 0 -46 C -15.18 -34.5 -16.56 -11.5 0 0Z"/><path transform="rotate(90)" d="M0 0 C 16.56 -11.5 15.18 -34.5 0 -46 C -15.18 -34.5 -16.56 -11.5 0 0Z"/><path transform="rotate(180)" d="M0 0 C 16.56 -11.5 15.18 -34.5 0 -46 C -15.18 -34.5 -16.56 -11.5 0 0Z"/><path transform="rotate(270)" d="M0 0 C 16.56 -11.5 15.18 -34.5 0 -46 C -15.18 -34.5 -16.56 -11.5 0 0Z"/></g></g></g><g class="prx-fl" transform="translate(60 205) rotate(-8)"><g class="prx-fl__in"><ellipse fill="#FFF4D6" rx="54.0" ry="27.0"/><path d="M-37.8 0 Q0 -10.799999999999999 37.8 0" fill="none" stroke="#3A2B1F" stroke-width="5.4" stroke-linecap="round" opacity=".55"/></g></g><g class="prx-fl" transform="translate(20 290) rotate(-30)"><g class="prx-fl__in"><path fill="#D14D7E" d="M0 -45.0 C 27.9 -20.25 27.9 20.25 0 45.0 C -27.9 20.25 -27.9 -20.25 0 -45.0Z"/></g></g><g class="prx-fl" transform="translate(170 170) rotate(25)"><g class="prx-fl__in"><g fill="#F6CF4E"><path transform="rotate(0)" d="M0 0 C 21.599999999999998 -15.0 19.8 -45.0 0 -60 C -19.8 -45.0 -21.599999999999998 -15.0 0 0Z"/><path transform="rotate(90)" d="M0 0 C 21.599999999999998 -15.0 19.8 -45.0 0 -60 C -19.8 -45.0 -21.599999999999998 -15.0 0 0Z"/><path transform="rotate(180)" d="M0 0 C 21.599999999999998 -15.0 19.8 -45.0 0 -60 C -19.8 -45.0 -21.599999999999998 -15.0 0 0Z"/><path transform="rotate(270)" d="M0 0 C 21.599999999999998 -15.0 19.8 -45.0 0 -60 C -19.8 -45.0 -21.599999999999998 -15.0 0 0Z"/></g></g></g><g class="prx-fl" transform="translate(150 285) rotate(-15)"><g class="prx-fl__in"><ellipse fill="#FFFDF6" opacity=".9" cx="-12.6" cy="-26.6" rx="15.4" ry="9.8" transform="rotate(-30)"/><ellipse fill="#FFFDF6" opacity=".9" cx="12.6" cy="-26.6" rx="15.4" ry="9.8" transform="rotate(30)"/><ellipse fill="#F48BA6" rx="18.2" ry="29.4"/><path d="M-17.5 -5.6000000000000005 H17.5 M-16.8 8.4 H16.8" stroke="#3A2B1F" stroke-width="4.9"/><circle fill="#F48BA6" cy="-35.0" r="9.8"/></g></g><g class="prx-fl" transform="translate(270 290) rotate(-65)"><g class="prx-fl__in"><path fill="#FFFDF6" d="M-54.0 0 Q-9.0 -28.8 34.2 0 Q-9.0 28.8 -54.0 0Z M27.0 0 L55.8 -21.599999999999998 L55.8 21.599999999999998Z"/><circle cx="-34.2" cy="-3.6" r="3.6" fill="#3A2B1F"/></g></g><g class="prx-fl" transform="translate(300 200) rotate(-90)"><g class="prx-fl__in"><path fill="#F6CF4E" d="M-30.0 -27.0 L0 -3.0 L30.0 -27.0 L30.0 3.0 L0 27.0 L-30.0 3.0Z"/></g></g><g class="prx-fl" transform="translate(380 300) rotate(30)"><g class="prx-fl__in"><path fill="#F48BA6" d="M0 -40.0 C 24.8 -18.0 24.8 18.0 0 40.0 C -24.8 18.0 -24.8 -18.0 0 -40.0Z"/></g></g><g class="prx-fl" transform="translate(120 90) rotate(10)"><g class="prx-fl__in"><g fill="#A9CBEF"><polygon points="0.0,-34.0 6.0,-6.0 34.0,0.0 6.0,6.0 0.0,34.0 -6.0,6.0 -34.0,0.0 -6.0,-6.0"/></g></g></g><g class="prx-fl" transform="translate(230 120) rotate(0)"><g class="prx-fl__in"><circle fill="#FFF4D6" r="8.0"/></g></g><g class="prx-fl" transform="translate(210 340) rotate(80)"><g class="prx-fl__in"><path fill="#FFF4D6" d="M0 -35.0 C 21.7 -15.75 21.7 15.75 0 35.0 C -21.7 15.75 -21.7 -15.75 0 -35.0Z"/></g></g></svg>
SVG
,
			'cl_right' => <<<'SVG'
<svg class="prx-cl prx-cl--br" viewBox="0 0 420 360" aria-hidden="true" focusable="false"><g class="prx-fl" transform="translate(380 120) rotate(-60)"><g class="prx-fl__in"><path fill="#F48BA6" d="M0 -45.0 C 27.9 -20.25 27.9 20.25 0 45.0 C -27.9 20.25 -27.9 -20.25 0 -45.0Z"/></g></g><g class="prx-fl" transform="translate(360 50) rotate(-10)"><g class="prx-fl__in"><g fill="#F6CF4E"><path transform="rotate(0)" d="M0 0 C 18.0 -12.5 16.5 -37.5 0 -50 C -16.5 -37.5 -18.0 -12.5 0 0Z"/><path transform="rotate(90)" d="M0 0 C 18.0 -12.5 16.5 -37.5 0 -50 C -16.5 -37.5 -18.0 -12.5 0 0Z"/><path transform="rotate(180)" d="M0 0 C 18.0 -12.5 16.5 -37.5 0 -50 C -16.5 -37.5 -18.0 -12.5 0 0Z"/><path transform="rotate(270)" d="M0 0 C 18.0 -12.5 16.5 -37.5 0 -50 C -16.5 -37.5 -18.0 -12.5 0 0Z"/></g></g></g><g class="prx-fl" transform="translate(360 205) rotate(8)"><g class="prx-fl__in"><ellipse fill="#FFF4D6" rx="54.0" ry="27.0"/><path d="M-37.8 0 Q0 -10.799999999999999 37.8 0" fill="none" stroke="#3A2B1F" stroke-width="5.4" stroke-linecap="round" opacity=".55"/></g></g><g class="prx-fl" transform="translate(395 280) rotate(30)"><g class="prx-fl__in"><path fill="#D14D7E" d="M0 -45.0 C 27.9 -20.25 27.9 20.25 0 45.0 C -27.9 20.25 -27.9 -20.25 0 -45.0Z"/></g></g><g class="prx-fl" transform="translate(250 170) rotate(-25)"><g class="prx-fl__in"><g fill="#F6CF4E"><path transform="rotate(0)" d="M0 0 C 21.599999999999998 -15.0 19.8 -45.0 0 -60 C -19.8 -45.0 -21.599999999999998 -15.0 0 0Z"/><path transform="rotate(90)" d="M0 0 C 21.599999999999998 -15.0 19.8 -45.0 0 -60 C -19.8 -45.0 -21.599999999999998 -15.0 0 0Z"/><path transform="rotate(180)" d="M0 0 C 21.599999999999998 -15.0 19.8 -45.0 0 -60 C -19.8 -45.0 -21.599999999999998 -15.0 0 0Z"/><path transform="rotate(270)" d="M0 0 C 21.599999999999998 -15.0 19.8 -45.0 0 -60 C -19.8 -45.0 -21.599999999999998 -15.0 0 0Z"/></g></g></g><g class="prx-fl" transform="translate(270 285) rotate(15)"><g class="prx-fl__in"><ellipse fill="#FFFDF6" opacity=".9" cx="-12.6" cy="-26.6" rx="15.4" ry="9.8" transform="rotate(-30)"/><ellipse fill="#FFFDF6" opacity=".9" cx="12.6" cy="-26.6" rx="15.4" ry="9.8" transform="rotate(30)"/><ellipse fill="#F48BA6" rx="18.2" ry="29.4"/><path d="M-17.5 -5.6000000000000005 H17.5 M-16.8 8.4 H16.8" stroke="#3A2B1F" stroke-width="4.9"/><circle fill="#F48BA6" cy="-35.0" r="9.8"/></g></g><g class="prx-fl" transform="translate(150 290) rotate(65)"><g class="prx-fl__in"><path fill="#FFFDF6" d="M-54.0 0 Q-9.0 -28.8 34.2 0 Q-9.0 28.8 -54.0 0Z M27.0 0 L55.8 -21.599999999999998 L55.8 21.599999999999998Z"/><circle cx="-34.2" cy="-3.6" r="3.6" fill="#3A2B1F"/></g></g><g class="prx-fl" transform="translate(120 200) rotate(90)"><g class="prx-fl__in"><path fill="#F6CF4E" d="M-30.0 -27.0 L0 -3.0 L30.0 -27.0 L30.0 3.0 L0 27.0 L-30.0 3.0Z"/></g></g><g class="prx-fl" transform="translate(40 300) rotate(-30)"><g class="prx-fl__in"><path fill="#F48BA6" d="M0 -40.0 C 24.8 -18.0 24.8 18.0 0 40.0 C -24.8 18.0 -24.8 -18.0 0 -40.0Z"/></g></g><g class="prx-fl" transform="translate(300 90) rotate(-10)"><g class="prx-fl__in"><g fill="#A9CBEF"><polygon points="0.0,-34.0 6.0,-6.0 34.0,0.0 6.0,6.0 0.0,34.0 -6.0,6.0 -34.0,0.0 -6.0,-6.0"/></g></g></g><g class="prx-fl" transform="translate(190 120) rotate(0)"><g class="prx-fl__in"><circle fill="#FFF4D6" r="8.0"/></g></g><g class="prx-fl" transform="translate(210 340) rotate(-80)"><g class="prx-fl__in"><path fill="#FFF4D6" d="M0 -35.0 C 21.7 -15.75 21.7 15.75 0 35.0 C -21.7 15.75 -21.7 -15.75 0 -35.0Z"/></g></g><g class="prx-fl" transform="translate(330 160) rotate(-10)"><g class="prx-fl__in"><path fill="#FFF4D6" d="M-77.0 0 Q0 -55.0 77.0 0 Q0 35.2 -77.0 0Z"/><circle cx="-28.6" cy="-3.3" r="11.0" fill="#3A2B1F" opacity=".7"/><circle cx="0.0" cy="-3.3" r="11.0" fill="#3A2B1F" opacity=".7"/><circle cx="28.6" cy="-3.3" r="11.0" fill="#3A2B1F" opacity=".7"/></g></g></svg>
SVG
,
			'cl_side' => <<<'SVG'
<svg class="prx-cl prx-cl--side" viewBox="0 0 150 340" aria-hidden="true" focusable="false"><g class="prx-fl" transform="translate(30 40) rotate(40)"><g class="prx-fl__in"><path fill="#D14D7E" d="M0 -35.0 C 21.7 -15.75 21.7 15.75 0 35.0 C -21.7 15.75 -21.7 -15.75 0 -35.0Z"/></g></g><g class="prx-fl" transform="translate(70 120) rotate(10)"><g class="prx-fl__in"><g fill="#F6CF4E"><path transform="rotate(0)" d="M0 0 C 15.839999999999998 -11.0 14.52 -33.0 0 -44 C -14.52 -33.0 -15.839999999999998 -11.0 0 0Z"/><path transform="rotate(90)" d="M0 0 C 15.839999999999998 -11.0 14.52 -33.0 0 -44 C -14.52 -33.0 -15.839999999999998 -11.0 0 0Z"/><path transform="rotate(180)" d="M0 0 C 15.839999999999998 -11.0 14.52 -33.0 0 -44 C -14.52 -33.0 -15.839999999999998 -11.0 0 0Z"/><path transform="rotate(270)" d="M0 0 C 15.839999999999998 -11.0 14.52 -33.0 0 -44 C -14.52 -33.0 -15.839999999999998 -11.0 0 0Z"/></g></g></g><g class="prx-fl" transform="translate(40 200) rotate(10)"><g class="prx-fl__in"><ellipse fill="#FFF4D6" rx="48.0" ry="24.0"/><path d="M-33.6 0 Q0 -9.6 33.6 0" fill="none" stroke="#3A2B1F" stroke-width="4.8" stroke-linecap="round" opacity=".55"/></g></g><g class="prx-fl" transform="translate(110 250) rotate(0)"><g class="prx-fl__in"><g fill="#A9CBEF"><polygon points="0.0,-30.0 5.3,-5.3 30.0,0.0 5.3,5.3 0.0,30.0 -5.3,5.3 -30.0,0.0 -5.3,-5.3"/></g></g></g><g class="prx-fl" transform="translate(30 300) rotate(-40)"><g class="prx-fl__in"><path fill="#F48BA6" d="M0 -35.0 C 21.7 -15.75 21.7 15.75 0 35.0 C -21.7 15.75 -21.7 -15.75 0 -35.0Z"/></g></g></svg>
SVG
,
			'cl_card' => <<<'SVG'
<svg class="prx-cl prx-cl--card" viewBox="0 0 290 120" aria-hidden="true" focusable="false"><g class="prx-fl" transform="translate(40 70) rotate(-60)"><g class="prx-fl__in"><path fill="#F48BA6" d="M0 -30.0 C 18.6 -13.5 18.6 13.5 0 30.0 C -18.6 13.5 -18.6 -13.5 0 -30.0Z"/></g></g><g class="prx-fl" transform="translate(95 55) rotate(10)"><g class="prx-fl__in"><g fill="#F6CF4E"><path transform="rotate(0)" d="M0 0 C 12.959999999999999 -9.0 11.879999999999999 -27.0 0 -36 C -11.879999999999999 -27.0 -12.959999999999999 -9.0 0 0Z"/><path transform="rotate(90)" d="M0 0 C 12.959999999999999 -9.0 11.879999999999999 -27.0 0 -36 C -11.879999999999999 -27.0 -12.959999999999999 -9.0 0 0Z"/><path transform="rotate(180)" d="M0 0 C 12.959999999999999 -9.0 11.879999999999999 -27.0 0 -36 C -11.879999999999999 -27.0 -12.959999999999999 -9.0 0 0Z"/><path transform="rotate(270)" d="M0 0 C 12.959999999999999 -9.0 11.879999999999999 -27.0 0 -36 C -11.879999999999999 -27.0 -12.959999999999999 -9.0 0 0Z"/></g></g></g><g class="prx-fl" transform="translate(150 40) rotate(0)"><g class="prx-fl__in"><g fill="#A9CBEF"><polygon points="0.0,-30.0 5.3,-5.3 30.0,0.0 5.3,5.3 0.0,30.0 -5.3,5.3 -30.0,0.0 -5.3,-5.3"/></g></g></g><g class="prx-fl" transform="translate(200 60) rotate(50)"><g class="prx-fl__in"><path fill="#D14D7E" d="M0 -32.0 C 19.84 -14.4 19.84 14.4 0 32.0 C -19.84 14.4 -19.84 -14.4 0 -32.0Z"/></g></g><g class="prx-fl" transform="translate(250 72) rotate(-15)"><g class="prx-fl__in"><g fill="#F6CF4E"><path transform="rotate(0)" d="M0 0 C 10.799999999999999 -7.5 9.9 -22.5 0 -30 C -9.9 -22.5 -10.799999999999999 -7.5 0 0Z"/><path transform="rotate(90)" d="M0 0 C 10.799999999999999 -7.5 9.9 -22.5 0 -30 C -9.9 -22.5 -10.799999999999999 -7.5 0 0Z"/><path transform="rotate(180)" d="M0 0 C 10.799999999999999 -7.5 9.9 -22.5 0 -30 C -9.9 -22.5 -10.799999999999999 -7.5 0 0Z"/><path transform="rotate(270)" d="M0 0 C 10.799999999999999 -7.5 9.9 -22.5 0 -30 C -9.9 -22.5 -10.799999999999999 -7.5 0 0Z"/></g></g></g><g class="prx-fl" transform="translate(120 92) rotate(90)"><g class="prx-fl__in"><path fill="#FFF4D6" d="M0 -22.0 C 13.64 -9.9 13.64 9.9 0 22.0 C -13.64 9.9 -13.64 -9.9 0 -22.0Z"/></g></g></svg>
SVG
,
			'cl_tab' => <<<'SVG'
<svg class="prx-cl prx-cl--tab" viewBox="0 0 360 120" aria-hidden="true" focusable="false"><g class="prx-fl" transform="translate(30 40) rotate(-40)"><g class="prx-fl__in"><path fill="#F48BA6" d="M0 -25.0 C 15.5 -11.25 15.5 11.25 0 25.0 C -15.5 11.25 -15.5 -11.25 0 -25.0Z"/></g></g><g class="prx-fl" transform="translate(70 70) rotate(0)"><g class="prx-fl__in"><g fill="#F6CF4E"><path transform="rotate(0)" d="M0 0 C 10.799999999999999 -7.5 9.9 -22.5 0 -30 C -9.9 -22.5 -10.799999999999999 -7.5 0 0Z"/><path transform="rotate(90)" d="M0 0 C 10.799999999999999 -7.5 9.9 -22.5 0 -30 C -9.9 -22.5 -10.799999999999999 -7.5 0 0Z"/><path transform="rotate(180)" d="M0 0 C 10.799999999999999 -7.5 9.9 -22.5 0 -30 C -9.9 -22.5 -10.799999999999999 -7.5 0 0Z"/><path transform="rotate(270)" d="M0 0 C 10.799999999999999 -7.5 9.9 -22.5 0 -30 C -9.9 -22.5 -10.799999999999999 -7.5 0 0Z"/></g></g></g><g class="prx-fl" transform="translate(110 30) rotate(0)"><g class="prx-fl__in"><g fill="#A9CBEF"><polygon points="0.0,-22.0 3.9,-3.9 22.0,0.0 3.9,3.9 0.0,22.0 -3.9,3.9 -22.0,0.0 -3.9,-3.9"/></g></g></g><g class="prx-fl" transform="translate(330 40) rotate(40)"><g class="prx-fl__in"><path fill="#D14D7E" d="M0 -25.0 C 15.5 -11.25 15.5 11.25 0 25.0 C -15.5 11.25 -15.5 -11.25 0 -25.0Z"/></g></g><g class="prx-fl" transform="translate(290 70) rotate(20)"><g class="prx-fl__in"><g fill="#F6CF4E"><path transform="rotate(0)" d="M0 0 C 10.799999999999999 -7.5 9.9 -22.5 0 -30 C -9.9 -22.5 -10.799999999999999 -7.5 0 0Z"/><path transform="rotate(90)" d="M0 0 C 10.799999999999999 -7.5 9.9 -22.5 0 -30 C -9.9 -22.5 -10.799999999999999 -7.5 0 0Z"/><path transform="rotate(180)" d="M0 0 C 10.799999999999999 -7.5 9.9 -22.5 0 -30 C -9.9 -22.5 -10.799999999999999 -7.5 0 0Z"/><path transform="rotate(270)" d="M0 0 C 10.799999999999999 -7.5 9.9 -22.5 0 -30 C -9.9 -22.5 -10.799999999999999 -7.5 0 0Z"/></g></g></g><g class="prx-fl" transform="translate(250 30) rotate(0)"><g class="prx-fl__in"><g fill="#A9CBEF"><polygon points="0.0,-22.0 3.9,-3.9 22.0,0.0 3.9,3.9 0.0,22.0 -3.9,3.9 -22.0,0.0 -3.9,-3.9"/></g></g></g><g class="prx-fl" transform="translate(170 95) rotate(0)"><g class="prx-fl__in"><ellipse fill="#FFF4D6" rx="24.0" ry="12.0"/><path d="M-16.8 0 Q0 -4.8 16.8 0" fill="none" stroke="#3A2B1F" stroke-width="2.4" stroke-linecap="round" opacity=".55"/></g></g><g class="prx-fl" transform="translate(210 90) rotate(80)"><g class="prx-fl__in"><path fill="#F48BA6" d="M0 -18.0 C 11.16 -8.1 11.16 8.1 0 18.0 C -11.16 8.1 -11.16 -8.1 0 -18.0Z"/></g></g></svg>
SVG
,
			'soc_facebook' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 22v-8h2.7l.4-3.2h-3.1V8.8c0-.9.3-1.6 1.6-1.6h1.7V4.4c-.3 0-1.3-.1-2.5-.1-2.5 0-4.1 1.5-4.1 4.2v2.3H7.4V14h2.8v8z"/></svg>
SVG
,
			'soc_instagram' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 7.3a4.7 4.7 0 1 0 0 9.4 4.7 4.7 0 0 0 0-9.4zm0 7.7a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm4.9-8.9a1.1 1.1 0 1 0 0 2.2 1.1 1.1 0 0 0 0-2.2zM20.9 8c-.1-1.5-.4-2.8-1.5-3.9S17 2.7 15.5 2.6C14 2.5 10 2.5 8.5 2.6 7 2.7 5.7 3 4.6 4.1S3.2 6.5 3.1 8c-.1 1.5-.1 6.5 0 8 .1 1.5.4 2.8 1.5 3.9s2.4 1.4 3.9 1.5c1.5.1 5.5.1 7 0 1.5-.1 2.8-.4 3.9-1.5s1.4-2.4 1.5-3.9c.1-1.5.1-6.5 0-8zm-2 9.8a3 3 0 0 1-1.7 1.7c-1.2.5-4 .4-5.2.4s-4 .1-5.2-.4a3 3 0 0 1-1.7-1.7c-.5-1.2-.4-4-.4-5.2s-.1-4 .4-5.2a3 3 0 0 1 1.7-1.7c1.2-.5 4-.4 5.2-.4s4-.1 5.2.4a3 3 0 0 1 1.7 1.7c.5 1.2.4 4 .4 5.2s.1 4-.4 5.2z"/></svg>
SVG
,
			'soc_youtube' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2C2 8.8 2 12 2 12s0 3.2.4 4.8a2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8c.4-1.6.4-4.8.4-4.8s0-3.2-.4-4.8zM10 15V9l5.2 3z"/></svg>
SVG
,
			'soc_linkedin' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.9 20.5H3.4V9.2h3.5zM5.1 7.7a2 2 0 1 1 0-4.1 2 2 0 0 1 0 4.1zM20.6 20.5h-3.5v-5.5c0-1.3 0-3-1.8-3s-2.1 1.4-2.1 2.9v5.6H9.7V9.2H13v1.5c.5-.9 1.6-1.8 3.4-1.8 3.6 0 4.2 2.4 4.2 5.4z"/></svg>
SVG
,
			'soc_tiktok' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16.6 5.8A4.3 4.3 0 0 1 15.5 3h-3.1v12.4a2.6 2.6 0 1 1-1.8-2.5V9.7a5.8 5.8 0 1 0 4.9 5.7V9.1a7.4 7.4 0 0 0 4.3 1.4V7.4a4.3 4.3 0 0 1-3.2-1.6z"/></svg>
SVG
,
			'soc_email' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h18a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zm1 2.3V17h16V7.3l-8 5.4-8-5.4zM5.3 7l6.7 4.5L18.7 7H5.3z"/></svg>
SVG
,
			'soc_phone' => <<<'SVG'
<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.6 3.2l2.6-.6c.5-.1 1 .2 1.2.6l1.3 3c.2.5.1 1-.3 1.3L9.8 8.9a12 12 0 0 0 5.3 5.3l1.4-1.6c.3-.4.9-.5 1.3-.3l3 1.3c.5.2.7.7.6 1.2l-.6 2.6c-.1.5-.6.9-1.1.9C11.2 18.3 5.7 12.8 5.7 4.3c0-.5.4-1 .9-1.1z"/></svg>
SVG
,
			'plus' => <<<'SVG'
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
SVG
,
			'arrow' => <<<'SVG'
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
SVG
,
			'pin' => <<<'SVG'
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
SVG
,
			'clock' => <<<'SVG'
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
SVG
,
			'check' => <<<'SVG'
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
SVG
,
			'heart' => <<<'SVG'
<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 20.5s-8-4.9-8-10.6A4.5 4.5 0 0 1 12 7a4.5 4.5 0 0 1 8 2.9c0 5.7-8 10.6-8 10.6z"/></svg>
SVG
,
			'people' => <<<'SVG'
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.2"/><path d="M3 20v-1.2A5 5 0 0 1 8 14h2a5 5 0 0 1 5 4.8V20"/><path d="M15.5 4.9a3.2 3.2 0 0 1 0 6.2M17.5 14.2A5 5 0 0 1 21 19v1"/></svg>
SVG,
			'map' => <<<'SVG'
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6.5l5.5-2.5 7 2.5L21 4v13.5L15.5 20l-7-2.5L3 20z"/><path d="M8.5 4v13.5M15.5 6.5V20"/></svg>
SVG
,
			'play' => <<<'SVG'
<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13a1 1 0 0 0 1.5.86l10.5-6.5a1 1 0 0 0 0-1.72L9.5 4.64A1 1 0 0 0 8 5.5z"/></svg>
SVG
,
		);
	}
	return isset( $svg[ $name ] ) ? $svg[ $name ] : '';
}
