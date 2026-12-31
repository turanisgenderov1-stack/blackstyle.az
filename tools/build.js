/* node tools/build.js        -> index.html-i yenidən yığır
   node tools/build.js --min  -> əvvəl assets/src-dəki CSS/JS-i sıxır (npx esbuild) */
const fs = require('fs'), path = require('path'), crypto = require('crypto');
const { execFileSync } = require('child_process');
const { renderIndex, renderPages } = require('./render.js');
process.chdir(path.join(__dirname, '..'));
if (process.argv.includes('--min')) {
  for (const e of ['css', 'js']) execFileSync('npx', ['-y', 'esbuild@0.28.2', `assets/src/app.${e}`, '--minify', `--outfile=assets/app.min.${e}`], { stdio: 'inherit' });
}
/* CSS/JS dəyişəndə ?v= dəyişir ki, brauzer köhnə faylı göstərməsin */
let tpl = fs.readFileSync('src/index.tpl.html', 'utf8');
tpl = tpl.replace(/(assets\/app\.min\.(?:css|js))\?v=\w+/g, (_, f) => f + '?v=' + crypto.createHash('md5').update(fs.readFileSync(f)).digest('hex').slice(0, 8));
fs.writeFileSync('src/index.tpl.html', tpl);
const site = JSON.parse(fs.readFileSync('data/site.json', 'utf8')), products = JSON.parse(fs.readFileSync('data/products.json', 'utf8'));
/* məhsul səhifələri hər dəfə sıfırdan yığılır ki, silinən məhsulun səhifəsi qalmasın */
for (const d of ['mehsul', 'kolleksiya']) fs.rmSync(d, { recursive: true, force: true }); fs.rmSync('ru', { recursive: true, force: true });
const files = { 'index.html': renderIndex(tpl, site), 'ru/index.html': renderIndex(tpl, site, 'ru'), ...renderPages(tpl, site, products) };
for (const [f, c] of Object.entries(files)) { fs.mkdirSync(path.dirname(f), { recursive: true }); fs.writeFileSync(f, c); }
