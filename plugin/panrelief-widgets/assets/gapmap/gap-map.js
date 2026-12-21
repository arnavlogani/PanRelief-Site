/*! PanRelief · Gap Map page: need map explorer, ZIP profile and donor-tool preview */
(function () {
	'use strict';
	var D = window.GAPMAP;
	if (!D || !document.querySelector('.gm')) return;
	var NS = 'http://www.w3.org/2000/svg';
	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var $ = function (s, r) { return (r || document).querySelector(s); };
	var fmt = function (n) { return n == null ? '–' : Math.round(n).toLocaleString('en-US'); };
	var el = function (tag, attrs) { var e = document.createElementNS(NS, tag); for (var k in attrs) e.setAttribute(k, attrs[k]); return e; };

	/* USPS post-office names for Long Island ZIP codes (labels only) */
	var NAMES = {'06390':'Fishers Island','11001':'Floral Park','11003':'Elmont','11010':'Franklin Square','11020':'Great Neck','11021':'Great Neck','11023':'Great Neck','11024':'Great Neck','11030':'Manhasset','11040':'New Hyde Park','11042':'New Hyde Park','11050':'Port Washington','11096':'Inwood','11501':'Mineola','11507':'Albertson','11509':'Atlantic Beach','11510':'Baldwin','11514':'Carle Place','11516':'Cedarhurst','11518':'East Rockaway','11520':'Freeport','11530':'Garden City','11542':'Glen Cove','11545':'Glen Head','11547':'Glenwood Landing','11548':'Greenvale','11549':'Hempstead','11550':'Hempstead','11552':'West Hempstead','11553':'Uniondale','11554':'East Meadow','11557':'Hewlett','11558':'Island Park','11559':'Lawrence','11560':'Locust Valley','11561':'Long Beach','11563':'Lynbrook','11565':'Malverne','11566':'Merrick','11568':'Old Westbury','11569':'Point Lookout','11570':'Rockville Centre','11572':'Oceanside','11575':'Roosevelt','11576':'Roslyn','11577':'Roslyn Heights','11579':'Sea Cliff','11580':'Valley Stream','11581':'Valley Stream','11590':'Westbury','11596':'Williston Park','11598':'Woodmere','11701':'Amityville','11702':'Babylon','11703':'North Babylon','11704':'West Babylon','11705':'Bayport','11706':'Bay Shore','11709':'Bayville','11710':'Bellmore','11713':'Bellport','11714':'Bethpage','11715':'Blue Point','11716':'Bohemia','11717':'Brentwood','11718':'Brightwaters','11719':'Brookhaven','11720':'Centereach','11721':'Centerport','11722':'Central Islip','11724':'Cold Spring Harbor','11725':'Commack','11726':'Copiague','11727':'Coram','11729':'Deer Park','11730':'East Islip','11731':'East Northport','11732':'East Norwich','11733':'East Setauket','11735':'Farmingdale','11738':'Farmingville','11740':'Greenlawn','11741':'Holbrook','11742':'Holtsville','11743':'Huntington','11746':'Huntington Station','11747':'Melville','11751':'Islip','11752':'Islip Terrace','11753':'Jericho','11754':'Kings Park','11755':'Lake Grove','11756':'Levittown','11757':'Lindenhurst','11758':'Massapequa','11762':'Massapequa Park','11763':'Medford','11764':'Miller Place','11765':'Mill Neck','11766':'Mount Sinai','11767':'Nesconset','11768':'Northport','11769':'Oakdale','11770':'Ocean Beach','11771':'Oyster Bay','11772':'Patchogue','11776':'Port Jefferson Station','11777':'Port Jefferson','11778':'Rocky Point','11779':'Ronkonkoma','11780':'St. James','11782':'Sayville','11783':'Seaford','11784':'Selden','11786':'Shoreham','11787':'Smithtown','11788':'Hauppauge','11789':'Sound Beach','11790':'Stony Brook','11791':'Syosset','11792':'Wading River','11793':'Wantagh','11795':'West Islip','11796':'West Sayville','11797':'Woodbury','11798':'Wyandanch','11801':'Hicksville','11803':'Plainview','11804':'Old Bethpage','11901':'Riverhead','11930':'Amagansett','11931':'Aquebogue','11932':'Bridgehampton','11933':'Calverton','11934':'Center Moriches','11935':'Cutchogue','11937':'East Hampton','11939':'East Marion','11940':'East Moriches','11941':'Eastport','11942':'East Quogue','11944':'Greenport','11946':'Hampton Bays','11947':'Jamesport','11948':'Laurel','11949':'Manorville','11950':'Mastic','11951':'Mastic Beach','11952':'Mattituck','11953':'Middle Island','11954':'Montauk','11955':'Moriches','11956':'New Suffolk','11957':'Orient','11958':'Peconic','11959':'Quogue','11960':'Remsenburg','11961':'Ridge','11962':'Sagaponack','11963':'Sag Harbor','11964':'Shelter Island','11965':'Shelter Island Heights','11967':'Shirley','11968':'Southampton','11970':'South Jamesport','11971':'Southold','11972':'Speonk','11973':'Upton','11975':'Wainscott','11976':'Water Mill','11977':'Westhampton','11978':'Westhampton Beach','11980':'Yaphank'};
	var CLASS = {1: 'Lowest need', 2: 'Low', 3: 'Moderate', 4: 'High', 5: 'Highest need'};
	var IND = ['SNAP participation', 'Poverty', 'Child poverty', 'Senior poverty', 'Median income (lower = more need)', 'Severe housing cost burden', 'Households with no vehicle'];

	var Z = D.z, byZ = {};
	Z.forEach(function (f) { byZ[f.z] = f; f.name = NAMES[f.z] || ''; });
	var W = D.meta.w, H = D.meta.h, PAD = 10;
	var full = { x: -PAD, y: -40, w: W + PAD * 2, h: (W + PAD * 2) * 520 / 1036 };

	/* =============== hero: illustrated map + yellow ghost map =============== */
	(function () {
		var hm = $('#gm-hero-map'), gh = $('#gm-ghost');
		if (gh) {
			gh.setAttribute('viewBox', '-40 -260 1080 960');
			var YEL = { 1: '#FFF0BC', 2: '#FCE49A', 3: '#F8D67A', 4: '#F2C85E', 5: '#EAB749' };
			Z.forEach(function (f) { gh.appendChild(el('path', { d: f.d, fill: YEL[f.q] || '#FFF0BC' })); });
		}
		if (!hm) return;
		hm.setAttribute('viewBox', '-12 -100 1024 580');
		var edge = el('g', { 'class': 'gm-hedge', transform: 'translate(0 9)' });
		var top = el('g', {});
		Z.forEach(function (f) {
			edge.appendChild(el('path', { d: f.d }));
			top.appendChild(el('path', { d: f.d, 'class': 'gm-hz ' + (f.q ? 'q' + f.q : 'qn') }));
		});
		hm.appendChild(edge); hm.appendChild(top);
		/* sparkles in the brand's four-point star */
		[[150, -40, 9], [880, -20, 12], [960, 330, 8], [40, 360, 10]].forEach(function (s) {
			var k = s[2];
			hm.appendChild(el('path', { 'class': 'gm-hspark', d: 'M' + s[0] + ' ' + (s[1] - k) + ' L' + (s[0] + k * .22) + ' ' + (s[1] - k * .22) + ' L' + (s[0] + k) + ' ' + s[1] + ' L' + (s[0] + k * .22) + ' ' + (s[1] + k * .22) + ' L' + s[0] + ' ' + (s[1] + k) + ' L' + (s[0] - k * .22) + ' ' + (s[1] + k * .22) + ' L' + (s[0] - k) + ' ' + s[1] + ' L' + (s[0] - k * .22) + ' ' + (s[1] - k * .22) + ' Z' }));
		});
		[['11550', 0, -1], ['11717', .25, 1], ['11901', .5, 1]].forEach(function (pinDef) {
			var f = byZ[pinDef[0]]; if (!f) return;
			var x = f.c[0], y = f.c[1], h = 62;
			var g = el('g', { 'class': 'gm-hpin', style: '--pd:' + (0.9 + pinDef[1]) + 's' });
			g.appendChild(el('circle', { 'class': 'ring', cx: x, cy: y, r: 9 }));
			g.appendChild(el('line', { 'class': 'stem', x1: x, y1: y, x2: x, y2: y - h }));
			g.appendChild(el('circle', { 'class': 'head', cx: x, cy: y - h, r: 10 }));
			var chip = el('g', { 'class': 'chip' });
			var t = el('text', { y: y - h - 27 });
			t.textContent = (f.name || f.z) + ' · ' + f.z;
			var rect = el('rect', { rx: 19, height: 38 });
			chip.appendChild(rect); chip.appendChild(t); g.appendChild(chip);
			hm.appendChild(g);
			var w = (t.getComputedTextLength ? t.getComputedTextLength() : 160) + 34;
			var cx = x + pinDef[2] * 0; t.setAttribute('x', cx - w / 2 + 17);
			rect.setAttribute('x', cx - w / 2); rect.setAttribute('y', y - h - 53); rect.setAttribute('width', w);
		});
	})();

	/* =============== explorer map =============== */
	var svg = $('#gm-svg'), zones = $('#gm-zones'), flags = $('#gm-flags'), selG = $('#gm-sel');
	var map = $('#gm-map'), tip = $('#gm-tip'), live = $('#gm-map-live');
	var vb = Object.assign({}, full), selected = null;
	var filt = { classes: {}, confident: false };

	function setVB(v) { vb = v; svg.classList.toggle('is-zoomed', v.w < full.w * .75); svg.setAttribute('viewBox', [v.x, v.y, v.w, v.h].map(function (n) { return n.toFixed(2); }).join(' ')); }
	/* fit the whole island to whatever shape the map box has */
	function fit() {
		var r = map.getBoundingClientRect(); if (!r.width || !r.height) return;
		var a = r.width / r.height, bx = -PAD, by = -PAD, bw = W + PAD * 2, bh = H + PAD * 2;
		if (bw / bh < a) { var nw = bh * a; full = { x: bx - (nw - bw) / 2, y: by, w: nw, h: bh }; }
		else { var nh = bw / a; full = { x: bx, y: by - (nh - bh) / 2, w: bw, h: nh }; }
	}
	fit(); setVB(full);
	svg.setAttribute('preserveAspectRatio', 'xMidYMid meet');
	var rzT; window.addEventListener('resize', function () {
		clearTimeout(rzT); rzT = setTimeout(function () {
			var zoomed = vb.w < full.w * .98, c = [vb.x + vb.w / 2, vb.y + vb.h / 2], k = full.w / vb.w;
			fit(); if (!zoomed) return setVB(full);
			var w = full.w / k, h = w * full.h / full.w; setVB({ x: c[0] - w / 2, y: c[1] - h / 2, w: w, h: h });
		}, 120);
	});

	Z.forEach(function (f) {
		var p = el('path', { d: f.d, 'class': 'gm-z ' + (f.q ? 'q' + f.q : 'qn'), 'data-z': f.z });
		f.path = p; zones.appendChild(p);
		if (f.low) {
			var g = el('g', { 'class': 'gm-flag', transform: 'translate(' + f.c[0] + ' ' + f.c[1] + ')' });
			g.appendChild(el('circle', { r: 5.2 }));
			var t = el('text', {}); t.textContent = '!'; g.appendChild(t);
			f.flag = g; flags.appendChild(g);
		}
	});

	function label(f) { return f.z + (f.name ? ' · ' + f.name : ''); }
	function classText(f) { return f.q ? f.q + ' · ' + CLASS[f.q] : 'Insufficient data'; }

	/* tooltip + selection */
	map.addEventListener('pointermove', function (e) {
		var z = e.target.getAttribute && e.target.getAttribute('data-z');
		if (!z || dragging) { tip.hidden = true; return; }
		var f = byZ[z], r = map.getBoundingClientRect();
		tip.innerHTML = '<b>' + label(f) + '</b><br>' + classText(f) + (f.low ? ' · low confidence' : '');
		tip.style.left = (e.clientX - r.left) + 'px'; tip.style.top = (e.clientY - r.top) + 'px';
		tip.hidden = false;
	});
	map.addEventListener('pointerleave', function () { tip.hidden = true; });
	map.addEventListener('click', function (e) {
		if (moved) return;
		var z = e.target.getAttribute && e.target.getAttribute('data-z');
		if (z) select(z, { announce: true });
	});

	function select(z, o) {
		var f = byZ[z]; if (!f) return;
		selected = f;
		selG.innerHTML = '';
		selG.appendChild(el('path', { d: f.d, 'class': 'gm-selhalo' }));
		selG.appendChild(el('path', { d: f.d, 'class': 'gm-selpath' }));
		renderProfile(f); renderStory(f);
		if (o && o.announce) live.textContent = 'ZIP ' + label(f) + ', need class ' + classText(f) + (f.low ? ', low confidence.' : '.');
		if (o && o.zoom) zoomTo(f, 2.2);
		if (o && o.announce && history.replaceState) history.replaceState(null, '', '#zip=' + f.z);
	}

	/* filters */
	var list = $('.gm-classes');
	var counts = {}; Z.forEach(function (f) { var k = f.q || 'n'; counts[k] = (counts[k] || 0) + 1; });
	[1, 2, 3, 4, 5, 'n'].forEach(function (k) {
		var li = document.createElement('li');
		li.innerHTML = '<button type="button" aria-pressed="false" data-q="' + k + '"><i style="background:' + (k === 'n' ? 'repeating-linear-gradient(45deg,#F4ECD8 0 3px,#D8C9A8 3px 5px)' : 'var(--gm-q' + k + ')') + '"></i><span>' + (k === 'n' ? 'No data' : CLASS[k].replace(' need', '')) + '</span><b>' + (counts[k] || 0) + '</b></button>';
		list.appendChild(li);
	});
	list.addEventListener('click', function (e) {
		var b = e.target.closest('button'); if (!b) return;
		var k = b.getAttribute('data-q'), on = b.getAttribute('aria-pressed') !== 'true';
		b.setAttribute('aria-pressed', on);
		if (on) filt.classes[k] = 1; else delete filt.classes[k];
		applyFilter();
	});
	$('#gm-confident').addEventListener('change', function () { filt.confident = this.checked; applyFilter(); });
	function visible(f) {
		var any = Object.keys(filt.classes).length;
		if (any && !filt.classes[f.q || 'n']) return false;
		if (filt.confident && f.low) return false;
		return true;
	}
	function applyFilter() {
		list.classList.toggle('has-on', Object.keys(filt.classes).length > 0);
		var n = 0;
		Z.forEach(function (f) {
			var v = visible(f); if (v) n++;
			f.path.classList.toggle('is-off', !v);
			if (f.flag) f.flag.classList.toggle('is-off', !v);
		});
		live.textContent = n + ' of 175 ZIP code areas shown.';
	}

	/* search */
	var dl = $('#gm-zips');
	Z.slice().sort(function (a, b) { return a.z < b.z ? -1 : 1; }).forEach(function (f) {
		var o = document.createElement('option'); o.value = f.z; if (f.name) o.label = f.name; dl.appendChild(o);
	});
	$('#gm-search-form').addEventListener('submit', function (e) {
		e.preventDefault();
		var v = $('#gm-search').value.trim(), msg = $('#gm-search-msg');
		var f = byZ[v] || Z.filter(function (x) { return x.name && x.name.toLowerCase() === v.toLowerCase(); })[0];
		if (!f) { msg.textContent = /^\d{5}$/.test(v) ? 'That ZIP code isn’t in Nassau or Suffolk.' : 'Enter a 5-digit Long Island ZIP code.'; return; }
		msg.textContent = '';
		select(f.z, { announce: true, zoom: true });
	});

	/* zoom + pan */
	function anim(to) {
		if (reduce) return setVB(to);
		var from = Object.assign({}, vb), t0 = null, dur = 650;
		function step(t) {
			if (!t0) t0 = t;
			var p = Math.min(1, (t - t0) / dur), e = 1 - Math.pow(1 - p, 3);
			setVB({ x: from.x + (to.x - from.x) * e, y: from.y + (to.y - from.y) * e, w: from.w + (to.w - from.w) * e, h: from.h + (to.h - from.h) * e });
			if (p < 1) requestAnimationFrame(step);
		}
		requestAnimationFrame(step);
	}
	function zoomAt(cx, cy, k) {
		var w = Math.min(full.w, Math.max(full.w / 8, vb.w / k)), h = w * full.h / full.w;
		anim(clampV({ x: cx - w / 2, y: cy - h / 2, w: w, h: h }));
	}
	function clampV(v) {
		v.x = Math.min(Math.max(v.x, full.x), full.x + full.w - v.w);
		v.y = Math.min(Math.max(v.y, full.y), full.y + full.h - v.h);
		return v;
	}
	function zoomTo(f, k) { var w = full.w / k, h = w * full.h / full.w; anim(clampV({ x: f.c[0] - w / 2, y: f.c[1] - h / 2, w: w, h: h })); }
	document.querySelector('.gm-zoom').addEventListener('click', function (e) {
		var b = e.target.closest('button'); if (!b) return;
		var m = b.getAttribute('data-zoom');
		if (m === 'reset') return anim(full);
		var c = selected && m === 'in' ? selected.c : [vb.x + vb.w / 2, vb.y + vb.h / 2];
		zoomAt(c[0], c[1], m === 'in' ? 1.8 : 1 / 1.8);
	});
	var dragging = false, moved = false, last = null;
	map.addEventListener('pointerdown', function (e) {
		if (e.button !== 0 || vb.w >= full.w - 1) { moved = false; return; }
		dragging = true; moved = false; last = [e.clientX, e.clientY]; map.style.cursor = 'grabbing';
	});
	window.addEventListener('pointermove', function (e) {
		if (!dragging) return;
		var r = map.getBoundingClientRect(), s = vb.w / r.width;
		var dx = (e.clientX - last[0]) * s, dy = (e.clientY - last[1]) * s;
		if (Math.abs(e.clientX - last[0]) + Math.abs(e.clientY - last[1]) > 2) moved = true;
		last = [e.clientX, e.clientY];
		setVB({ x: vb.x - dx, y: vb.y - dy, w: vb.w, h: vb.h });
	});
	window.addEventListener('pointerup', function () { dragging = false; map.style.cursor = ''; setTimeout(function () { moved = false; }, 0); });

	/* keyboard: arrows hop to the nearest area in that direction, +/- zoom */
	map.addEventListener('keydown', function (e) {
		var dir = { ArrowLeft: [-1, 0], ArrowRight: [1, 0], ArrowUp: [0, -1], ArrowDown: [0, 1] }[e.key];
		if (e.key === '+' || e.key === '=') { e.preventDefault(); return zoomAt((selected || {c: [W / 2, H / 2]}).c[0], (selected || {c: [W / 2, H / 2]}).c[1], 1.8); }
		if (e.key === '-') { e.preventDefault(); return zoomAt(vb.x + vb.w / 2, vb.y + vb.h / 2, 1 / 1.8); }
		if (e.key === '0') { e.preventDefault(); return anim(full); }
		if (!dir) return;
		e.preventDefault();
		var cur = selected || byZ['11901'], best = null, bs = Infinity;
		Z.forEach(function (f) {
			if (f === cur || !visible(f)) return;
			var dx = f.c[0] - cur.c[0], dy = f.c[1] - cur.c[1];
			var along = dx * dir[0] + dy * dir[1]; if (along <= 0) return;
			var across = Math.abs(dx * dir[1] - dy * dir[0]);
			var s = along + across * 2.2; if (s < bs) { bs = s; best = f; }
		});
		if (best) {
			select(best.z, { announce: true });
			if (vb.w < full.w - 1) { var b = best.c; if (b[0] < vb.x || b[0] > vb.x + vb.w || b[1] < vb.y || b[1] > vb.y + vb.h) anim({ x: b[0] - vb.w / 2, y: b[1] - vb.h / 2, w: vb.w, h: vb.h }); }
		}
	});

	/* =============== ZIP profile =============== */
	var prof = $('#gm-profile');
	var F = function (k) { return prof.querySelector('[data-f="' + k + '"]'); };
	var scores = Z.filter(function (f) { return f.score != null; }).map(function (f) { return f.score; });
	var sMin = Math.min.apply(null, scores), sMax = Math.max.apply(null, scores);
	var pos = function (s) { return ((s - sMin) / (sMax - sMin) * 96 + 2).toFixed(2) + '%'; };
	var strip = F('strip');
	scores.forEach(function (s) { var i = document.createElement('i'); i.style.left = pos(s); strip.appendChild(i); });

	function pct(v) { return v == null ? '–' : (v * 100).toFixed(1) + '%'; }
	/* meter range per signal: 0 (or 5th percentile for income) to the 95th percentile */
	function q(arr, p) { var v = arr.slice().sort(function (a, b) { return a - b; }); return v[Math.min(v.length - 1, Math.floor(p * (v.length - 1)))]; }
	var RANGE = IND.map(function (_, i) {
		var v = Z.map(function (f) { return f.ind ? f.ind[i] : null; }).filter(function (x) { return x != null; });
		return [i === 4 ? q(v, .03) : 0, q(v, .97)];
	});
	function meterPos(i, v) { var r = RANGE[i]; return Math.max(0, Math.min(100, (v - r[0]) / (r[1] - r[0]) * 100)); }
	var XI = {
		people: '<circle cx="9" cy="8" r="3.2"/><path d="M3 20a6 6 0 0 1 12 0"/><circle cx="17" cy="9" r="2.5"/><path d="M15.5 14.2A5 5 0 0 1 21 19"/>',
		rate: '<circle cx="12" cy="12" r="9"/><path d="M12 3v9l6.4 6.4"/>',
		rank: '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
		cls: '<path d="M12 21s-7-5.6-7-11a7 7 0 0 1 14 0c0 5.4-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
		agree: '<circle cx="9" cy="12" r="5.5"/><circle cx="15" cy="12" r="5.5"/>'
	};
	function xI(k) { return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + (XI[k] || ICON[k]) + '</svg>'; }
	function setAll(k, v, html) { document.querySelectorAll('#breakdown [data-f="' + k + '"]').forEach(function (n) { if (html) n.innerHTML = v; else n.textContent = v; }); }
	function renderProfile(f) {
		setAll('zip', f.z); setAll('place', f.name || 'Long Island');
		F('ic-people').innerHTML = xI('people'); F('ic-rate').innerHTML = xI('rate'); F('ic-rank').innerHTML = xI('rank'); F('ic-class').innerHTML = xI('cls');
		F('n').textContent = f.n == null ? '–' : fmt(f.n);
		F('rate').textContent = f.rate == null ? '–' : f.rate.toFixed(1) + '%';
		F('rate-avg').textContent = AVG_RATE.toFixed(1) + '%';
		F('rank').textContent = f.rank ? '#' + f.rank : '–';
		F('rank-sub').textContent = f.rank ? 'of ' + ranked.length + ' ranked areas for need' : 'not ranked: not enough data';
		var pill = F('pill'); pill.textContent = classText(f); pill.setAttribute('data-q', f.q || 'n');
		F('conf-sub').textContent = f.q == null ? 'Not rated' : f.low ? 'Low confidence' : 'Normal confidence';
		F('conf-sub').classList.toggle('is-low', !!f.low || f.q == null);

		/* seven signals */
		var have = (f.ind || []).filter(function (x) { return x != null; }).length;
		if (!have) {
			F('signals').innerHTML = '<li class="gm-sig__none">' + svgI('survey') + '<div><b>No Census numbers for this area</b><span>The Census Bureau suppressed or did not publish these numbers here, so there is nothing to compare. This area’s ranking rests on the survey estimate alone, which is why the map flags it.</span></div></li>';
		} else F('signals').innerHTML = IND.map(function (name, i) {
			var D = DRV[i], v = f.ind ? f.ind[i] : null, z = f.iz ? f.iz[i] : null, av = AVG[i];
			var val = function (x) { return i === 4 ? '$' + fmt(x) : pct(x); };
			if (v == null) return '<li class="is-na"><p class="gm-sig__t">' + svgI(D.ic) + '<b>' + D.t.replace('Lower income', 'Household income') + '</b></p><strong>–</strong><span>No Census number for this area</span></li>';
			var st = z == null ? 'avg' : z >= .25 ? 'more' : z <= -.25 ? 'less' : 'avg';
			var tag = { more: 'Higher need than average', less: 'Lower need than average', avg: 'About average' }[st];
			return '<li class="is-' + st + '"><p class="gm-sig__t">' + svgI(D.ic) + '<b>' + D.t.replace('Lower income', 'Household income') + '</b></p>' +
				'<strong>' + val(v) + '</strong><span>' + D.s + '</span>' +
				'<div class="gm-meter" role="img" aria-label="' + val(v) + ' here, ' + val(av) + ' Long Island average"><i class="gm-meter__avg" style="left:' + meterPos(i, av) + '%"></i><i class="gm-meter__me" style="left:' + meterPos(i, v) + '%"></i></div>' +
				'<small><em class="gm-tag">' + tag + '</em> Long Island average ' + val(av) + '</small></li>';
		}).join('') + '<li class="gm-sig__key"><p><i class="gm-meter__me"></i>This area</p><p><i class="gm-meter__avg"></i>Long Island average</p><p class="gm-sig__note">For income, lower means more need.</p></li>';

		/* checks */
		var gap = f.zd != null && f.zi != null ? Math.abs(f.zd - f.zi) : null;
		var checks = [
			[f.adults != null && f.adults >= 500, 'people', 'Enough people', f.adults != null ? fmt(f.adults) + ' adults live here. We need at least 500.' : 'No adult count for this area.'],
			[f.rate != null, 'survey', 'A survey number', f.rate != null ? 'A survey estimate of food insecurity exists here.' : 'There is no survey estimate here.'],
			[(f.k || 0) >= 4, 'rank', 'Census coverage', (f.k || 0) + ' of 7 Census signals are present. We need at least 4.'],
			[gap != null && gap < 1.5, 'agree', 'Sources agree', gap != null ? 'The survey and Census differ by ' + gap.toFixed(2) + '. Under 1.5 counts as agreeing.' : 'Nothing to compare without both sources.']
		];
		var ok = checks.filter(function (c) { return c[0]; }).length;
		F('passed').textContent = ok + ' of 4 checks passed';
		var pk = prof.querySelector('[data-gm-pick]'); if (pk) pk.hidden = f.z === pk.getAttribute('data-gm-pick');
		F('passed').classList.toggle('is-low', ok < 4);
		F('checks').innerHTML = checks.map(function (c) {
			return '<li class="' + (c[0] ? 'ok' : 'no') + '"><span class="gm-chk__ic">' + xI(c[1]) + '<i aria-hidden="true"></i></span><b>' + c[2] + '<span class="screen-reader-text">' + (c[0] ? ': passed' : ': failed') + '</span></b><span>' + c[3] + '</span></li>';
		}).join('');

		/* distribution */
		var me = strip.querySelector('.gm-strip__me');
		me.style.display = f.score == null ? 'none' : '';
		if (f.score != null) me.style.left = pos(f.score);
		F('strip-lbl').textContent = f.z;
		F('score').textContent = f.score == null ? 'not scored' : 'need score ' + f.score.toFixed(2);
	}

	/* =============== story card: the at-a-glance version =============== */
	var story = $('#gm-story');
	var S = function (k) { return story.querySelector('[data-s="' + k + '"]'); };
	function avg(get) { var v = Z.map(get).filter(function (x) { return x != null; }); return v.reduce(function (a, b) { return a + b; }, 0) / v.length; }
	var AVG = IND.map(function (_, i) { return avg(function (f) { return f.ind ? f.ind[i] : null; }); });
	var AVG_RATE = avg(function (f) { return f.rate; });
	var ranked = Z.filter(function (f) { return f.score != null; }).sort(function (a, b) { return b.score - a.score; });
	ranked.forEach(function (f, i) { f.rank = i + 1; });
	var GROUP = { 1: 'lowest-need group', 2: 'second-lowest need group', 3: 'middle group for need', 4: 'second-highest need group', 5: 'highest-need group' };
	var ICON = {
		snap: '<path d="M5 9h14l-1.5 10.5a1 1 0 0 1-1 .9H7.5a1 1 0 0 1-1-.9z"/><path d="M9 9 12 4l3 5"/><path d="M9.5 13v4M14.5 13v4"/>',
		pov: '<rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18"/><circle cx="16" cy="14.5" r="1.3"/>',
		kid: '<circle cx="12" cy="7" r="3"/><path d="M8 21v-5a4 4 0 0 1 8 0v5"/>',
		senior: '<circle cx="11" cy="5" r="2.5"/><path d="M11 9v6l-3 6M11 15l3 6M8 12l3-3 3 2"/><path d="M17 12v9"/>',
		inc: '<circle cx="12" cy="12" r="9"/><path d="M15 9.2c-.6-1-1.7-1.5-3-1.5-1.7 0-3 .9-3 2.2 0 3 6 1.7 6 4.6 0 1.3-1.3 2.3-3 2.3-1.4 0-2.6-.6-3.1-1.6M12 6v1.7M12 16.8V18.5"/>',
		house: '<path d="M3 11 12 4l9 7"/><path d="M5 10v10h14V10"/><path d="M10 20v-5h4v5"/>',
		car: '<path d="M5 16V11l2-5h10l2 5v5"/><path d="M3 16h18v3H3z"/><circle cx="7.5" cy="19" r="1.5"/><circle cx="16.5" cy="19" r="1.5"/><path d="M5 11h14"/>',
		survey: '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h4"/>',
		even: '<path d="M4 12h16"/><path d="M4 7h16M4 17h16" opacity=".45"/>'
	};
	var DRV = [
		{ ic: 'snap', t: 'Food assistance', s: 'of households use SNAP' },
		{ ic: 'pov', t: 'Poverty', s: 'live below the poverty line' },
		{ ic: 'kid', t: 'Child poverty', s: 'of children live in poverty' },
		{ ic: 'senior', t: 'Senior poverty', s: 'of seniors live in poverty' },
		{ ic: 'inc', t: 'Lower income', s: 'median household income', a: function (v) { return '$' + fmt(Math.round(v / 1000)) + 'k'; } },
		{ ic: 'house', t: 'Housing costs', s: 'of households severely burdened by housing costs' },
		{ ic: 'car', t: 'No car', s: 'of households have no vehicle' }
	];
	function svgI(k) { return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + ICON[k] + '</svg>'; }
	var PERSON = '<svg viewBox="0 0 20 32" aria-hidden="true"><circle cx="10" cy="6" r="5"/><path d="M2 31V18a8 8 0 0 1 16 0v13z"/></svg>';
	function renderStory(f) {
		var place = f.name || 'this area';
		S('zip').textContent = f.z;
		S('place').textContent = f.name || 'Long Island';
		var pill = S('pill'); pill.textContent = classText(f); pill.setAttribute('data-q', f.q || 'n');
		var tr = S('trust'), tk = f.q == null ? 'na' : f.low ? 'low' : 'ok';
		tr.className = 'gm-trust is-' + tk;
		tr.hidden = tk === 'na';
		tr.innerHTML = { ok: '<i aria-hidden="true"></i>Reliable data', low: '<i aria-hidden="true"></i>Low confidence', na: '<i aria-hidden="true"></i>Not enough data' }[tk];

		var people = S('people');
		if (f.rate == null) {
			S('line').innerHTML = 'We don’t have a survey estimate for ' + place + ' yet, so it isn’t ranked. <span>The map shows it hatched until better data arrives.</span>';
			people.hidden = true;
		} else {
			var oneIn = Math.max(2, Math.round(100 / f.rate));
			S('line').innerHTML = 'About <b>' + fmt(f.n) + ' adults</b> in ' + place + ', roughly <b>1 in ' + oneIn + '</b>, are going without enough food.';
			var filled = f.rate / 10, full = Math.floor(filled), part = filled - full, h = '';
			for (var i = 0; i < 10; i++) {
				var w = i < full ? 100 : i === full ? Math.round(part * 100) : 0;
				h += '<span class="gm-person"><b style="width:' + w + '%">' + PERSON + '</b>' + PERSON + '</span>';
			}
			people.innerHTML = '<span class="gm-people__row">' + h + '</span><span class="gm-people__lbl"><b>' + f.rate.toFixed(1) + '%</b> of adults · Long Island average ' + AVG_RATE.toFixed(1) + '%</span>';
			people.setAttribute('aria-label', f.rate.toFixed(1) + ' percent of adults face food insecurity, shown as people out of ten');
			people.hidden = false;
		}

		var dot = S('rankdot');
		if (f.rank) {
			S('rank').innerHTML = 'Ranks <b>#' + f.rank + '</b> of ' + ranked.length + ' ranked areas';
			dot.style.left = ((ranked.length - f.rank) / (ranked.length - 1) * 100) + '%'; story.querySelector('.gm-rank').classList.remove('is-none');
		} else { S('rank').textContent = 'Not ranked until there is enough data'; story.querySelector('.gm-rank').classList.add('is-none'); }

		var top = (f.iz || []).map(function (z, i) { return { z: z, i: i }; })
			.filter(function (o) { return o.z != null && o.z >= 0.5 && f.ind && f.ind[o.i] != null; })
			.sort(function (a, b) { return b.z - a.z; }).slice(0, 3);
		var out = top.map(function (o) {
			var D = DRV[o.i], v = f.ind[o.i], av = AVG[o.i];
			var F2 = D.a || function (x) { return Math.round(x * 100) + '%'; };
			return '<li><p class="gm-drv__t">' + svgI(D.ic) + '<b>' + D.t + '</b></p><strong>' + F2(v) + '</strong><span>' + D.s + '</span><small>Long Island average <em>' + F2(av) + '</em></small></li>';
		});
		if (!out.length) {
			if (f.rate == null) out.push('<li class="is-quiet">' + svgI('even') + '<b>Not enough data</b><span>Too few Census signals or survey numbers to say what drives need here.</span></li>');
			else if ((f.k || 0) < 4) out.push('<li class="is-quiet">' + svgI('survey') + '<b>Census data missing</b><span>Most Census numbers for this area were suppressed, so the ranking rests on the survey alone: ' + f.rate.toFixed(1) + '% of adults report going without. That is why it is flagged low confidence.</span><small>Long Island average <em>' + AVG_RATE.toFixed(1) + '%</em></small></li>');
			else if (f.zd != null && f.zd >= 0.5) out.push('<li class="is-quiet">' + svgI('survey') + '<b>Mostly the survey</b><span>No single Census signal stands out here. The ranking comes mostly from the survey: ' + f.rate.toFixed(1) + '% of adults report going without.</span><small>Long Island average <em>' + AVG_RATE.toFixed(1) + '%</em></small></li>');
			else out.push('<li class="is-quiet">' + svgI('even') + '<b>Close to average</b><span>No signal here is far above the Long Island average.</span></li>');
		}
		var dv = S('drivers'); if (dv) { dv.innerHTML = out.join(''); dv.setAttribute('data-n', out.length); }
	}

	/* pick an example area from inside the breakdown, without leaving it */
	document.addEventListener('click', function (e) {
		var b = e.target.closest('[data-gm-pick]'); if (!b) return;
		select(b.getAttribute('data-gm-pick'), { announce: true });
	});
	/* collapsible full breakdown */
	var bdBtn = $('.gm-bd-toggle'), bdPanel = $('#gm-bd-panel'), bdIn = bdPanel && bdPanel.firstElementChild;
	function setBD(open) {
		bdBtn.setAttribute('aria-expanded', open);
		bdBtn.querySelector('span').textContent = open ? 'Hide the full breakdown' : 'Show the full breakdown';
		var sec = $('#breakdown'), sr = sec.getBoundingClientRect(), br = bdBtn.getBoundingClientRect();
		sec.style.setProperty('--bx', (br.left + br.width / 2 - sr.left) + 'px');
		sec.style.setProperty('--by', (br.top + br.height / 2 - sr.top) + 'px');
		sec.classList.toggle('is-dark', open);
		bdPanel.classList.toggle('is-open', open);
		if (open) bdIn.removeAttribute('inert'); else bdIn.setAttribute('inert', '');
	}
	if (bdBtn) bdBtn.addEventListener('click', function () { setBD(bdBtn.getAttribute('aria-expanded') !== 'true'); });
	/* start open (no animation on load); visitors can still collapse it */
	if (bdBtn) {
		var bdSec = $('#breakdown'); bdSec.classList.add('gm-noanim');
		setBD(true);
		requestAnimationFrame(function () { requestAnimationFrame(function () { bdSec.classList.remove('gm-noanim'); }); });
	}
	document.addEventListener('click', function (e) {
		var a = e.target.closest('[data-gm-open-bd]'); if (!a) return;
		e.preventDefault(); setBD(true);
		$('#breakdown').scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
	});

	var hz = (location.hash.match(/zip=(\d{5})/) || [])[1];
	select(hz && byZ[hz] ? hz : '11901'); /* on load: highlight the ZIP, but always show the whole island */

	/* deep links from other sections */
	document.addEventListener('click', function (e) {
		var a = e.target.closest('[data-gm-goto]'); if (!a) return;
		e.preventDefault();
		var z = a.getAttribute('data-gm-goto');
		$('#explore').scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
		setTimeout(function () { select(z, { announce: true, zoom: true }); }, reduce ? 0 : 500);
	});

	/* =============== scroll reveal for this page's sections =============== */
	var rv = Array.prototype.slice.call(document.querySelectorAll('.gm [data-rv]:not(.is-in), .prx-phero [data-rv]:not(.is-in), .prx-cta [data-rv]:not(.is-in)'));
	var still = reduce || /[?&]static\b/.test(location.search) || !('IntersectionObserver' in window);
	if (still) { document.documentElement.classList.add('gm-static'); rv.forEach(function (n) { n.classList.add('is-in'); }); }
	else {
		var rio = new IntersectionObserver(function (en) { en.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); rio.unobserve(e.target); } }); }, { threshold: .12, rootMargin: '0px 0px -5% 0px' });
		rv.forEach(function (n) { rio.observe(n); });
	}

	/* =============== count-ups + donut =============== */
	function onView(nodes, fn) {
		if (still) { nodes.forEach(fn); return; }
		var io = new IntersectionObserver(function (en) { en.forEach(function (e) { if (e.isIntersecting) { fn(e.target); io.unobserve(e.target); } }); }, { threshold: .4 });
		nodes.forEach(function (n) { io.observe(n); });
	}
	var cnt = Array.prototype.slice.call(document.querySelectorAll('[data-gm-count]'));
	if (!still) cnt.forEach(function (n) { n.textContent = '0'; });
	onView(cnt, function (n) {
		var to = +n.getAttribute('data-gm-count'), t0 = null;
		if (still) { n.textContent = fmt(to); return; }
		(function step(t) { if (!t0) t0 = t; var p = Math.min(1, (t - t0) / 1600), e = 1 - Math.pow(1 - p, 3); n.textContent = fmt(to * e); if (p < 1) requestAnimationFrame(step); })(performance.now());
	});
	var donut = $('.gm-donut');
	if (donut && !still) { donut.classList.add('is-pre'); onView([donut], function (d) { setTimeout(function () { d.classList.remove('is-pre'); }, 150); }); }

	/* =============== donor tool preview =============== */
	var svg2 = $('#gm-svg2');
	if (svg2) {
		var M = D.meta.mile, home = D.meta.home;
		var win = 20 * M, aspect = 2.1;
		function frame2() {
			var phone = window.innerWidth <= 900, w = phone ? 19 * M : win * aspect, h = phone ? w / 1.05 : win;
			svg2.setAttribute('viewBox', [home[0] - w * (phone ? .42 : .6), home[1] - h / 2 + (phone ? 2 : 1.2) * M, w, h].join(' '));
		}
		frame2(); window.addEventListener('resize', frame2);
		svg2.setAttribute('preserveAspectRatio', 'xMidYMid slice');
		var g2 = el('g', {});
		Z.forEach(function (f) { g2.appendChild(el('path', { d: f.d, 'class': 'gm-z ' + (f.q ? 'q' + f.q : 'qn'), style: 'cursor:default' })); });
		svg2.appendChild(g2);
		var ring = el('circle', { 'class': 'gm-ring', cx: home[0], cy: home[1], r: 8 * M }); svg2.appendChild(ring);
		var route = el('path', { 'class': 'gm-route', d: '' });

		/* placeholder pantries: seeded points that land on Long Island */
		var seed = 7, rnd = function () { seed = (seed * 16807) % 2147483647; return (seed - 1) / 2147483646; };
		var paths = Array.prototype.slice.call(g2.childNodes), pts = [], tries = 0;
		while (pts.length < 46 && tries++ < 2000) {
			var a = rnd() * Math.PI * 2, r = Math.sqrt(rnd()) * 11 * M;
			var x = home[0] + Math.cos(a) * r * 1.3, y = home[1] + Math.sin(a) * r;
			var p = svg2.createSVGPoint ? svg2.createSVGPoint() : null; if (!p) break; p.x = x; p.y = y;
			if (paths.some(function (pa) { return pa.isPointInFill && pa.isPointInFill(p); })) pts.push([x, y]);
		}
		var dots = el('g', {});
		pts.forEach(function (q) { var c = el('circle', { 'class': 'gm-pdot', cx: q[0].toFixed(1), cy: q[1].toFixed(1), r: 1.7 }); c._d = Math.hypot(q[0] - home[0], q[1] - home[1]) / M; dots.appendChild(c); });
		svg2.appendChild(dots);
		svg2.appendChild(route);

		var homeG = el('g', { 'class': 'gm-home', transform: 'translate(' + home[0] + ' ' + home[1] + ') scale(.62)' });
		homeG.appendChild(el('path', { d: 'M0 -9 L9 -1 H6 V7 H-6 V-1 H-9 Z', stroke: '#FFFBEC', 'stroke-width': 1.4, 'vector-effect': 'non-scaling-stroke' }));
		svg2.appendChild(homeG);

		var P = [
			{ name: 'ESPOIR Food Pantry', mi: 4.9, bearing: 208, take: 'all' },
			{ name: 'Jericho Cares', mi: 2.8, bearing: 172, take: 5 }
		];
		P.forEach(function (p) {
			var rad = (p.bearing - 90) * Math.PI / 180;
			p.x = home[0] + Math.cos(rad) * p.mi * M; p.y = home[1] + Math.sin(rad) * p.mi * M;
			var g = el('g', { 'class': 'gm-starg', transform: 'translate(' + p.x.toFixed(1) + ' ' + p.y.toFixed(1) + ') scale(.7)', opacity: 0 });
			g.appendChild(el('path', { 'class': 'gm-star', d: 'M0 -10 L2.9 -3.6 L9.5 -3.1 L4.5 1.4 L5.9 8.1 L0 4.6 L-5.9 8.1 L-4.5 1.4 L-9.5 -3.1 L-2.9 -3.6 Z' }));
			var t = el('text', { 'class': 'gm-starlbl', x: 12, y: 3 }); t.textContent = p.name; g.appendChild(t);
			p.g = g; svg2.appendChild(g);
		});

		var miles = $('#gm-miles'), out = $('#gm-miles-out'), reco = $('#gm-reco');
		var starIcon = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.9 6.6 7.1.6-5.4 4.7 1.6 7L12 17.3 5.8 20.9l1.6-7L2 9.2l7.1-.6z"/></svg>';
		function items() { return [{ n: 12, what: 'cans of soup' }, { n: 8, what: 'boxes of pasta' }]; }
		function list(arr) { var t = arr.map(function (i) { return (i.n ? i.n + ' ' : '') + i.what; }); return t.length > 1 ? t.slice(0, -1).join(', ') + ' and ' + t[t.length - 1] : t[0] || 'your donation'; }
		function run(pop) {
			var d = +miles.value;
			out.textContent = d + ' mi'; miles.setAttribute('aria-valuetext', d + ' miles');
			ring.setAttribute('r', d * M);
			Array.prototype.forEach.call(dots.childNodes, function (c) { c.classList.toggle('is-out', c._d > d); });
			var pick = d >= P[0].mi ? P[0] : d >= P[1].mi ? P[1] : null;
			P.forEach(function (p) { p.g.setAttribute('opacity', p === pick ? 1 : 0); });
			var it = items();
			if (pick) {
				var mx = (home[0] + pick.x) / 2, my = (home[1] + pick.y) / 2, dx = pick.x - home[0], dy = pick.y - home[1];
				route.setAttribute('d', 'M' + home[0] + ' ' + home[1] + ' Q' + (mx - dy * .35).toFixed(1) + ' ' + (my + dx * .35).toFixed(1) + ' ' + pick.x.toFixed(1) + ' ' + pick.y.toFixed(1));
			} else route.setAttribute('d', '');
			if (!pick) { reco.className = 'gm-reco is-none'; reco.innerHTML = '<span>No pantry within ' + d + (d === 1 ? ' mile' : ' miles') + ' needs these items yet. <b>Try a little further.</b></span>'; return; }
			var give = pick.take === 'all' ? it : it.length ? [{ n: Math.min(pick.take, it[it.length - 1].n || pick.take), what: it[it.length - 1].what }] : [];
			reco.className = 'gm-reco';
			reco.innerHTML = '<i class="gm-reco__star">' + starIcon + '</i><span><small>Best match · ' + pick.mi + ' miles away</small>Go to <b>' + pick.name + '</b> with ' + list(give) + '.</span>';
			if (pop && !reduce) { reco.classList.add('is-swap'); pick.g.classList.remove('is-pop'); void pick.g.getBBox(); pick.g.classList.add('is-pop'); }
		}
		var lastPick = null;
		miles.addEventListener('input', function () {
			var d = +miles.value, pick = d >= P[0].mi ? 0 : d >= P[1].mi ? 1 : 2;
			run(pick !== lastPick); lastPick = pick;
		});
		run(false); lastPick = 0;
	}
})();
