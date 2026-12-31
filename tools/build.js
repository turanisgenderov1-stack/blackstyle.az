/* node tools/build.js        -> index.html-i yenidən yığır
   node tools/build.js --min  -> əvvəl assets/src-dəki CSS/JS-i sıxır (npx esbuild) */
const fs = require('fs'), path = require('path'), crypto = require('crypto');
const { execFileSync } = require('child_process');
const { renderIndex } = require('./render.js');
process.chdir(path.join(__dirname, '..'));
if (process.argv.includes('--min')) {
  for (const e of ['css', 'js']) execFileSync('npx', ['-y', 'esbuild@0.28.2', `assets/src/app.${e}`, '--minify', `--outfile=assets/app.min.${e}`], { stdio: 'inherit' });
}
/* CSS/JS dəyişəndə ?v= dəyişir ki, brauzer köhnə faylı göstərməsin */
let tpl = fs.readFileSync('src/index.tpl.html', 'utf8');
tpl = tpl.replace(/(assets\/app\.min\.(?:css|js))\?v=\w+/g, (_, f) => f + '?v=' + crypto.createHash('md5').update(fs.readFileSync(f)).digest('hex').slice(0, 8));
fs.writeFileSync('src/index.tpl.html', tpl);
fs.writeFileSync('index.html', renderIndex(tpl, JSON.parse(fs.readFileSync('data/site.json', 'utf8'))));

/* sitemap.xml şəkilləri satışda olan məhsullardan yığılır */
const x = v => String(v).replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');
const live = JSON.parse(fs.readFileSync('data/products.json', 'utf8')).filter(p => p.active !== false);
const imgs = live.map(p => `    <image:image><image:loc>https://blackstyle.az/${x(p.full || p.img)}</image:loc><image:title>${x(p.az)}</image:title></image:image>`).join('\n');
fs.writeFileSync('sitemap.xml', fs.readFileSync('sitemap.xml', 'utf8')
  .replace(/<lastmod>[^<]*/, '<lastmod>' + new Date().toISOString().slice(0, 10))
  .replace(/(img\/og\.jpg<\/image:loc><\/image:image>\n)[\s\S]*?(\n  <\/url>)/, (_, a, b) => a + imgs + b));
