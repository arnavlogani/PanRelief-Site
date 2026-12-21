/*! PanRelief · Gap Map "full breakdown" dashboard (Iteration 5)
 * Six cards that explain one ZIP code area: the need, what drives it, whether the
 * two sources agree, whether we trust it, its rank, and how many vs. how likely.
 * Reads window.GAPMAP and follows the ZIP the map has selected, so it works with the
 * existing gap map without changing it. Dots and the "see one" link pick a new area. */
(function () {
	'use strict';
	var started = false;
	function start() {
	if (started) return;
	var D = window.GAPMAP;
	if (!D || !D.z || !document.getElementById('breakdown')) return;
	started = true;
	var Z = D.z, byZ = {};
	Z.forEach(function (f) { byZ[f.z] = f; });

	var fmt = function (n) { return n == null ? '–' : Math.round(n).toLocaleString('en-US'); };
	var kfmt = function (n) { return n >= 1000 ? (n / 1000).toFixed(n >= 10000 ? 1 : 1).replace(/\.0$/, '') + 'k' : String(Math.round(n)); };
	var esc = function (s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); };

	/* ---------- shared numbers (same rules as the map) ---------- */
	function avg(get) { var v = Z.map(get).filter(function (x) { return x != null; }); return v.reduce(function (a, b) { return a + b; }, 0) / v.length; }
	var AVG = [0, 1, 2, 3, 4, 5, 6].map(function (i) { return avg(function (f) { return f.ind ? f.ind[i] : null; }); });
	var AVG_RATE = avg(function (f) { return f.rate; });
	var ranked = Z.filter(function (f) { return f.score != null; }).sort(function (a, b) { return b.score - a.score; });
	var RANK = {}; ranked.forEach(function (f, i) { RANK[f.z] = i + 1; });
	function q(arr, p) { var v = arr.slice().sort(function (a, b) { return a - b; }); return v[Math.min(v.length - 1, Math.floor(p * (v.length - 1)))]; }
	var RANGE = AVG.map(function (_, i) {
		var v = Z.map(function (f) { return f.ind ? f.ind[i] : null; }).filter(function (x) { return x != null; });
		return [i === 4 ? q(v, .03) : 0, q(v, .97)];
	});
	function meter(i, v) { var r = RANGE[i]; return Math.max(0, Math.min(100, (v - r[0]) / (r[1] - r[0]) * 100)); }
	function checks(f) {
		var gap = f.zd != null && f.zi != null ? Math.abs(f.zd - f.zi) : null;
		return [
			{ ok: f.adults != null && f.adults >= 500, ic: 'people', t: 'Enough people', v: f.adults != null ? kfmt(f.adults) + ' adults' : 'No count', why: 'We need at least 500 adults.' },
			{ ok: f.rate != null, ic: 'survey', t: 'Survey estimate', v: f.rate != null ? 'Yes' : 'No', why: 'A survey estimate of food insecurity has to exist.' },
			{ ok: (f.k || 0) >= 4, ic: 'bars', t: 'Census signals', v: (f.k || 0) + ' of 7', why: 'We need at least 4 of 7 Census signals.' },
			{ ok: gap != null && gap < 1.5, ic: 'agree', t: 'Sources agree', v: gap == null ? 'Can’t tell' : gap < 1.5 ? 'Yes' : 'No', why: 'Survey and Census must differ by less than 1.5.' }
		];
	}
	var passCount = function (f) { return checks(f).filter(function (c) { return c.ok; }).length; };
	/* example areas for the "see one that fails / passes" link */
	var FAIL = ranked.filter(function (f) { return passCount(f) < 4; })[0];
	var PASS = ranked.filter(function (f) { return passCount(f) === 4; })[0];

	var COL = { 1: '#E9C653', 2: '#F5C3CE', 3: '#EE93AD', 4: '#D14D7E', 5: '#7E2453', n: '#CFC3AE' };

	/* ---------- icons ---------- */
	var IC = {
		snap: '<path d="M5 9h14l-1.5 10.5a1 1 0 0 1-1 .9H7.5a1 1 0 0 1-1-.9z"/><path d="M9 9 12 4l3 5"/><path d="M9.5 13v4M14.5 13v4"/>',
		pov: '<rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18"/><circle cx="16" cy="14.5" r="1.3"/>',
		kid: '<circle cx="12" cy="7" r="3"/><path d="M8 21v-5a4 4 0 0 1 8 0v5"/>',
		senior: '<circle cx="11" cy="5" r="2.5"/><path d="M11 9v6l-3 6M11 15l3 6M8 12l3-3 3 2"/><path d="M17 12v9"/>',
		inc: '<circle cx="12" cy="12" r="9"/><path d="M15 9.2c-.6-1-1.7-1.5-3-1.5-1.7 0-3 .9-3 2.2 0 3 6 1.7 6 4.6 0 1.3-1.3 2.3-3 2.3-1.4 0-2.6-.6-3.1-1.6M12 6v1.7M12 16.8V18.5"/>',
		house: '<path d="M3 11 12 4l9 7"/><path d="M5 10v10h14V10"/><path d="M10 20v-5h4v5"/>',
		car: '<path d="M5 16V11l2-5h10l2 5v5"/><path d="M3 16h18v3H3z"/><circle cx="7.5" cy="19" r="1.5"/><circle cx="16.5" cy="19" r="1.5"/><path d="M5 11h14"/>',
		people: '<circle cx="9" cy="8" r="3.2"/><path d="M3 20a6 6 0 0 1 12 0"/><circle cx="17" cy="9" r="2.5"/><path d="M15.5 14.2A5 5 0 0 1 21 19"/>',
		survey: '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h4"/>',
		bars: '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
		agree: '<circle cx="9" cy="12" r="5.5"/><circle cx="15" cy="12" r="5.5"/>'
	};
	function ic(k) { return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + IC[k] + '</svg>'; }
	var PERSON = '<svg viewBox="0 0 20 30" aria-hidden="true"><circle cx="10" cy="6" r="5"/><path d="M1 30v-9a9 9 0 0 1 18 0v9z"/></svg>';
	var OK = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m6 12.5 4 4 8-9"/></svg>';
	var NO = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M7 7l10 10M17 7 7 17"/></svg>';

	var DRV = [
		{ ic: 'snap', t: 'SNAP', s: 'households using SNAP' },
		{ ic: 'pov', t: 'Poverty', s: 'people below the poverty line' },
		{ ic: 'kid', t: 'Child poverty', s: 'children in poverty' },
		{ ic: 'senior', t: 'Senior poverty', s: 'seniors in poverty' },
		{ ic: 'inc', t: 'Income', s: 'median household income (lower means more need)' },
		{ ic: 'house', t: 'Housing cost', s: 'households severely burdened by housing costs' },
		{ ic: 'car', t: 'No car', s: 'households with no vehicle' }
	];

	/* ---------- small svg helpers ---------- */
	function scale(d0, d1, r0, r1) { return function (v) { return r0 + (v - d0) / (d1 - d0) * (r1 - r0); }; }
	function dot(f, x, y, me) {
		var lbl = f.z + (f.rate != null ? ': ' + f.rate.toFixed(1) + '% of adults' : '');
		return '<circle class="gmx-dot' + (me ? ' is-me' : '') + '" cx="' + x.toFixed(1) + '" cy="' + y.toFixed(1) + '" r="' + (me ? 6 : 3.7) + '" fill="' + (me ? '#2A1F16' : COL[f.q || 'n']) + '"' +
			(me ? '' : ' data-gm-pick="' + f.z + '" tabindex="-1"') + '><title>' + esc(lbl) + '</title></circle>';
	}
	function meMark(x, y, z, W) {
		var left = x > W - 70;
		return '<circle class="gmx-halo" cx="' + x.toFixed(1) + '" cy="' + y.toFixed(1) + '" r="15"/>' +
			'<circle class="gmx-dot is-me" cx="' + x.toFixed(1) + '" cy="' + y.toFixed(1) + '" r="6.5"/>' +
			'<text class="gmx-me-t" x="' + (left ? x - 13 : x + 13).toFixed(1) + '" y="' + (y - 10).toFixed(1) + '" text-anchor="' + (left ? 'end' : 'start') + '">' + z + '</text>';
	}

	/* card 3: survey vs census */
	function agreeChart(f) {
		var W = 360, H = 250, L = 34, R = 10, T = 26, B = 36;
		var x = scale(-2.5, 4.6, L, W - R), y = scale(-2.5, 4.6, H - B, T);
		var lo = -2.5, hi = 4.6, b = 1.5;
		var band = [[lo, lo - b], [hi, hi - b], [hi, hi + b], [lo, lo + b]].map(function (p) { return x(p[0]).toFixed(1) + ',' + y(p[1]).toFixed(1); }).join(' ');
		var cid = 'gmxc' + Math.random().toString(36).slice(2, 7);
		var s = '<svg class="gmx-chart" viewBox="0 0 ' + W + ' ' + H + '" role="img" aria-label="Survey estimate compared with Census signals for every area">';
		s += '<clipPath id="' + cid + '"><rect x="' + L + '" y="' + T + '" width="' + (W - R - L) + '" height="' + (H - B - T) + '"/></clipPath>';
		s += '<polygon class="gmx-band" clip-path="url(#' + cid + ')" points="' + band + '"/>';
		s += '<line class="gmx-diag" x1="' + x(lo) + '" y1="' + y(lo) + '" x2="' + x(hi) + '" y2="' + y(hi) + '"/>';
		[-2, 0, 2, 4].forEach(function (t) {
			s += '<text class="gmx-ax" x="' + x(t).toFixed(1) + '" y="' + (H - B + 16) + '" text-anchor="middle">' + t + '</text>';
			s += '<text class="gmx-ax" x="' + (L - 8) + '" y="' + (y(t) + 4).toFixed(1) + '" text-anchor="end">' + t + '</text>';
		});
		s += '<line class="gmx-axl" x1="' + L + '" y1="' + (H - B) + '" x2="' + (W - R) + '" y2="' + (H - B) + '"/>';
		s += '<text class="gmx-ax gmx-ax--t" x="' + ((L + W - R) / 2) + '" y="' + (H - 4) + '" text-anchor="middle">Survey says (z)</text>';
		s += '<text class="gmx-ax gmx-ax--t" transform="translate(10 ' + ((T + H - B) / 2) + ') rotate(-90)" text-anchor="middle">Census says (z)</text>';
		s += '<text class="gmx-ax" x="' + (L + 6) + '" y="' + (T - 10) + '">Shaded band = the two agree</text>';
		Z.forEach(function (o) { if (o.zd != null && o.zi != null && o !== f) s += dot(o, x(o.zd), y(o.zi)); });
		if (f.zd != null && f.zi != null) s += meMark(x(f.zd), y(f.zi), f.z, W);
		return s + '</svg>';
	}

	/* card 5: rank histogram */
	var sMin = ranked[ranked.length - 1].score, sMax = ranked[0].score, BW = .4;
	var b0 = Math.floor(sMin / BW) * BW, nb = Math.ceil((sMax - b0) / BW + 1e-9);
	var BINS = []; for (var i = 0; i < nb; i++) BINS.push({ a: b0 + i * BW, n: 0, qs: 0 });
	ranked.forEach(function (f) { var k = Math.min(nb - 1, Math.floor((f.score - b0) / BW)); BINS[k].n++; BINS[k].qs += (f.q || 3); });
	var bMax = Math.max.apply(null, BINS.map(function (b) { return b.n; }));
	var yTop = Math.ceil(bMax / 10) * 10;
	function rankChart(f) {
		var W = 420, H = 250, L = 40, R = 12, T = 30, B = 40;
		var x = scale(b0, b0 + nb * BW, L, W - R), y = scale(0, yTop, H - B, T), bw = (W - R - L) / nb;
		var s = '<svg class="gmx-chart" viewBox="0 0 ' + W + ' ' + H + '" role="img" aria-label="How every area’s need score is spread out' + (f.score != null ? ', with ' + f.z + ' at ' + f.score.toFixed(2) : '') + '">';
		for (var t = 0; t <= yTop; t += 10) s += '<line class="gmx-grid" x1="' + L + '" x2="' + (W - R) + '" y1="' + y(t).toFixed(1) + '" y2="' + y(t).toFixed(1) + '"/><text class="gmx-ax" x="' + (L - 8) + '" y="' + (y(t) + 4).toFixed(1) + '" text-anchor="end">' + t + '</text>';
		var mine = f.score != null ? Math.min(nb - 1, Math.floor((f.score - b0) / BW)) : -1;
		BINS.forEach(function (b, k) {
			if (!b.n) return;
			var cq = Math.max(1, Math.min(5, Math.round(b.qs / b.n)));
			s += '<rect class="gmx-bar' + (k === mine ? ' is-me' : '') + '" x="' + (x(b.a) + 2).toFixed(1) + '" y="' + y(b.n).toFixed(1) + '" width="' + (bw - 4).toFixed(1) + '" height="' + (y(0) - y(b.n)).toFixed(1) + '" rx="2" fill="' + COL[cq] + '"><title>' + b.n + ' areas score ' + b.a.toFixed(1) + ' to ' + (b.a + BW).toFixed(1) + '</title></rect>';
		});
		for (var u = Math.ceil(b0); u <= b0 + nb * BW; u++) s += '<text class="gmx-ax" x="' + x(u).toFixed(1) + '" y="' + (H - B + 16) + '" text-anchor="middle">' + u + '</text>';
		s += '<text class="gmx-ax gmx-ax--t" x="' + ((L + W - R) / 2) + '" y="' + (H - 4) + '" text-anchor="middle">Need score</text>';
		s += '<text class="gmx-ax gmx-ax--t" transform="translate(11 ' + ((T + H - B) / 2) + ') rotate(-90)" text-anchor="middle">ZIP code areas</text>';
		if (f.score != null) {
			var mx = x(f.score);
			s += '<line class="gmx-mark" x1="' + mx.toFixed(1) + '" x2="' + mx.toFixed(1) + '" y1="' + (T - 6) + '" y2="' + (H - B) + '"/>';
			s += '<rect class="gmx-tag" x="' + (mx - 26).toFixed(1) + '" y="' + (T - 22) + '" width="52" height="19" rx="9.5"/><text class="gmx-tag-t" x="' + mx.toFixed(1) + '" y="' + (T - 8.5) + '" text-anchor="middle">' + f.z + '</text>';
		}
		return s + '</svg>';
	}

	/* card 6: how many vs how likely */
	var nMax = Math.max.apply(null, Z.map(function (f) { return f.n || 0; }));
	var nTop = Math.pow(Math.ceil(Math.sqrt(nMax / 1000)), 2) * 1000;
	var rTop = Math.ceil(Math.max.apply(null, Z.map(function (f) { return f.rate || 0; })) / 10) * 10;
	function manyChart(f) {
		var W = 380, H = 250, L = 46, R = 12, T = 18, B = 40;
		var sx = scale(0, Math.sqrt(nTop), L, W - R), x = function (v) { return sx(Math.sqrt(Math.max(0, v))); }, y = scale(0, rTop, H - B, T);
		var s = '<svg class="gmx-chart" viewBox="0 0 ' + W + ' ' + H + '" role="img" aria-label="Number of adults facing food insecurity compared with the share of adults, for every area">';
		for (var t = 0; t <= rTop; t += 10) s += '<text class="gmx-ax" x="' + (L - 8) + '" y="' + (y(t) + 4).toFixed(1) + '" text-anchor="end">' + t + '%</text>';
		s += '<line class="gmx-axl" x1="' + L + '" y1="' + (H - B) + '" x2="' + (W - R) + '" y2="' + (H - B) + '"/>';
		var ticks = [0, 1000]; for (var k = 2; k * k * 1000 <= nTop; k++) ticks.push(k * k * 1000);
		ticks.forEach(function (v) { s += '<text class="gmx-ax" x="' + x(v).toFixed(1) + '" y="' + (H - B + 16) + '" text-anchor="middle">' + (v ? kfmt(v) : '0') + '</text>'; });
		s += '<line class="gmx-avg" x1="' + L + '" x2="' + (W - R) + '" y1="' + y(AVG_RATE).toFixed(1) + '" y2="' + y(AVG_RATE).toFixed(1) + '"/>';
		s += '<text class="gmx-ax gmx-ax--t" x="' + ((L + W - R) / 2) + '" y="' + (H - 4) + '" text-anchor="middle">Adults facing food insecurity</text>';
		s += '<text class="gmx-ax gmx-ax--t" transform="translate(9 ' + ((T + H - B) / 2) + ') rotate(-90)" text-anchor="middle">Share of adults</text>';
		Z.forEach(function (o) { if (o.n != null && o.rate != null && o !== f) s += dot(o, x(o.n), y(o.rate)); });
		s += '<text class="gmx-avg-t" x="' + (W - R) + '" y="' + (y(AVG_RATE) - 6).toFixed(1) + '" text-anchor="end">Long Island average ' + AVG_RATE.toFixed(1) + '%</text>';
		if (f.n != null && f.rate != null) s += meMark(x(f.n), y(f.rate), f.z, W);
		return s + '</svg>';
	}

	/* ---------- cards ---------- */
	function people(rate, cls) {
		var on = rate == null ? 0 : Math.max(1, Math.min(10, Math.round(rate / 10)));
		var h = ''; for (var i = 0; i < 10; i++) h += '<i class="' + (i < on ? 'is-on' : '') + '">' + PERSON + '</i>';
		return '<span class="gmx-ppl ' + cls + '" aria-hidden="true">' + h + '</span>';
	}
	function cardNeed(f) {
		var oneIn = f.rate ? Math.max(1, Math.round(100 / f.rate)) : null, liIn = Math.round(100 / AVG_RATE);
		return '<article class="gmx-card gmx-need"><p class="gmx-eye">The need</p>' +
			'<p class="gmx-big">' + (f.n == null ? '–' : fmt(f.n)) + '</p>' +
			'<p class="gmx-sub">' + (f.n == null ? 'No survey estimate for this area yet' : 'adults facing food insecurity') + '</p>' +
			'<div class="gmx-ratio">' + people(f.rate, 'is-here') + '<p><b>' + (oneIn ? '1 in ' + oneIn : '–') + '</b> here</p>' +
			people(AVG_RATE, 'is-li') + '<p><b>1 in ' + liIn + '</b> Long Island</p></div></article>';
	}
	function cardDrives(f) {
		var rows = DRV.map(function (d, i) {
			var v = f.ind ? f.ind[i] : null, av = AVG[i];
			if (v == null) return '<li class="is-na"><span class="gmx-ic">' + ic(d.ic) + '</span><span class="gmx-lbl">' + d.t + '</span><span class="gmx-track"></span><b class="gmx-val">–</b><span class="gmx-pill">no data</span></li>';
			var val = i === 4 ? '$' + Math.round(v / 1000) + 'k' : (v * 100).toFixed(1) + '%';
			var pill, lvl;
			if (i === 4) { var p = Math.round((v - av) / av * 100); pill = (p > 0 ? '+' : '') + p + '%'; lvl = p <= -25 ? 'hi' : p < 0 ? 'mid' : 'lo'; }
			else { var r = v / av; pill = r.toFixed(1) + '×'; lvl = r >= 1.5 ? 'hi' : r >= 1 ? 'mid' : 'lo'; }
			var avTxt = i === 4 ? '$' + Math.round(av / 1000) + 'k' : (av * 100).toFixed(1) + '%';
			return '<li class="is-' + lvl + '"><span class="gmx-ic">' + ic(d.ic) + '</span><span class="gmx-lbl">' + d.t + '</span>' +
				'<span class="gmx-track" role="img" aria-label="' + d.t + ': ' + val + ' here, ' + avTxt + ' Long Island average"><i class="gmx-fill" style="width:' + meter(i, v).toFixed(1) + '%"></i><i class="gmx-tick" style="left:' + meter(i, av).toFixed(1) + '%"></i></span>' +
				'<b class="gmx-val">' + val + '</b><span class="gmx-pill" title="Compared with the Long Island average of ' + avTxt + '">' + pill + '</span></li>';
		}).join('');
		return '<article class="gmx-card gmx-drives"><div class="gmx-hd"><p class="gmx-eye">What drives it</p><p class="gmx-key"><span><i class="k-me"></i>This area</span><span><i class="k-avg"></i>Long Island average</span></p></div><ul class="gmx-rows">' + rows + '</ul></article>';
	}
	function cardAgree(f) {
		var gap = f.zd != null && f.zi != null ? Math.abs(f.zd - f.zi) : null;
		var badge = gap == null ? '<span class="gmx-badge is-na">Can’t compare</span>' : gap < 1.5 ? '<span class="gmx-badge">Yes · ' + gap.toFixed(2) + ' apart</span>' : '<span class="gmx-badge is-no">No · ' + gap.toFixed(2) + ' apart</span>';
		return '<article class="gmx-card gmx-agree"><div class="gmx-hd"><p class="gmx-eye">Do the sources agree?</p>' + badge + '</div>' + agreeChart(f) + '</article>';
	}
	function cardTrust(f) {
		var cs = checks(f), ok = cs.filter(function (c) { return c.ok; }).length, ex = ok === 4 ? FAIL : PASS;
		var rows = cs.map(function (c) {
			return '<li class="' + (c.ok ? 'ok' : 'no') + '" title="' + esc(c.why) + '"><span class="gmx-cic">' + ic(c.ic) + '<i>' + (c.ok ? OK : NO) + '</i></span><b>' + c.t + '<span class="screen-reader-text">' + (c.ok ? ': passed' : ': failed') + '</span></b><span class="gmx-cv">' + c.v + '</span></li>';
		}).join('');
		var link = ex && ex.z !== f.z ? '<button type="button" class="gmx-link" data-gm-pick="' + ex.z + '">' + (ok === 4 ? 'See one that fails' : 'See one that passes') + '</button>' : '';
		return '<article class="gmx-card gmx-trust"><div class="gmx-hd"><p class="gmx-eye">Can we trust it?</p><span class="gmx-badge' + (ok < 4 ? ' is-no' : '') + '">' + ok + ' of 4</span></div><ul class="gmx-chk">' + rows + '</ul>' +
			'<div class="gmx-foot"><p class="gmx-mix"><svg viewBox="0 0 42 42" aria-hidden="true"><circle cx="21" cy="21" r="15.9" fill="none" stroke="#D14D7E" stroke-width="7" stroke-dasharray="60 40" stroke-dashoffset="25"/><circle cx="21" cy="21" r="15.9" fill="none" stroke="#E9C653" stroke-width="7" stroke-dasharray="40 60" stroke-dashoffset="-35"/></svg><span>Score = <b>60%</b> survey + <b>40%</b> Census</span></p>' + link + '</div></article>';
	}
	function cardRank(f) {
		var r = RANK[f.z];
		return '<article class="gmx-card gmx-rank"><div class="gmx-hd"><p class="gmx-eye">Rank <b class="gmx-rk">' + (r ? '#' + r : '–') + '</b> <span>' + (r ? 'of ' + ranked.length + ' areas' : 'not ranked: not enough data') + '</span></p></div>' + rankChart(f) + '</article>';
	}
	function cardMany(f) {
		return '<article class="gmx-card gmx-many"><div class="gmx-hd"><p class="gmx-eye">How many vs. how likely</p></div>' + manyChart(f) + '</article>';
	}

	/* ---------- mount ---------- */
	function render(host, z) {
		var f = byZ[z]; if (!f) return;
		host.innerHTML = cardNeed(f) + cardDrives(f) + cardAgree(f) + cardTrust(f) + cardRank(f) + cardMany(f);
		host.setAttribute('data-zip', z);
	}
	function boot() {
		var sec = document.getElementById('breakdown'); if (!sec || sec.__gmx) return;
		var prof = document.getElementById('gm-profile'); if (!prof) return;
		sec.__gmx = true;
		sec.classList.add('gmx-on');
		var host = document.createElement('div');
		host.className = 'gmx'; host.setAttribute('aria-live', 'polite');
		prof.parentNode.insertBefore(host, prof.nextSibling);
		var zipEl = sec.querySelector('.gm-breakdown__head [data-f="zip"]') || sec.querySelector('[data-f="zip"]');
		var cur = null;
		function sync() { var z = (zipEl && zipEl.textContent || '').trim(); if (/^\d{5}$/.test(z) && z !== cur && byZ[z]) { cur = z; render(host, z); } }
		sync();
		if (!cur) render(host, '11901');
		if (zipEl && 'MutationObserver' in window) new MutationObserver(sync).observe(zipEl, { childList: true, characterData: true, subtree: true });
	}
	window.PRX_GAPDASH = { render: render, boot: boot };
	boot();
	}
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start); else start();
	window.addEventListener('load', start);
})();
