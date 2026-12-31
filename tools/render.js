/* index.html = src/index.tpl.html + data/site.json. Həm tools/build.js, həm admin.html bunu işlədir. */
(function (g) {
  const h = v => String(v ?? '').replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');
  const js = v => JSON.stringify(v).replace(/[<>&\u2028\u2029]/g, c => '\\u' + c.charCodeAt(0).toString(16).padStart(4, '0'));
  g.renderIndex = function (tpl, site) {
    const c = site.contact, v = {
      wa: String(c.wa || '').replace(/\D/g, ''),
      ig: String(c.instagram || '').replace(/[^A-Za-z0-9._]/g, ''),
      phone: h(c.phone), priceJson: js(String(c.priceRange || '')), siteJson: js(site)
    };
    return tpl.replace(/\{\{([\w.]+)\}\}/g, (_, k) => {
      if (k.startsWith('t.')) { const x = site.t.az[k.slice(2)]; return h(Array.isArray(x) ? x.join(' ') : x); }
      if (!(k in v)) throw new Error('Şablonda naməlum sahə: ' + k);
      return v[k];
    });
  };
})(typeof module === 'object' ? module.exports : window);
