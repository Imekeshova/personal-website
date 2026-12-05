/*
 * Builds the submission files into dist/submission/:
 *   01_Report.pdf       — docs/report/01_Report.md (layout of the author's earlier practice reports)
 *   03_AI_Evidence.pdf  — exact prompts + complete replies from docs/evidence/exchanges.json
 *                         (extracted from the Claude Code session by scripts/extract-ai-evidence.py)
 *                         + my evaluations from docs/evidence/evaluations.json
 *   04_Demo.txt         — docs/04_Demo.template.txt with URL / commit / tag filled in
 * Launch facts (public URL, date, manual and deployed-site results, deployed screenshots) come from
 * docs/launch.json; anything missing is printed as a highlighted "pending" mark.
 * Diagrams: docs/diagrams/*.mmd are rendered to SVG with Mermaid in headless Chromium.
 * Usage: node scripts/build-report.js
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

const git = (cmd) => { try { return execSync('git ' + cmd, { cwd: ROOT, stdio: ['ignore', 'pipe', 'ignore'] }).toString().trim(); } catch (e) { return ''; } };
const hasV1 = git('tag -l v1.0') === 'v1.0';
const TAG = hasV1 ? 'v1.0' : 'v1.0 (to be created at upload)';
const COMMIT = hasV1 ? git('rev-parse --short v1.0^{commit}') : git('rev-parse --short HEAD');
const COMMITS = git('rev-list --count ' + (hasV1 ? 'v1.0' : 'HEAD'));
const fmt = (d) => d.toLocaleDateString('en-GB', { day: '2-digit', month: '2-digit', year: 'numeric' });
const BUILD_DATE = fmt(new Date());

const launchFile = path.join(DOCS, 'launch.json');
const L = fs.existsSync(launchFile) ? JSON.parse(fs.readFileSync(launchFile, 'utf8')) : {};
const pending = (what) => `<span class="pending">pending — ${what}</span>`;
const esc = (s) => String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');

const vars = {
  URL: L.url ? `<a href="${esc(L.url)}">${esc(L.url)}</a>` : pending('https://malika-imekeshova.vercel.app — filled in after the first deployment'),
  COMMIT, TAG, COMMITS, BUILD_DATE,
  LAUNCH_DATE: L.launch_date || pending('date of upload'),
  STATUS_DEPLOY: L.url ? 'Done' : pending('upload'),
  STATUS_MANUAL: L.manual_status || (L.manual && Object.keys(L.manual).length ? 'Done' : pending('test with another person')),
  TESTER: L.tester || pending('name / role, date, device'),
};
for (const id of ['M-01', 'M-02', 'M-03', 'M-04', 'M-05', 'M-06']) vars[id] = (L.manual || {})[id] || pending('manual test');
for (const id of ['P-01', 'P-02', 'P-03', 'P-04', 'P-05', 'P-06', 'P-07', 'P-08']) vars[id] = (L.deployed || {})[id] || pending('after upload');

const exchanges = JSON.parse(fs.readFileSync(path.join(DOCS, 'evidence', 'exchanges.json'), 'utf8'));
const evals = JSON.parse(fs.readFileSync(path.join(DOCS, 'evidence', 'evaluations.json'), 'utf8'));
vars.EXCHANGES = String(exchanges.filter((e, i) => (evals[i] || {}).phase !== '—').length);

// ---------- shared look: the author's practice-report layout ----------
const css = `
  @page { size: A4; margin: 15mm 15mm 16mm 15mm; }
  body { font-family: Arial, "Liberation Sans", "DejaVu Sans", sans-serif; font-size: 10.6pt; line-height: 1.28; color: #000; }
  h1 { font-family: Calibri, Carlito, sans-serif; font-size: 17pt; text-align: center; margin: 10pt 0 4pt; padding-bottom: 6pt; border-bottom: 1.2px solid #4F81BD; }
  h2 { font-family: Calibri, Carlito, sans-serif; font-size: 13pt; text-align: center; margin: 6pt 0 10pt; }
  h3 { font-family: Calibri, Carlito, sans-serif; font-size: 13pt; margin: 16pt 0 5pt; page-break-after: avoid; }
  h3.task { page-break-before: always; margin-top: 0; }
  h4 { font-family: Calibri, Carlito, sans-serif; font-size: 11.5pt; margin: 10pt 0 4pt; page-break-after: avoid; }
  p { margin: 0 0 6pt; }
  p > strong:first-child { font-family: Calibri, Carlito, sans-serif; font-size: 11pt; }
  table { border-collapse: collapse; width: 100%; margin: 4pt 0 10pt; font-size: 8.7pt; line-height: 1.2; }
  th, td { border: 0.8px solid #000; padding: 2.2pt 4pt; vertical-align: top; text-align: left; }
  th { background: #F2DCDB; text-align: center; font-weight: bold; }
  tr { page-break-inside: avoid; }
  code { font-family: "DejaVu Sans Mono", Consolas, monospace; font-size: 8.2pt; }
  table.meta { width: auto; font-size: 10.6pt; margin: 0 0 4pt; }
  table.meta td { border: 0; padding: 0.6pt 18pt 0.6pt 0; }
  table.meta td:first-child { font-weight: bold; white-space: nowrap; }
  .code { background: #F2E6E6; font-family: Caladea, Cambria, Georgia, serif; font-size: 9.6pt; padding: 4pt 6pt; margin: 4pt 0 6pt; white-space: pre-wrap; word-break: break-word; }
  pre.out { background: #1E1E24; color: #E8E8EE; font-family: "DejaVu Sans Mono", monospace; font-size: 7.1pt; line-height: 1.3; padding: 6pt 8pt; white-space: pre-wrap; margin: 4pt 0 2pt; page-break-inside: avoid; }
  pre.wire { font-family: "DejaVu Sans Mono", monospace; font-size: 6.3pt; line-height: 1.12; border: 0.8px solid #999; padding: 5pt; margin: 0; white-space: pre; }
  figure { margin: 6pt 0 8pt; text-align: center; page-break-inside: avoid; }
  figure img, figure svg { max-width: 100%; border: 0.6px solid #bbb; }
  figure.diagram img { border: 0; max-height: 120mm; }
  figcaption, .cap { font-size: 8.6pt; margin-top: 3pt; text-align: center; }
  .pair { display: grid; grid-template-columns: 1fr 1fr; gap: 10pt; align-items: end; page-break-inside: avoid; margin: 6pt 0 8pt; }
  .pair figure { margin: 0; }
  .pair img { max-height: 95mm; object-fit: contain; }
  .wires { display: grid; grid-template-columns: 2.25fr 1fr; gap: 8pt; align-items: start; page-break-inside: avoid; }
  .pending { background: #FFF2A8; font-style: italic; padding: 0 2pt; }
  .note { border: 0.8px solid #000; padding: 4pt 6pt; margin: 6pt 0; background: #FFF9D6; }
  .reply { border-left: 2px solid #4F81BD; padding: 0 0 0 8pt; margin: 3pt 0 6pt; font-size: 9.4pt; }
  .reply table { font-size: 8pt; }
  .reply h1, .reply h2, .reply h3 { text-align: left; border: 0; font-size: 10.5pt; margin: 6pt 0 2pt; page-break-before: auto; }
  .reply pre { background: #f4f4f4; font-size: 7.5pt; white-space: pre-wrap; padding: 3pt; }
  .meta-line { font-size: 8.6pt; color: #333; margin: 0 0 3pt; }
  .exchange { margin-bottom: 10pt; }
  .exchange h3 { margin-top: 12pt; border-top: 0.8px solid #000; padding-top: 6pt; }
  ol.refs li { margin-bottom: 4pt; }
`;

function imgData(rel) {
  const p = path.join(DOCS, rel);
  if (!fs.existsSync(p)) throw new Error('missing image ' + rel);
  const ext = path.extname(p).slice(1).replace('svg', 'svg+xml').replace('jpg', 'jpeg');
  if (ext === 'png') {
    // Screenshots are large PNGs; embed a 1400px JPEG copy to keep the PDF small.
    const out = path.join(require('os').tmpdir(), 'report-img-' + path.basename(p, '.png') + '.jpg');
    require('child_process').execFileSync('python3', ['-c',
      'import sys; from PIL import Image; im=Image.open(sys.argv[1]).convert("RGB"); im.thumbnail((1400,4000)); im.save(sys.argv[2], quality=82, optimize=True)',
      p, out]);
    return 'data:image/jpeg;base64,' + fs.readFileSync(out).toString('base64');
  }
  return `data:image/${ext};base64,` + fs.readFileSync(p).toString('base64');
}

/** Replaces swear words in my informal prompts with […]; nothing else in the prompt is changed. */
function maskSwears(text) {
  return text.replace(/[\p{L}]*(бля|хуй|хуё|хуе|пизд|ебан|ёбан|ебат|заеб|сука|нахуй|нахер|залуп|мудак)[\p{L}]*/giu,
    (w) => (/^(доав|добав)/i.test(w) ? w : '[…]'));
}

const metaBlock = (title) => `<table class="meta">
  <tr><td>Student name:</td><td>Imekeshova Malika</td></tr>
  <tr><td>Student ID:</td><td>24B031819</td></tr>
  <tr><td>Class:</td><td>Wednesday 08:00–11:00</td></tr>
  <tr><td>Assignment:</td><td>${title}</td></tr>
  <tr><td>AI tools:</td><td>Claude Code (vibe-coding platform, cloud session), model claude-opus-5-5</td></tr>
  <tr><td>Hosting:</td><td>Vercel Hobby (free), vercel.app subdomain, HTTPS</td></tr>
  <tr><td>Project link:</td><td>${vars.URL}</td></tr>
  <tr><td>Source:</td><td>${L.repo ? `<a href="${esc(L.repo)}">${esc(L.repo)}</a>` : '02_Source (Git repository personal-website)'} · release ${TAG} · commit ${COMMIT}</td></tr>
</table>`;

// ---------- 01_Report ----------
function buildReport() {
  let shot = 0, diag = 0;
  const fig = (rel, cap) => `<figure><img src="${imgData(rel)}" alt="${esc(cap)}"><figcaption>Screenshot ${++shot}. ${cap}</figcaption></figure>`;
  const design = fs.readFileSync(path.join(DOCS, '03-design.md'), 'utf8');
  const blocks = design.slice(design.indexOf('Desktop ('), design.indexOf('## 3.')).match(/```\n([\s\S]*?)```/g).map((b) => b.replace(/```\n?/g, ''));
  const reflection = fs.readFileSync(path.join(DOCS, '07-reflection.md'), 'utf8').split('\n').filter((l) => !l.startsWith('#') && !l.startsWith('>')).join('\n').trim();
  const words = reflection.split(/\s+/).length;

  const directive = (line) => {
    const [cmd, ...rest] = line.slice(2).split(' ');
    const arg = rest.join(' ');
    if (cmd === 'meta') return metaBlock('Software Engineering — TSIS #01, Vibe-Coded Personal Website');
    if (cmd === 'svg') { const [p, c] = arg.split(' | '); return `<figure class="diagram"><img src="${imgData(p)}" alt="${esc(c)}"><figcaption>Diagram ${++diag}. ${c}</figcaption></figure>`; }
    if (cmd === 'fig') { const [p, c] = arg.split(' | '); return fig(p, c); }
    if (cmd === 'pair') { const [a, b] = arg.split(' || ').map((x) => x.split(' | ')); return `<div class="pair">${fig(a[0], a[1])}${fig(b[0], b[1])}</div>`; }
    if (cmd === 'pre') { const [p, c] = arg.split(' | '); return `<pre class="out">${esc(fs.readFileSync(path.join(DOCS, p), 'utf8').trim())}</pre><div class="cap">${c}</div>`; }
    if (cmd === 'quote') return `<div class="code">${esc(arg).replace(/\*\*(.+?)\*\*/g, '$1')}</div>`;
    if (cmd === 'wire') return `<div class="wires"><div><pre class="wire">${esc(blocks[0])}</pre><div class="cap">Wireframe 1. Desktop (≥ 860 px), approved before coding</div></div><div><pre class="wire">${esc(blocks[1])}</pre><div class="cap">Wireframe 2. Mobile (&lt; 860 px)</div></div></div>`;
    if (cmd === 'deployed') {
      const list = L.deployed_screenshots || [];
      if (!list.length) return `<p class="note"><span class="pending">pending — screenshots of the hosted site (HTTPS padlock, kk/ru/en, phone, form success, message in the private Blob store with the e-mail blurred) are added here after the upload.</span> The screenshots in this report were taken from the same release on the local PHP server.</p>`;
      let h = '';
      for (let i = 0; i < list.length; i += 2) {
        h += list[i + 1] ? `<div class="pair">${fig(list[i].file, list[i].caption)}${fig(list[i + 1].file, list[i + 1].caption)}</div>` : fig(list[i].file, list[i].caption);
      }
      return h;
    }
    if (cmd === 'reflection') return `<h4>Reflection (${words} words)</h4>` + marked.parse(reflection);
    if (cmd === 'appendixA') return appendixA();
    if (cmd === 'appendixB') return appendixB();
    throw new Error('unknown directive ' + cmd);
  };

  let md = fs.readFileSync(path.join(DOCS, 'report', '01_Report.md'), 'utf8').replace(/<!--[\s\S]*?-->\n?/, '');
  md = md.replace(/\{\{([A-Z0-9_-]+)\}\}/g, (m, k) => (k in vars ? vars[k] : m));
  const parts = md.split('\n').map((l) => (l.startsWith('::') ? `\n<div class="dir">${directive(l)}</div>\n` : l));
  let html = marked.parse(parts.join('\n'));
  let first = true;
  html = html.replace(/<h3>Task #/g, () => { const c = first ? '<h3>Task #' : '<h3 class="task">Task #'; first = false; return c; });
  html = html.replace(/<h3>Appendix A/, '<h3 class="task">Appendix A');
  return `<!doctype html><html lang="en"><head><meta charset="utf-8"><style>${css}</style></head><body>${html}</body></html>`;
}

function appendixA() {
  const pick = [0, 2, 9, 15, 20, 22];
  let h = `<h3>Appendix A: AI use, selected prompts and responses</h3>
  <p>AI-use record. Claude Code (cloud session; model claude-opus-5-5, shown in the session details) was the vibe-coding platform for planning, code, tests, debugging, review and this report. Before the project a general-purpose chat assistant suggested the colour palette that I pasted into exchange 2. Prompt excerpts below are taken verbatim from the working conversation (swear words replaced with […]); 03_AI_Evidence contains every exact prompt and complete reply.</p>`;
  pick.forEach((i, k) => {
    const e = exchanges[i], v = evals[i];
    const clean = maskSwears(e.prompt);
    const prompt = clean.length > 420 ? clean.slice(0, 420) + ' …' : clean;
    h += `<h4>A${k + 1}. ${esc(v.title)} — exchange ${i + 1} (${esc(v.phase)})</h4><div class="code">“${esc(prompt)}”</div><p><strong>Response and verification.</strong> ${esc(v.eval)}</p>`;
  });
  return h;
}

function appendixB() {
  return `<h3>Appendix B: References and evidence sources</h3><ol class="refs">
  <li>Software Engineering, Lesson #14 — TSIS #01 "Vibe-Coded Personal Website" (supplied PDF, 55 slides): eight assessed tasks, required content, submission package, definition of done.</li>
  <li>Repository personal-website (02_Source), release ${TAG}, commit ${COMMIT}: docs/01-requirements.md, 02-content-privacy-ethics.md, 03-design.md, diagrams/*.puml and *.mmd, README.md, AGENTS.md, public/.</li>
  <li>Test evidence: docs/evidence/live-checks.txt (deployed site), tests/unit.php, tests/e2e.js, docs/04-testing.md, docs/evidence/unit-output.txt, e2e-output.txt, html-validate-output.txt, tests/artifacts/e2e-results.json (run ${BUILD_DATE}).</li>
  <li>Claude Code session transcript, 02–05.12.2026, extracted by scripts/extract-ai-evidence.py into docs/evidence/exchanges.json; docs/ai-log.md; 03_AI_Evidence.pdf.</li>
  <li>Agentic code review of commit 689af3a and decisions: docs/05-agentic-review.md.</li>
  <li>Deployment guide and launch record: docs/06-deployment.md, docs/launch.json, 04_Demo.txt; Vercel dashboard (Hobby plan) and the GitHub repository.</li>
  <li>W3C, Web Content Accessibility Guidelines (WCAG) 2.1; OWASP Top 10 — used as the review checklists.</li>
  </ol>`;
}

// ---------- 03_AI_Evidence ----------
function buildEvidence() {
  const MAX = 9000;
  let rows = '', body = '';
  exchanges.forEach((e, i) => {
    const v = evals[i] || { phase: '', title: '', eval: '' };
    const n = i + 1;
    const tools = Object.entries(e.tools).map(([k, c]) => `${k.replace(/^mcp__[^_]+__/, '')} ×${c}`).join(', ') || 'none';
    rows += `<tr><td>${n}</td><td>${e.time.slice(0, 16)}</td><td>${esc(v.phase)}</td><td>${esc(v.title)}</td></tr>`;
    if (v.phase === '—') {
      body += `<div class="exchange"><h3>Exchange ${n} — interrupted</h3><p class="meta-line">${e.time}</p><p>I stopped this message after a few seconds and sent it again with the second PDF attached (exchange ${n + 1}).</p></div>`;
      return;
    }
    let prompt = maskSwears(e.prompt);
    let cut = '';
    if (prompt.length > MAX) { cut = `<p class="meta-line">The prompt is ${prompt.length.toLocaleString('en')} characters long (three reference prompts pasted from a prompt library). The first ${MAX.toLocaleString('en')} characters are shown; the complete text is in docs/evidence/exchanges.json.</p>`; prompt = prompt.slice(0, MAX) + ' …'; }
    body += `<div class="exchange"><h3>Exchange ${n} — ${esc(v.title)}</h3>
      <p class="meta-line">${e.time} · Phase: ${esc(v.phase)} · Tool: Claude Code, model ${esc(e.models.filter((m) => m !== '<synthetic>').join(', ') || 'claude-opus-5-5')}${e.images ? ` · ${e.images} image(s) attached` : ''}${e.interrupted ? ' · I interrupted this turn' : ''}</p>
      <h4>Prompt (exact)</h4><div class="code">${esc(prompt)}</div>${cut}
      <h4>Response (complete text shown to me)</h4><div class="reply">${e.reply.length ? marked.parse(e.reply.join('\n\n')) : '<p><em>No text — the turn was interrupted.</em></p>'}</div>
      <p class="meta-line"><strong>Agent actions in this turn</strong> (tool calls; their results are in the repository history): ${esc(tools)}</p>
      <h4>My evaluation</h4><p>${esc(v.eval)}</p></div>`;
  });
  const intro = `<h1>AI Evidence — exact prompts and complete responses</h1><h2>Software Engineering — TSIS #01, Vibe-Coded Personal Website</h2>
  <p>All exchanges with the vibe-coding platform are included in time order. <strong>Prompts</strong> are my messages exactly as typed (informal chat, typos kept; attached files are shown as [attached: name]; the only change: swear words are replaced with [&hellip;]). <strong>Responses</strong> are the complete texts the assistant showed me in that turn, extracted from the session transcript by <code>scripts/extract-ai-evidence.py</code>; its hidden reasoning and the raw output of its tool calls (file edits, test runs, screenshots) are not text replies and are summarised as "agent actions" — their results are the commits in the repository. Replies are in Russian because I wrote to the assistant in Russian. Exchanges cover planning, implementation, testing, debugging, refactoring and review.</p>
  <table><tr><th>No</th><th>Time (UTC)</th><th>Phase</th><th>Exchange</th></tr>${rows}</table>`;
  return `<!doctype html><html lang="ru"><head><meta charset="utf-8"><style>${css}</style></head><body>${metaBlock('Software Engineering — TSIS #01 · 03_AI_Evidence')}${intro}${body}</body></html>`;
}

async function renderDiagrams(browser) {
  const page = await browser.newPage();
  await page.setContent('<html><body></body></html>');
  await page.addScriptTag({ path: require.resolve('mermaid/dist/mermaid.min.js') });
  await page.evaluate(() => window.mermaid.initialize({ startOnLoad: false, theme: 'neutral', securityLevel: 'strict', flowchart: { htmlLabels: false } }));
  const dir = path.join(DOCS, 'diagrams');
  for (const f of fs.readdirSync(dir).filter((x) => x.endsWith('.mmd'))) {
    const src = fs.readFileSync(path.join(dir, f), 'utf8');
    const svg = await page.evaluate(async ({ id, src }) => (await window.mermaid.render(id, src)).svg, { id: 'd' + f.replace(/\W/g, ''), src });
    fs.writeFileSync(path.join(dir, f.replace('.mmd', '.svg')), svg);
  }
  await page.close();
}

async function pdf(browser, html, file, footer) {
  const page = await browser.newPage();
  await page.setContent(html, { waitUntil: 'load' });
  await page.pdf({
    path: path.join(OUT, file), format: 'A4', printBackground: true, displayHeaderFooter: true,
    headerTemplate: '<div></div>',
    footerTemplate: `<div style="font-family:Arial;font-size:7.5pt;width:100%;text-align:center;">${footer} · <span class="pageNumber"></span> / <span class="totalPages"></span></div>`,
    margin: { top: '14mm', bottom: '15mm', left: '15mm', right: '15mm' },
  });
  await page.close();
  console.log('  wrote', file);
}

(async () => {
  const browser = await chromium.launch();
  await renderDiagrams(browser);
  const report = buildReport();
  fs.writeFileSync(path.join(OUT, '01_Report.html'), report);
  await pdf(browser, report, '01_Report.pdf', 'Imekeshova Malika · TSIS #01 · 01_Report');
  const ev = buildEvidence();
  fs.writeFileSync(path.join(OUT, '03_AI_Evidence.html'), ev);
  await pdf(browser, ev, '03_AI_Evidence.pdf', 'Imekeshova Malika · TSIS #01 · 03_AI_Evidence');
  await browser.close();

  const tpl = fs.readFileSync(path.join(DOCS, '04_Demo.template.txt'), 'utf8');
  fs.writeFileSync(path.join(OUT, '04_Demo.txt'), tpl
    .replace(/\{\{URL\}\}/g, L.url || 'https://malika-imekeshova.vercel.app')
    .replace(/\{\{COMMIT\}\}/g, COMMIT).replace(/\{\{TAG\}\}/g, hasV1 ? 'v1.0' : 'v1.0 (to be created)')
    .replace(/\{\{REPO\}\}/g, L.repo || '02_Source.zip (Git repository with full history, attached to the e-mail)'));
  console.log('  wrote 04_Demo.txt →', OUT);
})().catch((e) => { console.error(e); process.exit(1); });
