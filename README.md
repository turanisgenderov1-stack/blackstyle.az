# Black Style sayt · https://blackstyle.az

GitHub Pages, `main` budağı. `main`-ə düşən dəyişiklik 1-2 dəqiqəyə saytdadır. Server və PHP yoxdur, sifarişlər WhatsApp-a gedir.

- `data/products.json` – məhsullar, `data/site.json` – bütün mətnlər (AZ+RU), daşlar, bürclər, əlaqə, SEO
- `src/index.tpl.html` – səhifənin şablonu; `assets/src/` – CSS və JS mənbəyi
- `index.html`, `ru/`, `mehsul/`, `sitemap.xml`, `feed.xml` və `assets/app.min.*` yığılır, əl ilə dəyişmə: `node tools/build.js --min` (yalnız mətn dəyişibsə `node tools/build.js`)
- `admin.html` – admin panel, saytda `/#admin`. Giriş yalnız bu repoya "Contents: Read and write" icazəsi olan GitHub açarı ilədir, açar brauzerdə qalır. Hər "Sayta göndər" bir commit-dir.
- `tesbehmen/` – köhnə ünvandan Tesbehmen saytına yönləndirmə
- Repo açıqdır: parol, açar və müştəri məlumatı bura yazılmır.

Köhnə PHP versiyası git tarixçəsindədir (355ea65).
