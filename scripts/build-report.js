/*
 * Builds the submission package into dist/submission/:
 *   01_Report.pdf       — all docs (requirements … deployment, reflection) + diagrams + screenshots
 *   03_AI_Evidence.pdf  — docs/ai-evidence.md
 *   04_Demo.txt         — from docs/04_Demo.template.txt with the current commit filled in
 * Diagrams: docs/diagrams/*.mmd are rendered to SVG with Mermaid in headless Chromium.
 * Usage: node scripts/build-report.js   (dev dependencies: marked, mermaid; Playwright Chromium)
 */
'use strict';
const fs = require('fs');
const path = require('path');
const { execSync } = require('child_process');
const { chromium } = require('playwright');
const { marked } = require('marked');

const ROOT = path.resolve(__dirname, '..');
const DOCS = path.join(ROOT, 'docs');
const OUT = path.join(ROOT, 'dist', 'submission');
fs.mkdirSync(OUT, { recursive: true });

const git = (cmd) => { try { return execSync('git ' + cmd, { cwd: ROOT }).toString().trim(); } catch (e) { return 'n/a'; } };
const commit = git('rev-parse --short HEAD');
const tag = git('describe --tags --always');
const today = new Date().toISOString().slice(0, 10);

const css = `
  @page { size: A4; margin: 18mm 16mm 18mm 16mm; }
  body { font-family: "Manrope", "Segoe UI", Arial, sans-serif; font-size: 10.5pt; line-height: 1.5; color: #17132A; }
  h1 { font-size: 20pt; color: #2A1A66; margin: 0 0 8pt; page-break-before: always; }
  h1.first, .cover h1 { page-break-before: avoid; }
  h2 { font-size: 14pt; color: #4B31A8; margin: 16pt 0 6pt; }
  h3 { font-size: 11.5pt; margin: 12pt 0 4pt; }
  table { border-collapse: collapse; width: 100%; margin: 6pt 0 10pt; font-size: 8.6pt; page-break-inside: auto; }
  th, td { border: 1px solid #DCD8E9; padding: 3pt 5pt; vertical-align: top; text-align: left; }
  th { background: #F0EEF8; }
  tr { page-break-inside: avoid; }
  code { font-family: Consolas, monospace; font-size: 8.8pt; background: #F3F0FF; padding: 0 2pt; border-radius: 2pt; }
  pre { background: #F6F4FC; border: 1px solid #E5E1F2; padding: 6pt; font-size: 7.6pt; line-height: 1.25; overflow: hidden; white-space: pre-wrap; page-break-inside: avoid; }
  pre code { background: none; padding: 0; }
  blockquote { border-left: 3px solid #B9A8FF; margin: 6pt 0; padding: 2pt 10pt; color: #45405E; }
  img, svg { max-width: 100%; }
  figure { margin: 8pt 0 14pt; page-break-inside: avoid; text-align: center; }
  figcaption { font-size: 8.5pt; color: #6D6788; margin-top: 3pt; }
  .cover { height: 245mm; display: flex; flex-direction: column; justify-content: center; }
  .cover .kicker { color: #6B55C9; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; font-size: 9pt; }
  .cover h1 { font-size: 30pt; margin: 6pt 0 10pt; }
  .cover table { width: auto; font-size: 10pt; }
  .toc li { margin: 2pt 0; }
  .shots { display: grid; grid-template-columns: 1fr 1fr; gap: 8pt; }
  .shots figure { margin: 0; }
  .shots img { border: 1px solid #DCD8E9; }
  .note { background: #FFF6E0; border: 1px solid #F2D58A; padding: 6pt 9pt; border-radius: 4pt; font-size: 9.5pt; }
`;

function md(file) { return marked.parse(fs.readFileSync(path.join(DOCS, file), 'utf8')); }
function img(file) {
  const p = path.join(DOCS, file);
  if (!fs.existsSync(p)) return '';
  const ext = path.extname(p).slice(1).replace('svg', 'svg+xml');
  return `data:image/${ext};base64,` + fs.readFileSync(p).toString('base64');
}

async function renderDiagrams(browser) {
  const page = await browser.newPage();
  await page.setContent('<html><body></body></html>');
  await page.addScriptTag({ path: require.resolve('mermaid/dist/mermaid.min.js') });
  await page.evaluate(() => window.mermaid.initialize({ startOnLoad: false, theme: 'neutral', securityLevel: 'strict', flowchart: { htmlLabels: true } }));
  const dir = path.join(DOCS, 'diagrams');
  for (const f of fs.readdirSync(dir).filter((x) => x.endsWith('.mmd'))) {
    const src = fs.readFileSync(path.join(dir, f), 'utf8');
    const svg = await page.evaluate(async ({ id, src }) => (await window.mermaid.render(id, src)).svg, { id: 'd' + f.replace(/\W/g, ''), src });
    fs.writeFileSync(path.join(dir, f.replace('.mmd', '.svg')), svg);
    console.log('  diagram', f, '→ svg');
  }
  await page.close();
}

async function pdf(browser, html, file) {
  const page = await browser.newPage();
  await page.setContent(html, { waitUntil: 'load' });
  await page.pdf({
    path: path.join(OUT, file), format: 'A4', printBackground: true,
    displayHeaderFooter: true,
    headerTemplate: '<div></div>',
    footerTemplate: '<div style="font-size:7pt;color:#888;width:100%;text-align:center;">Malika Imekeshova · TSIS #01 · <span class="pageNumber"></span> / <span class="totalPages"></span></div>',
    margin: { top: '16mm', bottom: '16mm', left: '14mm', right: '14mm' },
  });
  await page.close();
  console.log('  wrote', file);
}

(async () => {
  const browser = await chromium.launch();
  console.log('Rendering diagrams…');
  await renderDiagrams(browser);

  const fig = (file, caption) => `<figure><img src="${img(file)}" alt="${caption}"><figcaption>${caption}</figcaption></figure>`;
  const shots = fs.existsSync(path.join(DOCS, 'screenshots'))
    ? fs.readdirSync(path.join(DOCS, 'screenshots')).filter((f) => f.startsWith('final-') && f.endsWith('.png')).sort()
    : [];

  const sections = [
    ['01-requirements.md', 'T1 · Requirements baseline and Agile plan'],
    ['02-content-privacy-ethics.md', 'T2 · Content, privacy and ethics'],
    ['03-design.md', 'T3 · Software design and UML'],
    ['04-testing.md', 'T6 · Testing, security and quality'],
    ['ai-log.md', 'T7 · AI workflow'],
    ['05-agentic-review.md', 'T7 · Agentic code review'],
    ['06-deployment.md', 'T8 · Deployment and launch'],
    ['07-reflection.md', 'T8 · Reflection'],
  ];

  let body = `
  <section class="cover">
    <div class="kicker">Software Engineering · TSIS #01 · Vibe-Coded Personal Website</div>
    <h1>Personal website — Report</h1>
    <table>
      <tr><th>Student</th><td>Malika Imekeshova, KBTU, Information Systems, 3rd year</td></tr>
      <tr><th>Public URL</th><td>${process.env.SITE_URL || 'https://_____.freedev.app (fill in after deployment)'}</td></tr>
      <tr><th>Repository</th><td>${process.env.REPO_URL || '(repository link)'}</td></tr>
      <tr><th>Release / commit</th><td>${tag} · ${commit}</td></tr>
      <tr><th>AI tool</th><td>Claude Code (claude-opus-5-5) + one chat assistant for the palette (see AI log)</td></tr>
      <tr><th>Built</th><td>${today}</td></tr>
    </table>
    <h2>Contents</h2>
    <ol class="toc">${sections.map((s) => `<li>${s[1]}</li>`).join('')}<li>Appendix · Screenshots</li></ol>
  </section>`;

  for (const [file, title] of sections) {
    if (!fs.existsSync(path.join(DOCS, file))) continue;
    let html = md(file);
    if (file === '03-design.md') {
      html += `<h2>Diagrams (rendered from editable sources in docs/diagrams/)</h2>
        ${fig('diagrams/sitemap.svg', 'Sitemap (sitemap.mmd)')}
        ${fig('diagrams/use-case.svg', 'Use-case view (use-case.puml / use-case.mmd)')}
        ${fig('diagrams/sequence-contact.svg', 'Sequence: sending the contact form (sequence-contact.puml / .mmd)')}
        ${fig('diagrams/component.svg', 'Component diagram (component.puml / component.mmd)')}`;
    }
    body += `<div class="doc">${html.replace('<h1', '<h1 data-t="' + title + '"')}</div>`;
  }
  if (shots.length) {
    body += `<h1>Appendix · Screenshots</h1><div class="shots">` +
      shots.map((f) => fig('screenshots/' + f, f.replace(/^final-|\.png$/g, '').replace(/-/g, ' '))).join('') + `</div>`;
  }

  const report = `<!doctype html><html lang="en"><head><meta charset="utf-8"><style>${css}</style></head><body>${body}</body></html>`;
  fs.writeFileSync(path.join(OUT, '01_Report.html'), report);
  await pdf(browser, report, '01_Report.pdf');

  if (fs.existsSync(path.join(DOCS, 'ai-evidence.md'))) {
    const ev = `<!doctype html><html lang="en"><head><meta charset="utf-8"><style>${css} h1{page-break-before:avoid}</style></head><body>${md('ai-evidence.md')}</body></html>`;
    await pdf(browser, ev, '03_AI_Evidence.pdf');
  }
  await browser.close();

  const tpl = path.join(DOCS, '04_Demo.template.txt');
  if (fs.existsSync(tpl)) {
    fs.writeFileSync(path.join(OUT, '04_Demo.txt'),
      fs.readFileSync(tpl, 'utf8').replace('{{COMMIT}}', commit).replace('{{TAG}}', tag)
        .replace('{{URL}}', process.env.SITE_URL || 'https://_____.freedev.app').replace('{{REPO}}', process.env.REPO_URL || '(repository link)'));
    console.log('  wrote 04_Demo.txt');
  }
  console.log('Done →', OUT);
})().catch((e) => { console.error(e); process.exit(1); });
