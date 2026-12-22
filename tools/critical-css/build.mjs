// Builds the two stylesheets the /case-studies pages use instead of the site's 13 separate ones
// (see resources/views/partials/case-study-styles.blade.php):
//
//   resources/css/critical/case-study.css   inlined in the page: every rule the 12 pages' markup uses,
//                                           so the page is drawn fully styled straight away.
//   public/css/case-study-bundle.css        loaded in the background: the same 13 stylesheets, in the
//                                           same order, with the six big shared libraries trimmed to
//                                           the rules used by the pages' markup and scripts (open menu,
//                                           dropdown, tabs and other states the scripts switch on).
//                                           The site's own case study, popup and chatbot CSS is kept whole.
//   public/fonts/cs/*.woff2                 fonts for both: the icon fonts (Font Awesome, feather, flaticon,
//                                           bootstrap-icons, themify) cut down to the icons the CSS above uses,
//                                           and Livvic converted from .ttf to the smaller .woff2 (same font).
//
// Re-run it after changing any of the stylesheets below, the case study views, or the scripts
// those pages load, then commit both CSS files and public/fonts/cs:
//
//   cd tools/critical-css
//   npm install
//   node build.mjs http://trionovalive_update.test           (any running copy of the site)
//
// Needs Google Chrome installed (set CHROME_PATH if it is not in the default Windows location).
import puppeteer from 'puppeteer-core';
import { PurgeCSS } from 'purgecss';
import fs from 'fs';
import crypto from 'crypto';
import subsetFont from 'subset-font';
import wawoff2 from 'wawoff2';

const BASE = process.argv[2];
const ROOT = new URL('../../', import.meta.url).pathname.replace(/^\/([A-Za-z]:)/, '$1');
const OUT_CRITICAL = ROOT + 'resources/css/critical/case-study.css';
const OUT_BUNDLE = ROOT + 'public/css/case-study-bundle.css';
const CHROME = process.env.CHROME_PATH || 'C:/Program Files/Google/Chrome/Application/chrome.exe';
const UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36';
const PAGES = ['case-studies', 'case-studies/ride-yellow', 'case-studies/dots-fashion', 'case-studies/global-travel',
  'case-studies/scribe-ai', 'case-studies/ganesh-electricals', 'case-studies/spectrum-life-school', 'case-studies/capsovision',
  'case-studies/nova-cosmetics', 'case-studies/cliff-academy', 'case-studies/madhura-polymers', 'case-studies/mangalyacheppu'];
const VIEWPORTS = [
  { width: 412, height: 823, deviceScaleFactor: 1.75, isMobile: true, hasTouch: true },
  { width: 1350, height: 940, deviceScaleFactor: 1 },
];
// The stylesheets every other page of the site loads, in the same order (layouts/app.blade.php).
// trim: the big shared libraries, cut down to what the case study pages use. The rest are kept whole.
const SOURCES = [
  { href: 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css', trim: true },
  { href: '/css/icon.min.css', trim: true },
  { href: 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', trim: true },
  { href: '/css/style.min.css?v=1.0.1', trim: true },
  { href: '/css/responsive.min.css?v=1.0.1', trim: true },
  { href: '/css/vendors.min.css?v=1.0.1', trim: true },
  { href: '/css/new.css' },
  { href: '/css/chatbot.css' },
  { href: 'https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700;9..40,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Lily+Script+One&display=swap' },
  { href: 'https://unpkg.com/aos@2.3.1/dist/aos.css' },
  { href: '/css/casestudy.css' },
  { href: 'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&display=swap' },
  { href: '/css/event-popup.css?v=2.5.2' },
];
const host = new URL(BASE).origin;

const browser = await puppeteer.launch({ executablePath: CHROME, headless: true, args: ['--no-sandbox'] });
const htmls = [];
const scriptUrls = new Set();
for (const p of PAGES) {
  for (const vp of VIEWPORTS) {
    const page = await browser.newPage();
    await page.setViewport(vp);
    await page.goto(`${BASE}/${p}`, { waitUntil: 'networkidle0', timeout: 90000 });
    await new Promise(r => setTimeout(r, 1500));
    // Leave out the inline CSS itself, or its own selectors would count as "used".
    await page.evaluate(() => document.getElementById('cs-critical-css')?.remove());
    htmls.push({ raw: await page.content(), extension: 'html' });
    (await page.evaluate(() => [...document.scripts].map(s => s.src).filter(Boolean))).forEach(u => scriptUrls.add(u));
    await page.close();
  }
}
await browser.close();

// The page scripts (Bootstrap, popup, chatbot ...) name the classes they switch on; count those as used too.
const scripts = [];
for (const u of scriptUrls) {
  if (/googletagmanager|recaptcha|gstatic/.test(u)) continue;
  const res = await fetch(u, { headers: { 'User-Agent': UA } });
  if (res.ok) { scripts.push({ raw: await res.text(), extension: 'js' }); console.log('script  ' + u.replace(host, '')); }
}

// Fetch a stylesheet, inline its @imports and make every url() absolute (root-relative for this site).
async function load(url) {
  const res = await fetch(url, { headers: { 'User-Agent': UA } });
  if (!res.ok) throw new Error(`${res.status} ${url}`);
  let css = await res.text();
  const fix = u => {
    if (/^(data:|#)/.test(u)) return u;
    const abs = new URL(u, url);
    return abs.origin === host ? abs.pathname + abs.search + abs.hash : abs.href;
  };
  css = css.replace(/url\(\s*(['"]?)([^'")]+)\1\s*\)/g, (m, q, u) => `url(${q}${fix(u.trim())}${q})`);
  const imports = [];
  css = css.replace(/@import\s+url\(\s*['"]?([^'")]+)['"]?\s*\)\s*;/g, (m, u) => { imports.push(u); return ''; });
  let pre = '';
  for (const u of imports) pre += await load(new URL(u, url).href) + '\n';
  return pre + browserRecover(css, url);
}

// A "}" with nothing open is, for a browser, the start of the next rule's selector,
// which makes that whole next rule invalid. Drop both, exactly as the browser does.
function browserRecover(css, url) {
  let out = '', depth = 0, i = 0;
  while (i < css.length) {
    const c = css[i];
    if (c === '/' && css[i + 1] === '*') { const e = css.indexOf('*/', i + 2); const j = e < 0 ? css.length : e + 2; out += css.slice(i, j); i = j; continue; }
    if (c === '"' || c === "'") { let j = i + 1; while (j < css.length && css[j] !== c) j += css[j] === '\\' ? 2 : 1; out += css.slice(i, j + 1); i = j + 1; continue; }
    if (c === '{') depth++;
    if (c === '}') {
      if (depth === 0) {
        // skip to the end of the next {...} block
        let j = css.indexOf('{', i), d = 0;
        for (; j < css.length; j++) { if (css[j] === '{') d++; else if (css[j] === '}' && --d === 0) break; }
        console.log(`  ! ${url.replace(host, '')}: stray "}" -> dropping it and the next rule:`, css.slice(i + 1, css.indexOf('{', i)).replace(/\/\*[\s\S]*?\*\//g, '').trim().slice(0, 90));
        i = j + 1; continue;
      }
      depth--;
    }
    out += c; i++;
  }
  return out;
}

const extractor = c => c.match(/[\w\-:./%@!]+(?<!:)/g) || [];
const purge = async (css, content) => (await new PurgeCSS().purge({
  content, css: [{ raw: css }], fontFace: false, keyframes: true, variables: false, defaultExtractor: extractor,
}))[0].css;

let total = 0, critical = '', bundle = '';
for (const src of SOURCES) {
  const href = new URL(src.href, BASE).href;
  const css = await load(href);
  const c = await purge(css, htmls);
  const b = src.trim ? await purge(css, [...htmls, ...scripts]) : css;
  total += css.length; critical += c + '\n'; bundle += b + '\n';
  console.log(`${String(css.length).padStart(8)} -> inline ${String(c.length).padStart(7)}, bundle ${String(b.length).padStart(7)}  ${src.href}`);
}

// Keep an @font-face only if the rest of the CSS names that family (compared without quotes / case).
function dropUnusedFonts(css) {
  const rest = css.replace(/@font-face\s*\{[^}]*\}/g, '').toLowerCase();
  return css.replace(/@font-face\s*\{[^}]*\}/g, b => {
    const m = b.match(/font-family\s*:\s*([^;}]+)/);
    return m && rest.includes(m[1].trim().replace(/^['"]|['"]$/g, '').toLowerCase()) ? b : '';
  });
}
// Light minify: comments and whitespace. Quoted strings are set aside first so they are never touched.
function minify(css) {
  const strings = [];
  return css
    .replace(/"(?:[^"\\\n]|\\.)*"|'(?:[^'\\\n]|\\.)*'/g, s => `\u0000${strings.push(s) - 1}\u0000`)
    .replace(/\/\*[\s\S]*?\*\//g, '')
    .replace(/\s+/g, ' ')
    .replace(/\s*([{};])\s*/g, '$1')
    .replace(/;}/g, '}')
    .replace(/\u0000(\d+)\u0000/g, (m, i) => strings[i])
    .trim();
}

// ---- Fonts ---------------------------------------------------------------------------------------
// Icon fonts are cut down to the icons the CSS (and markup) actually uses; Livvic, which Google serves
// to this site as .ttf, is converted to .woff2. Both are self-hosted under /fonts/cs/.
const FONT_DIR = ROOT + 'public/fonts/cs/';
const ICON_FAMILY = /font ?awesome|feather|flaticon|bootstrap-icons|themify|icomoon/i;
async function processFonts(cssList) {
  fs.rmSync(FONT_DIR, { recursive: true, force: true });
  fs.mkdirSync(FONT_DIR, { recursive: true });
  // Every icon code point referenced: CSS escapes ("\\f061") and literal characters in the CSS and markup.
  const cps = new Set();
  const pua = cp => (cp >= 0xE000 && cp <= 0xF8FF) || cp >= 0xF0000;
  for (const m of cssList.join('\n').matchAll(/\\([0-9a-fA-F]{4,6})/g)) { const cp = parseInt(m[1], 16); if (pua(cp)) cps.add(cp); }
  // ... and icons written as the literal character in the CSS (flaticon does this).
  for (const ch of cssList.join("")) { const cp = ch.codePointAt(0); if (pua(cp)) cps.add(cp); }
  for (const h of htmls) {
    for (const m of h.raw.matchAll(/&#x([0-9a-fA-F]{4,6});/g)) { const cp = parseInt(m[1], 16); if (pua(cp)) cps.add(cp); }
    for (const ch of h.raw) { const cp = ch.codePointAt(0); if (pua(cp)) cps.add(cp); }
  }
  const iconText = String.fromCodePoint(...cps);
  console.log(`icon glyphs used: ${cps.size}`);

  const made = new Map();
  async function convert(url, icon) {
    if (made.has(url)) return made.get(url);
    const res = await fetch(new URL(url, BASE).href, { headers: { 'User-Agent': UA } });
    if (!res.ok) throw new Error(`${res.status} ${url}`);
    const src = Buffer.from(await res.arrayBuffer());
    const out = icon ? await subsetFont(src, iconText, { targetFormat: 'woff2' }) : Buffer.from(await wawoff2.compress(src));
    const base = url.split('/').pop().split(/[?#]/)[0].replace(/\.\w+$/, '');
    const name = `${icon ? '' : 'livvic-'}${base}-${crypto.createHash('sha1').update(out).digest('hex').slice(0, 8)}.woff2`;
    fs.writeFileSync(FONT_DIR + name, out);
    console.log(`font  ${String(src.length).padStart(7)} -> ${String(out.length).padStart(6)}  ${name}`);
    made.set(url, '/fonts/cs/' + name);
    return made.get(url);
  }
  const results = [];
  for (const css of cssList) {
    const blocks = [...css.matchAll(/@font-face\s*\{[^}]*\}/g)].map(m => m[0]);
    const map = new Map();
    for (const b of blocks) {
      const family = (b.match(/font-family\s*:\s*([^;}]+)/) || [])[1] || '';
      const icon = ICON_FAMILY.test(family);
      const urls = [...b.matchAll(/url\(\s*['"]?([^'")]+)['"]?\s*\)/g)].map(m => m[1]);
      const pick = ['woff2', 'woff', 'ttf'].map(ext => urls.find(u => new RegExp('\\.' + ext + '([?#]|$)').test(u))).find(Boolean);
      if (!pick || !(icon || (/livvic/i.test(family) && /\.ttf([?#]|$)/.test(pick)))) continue;
      const local = await convert(pick, icon);
      map.set(b, b.replace(/src\s*:[^;}]*;?/g, '').replace(/\}$/, `;src:url(${local}) format("woff2")}`).replace(/;;+/g, ';').replace(/\{;/, '{'));
    }
    results.push(css.replace(/@font-face\s*\{[^}]*\}/g, b => map.get(b) || b));
  }
  return results;
}

const [outC, outB] = await processFonts([minify(dropUnusedFonts(critical)), minify(dropUnusedFonts(bundle))]);
fs.writeFileSync(OUT_CRITICAL, outC);
fs.writeFileSync(OUT_BUNDLE, outB);
console.log(`sources ${total} bytes -> inline ${outC.length}, bundle ${outB.length}`);
