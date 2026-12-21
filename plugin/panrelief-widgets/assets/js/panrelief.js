/*! PanRelief Widgets – front-end behaviour */
(function () {
	'use strict';

	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var hasGsap = function () { return !!(window.gsap && window.ScrollTrigger); };
	if (hasGsap()) {
		gsap.registerPlugin(ScrollTrigger);
		/* no automatic refresh on DOMContentLoaded/load: softRefresh() runs it once the reader stops scrolling */
		ScrollTrigger.config({ ignoreMobileResize: true, autoRefreshEvents: 'visibilitychange,resize' });
	}

	/* ScrollTrigger.refresh() briefly scrolls the page to the top to measure, then puts it back.
	   Run while someone is scrolling (a flick on a phone, a smooth scroll), it cancels their scroll
	   or drops them somewhere else. So every refresh goes through here: requests collapse into one,
	   and it waits until the page has been still for 250 ms and no finger is down. */
	var refreshTimer = 0, lastScroll = 0, touching = false;
	var scrolled = function () { lastScroll = Date.now(); };
	['scroll', 'wheel', 'keydown'].forEach(function (ev) { window.addEventListener(ev, scrolled, { passive: true }); });
	window.addEventListener('touchstart', function () { touching = true; }, { passive: true });
	['touchend', 'touchcancel'].forEach(function (ev) { window.addEventListener(ev, function () { touching = false; lastScroll = Date.now(); }, { passive: true }); });
	function softRefresh() {
		if (!hasGsap()) return;
		clearTimeout(refreshTimer);
		refreshTimer = setTimeout(function run() {
			if (touching || Date.now() - lastScroll < 250) { refreshTimer = setTimeout(run, 120); return; }
			if (ScrollTrigger.sort) ScrollTrigger.sort();
			ScrollTrigger.refresh();
		}, 150);
	}
	window.addEventListener('load', softRefresh);

	/* kill ScrollTriggers whose element was removed (Elementor editor re-renders) */
	function cleanup() {
		if (!hasGsap()) return;
		ScrollTrigger.getAll().forEach(function (t) {
			if (t.trigger && !document.body.contains(t.trigger)) t.kill(true);
		});
	}

	function counter(el, dur) {
		var to = parseFloat(el.getAttribute('data-count')) || 0, t0 = null;
		var dec = (String(to).split('.')[1] || '').length, tok = el.__tok = {};
		function step(t) {
			if (el.__tok !== tok) return;
			if (!t0) t0 = t;
			var p = Math.min(1, (t - t0) / (dur || 1600)), e = 1 - Math.pow(1 - p, 3);
			el.textContent = (to * e).toLocaleString('en-US', { minimumFractionDigits: dec, maximumFractionDigits: dec });
			if (p < 1) requestAnimationFrame(step);
		}
		requestAnimationFrame(step);
	}

	/* Background video: picks the portrait cut on tall screens, starts loading right away
	   (eager) or once `watch` nears the screen, and only plays while `watch` is on screen.
	   onPlaying runs the first time frames actually show. */
	function bgVideo(v, watch, eager, onPlaying) {
		var land = v.getAttribute('data-src'), port = v.getAttribute('data-src-portrait');
		if (!land) return;
		var src = port && window.innerHeight > window.innerWidth ? port : land, loaded = false, onScreen = !!eager;
		function play() { if (!loaded || !onScreen) return; var p = v.play(); if (p && p.catch) p.catch(function () {}); }
		function load() {
			if (loaded) return;
			loaded = true;
			v.muted = true; v.autoplay = true; v.preload = 'auto';
			if (onPlaying) v.addEventListener('playing', onPlaying, { once: true });
			v.setAttribute('src', src);
			v.load(); play();
		}
		if (!('IntersectionObserver' in window)) { onScreen = true; load(); return; }
		new IntersectionObserver(function (en) {
			onScreen = en[0].isIntersecting;
			if (onScreen) { load(); play(); } else if (loaded) { v.pause(); }
		}, { rootMargin: eager ? '0px' : '300px 0px' }).observe(watch || v);
		if (eager) load();
		/* iOS Low Power Mode refuses autoplay until the first touch */
		document.addEventListener('touchstart', play, { once: true, passive: true });
	}

	/* ---------------- Header & menu ---------------- */
	function initHeader(root) {
		/* phones: a soft bar behind the logo once the page is scrolled, so the logo never sits on top of text */
		var sc = function () { document.documentElement.classList.toggle('prx-scrolled', (window.scrollY || window.pageYOffset) > 40); };
		window.addEventListener('scroll', sc, { passive: true }); sc();
		var menu = root.querySelector('.prx-menu'), btn = root.querySelector('.prx-header__menu');
		if (!menu || !btn) return;
		function set(open) {
			menu.classList.toggle('is-open', open);
			menu.setAttribute('aria-hidden', !open);
			btn.setAttribute('aria-expanded', open);
			document.documentElement.classList.toggle('prx-menu-open', open);
			if (open) {
				setTimeout(function () { var a = menu.querySelector('.prx-menu__nav a'); if (a) a.focus({ preventScroll: true }); }, 500);
			} else {
				btn.focus({ preventScroll: true });
			}
		}
		btn.addEventListener('click', function () { set(!menu.classList.contains('is-open')); });
		menu.querySelectorAll('[data-close]').forEach(function (c) { c.addEventListener('click', function () { set(false); }); });
		menu.querySelectorAll('.prx-menu__nav a').forEach(function (a) { a.addEventListener('click', function () { set(false); }); });
		document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && menu.classList.contains('is-open')) set(false); });
	}

	/* ---------------- Hero ---------------- */
	function initHero(root) {
		var stage = root.querySelector('.prx-hero__stage'), q = root.querySelector('.prx-hero__q'),
			ring = root.querySelector('.prx-o'), vid = root.querySelector('.prx-hero__vid'),
			pat = root.querySelector('.prx-hero__pattern'), shade = root.querySelector('.prx-hero__shade'),
			down = root.querySelector('.prx-hero__down'), v = root.querySelector('video'),
			sol = root.querySelector('.prx-sol'), h2 = q && q.querySelector('h2');

		/* The video loads straight away: it is the first thing the zoom reveals. */
		if (v) bgVideo(v, root, true, function () { if (vid) vid.classList.add('has-video'); });
		if (root.classList.contains('is-static')) return;
		if (reduce || !hasGsap() || !ring || !sol) {
			root.classList.add('is-static');
			return;
		}

		var speed = parseFloat(root.getAttribute('data-speed')) || 0.9;
		var overlap = root.getAttribute('data-overlap') === '1';
		var typewriter = root.getAttribute('data-typewriter') === '1';

		var lines = root.querySelectorAll('.prx-ln'), chars;
		if (typewriter) {
			lines.forEach(function (l) {
				var t = l.textContent;
				l.setAttribute('aria-label', t);
				l.innerHTML = t.split('').map(function (c) { return '<span class="prx-ch" aria-hidden="true">' + (c === ' ' ? '&nbsp;' : c) + '</span>'; }).join('');
			});
			chars = root.querySelectorAll('.prx-ch');
		} else {
			chars = lines;
			gsap.set(lines, { opacity: 0 });
		}
		root.classList.add('is-ready');
		var shadeTo = parseFloat(getComputedStyle(shade).getPropertyValue('--prx-shade')) || 1;

		var g = { o0x: 0, o0y: 0, s0x: 0, s0y: 0, Tx: 0, Ty: 0, K: 1.8, rx: 1, ry: 1, S: 40 }, st = { a: 0, s: 1 };

		function apply() {
			var a = st.a, s = st.s, k = 1 + (g.K - 1) * a, tx = g.Tx * a, ty = g.Ty * a;
			sol.style.transform = 'translate(' + tx.toFixed(2) + 'px,' + ty.toFixed(2) + 'px) scale(' + k.toFixed(4) + ')';
			var ox = g.s0x + tx + k * (g.o0x - g.s0x), oy = g.s0y + ty + k * (g.o0y - g.s0y);
			q.style.transformOrigin = ox.toFixed(2) + 'px ' + oy.toFixed(2) + 'px';
			q.style.transform = 'scale(' + s.toFixed(4) + ')';
			h2.style.setProperty('--qa', (1 - 0.68 * a).toFixed(3));
			var cp = 'ellipse(' + (g.rx * k * s).toFixed(1) + 'px ' + (g.ry * k * s).toFixed(1) + 'px at ' + ox.toFixed(1) + 'px ' + oy.toFixed(1) + 'px)';
			vid.style.clipPath = cp;
			vid.style.webkitClipPath = cp;
		}
		function measure() {
			var a = st.a, s = st.s;
			st.a = 0; st.s = 1;
			sol.style.transform = 'none'; q.style.transform = 'none';
			var sr = stage.getBoundingClientRect(), r = ring.getBoundingClientRect(), sb = sol.getBoundingClientRect(),
				b = parseFloat(getComputedStyle(ring).borderTopWidth) || 0, W = sr.width, H = sr.height;
			g.o0x = r.left - sr.left + r.width / 2; g.o0y = r.top - sr.top + r.height / 2;
			g.s0x = sb.left - sr.left + sb.width / 2; g.s0y = sb.top - sr.top + sb.height / 2;
			g.K = Math.min(1.85, (W * 0.86) / sb.width);
			g.Tx = W / 2 - g.s0x; g.Ty = H * 0.44 - g.s0y;
			g.rx = Math.max(1, r.width / 2 - b); g.ry = Math.max(1, r.height / 2 - b);
			var ox = g.s0x + g.Tx + g.K * (g.o0x - g.s0x), oy = g.s0y + g.Ty + g.K * (g.o0y - g.s0y), m = 0;
			[[0, 0], [W, 0], [0, H], [W, H]].forEach(function (c) {
				var d = Math.sqrt(Math.pow((c[0] - ox) / (g.rx * g.K), 2) + Math.pow((c[1] - oy) / (g.ry * g.K), 2));
				if (d > m) m = d;
			});
			g.S = m * 1.05;
			st.a = a; st.s = s;
			apply();
		}
		measure();

		/* The headline and corner flowers play on a clock once the zoom reaches them, so they
		   never stop half-typed when the reader stops scrolling. They reverse when scrolled back. */
		var REVEAL = 1.78, shown = false;
		var text = gsap.timeline({ paused: true });
		if (typewriter) {
			text.to(chars, { opacity: 1, duration: 0.01, stagger: 0.028, ease: 'none' }, 0);
		} else {
			text.fromTo(chars, { opacity: 0, y: 50 }, { opacity: 1, y: 0, duration: 0.5, stagger: 0.12, ease: 'power2.out' }, 0);
		}
		var fl = root.querySelectorAll('.prx-fl__in');
		if (fl.length) {
			text.fromTo(fl, { scale: 0, rotation: -45 }, { scale: 1, rotation: 0, duration: 0.5, stagger: { each: 0.03, from: 'random' }, ease: 'back.out(1.8)' }, 0.35);
		}

		/* The stage is CSS-sticky inside the hero, whose full height is reserved from first paint
		   (--prx-scene-len), so nothing here changes the page height. The timeline just follows it. */
		var CONTENT = 3.3, OVER = overlap ? 1 / speed : 0;
		var tl = gsap.timeline({
			defaults: { ease: 'none' },
			scrollTrigger: {
				trigger: root, start: 'top top', scrub: 0.8, invalidateOnRefresh: true, refreshPriority: 10,
				end: function () { return '+=' + Math.max(1, root.offsetHeight - stage.offsetHeight); },
				onRefreshInit: function () { st.a = 0; st.s = 1; measure(); },
				onUpdate: function (self) {
					var t = self.progress * tl.duration();
					document.documentElement.classList.toggle('prx-on-dark', t > 1.25 && t < tl.duration() - OVER * 0.08 - (overlap ? 0 : 0.02));
					if (t >= REVEAL && !shown) { shown = true; text.play(); }
					else if (t < REVEAL && shown) { shown = false; text.reverse(); }
				},
				onLeave: function () { document.documentElement.classList.remove('prx-on-dark'); },
				onLeaveBack: function () { document.documentElement.classList.remove('prx-on-dark'); }
			}
		});
		if (down) tl.to(down, { autoAlpha: 0, duration: 0.1 }, 0);
		tl.to(st, { a: 1, duration: 0.6, ease: 'power2.inOut', onUpdate: apply }, 0)
			.to(st, { s: function () { return g.S; }, duration: 1.35, ease: 'power3.in', onUpdate: apply }, 0.65)
			.to(pat, { scale: 1.3, duration: 1.9, ease: 'power2.in' }, 0)
			.to(q, { autoAlpha: 0, duration: 0.05 }, 2.0)
			.to(shade, { opacity: shadeTo, duration: 0.4 }, 1.7);
		tl.to({}, { duration: CONTENT - tl.duration() > 0 ? CONTENT - tl.duration() : 0.01 });
		if (OVER) tl.to({}, { duration: OVER });

		if (down) {
			down.addEventListener('click', function () {
				var s2 = tl.scrollTrigger;
				scrolled();
				window.scrollTo({ top: s2.start + (s2.end - s2.start) * 0.55, behavior: 'smooth' });
			});
		}
		softRefresh();
		/* web fonts move the "o" ring: re-measure the zoom only (no page refresh needed) */
		if (document.fonts && document.fonts.ready) document.fonts.ready.then(measure);
	}

	/* ---------------- Gap map ---------------- */
	function initGap(root) {
		var nums = root.querySelectorAll('[data-count]');
		var counted = false;
		function count() {
			if (counted) return;
			counted = true;
			nums.forEach(function (n, i) { setTimeout(function () { counter(n, 1700); }, i * 120); });
		}
		if (root.classList.contains('is-static') || reduce || !hasGsap()) {
			root.classList.add('is-static');
			if ('IntersectionObserver' in window && !reduce) {
				nums.forEach(function (n) { n.textContent = '0'; });
				var io = new IntersectionObserver(function (en) {
					en.forEach(function (e) { if (e.isIntersecting) { count(); io.disconnect(); } });
				}, { threshold: 0.3 });
				io.observe(root.querySelector('.prx-gap__stats') || root);
			}
			return;
		}
		var stage = root.querySelector('.prx-gap__stage'), lead = root.querySelector('.prx-gap__lead'),
			stats = root.querySelector('.prx-gap__stats'), title = root.querySelector('.prx-gap__title'),
			down = root.querySelector('.prx-gap__down');
		nums.forEach(function (n) { n.textContent = '0'; });

		gsap.from(title.children, { y: 70, opacity: 0, stagger: 0.1, duration: 1.1, ease: 'power3.out', scrollTrigger: { trigger: root, start: 'top 70%' } });
		var tl = gsap.timeline({
			scrollTrigger: {
				/* stage is CSS-sticky; its 130% scroll room is reserved in CSS from first paint */
				trigger: root, start: 'top top', end: function () { return '+=' + Math.max(1, root.offsetHeight - stage.offsetHeight); }, scrub: 0.6, invalidateOnRefresh: true, refreshPriority: 5,
				onUpdate: function (s) { if (s.progress > 0.42) count(); else if (s.progress < 0.3 && counted && s.direction < 0) { counted = false; nums.forEach(function (n) { n.__tok = null; n.textContent = '0'; }); } },
				onLeaveBack: function () { counted = false; nums.forEach(function (n) { n.__tok = null; n.textContent = '0'; }); }
			}
		});
		if (down) tl.to(down, { autoAlpha: 0, duration: 0.1 }, 0);
		if (lead) tl.to(lead, { y: -40, autoAlpha: 0, duration: 0.3, ease: 'power2.in' }, 0.1);
		if (stats) {
			tl.fromTo(stats, { y: 50, autoAlpha: 0 }, { y: 0, autoAlpha: 1, duration: 0.35, ease: 'power2.out' }, 0.38)
				.fromTo(stats.children, { y: 30 }, { y: 0, stagger: 0.06, duration: 0.3 }, 0.38);
		}
		tl.to(root.querySelector('.prx-gap__map'), { scale: 1.14, duration: 1 }, 0).to({}, { duration: 0.35 });
		if (down) {
			down.addEventListener('click', function () {
				var s2 = tl.scrollTrigger;
				window.scrollTo({ top: s2.start + (s2.end - s2.start) * 0.7, behavior: 'smooth' });
			});
		}
	}

	/* ---------------- Donate ---------------- */
	function initDonate(root) {
		var cnt = root.querySelector('.prx-cnt');
		if (cnt && !reduce && 'IntersectionObserver' in window) {
			var num = cnt.querySelector('[data-count]');
			cnt.classList.add('is-wait');
			if (num) num.textContent = '0';
			var io2 = new IntersectionObserver(function (en) {
				en.forEach(function (e) {
					if (!e.isIntersecting) return;
					cnt.classList.remove('is-wait');
					if (num) counter(num, 2000);
					io2.disconnect();
				});
			}, { threshold: 0.35 });
			io2.observe(cnt);
		}
		if (root.getAttribute('data-anim') !== '1' || reduce || !('IntersectionObserver' in window)) return;
		var segs = root.querySelectorAll('.prx-seg');
		var finals = [];
		segs.forEach(function (s) { finals.push(s.style.strokeDasharray); s.style.strokeDasharray = '0 1000'; });
		var card = root.querySelector('.prx-donut');
		if (!card) return;
		var io = new IntersectionObserver(function (en) {
			en.forEach(function (e) {
				if (!e.isIntersecting) return;
				segs.forEach(function (s, i) { setTimeout(function () { s.style.strokeDasharray = finals[i]; }, 200 + i * 350); });
				io.disconnect();
			});
		}, { threshold: 0.3 });
		io.observe(card);
	}


	/* ---------------- Reveal on scroll (inner pages) ---------------- */
	function reveal(root) {
		var els = root.querySelectorAll('[data-rv]:not(.is-in)');
		if (!els.length) return;
		if (reduce || !('IntersectionObserver' in window)) { els.forEach(function (e) { e.classList.add('is-in'); }); return; }
		var io = new IntersectionObserver(function (en) {
			en.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); } });
		}, { threshold: 0.12, rootMargin: '0px 0px -5% 0px' });
		els.forEach(function (e) { io.observe(e); });
	}

	/* ---------------- Find food locator ---------------- */
	function initLocator(root) {
		var q = root.querySelector('.prx-loc__q'), items = [].slice.call(root.querySelectorAll('.prx-loc__item')),
			empty = root.querySelector('.prx-loc__empty'), count = root.querySelector('.prx-loc__count'),
			frame = root.querySelector('.prx-loc__map iframe');
		function select(it) {
			items.forEach(function (x) { x.classList.toggle('is-active', x === it); });
			var a = it.getAttribute('data-addr');
			if (frame && a) frame.src = 'https://maps.google.com/maps?q=' + encodeURIComponent(a) + '&z=14&output=embed';
		}
		items.forEach(function (it) {
			it.addEventListener('click', function (e) { if (e.target.closest('a')) return; select(it); });
			it.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); select(it); } });
		});
		function filter() {
			var v = (q.value || '').toLowerCase().trim(), n = 0, first = null;
			items.forEach(function (it) {
				var ok = !v || it.getAttribute('data-hay').indexOf(v) > -1;
				it.hidden = !ok;
				if (ok) { n++; if (!first) first = it; }
			});
			if (empty) empty.hidden = n > 0;
			if (count) count.textContent = v ? n + (n === 1 ? ' location' : ' locations') : '';
			if (first && v) select(first);
		}
		if (q) q.addEventListener('input', filter);
		if (count && items.length) count.textContent = '';
		if (!items.length && empty) empty.hidden = false;
	}

	/* ---------------- Donation picker ---------------- */
	function initDonateForm(root) {
		var f = root.querySelector('.prx-dform');
		if (!f) return;
		var freq = 'once', amt = 0, cur = f.getAttribute('data-cur') || '$', tpl = f.getAttribute('data-btn') || 'Donate {amount}',
			go = f.querySelector('.prx-dform__go'), label = go.querySelector('span'), impact = f.querySelector('.prx-dform__impact'),
			custom = f.querySelector('.prx-dform__custom input'), amts = f.querySelectorAll('.prx-dform__amt');
		function url() {
			var once = f.getAttribute('data-once') || '', mon = f.getAttribute('data-monthly') || '', u;
			if (freq === 'monthly' && mon) u = mon; else u = once;
			if (!u) return f.getAttribute('data-fallback') || '#';
			if (u.indexOf('{amount}') > -1) u = u.split('{amount}').join(encodeURIComponent(amt)); else if (amt) u += (u.indexOf('?') > -1 ? '&' : '?') + 'amount=' + encodeURIComponent(amt);
			if (freq === 'monthly' && !mon) u += (u.indexOf('?') > -1 ? '&' : '?') + 'frequency=monthly';
			return u;
		}
		function update() {
			var shown = amt ? cur + Number(amt).toLocaleString('en-US') : '';
			label.textContent = tpl.replace('{amount}', shown).replace(/\s+$/, '') + (freq === 'monthly' && amt ? ' / month' : '');
			go.setAttribute('href', url());
			if (/^https?:/i.test(go.getAttribute('href'))) { go.setAttribute('target', '_blank'); go.setAttribute('rel', 'noopener'); }
		}
		amts.forEach(function (b) {
			b.addEventListener('click', function () {
				amts.forEach(function (x) { x.classList.remove('is-on'); x.setAttribute('aria-pressed', 'false'); });
				b.classList.add('is-on'); b.setAttribute('aria-pressed', 'true');
				amt = parseFloat(b.getAttribute('data-a')) || 0;
				if (custom) custom.value = '';
				if (impact) impact.textContent = b.getAttribute('data-impact') || '';
				update();
			});
		});
		if (custom) custom.addEventListener('input', function () {
			var v = parseFloat(custom.value);
			if (v > 0) { amt = v; amts.forEach(function (x) { x.classList.remove('is-on'); x.setAttribute('aria-pressed', 'false'); }); if (impact) impact.textContent = ''; update(); }
		});
		f.querySelectorAll('.prx-dform__freq button').forEach(function (b) {
			b.addEventListener('click', function () {
				f.querySelectorAll('.prx-dform__freq button').forEach(function (x) { x.classList.remove('is-on'); x.setAttribute('aria-pressed', 'false'); });
				b.classList.add('is-on'); b.setAttribute('aria-pressed', 'true');
				freq = b.getAttribute('data-f'); update();
			});
		});
		go.addEventListener('click', function (e) { if (go.getAttribute('href') === '#') e.preventDefault(); });
		var on = f.querySelector('.prx-dform__amt.is-on') || amts[0];
		if (on) on.click(); else update();
	}


	/* ---------------- Team: sideways scroll (pinned on laptops, swipe on phones) ---------------- */
	function initTeam(root) {
		var stage = root.querySelector('.prx-team__stage'), track = root.querySelector('.prx-team__track'), bar = root.querySelector('.prx-team__bar');
		if (!stage || !track) return;
		var G = window.gsap, ST = window.ScrollTrigger;
		var editor = document.body.classList.contains('elementor-editor-active');
		var dist = function () { return Math.max(0, track.scrollWidth - window.innerWidth); };
		if (!G || !ST || reduce || editor || !window.matchMedia) return;
		var mm = G.matchMedia();
		mm.add('(min-width: 901px) and (min-height: 560px)', function () {
			root.classList.add('is-pinned');
			var tw = G.to(track, {
				x: function () { return -dist(); }, ease: 'none',
				scrollTrigger: {
					trigger: root, start: 'top top', end: function () { return '+=' + dist(); },
					pin: true, scrub: 0.7, anticipatePin: 1, invalidateOnRefresh: true, refreshPriority: 1,
					onUpdate: function (self) { if (bar) bar.style.setProperty('--p', self.progress.toFixed(4)); }
				}
			});
			softRefresh();
			return function () { root.classList.remove('is-pinned'); tw.scrollTrigger && tw.scrollTrigger.kill(); tw.kill(); G.set(track, { clearProps: 'transform' }); };
		});
	}

	/* ---------------- What we've done ---------------- */
	function initImpact(root) {
		var route = root.querySelector('.prx-impact__route path'), pins = root.querySelectorAll('.prx-impact__pins i');
		function placePins() {
			if (!route || !pins.length || !route.getTotalLength) return;
			var L = route.getTotalLength(), box = route.ownerSVGElement.viewBox.baseVal;
			pins.forEach(function (p, i) {
				var pt = route.getPointAtLength(L * (0.02 + 0.96 * i / Math.max(1, pins.length - 1)));
				p.style.left = (pt.x / box.width * 100) + '%'; p.style.top = (pt.y / box.height * 100) + '%';
			});
		}
		placePins();
		var cards = root.querySelectorAll('.prx-impact__c');
		var done = function (c) { c.querySelectorAll('[data-count]').forEach(function (n) { if (!n.__c) { n.__c = 1; if (!reduce) counter(n, 1700); } }); };
		if (reduce || !('IntersectionObserver' in window)) { root.querySelectorAll('[data-rv]').forEach(function (e) { e.classList.add('is-in'); }); }
		else {
			var io = new IntersectionObserver(function (en) {
				en.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); done(e.target); io.unobserve(e.target); } });
			}, { threshold: 0.25 });
			cards.forEach(function (c) { io.observe(c); });
		}
		var tiles = root.querySelector('.prx-impact__tiles');
		if (hasGsap() && tiles && !reduce) {
			gsap.fromTo(tiles, { '--ty': '60px' }, { '--ty': '-60px', ease: 'none', scrollTrigger: { trigger: root, start: 'top bottom', end: 'bottom top', scrub: true } });
		}
		/* light header over the dark section */
		if ('IntersectionObserver' in window) {
			var hio = new IntersectionObserver(function (en) {
				en.forEach(function (e) { if (e.isIntersecting) { root.__dk = 1; document.documentElement.classList.add('prx-on-dark'); } else if (root.__dk) { root.__dk = 0; document.documentElement.classList.remove('prx-on-dark'); } });
			}, { rootMargin: '0px 0px -' + (window.innerHeight - 60) + 'px 0px' });
			hio.observe(root);
		}
	}

	/* ---------------- Gallery + lightbox ---------------- */
	var LB = null;
	function lightbox() {
		if (LB) return LB;
		var arrow = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
		var el = document.createElement('div');
		el.className = 'prx-lb';
		el.setAttribute('role', 'dialog');
		el.setAttribute('aria-modal', 'true');
		el.setAttribute('aria-label', 'Photo viewer');
		el.innerHTML = '<span class="prx-lb__count"></span><button type="button" class="prx-lb__close" aria-label="Close"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg></button>' +
			'<button type="button" class="prx-lb__prev" aria-label="Previous photo">' + arrow + '</button><button type="button" class="prx-lb__next" aria-label="Next photo">' + arrow + '</button>' +
			'<div class="prx-lb__stage"><span class="prx-lb__spin"></span><img class="prx-lb__img" alt=""><p class="prx-lb__cap"></p></div>';
		document.body.appendChild(el);
		var img = el.querySelector('.prx-lb__img'), cap = el.querySelector('.prx-lb__cap'), cnt = el.querySelector('.prx-lb__count');
		var list = [], idx = 0, last = null, sx = 0;
		function show(i) {
			if (!list.length) return;
			idx = (i + list.length) % list.length;
			var a = list[idx];
			el.classList.add('is-busy');
			img.classList.add('is-loading');
			var pre = new Image();
			pre.onload = pre.onerror = function () {
				img.src = a.getAttribute('data-full');
				img.alt = a.getAttribute('data-caption') || '';
				el.classList.remove('is-busy');
				requestAnimationFrame(function () { img.classList.remove('is-loading'); });
				var n = list[(idx + 1) % list.length]; if (n) { var p2 = new Image(); p2.src = n.getAttribute('data-full'); }
			};
			pre.src = a.getAttribute('data-full');
			cap.textContent = a.getAttribute('data-caption') || '';
			cnt.textContent = (idx + 1) + ' / ' + list.length;
		}
		function open(items, i, from) {
			list = items; last = from || null;
			el.classList.add('is-open');
			document.documentElement.classList.add('prx-lb-open');
			show(i);
			setTimeout(function () { el.querySelector('.prx-lb__close').focus({ preventScroll: true }); }, 50);
		}
		function close() {
			el.classList.remove('is-open');
			document.documentElement.classList.remove('prx-lb-open');
			if (last) last.focus({ preventScroll: true });
		}
		el.querySelector('.prx-lb__close').addEventListener('click', close);
		el.querySelector('.prx-lb__prev').addEventListener('click', function () { show(idx - 1); });
		el.querySelector('.prx-lb__next').addEventListener('click', function () { show(idx + 1); });
		el.addEventListener('click', function (e) { if (e.target === el || e.target.classList.contains('prx-lb__stage')) close(); });
		document.addEventListener('keydown', function (e) {
			if (!el.classList.contains('is-open')) return;
			if (e.key === 'Escape') close();
			else if (e.key === 'ArrowLeft') show(idx - 1);
			else if (e.key === 'ArrowRight') show(idx + 1);
		});
		img.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
		img.addEventListener('touchend', function (e) {
			var dx = e.changedTouches[0].clientX - sx;
			if (Math.abs(dx) > 45) show(idx + (dx < 0 ? 1 : -1));
		});
		LB = { open: open };
		return LB;
	}

	function initGallery(root) {
		var items = [].slice.call(root.querySelectorAll('.prx-gal__item'));
		var btns = root.querySelectorAll('.prx-gal__filters button');
		btns.forEach(function (b) {
			b.addEventListener('click', function () {
				btns.forEach(function (x) { x.classList.toggle('is-on', x === b); });
				var c = b.getAttribute('data-cat');
				items.forEach(function (it) {
					var ok = !c || it.getAttribute('data-cat') === c;
					it.hidden = !ok;
					if (ok) { it.style.animation = 'none'; void it.offsetWidth; it.style.animation = ''; }
				});
			});
		});
		root.addEventListener('click', function (e) {
			var a = e.target.closest('.prx-gal__link');
			if (!a || !root.contains(a)) return;
			e.preventDefault();
			var vis = items.filter(function (it) { return !it.hidden; }).map(function (it) { return it.querySelector('.prx-gal__link'); });
			lightbox().open(vis, vis.indexOf(a), a);
		});
	}


	/* ---------------- Story page (About) ---------------- */
	function initStory(root) {
		var light = root.querySelector('[data-light]');
		function onScroll() {
			var r = root.getBoundingClientRect(), vh = window.innerHeight;
			var lt = light ? light.getBoundingClientRect().top : 1e9;
			root.classList.toggle('is-light', lt < vh * 0.62);
			var headerDark = r.top <= 40 && r.bottom > 40 && lt > 60;
			if (root.__dark !== headerDark) {
				root.__dark = headerDark;
				document.documentElement.classList.toggle('prx-on-dark', headerDark);
			}
		}
		window.addEventListener('scroll', onScroll, { passive: true });
		window.addEventListener('resize', onScroll);
		onScroll();
		var bgv = root.querySelector('video.prx-story__bgv');
		if (bgv && !reduce) bgVideo(bgv, bgv.parentElement, false);
		root.querySelectorAll('.prx-story__play').forEach(function (b) {
			b.addEventListener('click', function () {
				var m = document.createElement('div');
				m.className = 'prx-vm';
				var emb = b.getAttribute('data-embed'), src = b.getAttribute('data-src');
				var inner = emb ? '<iframe src="' + emb + '" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen title="Video"></iframe>' : '<video src="' + src + '" controls autoplay playsinline></video>';
				m.innerHTML = '<button type="button" class="prx-vm__close" aria-label="Close video"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg></button><div class="prx-vm__box">' + inner + '</div>';
				document.body.appendChild(m);
				document.documentElement.classList.add('prx-lb-open');
				requestAnimationFrame(function () { m.classList.add('is-open'); });
				function close() { m.classList.remove('is-open'); document.documentElement.classList.remove('prx-lb-open'); setTimeout(function () { m.remove(); }, 320); document.removeEventListener('keydown', esc); b.focus(); }
				function esc(e) { if (e.key === 'Escape') close(); }
				m.querySelector('.prx-vm__close').addEventListener('click', close);
				m.addEventListener('click', function (e) { if (e.target === m) close(); });
				document.addEventListener('keydown', esc);
				m.querySelector('.prx-vm__close').focus();
			});
		});
	}

	var INIT = { header: initHeader, hero: initHero, gap: initGap, donate: initDonate, footer: function () {}, locator: initLocator, 'donate-form': initDonateForm, gallery: initGallery, story: initStory, team: initTeam, impact: initImpact, 'volunteer-page': function () {}, 'gap-map': function () {} };

	function init(el) {
		var root = el && el.matches && el.matches('[data-prx]') ? el : (el && el.querySelector ? el.querySelector('[data-prx]') : null);
		if (!root || root.__prx) return;
		root.__prx = true;
		cleanup();
		var fn = INIT[root.getAttribute('data-prx')];
		try { if (fn) fn(root); } catch (err) { if (window.console) console.error('PanRelief', err); }
		reveal(root);
	}

	function initAll() {
		document.querySelectorAll('[data-prx]').forEach(init);
		softRefresh();
	}

	/* Elementor hooks (also runs inside the editor preview) */
	window.addEventListener('elementor/frontend/init', function () {
		if (!window.elementorFrontend || !elementorFrontend.hooks) return;
		['header', 'hero', 'gap', 'donate', 'footer', 'page-hero', 'split', 'cards', 'steps', 'faq', 'cta', 'contact', 'locator', 'posts', 'richtext', 'donate-form', 'gallery', 'story', 'team', 'newsletter', 'gap-map', 'donate-page', 'volunteer-page', 'impact', 'volunteer-full', 'donate-full'].forEach(function (n) {
			elementorFrontend.hooks.addAction('frontend/element_ready/prx-' + n + '.default', function ($scope) {
				init($scope[0]);
				softRefresh();
			});
		});
	});

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initAll);
	} else {
		initAll();
	}
})();
