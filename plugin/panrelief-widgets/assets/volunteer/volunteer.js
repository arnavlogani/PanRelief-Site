/*! PanRelief · Volunteer page: reveals, count-ups, story timeline, mini maps, role picker and sign-up form checks.
   Vanilla JS. GSAP + ScrollTrigger (already on the site) only add parallax and the timeline fill; without them everything still shows. */
(function () {
	'use strict';
	var doc = document, html = doc.documentElement;
	if (!doc.querySelector('.prx.vo')) return;
	var $ = function (s, r) { return (r || doc).querySelector(s); };
	var $$ = function (s, r) { return Array.prototype.slice.call((r || doc).querySelectorAll(s)); };
	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var still = reduce || /[?&]static\b/.test(location.search) || !('IntersectionObserver' in window);
	var gs = !still && window.gsap && window.ScrollTrigger ? window.gsap : null;
	html.classList.add(still ? 'vo-static' : 'vo-anim');

	/* ---------- scroll reveals (same [data-rv] / .is-in contract as the rest of the site) ---------- */
	var rv = $$('.vo [data-rv]:not(.is-in)');
	if (still) rv.forEach(function (n) { n.classList.add('is-in'); });
	else {
		var rio = new IntersectionObserver(function (en) {
			en.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); rio.unobserve(e.target); } });
		}, { threshold: 0.12, rootMargin: '0px 0px -5% 0px' });
		rv.forEach(function (n) { rio.observe(n); });
	}

	/* ---------- count-ups ---------- */
	var fmt = function (n) { return Math.round(n).toLocaleString('en-US'); };
	var cnt = $$('[data-vo-count]');
	if (still) cnt.forEach(function (n) { n.textContent = fmt(+n.getAttribute('data-vo-count')); });
	else {
		cnt.forEach(function (n) { n.textContent = '0'; });
		var cio = new IntersectionObserver(function (en) {
			en.forEach(function (e) {
				if (!e.isIntersecting) return;
				cio.unobserve(e.target);
				var n = e.target, to = +n.getAttribute('data-vo-count'), t0 = null;
				(function step(t) {
					if (!t0) t0 = t;
					var p = Math.min(1, (t - t0) / 1700), k = 1 - Math.pow(1 - p, 3);
					n.textContent = fmt(to * k);
					if (p < 1) requestAnimationFrame(step);
				})(performance.now());
			});
		}, { threshold: 0.5 });
		cnt.forEach(function (n) { cio.observe(n); });
	}

	/* ---------- mini Long Island maps (read-only: window.GAPMAP from the gap map page) ---------- */
	var NS = 'http://www.w3.org/2000/svg';
	function el(tag, a) { var e = doc.createElementNS(NS, tag); for (var k in a) e.setAttribute(k, a[k]); return e; }
	function star(x, y, k) {
		var j = k * 0.22;
		return 'M' + x + ' ' + (y - k) + 'L' + (x + j) + ' ' + (y - j) + 'L' + (x + k) + ' ' + y + 'L' + (x + j) + ' ' + (y + j) + 'L' + x + ' ' + (y + k) + 'L' + (x - j) + ' ' + (y + j) + 'L' + (x - k) + ' ' + y + 'L' + (x - j) + ' ' + (y - j) + 'Z';
	}
	function drawMap(svg) {
		var D = window.GAPMAP;
		if (!D || !D.z) return;
		var kind = svg.getAttribute('data-vo-map'), chip = kind !== 'card';
		svg.setAttribute('viewBox', '-14 ' + (chip ? -150 : -90) + ' 1028 ' + (D.meta.h + (chip ? 190 : 120)));
		var edge = el('g', { 'class': 'vo-medge', transform: 'translate(0 9)' }), top = el('g', {}), home = null;
		D.z.forEach(function (f) {
			edge.appendChild(el('path', { d: f.d }));
			top.appendChild(el('path', { d: f.d, 'class': (f.z === '11801' ? 'vo-mhome' : 'vo-mz ' + (f.q ? 'q' + f.q : 'qn')) }));
			if (f.z === '11801') home = f;
		});
		svg.appendChild(edge); svg.appendChild(top);
		[[180, -40, 16], [880, -30, 20], [960, 360, 13]].forEach(function (s) { svg.appendChild(el('path', { 'class': 'vo-mspark', d: star(s[0], s[1], s[2]) })); });
		if (!home) return;
		var x = home.c[0], y = home.c[1], h = chip ? 78 : 64;
		var g = el('g', { 'class': 'vo-mpin' });
		g.appendChild(el('circle', { 'class': 'ring', cx: x, cy: y, r: 10 }));
		g.appendChild(el('line', { 'class': 'stem', x1: x, y1: y, x2: x, y2: y - h }));
		g.appendChild(el('circle', { 'class': 'head', cx: x, cy: y - h, r: chip ? 13 : 16 }));
		svg.appendChild(g);
		if (!chip) return;
		var c = el('g', { 'class': 'chip' }), t = el('text', { y: y - h - 34 }), r = el('rect', { rx: 21, height: 42 });
		t.textContent = 'Hicksville';
		c.appendChild(r); c.appendChild(t); g.appendChild(c);
		var w = (t.getComputedTextLength ? t.getComputedTextLength() : 90) + 36;
		t.setAttribute('x', x - w / 2 + 18);
		r.setAttribute('x', x - w / 2); r.setAttribute('y', y - h - 62); r.setAttribute('width', w);
	}
	$$('[data-vo-map]').forEach(drawMap);

	/* ---------- story: "lights down" + timeline fill ---------- */
	var story = $('.vo-story');
	if (story) {
		if (!still) {
			story.classList.add('vo-lights');
			var lio = new IntersectionObserver(function (en) {
				if (en[0].isIntersecting) { story.classList.add('is-dark'); lio.disconnect(); }
			}, { rootMargin: '0px 0px -25% 0px' });
			lio.observe(story);
		}
		/* the header turns light while it sits over the brown section (same class the About page uses) */
		var dark = false;
		var onScroll = function () {
			var r = story.getBoundingClientRect(), on = r.top <= 40 && r.bottom > 40;
			if (on !== dark) { dark = on; html.classList.toggle('prx-on-dark', on); }
		};
		window.addEventListener('scroll', onScroll, { passive: true });
		window.addEventListener('resize', onScroll);
		onScroll();
	}

	/* ---------- GSAP: parallax + timeline fill (skipped for ?static / reduced motion / no GSAP) ---------- */
	if (gs) {
		gs.registerPlugin(ScrollTrigger);
		$$('[data-vo-par]').forEach(function (n) {
			var k = parseFloat(n.getAttribute('data-vo-par')) || 0, sec = n.closest('section');
			var hero = sec && sec.classList.contains('vo-hero');
			gs.fromTo(n, { y: hero ? 0 : -k * 50 }, {
				y: hero ? k * 110 : k * 50, ease: 'none',
				scrollTrigger: { trigger: sec, start: hero ? 'top top' : 'top bottom', end: 'bottom top', scrub: 0.6 }
			});
		});
		var tl = $('.vo-tl'), line = $('.vo-tl__line');
		if (tl && line) {
			line.style.setProperty('--p', 0);
			ScrollTrigger.create({
				trigger: tl, start: 'top 65%', end: 'bottom 65%', scrub: true,
				onUpdate: function (s) { line.style.setProperty('--p', s.progress.toFixed(3)); }
			});
		}
		window.addEventListener('load', function () { ScrollTrigger.refresh(); });
	}

	/* ---------- sign-up form: role picker + inline checks (posts to the live endpoint unchanged) ---------- */
	var card = $('#prx-form-2cebf32'), form = card && $('.prx-form', card);
	if (!form) return;
	var sel = form.querySelector('[name="prx_topic"]'), picked = $('#vo-picked'), sum = $('#vo-form-sum');
	var topicField = sel && sel.closest('.vo-field');

	function showPicked() { if (picked && sel) picked.textContent = 'Helping with: ' + sel.value; }
	if (sel) sel.addEventListener('change', showPicked);

	doc.addEventListener('click', function (e) {
		var a = e.target.closest && e.target.closest('[data-vo-topic]');
		if (!a || !sel) return;
		var want = a.getAttribute('data-vo-topic'), ok = false;
		Array.prototype.forEach.call(sel.options, function (o) { if ((o.value || o.text) === want) { sel.value = o.value; ok = true; } });
		if (!ok) return; /* unknown topic: let the link jump to #signup as normal */
		e.preventDefault();
		showPicked();
		card.scrollIntoView({ behavior: still ? 'auto' : 'smooth', block: 'start' });
		if (topicField) { topicField.classList.remove('is-flash'); void topicField.offsetWidth; topicField.classList.add('is-flash'); }
		var first = form.querySelector('[name="prx_name"]');
		setTimeout(function () { if (first) first.focus({ preventScroll: true }); }, still ? 0 : 750);
	});

	var RULES = {
		prx_name: function (v) { return v ? '' : 'Please enter your name.'; },
		prx_email: function (v) {
			if (!v) return 'Please enter your email address.';
			return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v) ? '' : 'Please check your email address. It should look like name@example.com.';
		},
		prx_phone: function (v) { return !v || v.replace(/\D/g, '').length >= 7 ? '' : 'Please check your phone number, or leave it blank.'; },
		prx_message: function (v) { return v ? '' : 'Please add a short message, even just a line.'; }
	};
	var fields = Object.keys(RULES).map(function (k) { return form.querySelector('[name="' + k + '"]'); }).filter(Boolean);

	function check(f) {
		var msg = RULES[f.name](f.value.trim()), err = doc.getElementById(f.id + '-err');
		if (err) err.textContent = msg;
		f.setAttribute('aria-invalid', msg ? 'true' : 'false');
		if (msg && err) f.setAttribute('aria-describedby', err.id); else f.removeAttribute('aria-describedby');
		return !msg;
	}
	form.noValidate = true; /* our messages replace the browser bubbles; the server still validates */
	fields.forEach(function (f) {
		f.addEventListener('blur', function () { if (f.value.trim() || f.getAttribute('aria-invalid') === 'true') check(f); });
		f.addEventListener('input', function () { if (f.getAttribute('aria-invalid') === 'true') check(f); });
	});
	form.addEventListener('submit', function (e) {
		var bad = fields.filter(function (f) { return !check(f); });
		if (!bad.length) { if (sum) sum.textContent = ''; return; } /* valid: the real POST goes ahead */
		e.preventDefault();
		if (sum) sum.textContent = bad.length === 1 ? 'One field needs a fix before we can send this.' : bad.length + ' fields need a fix before we can send this.';
		bad[0].focus();
	});

	/* design preview of the "sent" state only: ?preview=sent (the plugin renders its own message after a real submit) */
	if (/[?&]preview=sent\b/.test(location.search)) {
		var okBox = $('#vo-ok');
		if (okBox) { form.hidden = true; okBox.hidden = false; }
	}
})();
