/*! PanRelief · Donate page: hero load-in, count-ups, gift picker impact panel, gap map tie-in, drive meter, photo marquee.
    Vanilla JS. Uses GSAP + ScrollTrigger (already on the site) only for parallax; everything else works without them. */
(function () {
	'use strict';
	var doc = document, html = doc.documentElement;
	if (!doc.querySelector('.prx.dn')) return;
	var reduce = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
	var still = reduce || /[?&]static\b/.test(location.search) || !('IntersectionObserver' in window);
	if (still) html.classList.add('dn-static');
	var NS = 'http://www.w3.org/2000/svg';
	var $ = function (s, r) { return (r || doc).querySelector(s); };
	var $$ = function (s, r) { return Array.prototype.slice.call((r || doc).querySelectorAll(s)); };
	var fmt = function (n, dec) { return Number(n).toLocaleString('en-US', { minimumFractionDigits: dec || 0, maximumFractionDigits: dec || 0 }); };
	var el = function (tag, attrs) { var e = doc.createElementNS(NS, tag); for (var k in attrs) e.setAttribute(k, attrs[k]); return e; };
	function bump(node) { if (!node || still) return; node.classList.remove('is-bump'); void node.offsetWidth; node.classList.add('is-bump'); }

	function onView(nodes, fn, threshold) {
		if (!nodes.length) return;
		if (still) { nodes.forEach(fn); return; }
		var io = new IntersectionObserver(function (en) {
			en.forEach(function (e) { if (e.isIntersecting) { fn(e.target); io.unobserve(e.target); } });
		}, { threshold: threshold || 0.12, rootMargin: '0px 0px -5% 0px' });
		nodes.forEach(function (n) { io.observe(n); });
	}

	/* ---------- scroll reveals ([data-rv] from panrelief.css) ---------- */
	onView($$('.dn [data-rv]:not(.is-in)'), function (n) { n.classList.add('is-in'); });

	/* ---------- hero: flowers bloom, copy and photos load in ---------- */
	var hero = $('.dn-hero');
	if (hero) {
		$$('.prx-fl__in', hero).forEach(function (n, i) { n.style.setProperty('--i', i % 9); });
		if (still) hero.classList.add('is-go');
		else requestAnimationFrame(function () { requestAnimationFrame(function () { hero.classList.add('is-go'); }); });
	}

	/* ---------- count-ups (Fraunces numbers) ---------- */
	var counts = $$('[data-dn-count]');
	if (!still) counts.forEach(function (n) { n.textContent = '0'; });
	function countUp(n) {
		var to = +n.getAttribute('data-dn-count');
		if (still) { n.textContent = fmt(to); return; }
		var inDrive = !!n.closest('.dn-drive'), inHero = !!n.closest('.dn-hero');
		var delay = inDrive ? 750 : inHero ? 450 : 150, dur = inDrive ? 2400 : 1700;
		setTimeout(function () {
			var t0 = null;
			(function step(t) {
				if (!t0) t0 = t;
				var p = Math.min(1, (t - t0) / dur), e = 1 - Math.pow(1 - p, 3);
				n.textContent = fmt(to * e);
				if (p < 1) requestAnimationFrame(step);
			})(performance.now());
		}, delay);
	}
	if (hero && !still) {
		/* hero numbers are on screen at load: count right away */
		$$('[data-dn-count]', hero).forEach(countUp);
		counts = counts.filter(function (n) { return !hero.contains(n); });
	}
	onView(counts, countUp, 0.4);

	/* ---------- gift picker: impact panel follows the live prx-dform (panrelief.js owns the form) ---------- */
	var give = $('.dn-give');
	if (give) {
		var form = $('.prx-dform', give), amts = $$('.prx-dform__amt', give), custom = $('.prx-dform__custom input', give),
			go = $('.prx-dform__go', give), goLbl = go && $('span', go),
			amtP = $('.dn-impact__amt', give), amtEl = $('[data-dn-amt]', give), freqEl = $('[data-dn-freq]', give),
			lineEl = $('.dn-impact__line', give), scenes = $$('.dn-scene', give), ladder = $$('.dn-ladder li', give);
		var on = $('.prx-dform__amt.is-on', give) || amts[0];
		var st = { amt: on ? +on.getAttribute('data-a') : 0, key: on ? on.getAttribute('data-a') : 'custom', line: on ? on.getAttribute('data-dn-line') : '', freq: 'once' };
		var CUSTOM_LINE = 'goes where the gap map says it’s needed most';
		var dec = function (v) { return v % 1 ? 2 : 0; };

		var render = function (animate) {
			scenes.forEach(function (s) {
				var hit = s.getAttribute('data-scene') === st.key;
				if (hit && animate && s.classList.contains('is-on') && !still) { s.classList.remove('is-on'); void s.getBoundingClientRect(); }
				s.classList.toggle('is-on', hit);
			});
			ladder.forEach(function (l) { l.classList.toggle('is-on', l.getAttribute('data-l') === st.key); });
			if (amtEl) amtEl.textContent = '$' + fmt(st.amt, dec(st.amt));
			if (freqEl) freqEl.textContent = st.freq === 'monthly' ? '/month' : '';
			if (lineEl) lineEl.textContent = st.key === 'custom' ? CUSTOM_LINE : st.line;
			/* fallback if panrelief.js didn't run: keep the button label in step */
			if (goLbl && goLbl.textContent.indexOf('{amount}') > -1 && form) {
				goLbl.textContent = (form.getAttribute('data-btn') || 'Donate {amount}').replace('{amount}', (form.getAttribute('data-cur') || '$') + fmt(st.amt, dec(st.amt))) + (st.freq === 'monthly' ? ' / month' : '');
			}
			if (animate) { bump(amtP); bump(go); }
		};

		amts.forEach(function (b) {
			b.addEventListener('click', function () {
				st.amt = +b.getAttribute('data-a'); st.key = b.getAttribute('data-a'); st.line = b.getAttribute('data-dn-line') || b.getAttribute('data-impact') || '';
				render(true);
			});
		});
		if (custom) custom.addEventListener('input', function () {
			var v = parseFloat(custom.value);
			if (!(v > 0)) return;
			var was = st.key === 'custom';
			st.amt = Math.round(v * 100) / 100; st.key = 'custom';
			render(!was);
			if (was && amtEl) bump(amtP);
		});
		$$('.prx-dform__freq button', give).forEach(function (b) {
			b.addEventListener('click', function () { st.freq = b.getAttribute('data-f') || 'once'; render(false); bump(amtP); bump(go); });
		});
		render(false);
	}

	/* ---------- where your gift goes: small need map from the live gap map data ---------- */
	var mapFig = $('.dn-map'), mapSvg = $('#dn-map'), D = window.GAPMAP;
	if (mapFig && mapSvg) {
		if (!D || !D.z || !D.z.length) mapFig.classList.add('is-empty');
		else {
			mapSvg.setAttribute('viewBox', '-12 -150 1024 620');
			var edge = el('g', { 'class': 'dn-medge', transform: 'translate(0 9)' }), top = el('g', {});
			D.z.forEach(function (f, i) {
				edge.appendChild(el('path', { d: f.d }));
				var p = el('path', { d: f.d, 'class': 'dn-mz ' + (f.q ? 'q' + f.q : 'qn') });
				p.style.setProperty('--zd', ((f.c ? f.c[0] / 1000 : 0) * 0.9 + (i % 7) * 0.03).toFixed(2) + 's');
				top.appendChild(p);
			});
			mapSvg.appendChild(edge); mapSvg.appendChild(top);

			/* three highest-need areas, west to east (the same three the gap map page pins) */
			var byZ = {}; D.z.forEach(function (f) { byZ[f.z] = f; });
			var picks = ['11550', '11717', '11901'].map(function (z) { return byZ[z]; }).filter(function (f) { return f && f.c; });
			if (picks.length < 3) {
				var q5 = D.z.filter(function (f) { return f.q === 5 && f.c; }).sort(function (a, b) { return a.c[0] - b.c[0]; });
				picks = q5.length >= 3 ? [q5[0], q5[Math.floor(q5.length / 2)], q5[q5.length - 1]] : q5;
			}
			var ox = 330, oy = -78;
			picks.forEach(function (f, i) {
				var x = f.c[0], y = f.c[1] - 22;
				var cx = (ox + x) / 2 + (i - 1) * 40, cy = Math.min(oy, y) - 40;
				mapSvg.appendChild(el('path', { 'class': 'dn-route', d: 'M' + ox + ' ' + oy + ' Q' + cx + ' ' + cy + ' ' + x + ' ' + (y - 20) }));
			});
			picks.forEach(function (f, i) {
				var x = f.c[0], y = f.c[1];
				var g = el('g', { 'class': 'dn-tgt', style: '--pd:' + (2 + i * 0.25) + 's' });
				g.appendChild(el('circle', { 'class': 'ring', cx: x, cy: y, r: 12 }));
				g.appendChild(el('line', { 'class': 'stem', x1: x, y1: y, x2: x, y2: y - 24 }));
				g.appendChild(el('circle', { 'class': 'head', cx: x, cy: y - 42, r: 21 }));
				g.appendChild(el('path', { 'class': 'heart', d: 'M' + x + ' ' + (y - 33) + 'c-7-4.6-12.5-9-12.5-14.4a6.3 6.3 0 0 1 12.5-2.2 6.3 6.3 0 0 1 12.5 2.2c0 5.4-5.5 9.8-12.5 14.4z' }));
				mapSvg.appendChild(g);
			});
			/* the "your gift" token the routes start from */
			var tok = el('g', { 'class': 'dn-token' });
			tok.appendChild(el('rect', { x: ox - 112, y: oy - 58, width: 224, height: 56, rx: 28 }));
			tok.appendChild(el('path', { d: 'M' + (ox - 66) + ' ' + (oy - 16) + 'c-8-5.4-14-10-14-16.4a7 7 0 0 1 14-2.4 7 7 0 0 1 14 2.4c0 6.4-6 11-14 16.4z' }));
			var tt = el('text', { x: ox - 40, y: oy - 22 }); tt.textContent = 'Your gift'; tok.appendChild(tt);
			mapSvg.appendChild(tok);
			[[120, -60, 12], [760, -90, 14], [980, 330, 9], [620, 420, 10]].forEach(function (s) {
				var k = s[2], x = s[0], y = s[1];
				mapSvg.appendChild(el('path', { 'class': 'dn-mspark', d: 'M' + x + ' ' + (y - k) + 'L' + (x + k * .22) + ' ' + (y - k * .22) + 'L' + (x + k) + ' ' + y + 'L' + (x + k * .22) + ' ' + (y + k * .22) + 'L' + x + ' ' + (y + k) + 'L' + (x - k * .22) + ' ' + (y + k * .22) + 'L' + (x - k) + ' ' + y + 'L' + (x - k * .22) + ' ' + (y - k * .22) + 'Z' }));
			});
		}
	}

	/* ---------- latest drive: lights down, header logo flips to light ---------- */
	var drive = $('.dn-drive');
	if (drive) {
		if (still) drive.classList.add('is-dark');
		else onView([drive], function () { drive.classList.add('is-dark'); }, 0.3);
		var ticking = false;
		var headerTone = function () {
			ticking = false;
			var r = drive.getBoundingClientRect();
			html.classList.toggle('prx-on-dark', drive.classList.contains('is-dark') && r.top <= 50 && r.bottom > 50);
		};
		window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(headerTone); } }, { passive: true });
		headerTone();
	}

	/* ---------- photo marquee pause button ---------- */
	var mq = $('.dn-marquee'), pause = $('.dn-pause');
	if (mq && pause) pause.addEventListener('click', function () {
		var p = !mq.classList.contains('is-paused');
		mq.classList.toggle('is-paused', p);
		pause.setAttribute('aria-pressed', p ? 'true' : 'false');
		$('span', pause).textContent = p ? 'Play photos' : 'Pause photos';
	});

	/* ---------- parallax (GSAP only; skipped when still) ---------- */
	if (!still && window.gsap && window.ScrollTrigger) {
		gsap.registerPlugin(ScrollTrigger);
		if (hero) $$('.dn-par', hero).forEach(function (n) {
			var sp = parseFloat(n.getAttribute('data-speed')) || 0;
			gsap.to(n, { y: function () { return sp * window.innerHeight * 0.9; }, ease: 'none', scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true, invalidateOnRefresh: true } });
		});
		$$('.dn-jy__par').forEach(function (n) {
			gsap.fromTo(n, { yPercent: -5 }, { yPercent: 5, ease: 'none', scrollTrigger: { trigger: n.parentNode, start: 'top bottom', end: 'bottom top', scrub: true } });
		});
		var mapCard = $('.dn-map__card');
		if (mapCard) gsap.fromTo(mapCard, { y: 40 }, { y: -40, ease: 'none', scrollTrigger: { trigger: mapCard, start: 'top bottom', end: 'bottom top', scrub: true } });
		window.addEventListener('load', function () { ScrollTrigger.refresh(); });
	}
})();
