# Black Style sayt

- `index.html` – sayt (AZ/RU, səbət, WhatsApp sifarişi)
- `admin.html` – admin panel (məhsul, şəkil, qiymət)
- `data/products.json` – məhsullar (admin panel bunu dəyişir)
- `img/` – şəkillər

## PHP versiyası (blackstyle.az serveri)
- `index.php` saytın bütün yazılarını `data/site.json`-dan, məhsulları `data/products.json`-dan oxuyur.
- `admin.php` + `api.php`: parol ilə admin panel (məhsullar, toplu yükləmə, bütün bölmələrin mətnləri AZ+RU, daşlar, bürclər, əlaqə/SEO, şəkil kitabxanası, yedəklər). GitHub tokeni lazım deyil.
- `config.php` repoda yoxdur: `config.sample.php`-ni kopyala və parol hash-ini yaz.
- `index.html` + `admin.html` köhnə GitHub Pages versiyasıdır.
- Admin saytın içindədir: `/#admin` (iframe-də `admin.php`). Menyudakı "Admin" linki yalnız giriş etmiş brauzerdə görünür.
- Sifarişlər: `api.php?a=order` (girişsiz, limitli) → `data/private/orders.php` (brauzerdən açılmır, repoya düşmür).
