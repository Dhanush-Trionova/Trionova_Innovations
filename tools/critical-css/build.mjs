// Builds resources/css/critical/case-study.css: the CSS inlined into the /case-studies pages
// (see resources/views/partials/case-study-styles.blade.php).
//
// It opens all 12 case study pages at phone and desktop size, then keeps every rule from the
// page stylesheets that matches something on them (plus the @font-face / @keyframes they use).
// The full stylesheets still load afterwards, so the final design never depends on this file;
// it only decides how the page looks before they arrive.
//
// Re-run it after changing casestudy.css, style.min.css, the case study views, or any other
// stylesheet the case study pages load, then commit the updated CSS file:
//
//   cd tools/critical-css
//   npm install
//   node build.mjs http://trionovalive_update.test           (any running copy of the site)
//
// Needs Google Chrome installed (set CHROME_PATH if it is not in the default Windows location).
import puppeteer from 'puppeteer-core';
import { PurgeCSS } from 'purgecss';
import fs from 'fs';

const BASE = process.argv[2];
const OUT = process.argv[3] || new URL("../../resources/css/critical/case-study.css", import.meta.url).pathname.replace(/^\/([A-Za-z]:)/, "$1");
const CHROME = process.env.CHROME_PATH || 'C:/Program Files/Google/Chrome/Application/chrome.exe';
const UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36';
const PAGES = ['case-studies', 'case-studies/ride-yellow', 'case-studies/dots-fashion', 'case-studies/global-travel',
  'case-studies/scribe-ai', 'case-studies/ganesh-electricals', 'case-studies/spectrum-life-school', 'case-studies/capsovision',
  'case-studies/nova-cosmetics', 'case-studies/cliff-academy', 'case-studies/madhura-polymers', 'case-studies/mangalyacheppu'];
const VIEWPORTS = [
  { width: 412, height: 823, deviceScaleFactor: 1.75, isMobile: true, hasTouch: true },
  { width: 1350, height: 940, deviceScaleFactor: 1 },
];
const host = new URL(BASE).origin;

const browser = await puppeteer.launch({ executablePath: CHROME, headless: true, args: ['--no-sandbox'] });
const htmls = [];
let sheets = null;
for (const p of PAGES) {
  for (const vp of VIEWPORTS) {
    const page = await browser.newPage();
    await page.setViewport(vp);
    await page.goto(`${BASE}/${p}`, { waitUntil: 'networkidle0', timeout: 90000 });
    await new Promise(r => setTimeout(r, 1500));
    // Leave out the inline CSS itself, or its own selectors would count as "used".
    await page.evaluate(() => document.getElementById('cs-critical-css')?.remove());
    htmls.push({ raw: await page.content(), extension: 'html' });
    if (!sheets) {
      sheets = await page.evaluate(() => [...document.querySelectorAll('head link[rel="stylesheet"]')].map(l => l.href));
    }
    await page.close();
  }
}
await browser.close();
console.log('stylesheets (document order):\n  ' + sheets.join('\n  '));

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

let total = 0, kept = '';
for (const href of sheets) {
  const css = await load(href);
  const [r] = await new PurgeCSS().purge({
    content: htmls,
    css: [{ raw: css }],
    fontFace: false,
    keyframes: true,
    variables: false,
    defaultExtractor: c => c.match(/[\w\-:./%@!]+(?<!:)/g) || [],
  });
  total += css.length;
  kept += `/* ${href.replace(host, '')} */\n${r.css}\n`;
  console.log(`${String(css.length).padStart(8)} -> ${String(r.css.length).padStart(7)}  ${href.replace(host, '')}`);
}
// Keep an @font-face only if the kept CSS uses that family (names compared without quotes / case).
const norm = f => f.trim().replace(/^['"]|['"]$/g, "").toLowerCase();
const rest = kept.replace(/@font-face\s*\{[^}]*\}/g, "").toLowerCase();
const used = { has: f => rest.includes(f) };
let dropped = 0;
kept = kept.replace(/@font-face\s*\{[^}]*\}/g, b => { const m = b.match(/font-family\s*:\s*([^;}]+)/); if (m && used.has(norm(m[1]))) return b; dropped++; return ""; });
console.log("unused @font-face dropped:", dropped);
// Light minify: comments and whitespace.
// Quoted strings are set aside first so their contents are never touched.
const strings = [];
const min = kept
  .replace(/"(?:[^"\\\n]|\\.)*"|'(?:[^'\\\n]|\\.)*'/g, s => `\u0000${strings.push(s) - 1}\u0000`)
  .replace(/\/\*[\s\S]*?\*\//g, '')
  .replace(/\s+/g, ' ')
  .replace(/\s*([{};])\s*/g, '$1')
  .replace(/;}/g, '}')
  .replace(/\u0000(\d+)\u0000/g, (m, i) => strings[i])
  .trim();
fs.writeFileSync(OUT, min);
console.log(`total ${total} -> ${min.length} bytes`);
