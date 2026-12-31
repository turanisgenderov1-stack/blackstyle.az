/* Saytın HTML-i data/*.json-dan yığılır. Həm tools/build.js, həm admin.html bunu işlədir. */
(function (g) {
  const HOST = 'https://blackstyle.az/';
  const h = v => String(v ?? '').replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');
  const js = v => JSON.stringify(v).replace(/[<>&\u2028\u2029]/g, c => '\\u' + c.charCodeAt(0).toString(16).padStart(4, '0'));
  const digits = v => String(v || '').replace(/\D/g, '');

  /* index.html (az) və ru/index.html */
  g.renderIndex = function (tpl, site, lang = 'az') {
    const c = site.contact, ru = lang === 'ru', root = ru ? '../' : '', v = {
      wa: digits(c.wa), ig: String(c.instagram || '').replace(/[^A-Za-z0-9._]/g, ''),
      phone: h(c.phone), priceJson: js(String(c.priceRange || '')), siteJson: js(site),
      lang, root, font2: ru ? 'oswald-cyr.woff2' : 'oswald-ext.woff2', url: HOST + (ru ? 'ru/' : ''), loc: ru ? 'ru_RU' : 'az_AZ', loc2: ru ? 'az_AZ' : 'ru_RU'
    };
    let out = tpl.replace(/\{\{([\w.]+)\}\}/g, (_, k) => {
      if (k.startsWith('t.')) { const x = site.t[lang][k.slice(2)]; return h(Array.isArray(x) ? x.join(' ') : x); }
      if (!(k in v)) throw new Error('Şablonda naməlum sahə: ' + k);
      return v[k];
    });
    /* admin-dən yüklənən hero videosu və onun ilk kadrı; boşdursa, standart fayllar */
    for (const [k, f] of [['hvM', 'img/hero-m.mp4'], ['hvD', 'img/hero.mp4'], ['hpM', 'img/hero-bg-m.webp'], ['hpD', 'img/hero-bg.webp']])
      if (/^img\/u\/[a-z0-9\/-]+\.(mp4|jpg)$/.test(c[k] || '')) out = out.split('"' + f + '"').join('"' + c[k] + '"');
    if (root) out = out.replace(/((?:src|srcset|href|poster|data-src|data-m)="|url\()(?=(?:img|assets)\/)/g, '$1' + root);
    return out;
  };

  /* hər məhsulun ayrıca səhifəsi (az + ru), sitemap.xml və Google Merchant üçün feed.xml */
  g.renderPages = function (tpl, site, products) {
    const out = {}, ver = (tpl.match(/app\.min\.css\?v=\w+/) || ['app.min.css'])[0];
    const live = products.filter(p => p.active !== false && /^[a-z0-9-]+$/.test(p.id));
    const page = (p, l) => {
      const t = site.t[l], ru = l === 'ru', root = ru ? '../../../' : '../../', home = root + (ru ? 'ru/' : '');
      const s = site.stones[p.st], st = s && s[l], name = p[l] || p.az, desc = (ru ? p.dru : p.daz) || '';
      const url = q => HOST + (ru ? 'ru/' : '') + 'mehsul/' + q.id + '/', price = q => q.p + ' AZN';
      const ms = ((st ? st.m : p.m && p.m[l]) || []).filter(Boolean);
      const sim = [...live.filter(q => q.id !== p.id && p.st && q.st === p.st), ...live.filter(q => q.id !== p.id && q.cat === p.cat && !(p.st && q.st === p.st))].slice(0, 6);
      const full = p.full || p.img, about = [name, desc, t.natural].filter(Boolean).join('. ') + '. ' + price(p) + '. ' + t.delTx;
      const crumb = { '@context': 'https://schema.org', '@type': 'BreadcrumbList', itemListElement: [['Black Style', HOST + (ru ? 'ru/' : '')], [t[p.cat], HOST + (ru ? 'ru/' : '') + '#katalog'], [name, url(p)]].map(([n, u], i) => ({ '@type': 'ListItem', position: i + 1, name: n, item: u })) };
      const ld = { '@context': 'https://schema.org', '@type': 'Product', name, description: desc || name, sku: p.id, image: HOST + full, category: t[p.cat], brand: { '@type': 'Brand', name: 'Black Style' },
        offers: { '@type': 'Offer', price: String(p.p), priceCurrency: 'AZN', availability: 'https://schema.org/InStock', url: url(p), seller: { '@id': HOST + '#store' } } };
      const msg = t.msgAsk + '\n' + name + ', ' + p.p + ' AZN\n' + url(p);
      return `<!DOCTYPE html>
<html lang="${l}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>${h(name)}, ${h(price(p))} | Black Style</title>
<meta name="description" content="${h(about)}">
<meta name="theme-color" content="#080808">
<link rel="icon" href="${root}img/favicon.png">
<link rel="canonical" href="${url(p)}">
<link rel="alternate" hreflang="az" href="${HOST}mehsul/${p.id}/">
<link rel="alternate" hreflang="ru" href="${HOST}ru/mehsul/${p.id}/">
<meta property="og:type" content="product">
<meta property="og:site_name" content="Black Style">
<meta property="og:title" content="${h(name)}">
<meta property="og:description" content="${h([desc, price(p)].filter(Boolean).join('. '))}">
<meta property="og:image" content="${h(HOST + full)}">
<meta property="og:url" content="${url(p)}">
<link rel="preload" as="font" type="font/woff2" href="${root}assets/fonts/oswald-latin.woff2" crossorigin>
<link rel="stylesheet" href="${root}assets/${ver}">
<script type="application/ld+json">${js(ld)}</script>
<script type="application/ld+json">${js(crumb)}</script>
</head>
<body>
<div class="pp">
<header><a href="${home}"><img src="${root}img/mark.jpg" alt=""><span>BLACK STYLE</span></a><a href="${ru ? '../../../mehsul/' + p.id + '/' : '../../ru/mehsul/' + p.id + '/'}" hreflang="${ru ? 'az' : 'ru'}">${ru ? 'AZ' : 'RU'}</a></header>
<main>
<img src="${root}${h(full)}" alt="${h(name)} · Black Style">
<div>
<h1>${h(name)}</h1>
${desc ? `<p class="sub">${h(desc)}</p>` : ''}
<p class="price">${h(price(p))}</p>
<a class="pill main cap" href="${home}#mehsul-${p.id}">${h(t.ppBuy)}</a>
<a class="pill cap" href="https://wa.me/${digits(site.contact.wa)}?text=${encodeURIComponent(msg)}" target="_blank" rel="noopener">${h(t.askWa)}</a>
<h2>${h(t.delH)}</h2><p>${h(t.delDays)} ${h(t.days)}. ${h(t.delTx)}</p>
${st ? `<h2>${h(t.stone)}</h2><p>${h(st.name)}. ${h(st.sub)}.${s.mohs ? ` ${h(t.mohs)}: ${h(s.mohs)}.` : ''} ${h(st.care || '')}</p>` : ''}
${ms.length ? `<h2>${h(t.meanings)}</h2><ul>${ms.map(m => `<li>${h(m)}</li>`).join('')}</ul>` : ''}
${t.retTx ? `<h2>${h(t.retH)}</h2><p>${h(t.retTx)}</p>` : ''}
</div>
</main>
${sim.length ? `<h2>${h(t.similar)}</h2><div class="minis">${sim.map(q => `<a class="mini" href="../${q.id}/"><img src="${root}${h(q.img)}" alt="" loading="lazy" width="840" height="700"><b>${h(q[l] || q.az)}</b><span>${h(price(q))}</span></a>`).join('')}</div>` : ''}
<a class="back" href="${home}#katalog">← ${h(t.ppBack)}</a>
</div>
</body>
</html>
`;
    };
    for (const p of live) { out[`mehsul/${p.id}/index.html`] = page(p, 'az'); out[`ru/mehsul/${p.id}/index.html`] = page(p, 'ru'); }

    const day = new Date().toISOString().slice(0, 10);
    const pair = (path, img) => ['', 'ru/'].map(x => `  <url>
    <loc>${HOST}${x}${path}</loc>
    <lastmod>${day}</lastmod>
    <xhtml:link rel="alternate" hreflang="az" href="${HOST}${path}"/>
    <xhtml:link rel="alternate" hreflang="ru" href="${HOST}ru/${path}"/>
    <image:image><image:loc>${HOST}${h(img)}</image:loc></image:image>
  </url>`).join('\n');
    out['sitemap.xml'] = `<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1" xmlns:xhtml="http://www.w3.org/1999/xhtml">
${[pair('', 'img/og.jpg'), ...live.map(p => pair('mehsul/' + p.id + '/', p.full || p.img))].join('\n')}
</urlset>
`;
    out['feed.xml'] = `<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0" xmlns:g="http://base.google.com/ns/1.0"><channel><title>Black Style</title><link>${HOST}</link><description>${h(site.t.az.seoD)}</description>
${live.map(p => `<item><g:id>${p.id}</g:id><g:title>${h(p.az)}</g:title><g:description>${h([p.az, p.daz].filter(Boolean).join('. '))}</g:description><g:link>${HOST}mehsul/${p.id}/</g:link><g:image_link>${HOST}${h(p.full || p.img)}</g:image_link><g:price>${(+p.p).toFixed(2)} AZN</g:price><g:availability>in_stock</g:availability><g:condition>new</g:condition><g:brand>Black Style</g:brand><g:identifier_exists>no</g:identifier_exists><g:product_type>${h(site.t.az[p.cat])}</g:product_type></item>`).join('\n')}
</channel></rss>
`;
    return out;
  };
})(typeof module === 'object' ? module.exports : window);
