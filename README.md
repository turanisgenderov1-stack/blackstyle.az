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

## Repodan yenilənmə (`update.php`)
- `main`-ə merge olunan kod serverə `POST https://blackstyle.az/update.php` ilə (və ya admin → İcmal → "Saytı yenilə") düşür. `GET` son qurulan versiyanı göstərir.
- Serverdəki `data/*.json`, `data/private/`, `img/u/`, `config.php` və `tesbehmen/` dəyişmir. Repodakı `data/*.json` yalnız ilk quraşdırma üçündür.
- Məhsul və ya mətn dəyişmək üçün `deploy/patches/NNNN-ad.json` əlavə et, hər fayl bir dəfə tətbiq olunur və əvvəlki vəziyyət "Yedəklər"ə düşür:
  `{"products":{"set":{"id":{"p":55}},"add":[{...}],"remove":["id"]},"site":{"contact.wa":"994..."}}`
- Geri qaytarmaq: PR-ı revert et və yenidən yenilə. Əvvəlki kod həm də `data/private/code-*.zip`-dədir.
- Repo açıqdır: parol, token və müştəri məlumatı bura yazılmır. `main`-ə düşən kod serverdə işləyir.
