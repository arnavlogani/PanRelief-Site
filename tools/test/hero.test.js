/* Homepage hero checks: the "stuck hero" bug and the video.
 *
 *   node hero.test.js [baseUrl]     default http://localhost:8881
 *
 * Every case uses a fresh private context with no cache on a throttled connection, the way
 * a first-time visitor arrives. Exit code 1 if any check fails. Screenshots go to out/.
 */
const puppeteer = require('puppeteer-core');
const fs = require('fs');

const BASE = (process.argv[2] || 'http://localhost:8881').replace(/\/$/, '');
const CHROME = '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome';
const UA = {
	desktop: 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36',
	phone: 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.0 Mobile/15E148 Safari/604.1',
};
const DEVICES = {
	desktop: { width: 1440, height: 900 },
	phone: { width: 390, height: 844, isMobile: true, hasTouch: true, deviceScaleFactor: 2 },
};
const NET = {
	fast: { latency: 150, downloadThroughput: 10e6 / 8, uploadThroughput: 2e6 / 8 }, // 10 Mbps
	slow: { latency: 200, downloadThroughput: 4e6 / 8, uploadThroughput: 1e6 / 8 }, // 4 Mbps, phone data
};
const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
fs.mkdirSync(__dirname + '/out', { recursive: true });

let failures = 0;
function check(name, ok, detail) {
	console.log(`  ${ok ? 'PASS' : 'FAIL'}  ${name}${detail ? '  (' + detail + ')' : ''}`);
	if (!ok) failures++;
}

/* What the reader sees right now, in the hero and on the page. */
const state = () => {
	const hero = document.querySelector('.prx-hero');
	const v = hero && hero.querySelector('video');
	const chars = hero ? [...hero.querySelectorAll('.prx-hero__believe .prx-ch')] : [];
	const shown = chars.filter((c) => +getComputedStyle(c).opacity > 0.5).length;
	const r = hero && hero.querySelector('.prx-hero__believe').getBoundingClientRect();
	return {
		y: Math.round(scrollY),
		H: document.documentElement.scrollHeight,
		chars: chars.length,
		shown,
		headlineOnScreen: !!r && r.bottom > 0 && r.top < innerHeight,
		playing: !!v && !v.paused && v.readyState >= 3,
		hasVideo: !!document.querySelector('.prx-hero__vid.has-video'),
		src: v ? (v.currentSrc || v.getAttribute('src') || '').split('/').pop() : '',
		// where each section starts, for the ones that start above the bottom of the screen
		tops: [...document.querySelectorAll('[data-prx]')].filter((e) => !['fixed', 'sticky'].includes(getComputedStyle(e).position)).map((e) => Math.round(e.getBoundingClientRect().top + scrollY)).filter((t) => t < scrollY + innerHeight),
	};
};

async function fresh(browser, device, net = 'fast') {
	const ctx = await browser.createBrowserContext();
	const page = await ctx.newPage();
	await page.setUserAgent(UA[device]);
	await page.setViewport(DEVICES[device]);
	await page.setCacheEnabled(false);
	const cdp = await page.createCDPSession();
	await cdp.send('Network.enable');
	await cdp.send('Network.emulateNetworkConditions', { offline: false, ...NET[net] });
	let bytes = 0;
	cdp.on('Network.loadingFinished', (e) => { bytes += e.encodedDataLength; });
	page.bytes = () => bytes;
	page.ctx = ctx;
	return page;
}

async function scrollBy(page, px) {
	await page.mouse.move(200, 400);
	for (let d = 0; d < px; d += 200) { await page.mouse.wheel({ deltaY: 200 }); await sleep(25); }
}

async function caseEarlyScroll(browser, device, px) {
	const page = await fresh(browser, device, 'slow');
	const t0 = Date.now();
	page.goto(BASE + '/', { waitUntil: 'domcontentloaded' }).catch(() => {});
	await page.waitForSelector('.prx-hero__stage', { timeout: 30000 });
	const h0 = (await page.evaluate(state)).H;
	await sleep(250);
	await scrollBy(page, px);
	await sleep(400); // let the last wheel tick land before the first sample
	const s1 = await page.evaluate(state);
	await sleep(7000); // fonts, GSAP, window load, video all settle
	const s2 = await page.evaluate(state);
	await page.screenshot({ path: `${__dirname}/out/early-${device}-${px}.png` });
	console.log(`${device}, 4 Mbps, scroll ${px}px within 0.3 s of the page appearing`);
	const moved = s1.tops.filter((t, i) => s2.tops[i] !== t);
	check('nothing above or on screen moves (no layout jump)', s2.H >= h0 - 60 && moved.length === 0, moved.length ? `sections moved: ${moved.join(', ')}` : `height ${h0} → ${s2.H}`);
	check('scroll position never jumps', Math.abs(s2.y - s1.y) <= 4 && Math.abs(s2.y - px) <= 4, `scrolled ${px}: ${s1.y} → ${s2.y}`);
	check('headline is complete or hidden, never half-typed', !s2.headlineOnScreen || s2.shown === 0 || s2.shown === s2.chars, `${s2.shown}/${s2.chars} letters`);
	await page.ctx.close();
	return Date.now() - t0;
}

async function caseReload(browser, device) {
	const page = await fresh(browser, device);
	await page.goto(BASE + '/', { waitUntil: 'networkidle2', timeout: 60000 });
	const target = Math.round((await page.evaluate(state)).H * 0.3);
	await page.evaluate((y) => window.scrollTo(0, y), target);
	await sleep(800);
	const before = await page.evaluate(state);
	await page.reload({ waitUntil: 'domcontentloaded' });
	await sleep(6000);
	const after = await page.evaluate(state);
	console.log(`${device}, reload ${before.y}px down the page`);
	check('reload returns to the same place', Math.abs(after.y - before.y) <= 4 && after.H === before.H, `${before.y}/${before.H} → ${after.y}/${after.H}`);
	await page.ctx.close();
}

async function caseVideo(browser, device) {
	const page = await fresh(browser, device);
	const t0 = Date.now();
	await page.goto(BASE + '/', { waitUntil: 'domcontentloaded' });
	let ms = null;
	for (let i = 0; i < 100; i++) {
		if ((await page.evaluate(state)).hasVideo) { ms = Date.now() - t0; break; }
		await sleep(100);
	}
	const s = await page.evaluate(state);
	// read the whole page like a visitor would, then count the bytes
	await page.evaluate(async () => { for (let y = 0; y < document.documentElement.scrollHeight; y += 500) { scrollTo(0, y); await new Promise((r) => setTimeout(r, 120)); } });
	await sleep(3000);
	const mb = page.bytes() / 1e6;
	console.log(`${device}, video on a 10 Mbps connection`);
	check('video plays within 3 s of the page appearing', ms !== null && ms <= 3000, ms === null ? 'never' : `${(ms / 1000).toFixed(1)} s, ${s.src}`);
	check('whole homepage under 12 MB', mb < 12, `${mb.toFixed(1)} MB`);
	await page.ctx.close();
}

(async () => {
	const browser = await puppeteer.launch({ executablePath: CHROME, headless: 'new', args: ['--autoplay-policy=no-user-gesture-required'] });
	console.log(`Testing ${BASE}\n`);
	for (const device of ['desktop', 'phone']) {
		for (const px of [1200, 2400]) await caseEarlyScroll(browser, device, px);
		await caseReload(browser, device);
		await caseVideo(browser, device);
	}
	await browser.close();
	console.log(failures ? `\n${failures} check(s) failed` : '\nAll checks passed');
	process.exit(failures ? 1 : 0);
})();
