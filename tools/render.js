/* Saytın HTML-i data/*.json-dan yığılır. Həm tools/build.js, həm admin.html bunu işlədir. */
(function (g) {
  const HOST = 'https://blackstyle.az/';
  const h = v => String(v ?? '').replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');
  const js = v => JSON.stringify(v).replace(/[<>&\u2028\u2029]/g, c => '\\u' + c.charCodeAt(0).toString(16).padStart(4, '0'));
  const digits = v => String(v || '').replace(/\D/g, '');

  /* Search Console təsdiq kodu (admin: contact.gsc), həm kodun özü, həm bütün meta sətri olar */
  const gsc = site => { const m = String(site.contact.gsc || '').match(/content="([\w-]+)"/) || String(site.contact.gsc || '').trim().match(/^(?:google-site-verification=)?([\w-]{20,})$/); return m ? `<meta name="google-site-verification" content="${m[1]}">\n` : ''; };
  const faqLd = f => Array.isArray(f) && f.length ? { '@context': 'https://schema.org', '@type': 'FAQPage', mainEntity: f.filter(x => x[0] && x[1]).map(([q, a]) => ({ '@type': 'Question', name: q, acceptedAnswer: { '@type': 'Answer', text: a } })) } : null;
  /* paylaşım şəkli 1200x630: hazır img/og/, admin-dən yüklənən məhsulda isə kart şəkli (jpg) */
  const og = p => /^img\/m\/[^/]+\.webp$/.test(p.img) ? p.img.replace(/^img\/m\/(.+)\.webp$/, 'img/og/$1.jpg') : p.img;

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
    const ld = [{ '@context': 'https://schema.org', '@type': 'WebSite', name: 'Black Style', alternateName: 'blackstyle.az', url: HOST, inLanguage: ['az', 'ru'] }, faqLd(site.t[lang].faq)].filter(Boolean);
    out = out.replace('</head>', () => gsc(site) + ld.map(x => `<script type="application/ld+json">${js(x)}</script>\n`).join('') + '</head>');
    if (root) out = out.replace(/((?:src|srcset|href|poster|data-src|data-m)="|url\()(?=(?:img|assets)\/)/g, '$1' + root);
    return out;
  };

  /* hər məhsulun ayrıca səhifəsi (az + ru), sitemap.xml və Google Merchant üçün feed.xml */
  g.renderPages = function (tpl, site, products) {
    const out = {}, ver = (tpl.match(/app\.min\.css\?v=\w+/) || ['app.min.css'])[0];
    const live = products.filter(p => p.active !== false && /^[a-z0-9-]+$/.test(p.id));
    /* kateqoriya səhifələri: kolleksiya/qolbaq/ ... (ən azı 2 məhsul olanda) */
    const CATS = ['qolbaq', 'tesbeh', 'kulon'].filter(c => live.filter(p => p.cat === c).length > 1);
    const catUrl = (c, l) => HOST + (l === 'ru' ? 'ru/' : '') + (CATS.includes(c) ? 'kolleksiya/' + c + '/' : '#katalog');
    const page = (p, l) => {
      const t = site.t[l], ru = l === 'ru', root = ru ? '../../../' : '../../', home = root + (ru ? 'ru/' : '');
      const s = site.stones[p.st], st = s && s[l], name = p[l] || p.az, desc = (ru ? p.dru : p.daz) || '';
      const url = q => HOST + (ru ? 'ru/' : '') + 'mehsul/' + q.id + '/', price = q => q.p + ' AZN';
      const ms = ((st ? st.m : p.m && p.m[l]) || []).filter(Boolean);
      const sim = [...live.filter(q => q.id !== p.id && p.st && q.st === p.st), ...live.filter(q => q.id !== p.id && q.cat === p.cat && !(p.st && q.st === p.st))].slice(0, 6);
      const full = p.full || p.img, about = [name, desc, t.natural].filter(Boolean).join('. ') + '. ' + price(p) + '. ' + t.delTx;
      const crumb = { '@context': 'https://schema.org', '@type': 'BreadcrumbList', itemListElement: [['Black Style', HOST + (ru ? 'ru/' : '')], [t[p.cat], catUrl(p.cat, l)], [name, url(p)]].map(([n, u], i) => ({ '@type': 'ListItem', position: i + 1, name: n, item: u })) };
      const ld = { '@context': 'https://schema.org', '@type': 'Product', name, description: desc || name, sku: p.id, image: [HOST + full, HOST + p.img], category: t[p.cat], brand: { '@type': 'Brand', name: 'Black Style' },
        offers: { '@type': 'Offer', price: String(p.p), priceCurrency: 'AZN', availability: 'https://schema.org/InStock', itemCondition: 'https://schema.org/NewCondition', url: url(p), seller: { '@id': HOST + '#store' } } };
      const msg = t.msgAsk + '\n' + name + ', ' + p.p + ' AZN\n' + url(p);
      return `<!DOCTYPE html>
<html lang="${l}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>${h(name)}, ${h(price(p))} | Black Style</title>
<meta name="description" content="${h(about)}">
<meta name="theme-color" content="#080808">
<script>function bsTh(v){var d=document,h=d.documentElement,k='bs-theme';if(v===undefined)try{v=localStorage.getItem(k)||''}catch(e){}else try{localStorage.setItem(k,v)}catch(e){}h.classList.toggle('day',v==='day');d.querySelector('meta[name=theme-color]').content=v==='day'?'#EFECE5':'#080808'}bsTh()</script>
<link rel="icon" href="${root}img/favicon.png">
<link rel="canonical" href="${url(p)}">
<link rel="alternate" hreflang="az" href="${HOST}mehsul/${p.id}/">
<link rel="alternate" hreflang="ru" href="${HOST}ru/mehsul/${p.id}/">
<link rel="alternate" hreflang="x-default" href="${HOST}mehsul/${p.id}/">
<meta name="robots" content="index,follow,max-image-preview:large">
<meta property="og:type" content="product">
<meta property="og:site_name" content="Black Style">
<meta property="og:title" content="${h(name)}">
<meta property="og:description" content="${h([desc, price(p)].filter(Boolean).join('. '))}">
<meta property="og:locale" content="${ru ? 'ru_RU' : 'az_AZ'}">
<meta property="og:image" content="${h(HOST + og(p))}">
<meta property="og:image:alt" content="${h(name)}">
<meta property="product:price:amount" content="${h(p.p)}"><meta property="product:price:currency" content="AZN">
<meta name="twitter:card" content="summary_large_image">
<meta property="og:url" content="${url(p)}">
<link rel="preload" as="font" type="font/woff2" href="${root}assets/fonts/oswald-latin.woff2" crossorigin>
<link rel="stylesheet" href="${root}assets/${ver}">
<script type="application/ld+json">${js(ld)}</script>
<script type="application/ld+json">${js(crumb)}</script>
</head>
<body>
<div class="pp">
<header><a href="${home}"><img src="${root}img/mark.jpg" alt=""><span>BLACK STYLE</span></a><span class="r"><button class="thb" type="button" onclick="bsTh(document.documentElement.classList.contains('day')?'night':'day')" aria-label="${h(t.theme)}" title="${h(t.theme)}"><svg class="bi moon" viewBox="0 0 16 16" aria-hidden="true"><path d="M6 .6a7.4 7.4 0 1 0 9.4 9.3A6.4 6.4 0 0 1 6 .6"/></svg><svg class="bi sun" viewBox="0 0 16 16" aria-hidden="true"><circle cx="8" cy="8" r="3.4"/><path fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" d="M8 .8v1.8M8 13.4v1.8M.8 8h1.8M13.4 8h1.8M2.9 2.9l1.3 1.3M11.8 11.8l1.3 1.3M13.1 2.9l-1.3 1.3M4.2 11.8l-1.3 1.3"/></svg></button><a href="${ru ? '../../../mehsul/' + p.id + '/' : '../../ru/mehsul/' + p.id + '/'}" hreflang="${ru ? 'az' : 'ru'}">${ru ? 'AZ' : 'RU'}</a></span></header>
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
${CATS.includes(p.cat) ? `<a class="back" href="../../kolleksiya/${p.cat}/">${h(t[p.cat])}</a><br>` : ''}<a class="back" href="${home}#katalog">← ${h(t.ppBack)}</a>
</div>
</body>
</html>
`;
    };
    const catPage = (c, l) => {
      const t = site.t[l], ru = l === 'ru', root = ru ? '../../../' : '../../', home = root + (ru ? 'ru/' : ''), i = ['qolbaq', 'tesbeh', 'kulon'].indexOf(c);
      const [h1, intro] = (t.kat && t.kat[i]) || [t[c], ''], list = live.filter(p => p.cat === c), u = catUrl(c, l), pu = p => HOST + (ru ? 'ru/' : '') + 'mehsul/' + p.id + '/';
      const stones = [...new Set(list.map(p => p.st))].map(k => site.stones[k] && site.stones[k][l].name).filter(Boolean).map(x => x.charAt(0) + x.slice(1).toLocaleLowerCase(l));
      const lds = [{ '@context': 'https://schema.org', '@type': 'CollectionPage', name: h1, description: intro, url: u, inLanguage: l, isPartOf: { '@type': 'WebSite', url: HOST }, mainEntity: { '@type': 'ItemList', numberOfItems: list.length, itemListElement: list.map((p, n) => ({ '@type': 'ListItem', position: n + 1, name: p[l] || p.az, url: pu(p) })) } },
        { '@context': 'https://schema.org', '@type': 'BreadcrumbList', itemListElement: [['Black Style', HOST + (ru ? 'ru/' : '')], [h1, u]].map(([n, x], j) => ({ '@type': 'ListItem', position: j + 1, name: n, item: x })) }];
      return `<!DOCTYPE html>
<html lang="${l}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>${h(h1)}, ${ru ? 'Баку' : 'Bakı'} | Black Style</title>
<meta name="description" content="${h(intro)}">
<meta name="theme-color" content="#080808">
<script>function bsTh(v){var d=document,h=d.documentElement,k='bs-theme';if(v===undefined)try{v=localStorage.getItem(k)||''}catch(e){}else try{localStorage.setItem(k,v)}catch(e){}h.classList.toggle('day',v==='day');d.querySelector('meta[name=theme-color]').content=v==='day'?'#EFECE5':'#080808'}bsTh()</script>
<link rel="icon" href="${root}img/favicon.png">
<link rel="canonical" href="${u}">
<link rel="alternate" hreflang="az" href="${catUrl(c, 'az')}">
<link rel="alternate" hreflang="ru" href="${catUrl(c, 'ru')}">
<link rel="alternate" hreflang="x-default" href="${catUrl(c, 'az')}">
<meta name="robots" content="index,follow,max-image-preview:large">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Black Style">
<meta property="og:locale" content="${ru ? 'ru_RU' : 'az_AZ'}">
<meta property="og:title" content="${h(h1)} | Black Style">
<meta property="og:description" content="${h(intro)}">
<meta property="og:image" content="${h(HOST + og(list[0]))}">
<meta property="og:url" content="${u}">
<meta name="twitter:card" content="summary_large_image">
<link rel="preload" as="font" type="font/woff2" href="${root}assets/fonts/oswald-latin.woff2" crossorigin>
<link rel="stylesheet" href="${root}assets/${ver}">
${lds.map(x => `<script type="application/ld+json">${js(x)}</script>`).join('\n')}
</head>
<body>
<div class="pp">
<header><a href="${home}"><img src="${root}img/mark.jpg" alt=""><span>BLACK STYLE</span></a><span class="r"><button class="thb" type="button" onclick="bsTh(document.documentElement.classList.contains('day')?'night':'day')" aria-label="${h(t.theme)}" title="${h(t.theme)}"><svg class="bi moon" viewBox="0 0 16 16" aria-hidden="true"><path d="M6 .6a7.4 7.4 0 1 0 9.4 9.3A6.4 6.4 0 0 1 6 .6"/></svg><svg class="bi sun" viewBox="0 0 16 16" aria-hidden="true"><circle cx="8" cy="8" r="3.4"/><path fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" d="M8 .8v1.8M8 13.4v1.8M.8 8h1.8M13.4 8h1.8M2.9 2.9l1.3 1.3M11.8 11.8l1.3 1.3M13.1 2.9l-1.3 1.3M4.2 11.8l-1.3 1.3"/></svg></button><a href="${ru ? '../../../kolleksiya/' + c + '/' : '../../ru/kolleksiya/' + c + '/'}" hreflang="${ru ? 'az' : 'ru'}">${ru ? 'AZ' : 'RU'}</a></span></header>
<h1>${h(h1)}</h1>
<p class="kin">${h(intro)}</p>
<div class="drops">${list.map((p, n) => `<a class="card" href="../../mehsul/${p.id}/"><div class="ph"><img src="${root}${h(p.img)}" alt="${h(p[l] || p.az)}" width="840" height="700"${n > 3 ? ' loading="lazy"' : ''}></div><h2>${h(p[l] || p.az)}</h2><p class="ds">${h((ru ? p.dru : p.daz) || '')}</p><p class="pr">${h(p.p)} AZN</p></a>`).join('')}</div>
${stones.length ? `<h2>${ru ? 'Камни' : 'Daşlar'}</h2><p class="kin">${h(stones.join(', '))}</p>` : ''}
${CATS.filter(x => x !== c).map(x => `<a class="back" href="../${x}/">${h(t[x])}</a><br>`).join('')}<a class="back" href="${home}#ozel">${h(t.cH)}</a><br><a class="back" href="${home}#katalog">← ${h(t.ppBack)}</a>
</div>
</body>
</html>
`;
    };
    for (const c of CATS) { out[`kolleksiya/${c}/index.html`] = catPage(c, 'az'); out[`ru/kolleksiya/${c}/index.html`] = catPage(c, 'ru'); }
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
${[pair('', 'img/og.jpg'), ...CATS.map(c => pair('kolleksiya/' + c + '/', live.find(p => p.cat === c).full || live.find(p => p.cat === c).img)), ...live.map(p => pair('mehsul/' + p.id + '/', p.full || p.img))].join('\n')}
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
