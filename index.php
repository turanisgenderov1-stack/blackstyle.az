<?php
/* Black Style · sayt. Bütün mətnlər data/site.json-dan, məhsullar data/products.json-dan gəlir (admin.php ilə dəyişilir). */
declare(strict_types=1);
$S = json_decode((string)@file_get_contents(__DIR__ . '/data/site.json'));
if (!is_object($S) || !isset($S->t->az, $S->t->ru, $S->contact)) {
    http_response_code(503);
    exit('Sayt məlumatı (data/site.json) oxunmadı. Admin paneldə "Yedəklər" bölməsindən son surəti bərpa et.');
}
/* server köhnə site.json ilə işləyirsə, yeni yazı boş qalmasın */
$S->t->az->privNote = $S->t->az->privNote ?? 'Yazdığın məlumat yalnız sifarişin üçün saxlanılır.';
$S->t->ru->privNote = $S->t->ru->privNote ?? 'Данные сохраняются только для вашего заказа.';
$A = $S->t->az;
$C = $S->contact;
function h($v): string { return htmlspecialchars(is_array($v) ? implode(' ', $v) : (string)$v, ENT_QUOTES, 'UTF-8'); }
function tx(string $k): string { global $A; return h($A->$k ?? ''); }
$wa = preg_replace('/\D/', '', (string)($C->wa ?? ''));
/* CSS/JS versiyası: fayl dəyişəndə ?v= avtomatik yenilənir, brauzer köhnə keşi istifadə etmir */
function asset(string $p): string { $f = __DIR__ . '/' . $p; return h($p . '?v=' . (is_file($f) ? base_convert((string)filemtime($f), 10, 36) . base_convert((string)filesize($f), 10, 36) : '0')); }
$ig = preg_replace('/[^A-Za-z0-9._]/', '', (string)($C->instagram ?? ''));
header('Cache-Control: no-cache');
?>
<!DOCTYPE html>
<html lang="az">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=tx('seoT')?></title>
<meta name="description" content="<?=tx('seoD')?>">
<meta name="theme-color" content="#080808">
<link rel="icon" href="img/favicon.png">
<link rel="apple-touch-icon" href="img/icon-180.jpg">
<link rel="canonical" href="https://blackstyle.az/">
<meta name="robots" content="index,follow,max-image-preview:large">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Black Style">
<meta property="og:locale" content="az_AZ">
<meta property="og:locale:alternate" content="ru_RU">
<meta property="og:image:width" content="1200"><meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Black Style loqosu">
<meta property="og:title" content="<?=tx('ogT')?>">
<meta property="og:description" content="<?=tx('ogD')?>">
<meta property="og:image" content="https://blackstyle.az/img/og.jpg">
<meta property="og:url" content="https://blackstyle.az/">
<meta name="twitter:card" content="summary_large_image">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" as="image" href="img/logo-hero.webp">
<meta name="claude:search" content="Black Style online store for natural stone bracelets, tasbih prayer beads and pendants. Monochrome editorial black design with thin line grid, catalog, zodiac stone finder, cart and WhatsApp ordering, Azerbaijani and Russian.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?=asset('assets/app.min.css')?>">
<script type="application/ld+json">{"@context": "https://schema.org", "@type": "Store", "@id": "https://blackstyle.az/#store", "name": "Black Style", "url": "https://blackstyle.az/", "logo": "https://blackstyle.az/img/logo.jpg", "image": "https://blackstyle.az/img/og.jpg", "description": "Təbii daşdan əl işi qolbaqlar, təsbehlər və kulonlar, 925 gümüş. Bakı.", "slogan": "Xarizma. Cəsarət. Güc. Tərz.", "telephone": "+<?=$wa?>", "priceRange": <?=json_encode((string)($C->priceRange ?? ''), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG)?>, "currenciesAccepted": "AZN", "paymentAccepted": "Cash, Credit Card", "address": {"@type": "PostalAddress", "addressLocality": "Bakı", "addressCountry": "AZ"}, "areaServed": {"@type": "City", "name": "Bakı"}, "sameAs": ["https://instagram.com/<?=$ig?>"], "contactPoint": {"@type": "ContactPoint", "telephone": "+<?=$wa?>", "contactType": "sales", "availableLanguage": ["az", "ru"]}}</script>
</head>
<body>
<!-- Bootstrap Icons v1.13.2, MIT License, https://icons.getbootstrap.com -->
<svg xmlns="http://www.w3.org/2000/svg" style="display:none"><symbol id="i-gear" viewBox="0 0 16 16"><path d="M8 4.754a3.246 3.246 0 1 0 0 6.492 3.246 3.246 0 0 0 0-6.492M5.754 8a2.246 2.246 0 1 1 4.492 0 2.246 2.246 0 0 1-4.492 0"/>  <path d="M9.796 1.343c-.527-1.79-3.065-1.79-3.592 0l-.094.319a.873.873 0 0 1-1.255.52l-.292-.16c-1.64-.892-3.433.902-2.54 2.541l.159.292a.873.873 0 0 1-.52 1.255l-.319.094c-1.79.527-1.79 3.065 0 3.592l.319.094a.873.873 0 0 1 .52 1.255l-.16.292c-.892 1.64.901 3.434 2.541 2.54l.292-.159a.873.873 0 0 1 1.255.52l.094.319c.527 1.79 3.065 1.79 3.592 0l.094-.319a.873.873 0 0 1 1.255-.52l.292.16c1.64.893 3.434-.902 2.54-2.541l-.159-.292a.873.873 0 0 1 .52-1.255l.319-.094c1.79-.527 1.79-3.065 0-3.592l-.319-.094a.873.873 0 0 1-.52-1.255l.16-.292c.893-1.64-.902-3.433-2.541-2.54l-.292.159a.873.873 0 0 1-1.255-.52zm-2.633.283c.246-.835 1.428-.835 1.674 0l.094.319a1.873 1.873 0 0 0 2.693 1.115l.291-.16c.764-.415 1.6.42 1.184 1.185l-.159.292a1.873 1.873 0 0 0 1.116 2.692l.318.094c.835.246.835 1.428 0 1.674l-.319.094a1.873 1.873 0 0 0-1.115 2.693l.16.291c.415.764-.42 1.6-1.185 1.184l-.291-.159a1.873 1.873 0 0 0-2.693 1.116l-.094.318c-.246.835-1.428.835-1.674 0l-.094-.319a1.873 1.873 0 0 0-2.692-1.115l-.292.16c-.764.415-1.6-.42-1.184-1.185l.159-.291A1.873 1.873 0 0 0 1.945 8.93l-.319-.094c-.835-.246-.835-1.428 0-1.674l.319-.094A1.873 1.873 0 0 0 3.06 4.377l-.16-.292c-.415-.764.42-1.6 1.185-1.184l.292.159a1.873 1.873 0 0 0 2.692-1.115z"/></symbol><symbol id="i-bag" viewBox="0 0 16 16"><path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4zM2 5h12v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1z"/></symbol><symbol id="i-bag-plus" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M8 7.5a.5.5 0 0 1 .5.5v1.5H10a.5.5 0 0 1 0 1H8.5V12a.5.5 0 0 1-1 0v-1.5H6a.5.5 0 0 1 0-1h1.5V8a.5.5 0 0 1 .5-.5"/>
  <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4zM2 5h12v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1z"/></symbol><symbol id="i-list" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5"/></symbol><symbol id="i-x-lg" viewBox="0 0 16 16"><path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/></symbol><symbol id="i-whatsapp" viewBox="0 0 16 16"><path d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232"/></symbol><symbol id="i-instagram" viewBox="0 0 16 16"><path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.9 3.9 0 0 0-1.417.923A3.9 3.9 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.9 3.9 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.9 3.9 0 0 0-.923-1.417A3.9 3.9 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599s.453.546.598.92c.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.5 2.5 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.5 2.5 0 0 1-.92-.598 2.5 2.5 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233s.008-2.388.046-3.231c.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92s.546-.453.92-.598c.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92m-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217m0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334"/></symbol><symbol id="i-shop" viewBox="0 0 16 16"><path d="M2.97 1.35A1 1 0 0 1 3.73 1h8.54a1 1 0 0 1 .76.35l2.609 3.044A1.5 1.5 0 0 1 16 5.37v.255a2.375 2.375 0 0 1-4.25 1.458A2.37 2.37 0 0 1 9.875 8 2.37 2.37 0 0 1 8 7.083 2.37 2.37 0 0 1 6.125 8a2.37 2.37 0 0 1-1.875-.917A2.375 2.375 0 0 1 0 5.625V5.37a1.5 1.5 0 0 1 .361-.976zm1.78 4.275a1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0 1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0 1.375 1.375 0 1 0 2.75 0V5.37a.5.5 0 0 0-.12-.325L12.27 2H3.73L1.12 5.045A.5.5 0 0 0 1 5.37v.255a1.375 1.375 0 0 0 2.75 0 .5.5 0 0 1 1 0M1.5 8.5A.5.5 0 0 1 2 9v6h1v-5a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v5h6V9a.5.5 0 0 1 1 0v6h.5a.5.5 0 0 1 0 1H.5a.5.5 0 0 1 0-1H1V9a.5.5 0 0 1 .5-.5M4 15h3v-5H4zm5-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1zm3 0h-2v3h2z"/></symbol><symbol id="i-gem" viewBox="0 0 16 16"><path d="M3.1.7a.5.5 0 0 1 .4-.2h9a.5.5 0 0 1 .4.2l2.976 3.974c.149.185.156.45.01.644L8.4 15.3a.5.5 0 0 1-.8 0L.1 5.3a.5.5 0 0 1 0-.6zm11.386 3.785-1.806-2.41-.776 2.413zm-3.633.004.961-2.989H4.186l.963 2.995zM5.47 5.495 8 13.366l2.532-7.876zm-1.371-.999-.78-2.422-1.818 2.425zM1.499 5.5l5.113 6.817-2.192-6.82zm7.889 6.817 5.123-6.83-2.928.002z"/></symbol><symbol id="i-stars" viewBox="0 0 16 16"><path d="M7.657 6.247c.11-.33.576-.33.686 0l.645 1.937a2.89 2.89 0 0 0 1.829 1.828l1.936.645c.33.11.33.576 0 .686l-1.937.645a2.89 2.89 0 0 0-1.828 1.829l-.645 1.936a.361.361 0 0 1-.686 0l-.645-1.937a2.89 2.89 0 0 0-1.828-1.828l-1.937-.645a.361.361 0 0 1 0-.686l1.937-.645a2.89 2.89 0 0 0 1.828-1.828zM3.794 1.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387A1.73 1.73 0 0 0 4.593 5.69l-.387 1.162a.217.217 0 0 1-.412 0L3.407 5.69A1.73 1.73 0 0 0 2.31 4.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387A1.73 1.73 0 0 0 3.407 2.31zM10.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.16 1.16 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.16 1.16 0 0 0-.732-.732L9.1 2.137a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732z"/></symbol><symbol id="i-vector-pen" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M10.646.646a.5.5 0 0 1 .708 0l4 4a.5.5 0 0 1 0 .708l-1.902 1.902-.829 3.313a1.5 1.5 0 0 1-1.024 1.073L1.254 14.746 4.358 4.4A1.5 1.5 0 0 1 5.43 3.377l3.313-.828zm-1.8 2.908-3.173.793a.5.5 0 0 0-.358.342l-2.57 8.565 8.567-2.57a.5.5 0 0 0 .34-.357l.794-3.174-3.6-3.6z"/>
  <path fill-rule="evenodd" d="M2.832 13.228 8 9a1 1 0 1 0-1-1l-4.228 5.168-.026.086z"/></symbol><symbol id="i-telephone" viewBox="0 0 16 16"><path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.6 17.6 0 0 0 4.168 6.608 17.6 17.6 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.68.68 0 0 0-.58-.122l-2.19.547a1.75 1.75 0 0 1-1.657-.459L5.482 8.062a1.75 1.75 0 0 1-.46-1.657l.548-2.19a.68.68 0 0 0-.122-.58zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z"/></symbol><symbol id="i-grid-3x3-gap" viewBox="0 0 16 16"><path d="M4 2v2H2V2zm1 12v-2a1 1 0 0 0-1-1H2a1 1 0 0 0-1 1v2a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1m0-5V7a1 1 0 0 0-1-1H2a1 1 0 0 0-1 1v2a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1m0-5V2a1 1 0 0 0-1-1H2a1 1 0 0 0-1 1v2a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1m5 10v-2a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1v2a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1m0-5V7a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1v2a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1m0-5V2a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1v2a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1M9 2v2H7V2zm5 0v2h-2V2zM4 7v2H2V7zm5 0v2H7V7zm5 0h-2v2h2zM4 12v2H2v-2zm5 0v2H7v-2zm5 0v2h-2v-2zM12 1a1 1 0 0 0-1 1v2a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1zm-1 6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1zm1 4a1 1 0 0 0-1 1v2a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1z"/></symbol><symbol id="i-hand-index-thumb" viewBox="0 0 16 16"><path d="M6.75 1a.75.75 0 0 1 .75.75V8a.5.5 0 0 0 1 0V5.467l.086-.004c.317-.012.637-.008.816.027.134.027.294.096.448.182.077.042.15.147.15.314V8a.5.5 0 0 0 1 0V6.435l.106-.01c.316-.024.584-.01.708.04.118.046.3.207.486.43.081.096.15.19.2.259V8.5a.5.5 0 1 0 1 0v-1h.342a1 1 0 0 1 .995 1.1l-.271 2.715a2.5 2.5 0 0 1-.317.991l-1.395 2.442a.5.5 0 0 1-.434.252H6.118a.5.5 0 0 1-.447-.276l-1.232-2.465-2.512-4.185a.517.517 0 0 1 .809-.631l2.41 2.41A.5.5 0 0 0 6 9.5V1.75A.75.75 0 0 1 6.75 1M8.5 4.466V1.75a1.75 1.75 0 1 0-3.5 0v6.543L3.443 6.736A1.517 1.517 0 0 0 1.07 8.588l2.491 4.153 1.215 2.43A1.5 1.5 0 0 0 6.118 16h6.302a1.5 1.5 0 0 0 1.302-.756l1.395-2.441a3.5 3.5 0 0 0 .444-1.389l.271-2.715a2 2 0 0 0-1.99-2.199h-.581a5 5 0 0 0-.195-.248c-.191-.229-.51-.568-.88-.716-.364-.146-.846-.132-1.158-.108l-.132.012a1.26 1.26 0 0 0-.56-.642 2.6 2.6 0 0 0-.738-.288c-.31-.062-.739-.058-1.05-.046zm2.094 2.025"/></symbol><symbol id="i-palette" viewBox="0 0 16 16"><path d="M8 5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3m4 3a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3M5.5 7a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0m.5 6a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3"/>
  <path d="M16 8c0 3.15-1.866 2.585-3.567 2.07C11.42 9.763 10.465 9.473 10 10c-.603.683-.475 1.819-.351 2.92C9.826 14.495 9.996 16 8 16a8 8 0 1 1 8-8m-8 7c.611 0 .654-.171.655-.176.078-.146.124-.464.07-1.119-.014-.168-.037-.37-.061-.591-.052-.464-.112-1.005-.118-1.462-.01-.707.083-1.61.704-2.314.369-.417.845-.578 1.272-.618.404-.038.812.026 1.16.104.343.077.702.186 1.025.284l.028.008c.346.105.658.199.953.266.653.148.904.083.991.024C14.717 9.38 15 9.161 15 8a7 7 0 1 0-7 7"/></symbol><symbol id="i-pen" viewBox="0 0 16 16"><path d="m13.498.795.149-.149a1.207 1.207 0 1 1 1.707 1.708l-.149.148a1.5 1.5 0 0 1-.059 2.059L4.854 14.854a.5.5 0 0 1-.233.131l-4 1a.5.5 0 0 1-.606-.606l1-4a.5.5 0 0 1 .131-.232l9.642-9.642a.5.5 0 0 0-.642.056L6.854 4.854a.5.5 0 1 1-.708-.708L9.44.854A1.5 1.5 0 0 1 11.5.796a1.5 1.5 0 0 1 1.998-.001m-.644.766a.5.5 0 0 0-.707 0L1.95 11.756l-.764 3.057 3.057-.764L14.44 3.854a.5.5 0 0 0 0-.708z"/></symbol><symbol id="i-gift" viewBox="0 0 16 16"><path d="M3 2.5a2.5 2.5 0 0 1 5 0 2.5 2.5 0 0 1 5 0v.006c0 .07 0 .27-.038.494H15a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1v7.5a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 1 14.5V7a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h2.038A3 3 0 0 1 3 2.506zm1.068.5H7v-.5a1.5 1.5 0 1 0-3 0c0 .085.002.274.045.43zM9 3h2.932l.023-.07c.043-.156.045-.345.045-.43a1.5 1.5 0 0 0-3 0zM1 4v2h6V4zm8 0v2h6V4zm5 3H9v8h4.5a.5.5 0 0 0 .5-.5zm-7 8V7H2v7.5a.5.5 0 0 0 .5.5z"/></symbol><symbol id="i-tools" viewBox="0 0 16 16"><path d="M1 0 0 1l2.2 3.081a1 1 0 0 0 .815.419h.07a1 1 0 0 1 .708.293l2.675 2.675-2.617 2.654A3.003 3.003 0 0 0 0 13a3 3 0 1 0 5.878-.851l2.654-2.617.968.968-.305.914a1 1 0 0 0 .242 1.023l3.27 3.27a.997.997 0 0 0 1.414 0l1.586-1.586a.997.997 0 0 0 0-1.414l-3.27-3.27a1 1 0 0 0-1.023-.242L10.5 9.5l-.96-.96 2.68-2.643A3.005 3.005 0 0 0 16 3q0-.405-.102-.777l-2.14 2.141L12 4l-.364-1.757L13.777.102a3 3 0 0 0-3.675 3.68L7.462 6.46 4.793 3.793a1 1 0 0 1-.293-.707v-.071a1 1 0 0 0-.419-.814zm9.646 10.646a.5.5 0 0 1 .708 0l2.914 2.915a.5.5 0 0 1-.707.707l-2.915-2.914a.5.5 0 0 1 0-.708M3 11l.471.242.529.026.287.445.445.287.026.529L5 13l-.242.471-.026.529-.445.287-.287.445-.529.026L3 15l-.471-.242L2 14.732l-.287-.445L1.268 14l-.026-.529L1 13l.242-.471.026-.529.445-.287.287-.445.529-.026z"/></symbol><symbol id="i-truck" viewBox="0 0 16 16"><path d="M0 3.5A1.5 1.5 0 0 1 1.5 2h9A1.5 1.5 0 0 1 12 3.5V5h1.02a1.5 1.5 0 0 1 1.17.563l1.481 1.85a1.5 1.5 0 0 1 .329.938V10.5a1.5 1.5 0 0 1-1.5 1.5H14a2 2 0 1 1-4 0H5a2 2 0 1 1-3.998-.085A1.5 1.5 0 0 1 0 10.5zm1.294 7.456A2 2 0 0 1 4.732 11h5.536a2 2 0 0 1 .732-.732V3.5a.5.5 0 0 0-.5-.5h-9a.5.5 0 0 0-.5.5v7a.5.5 0 0 0 .294.456M12 10a2 2 0 0 1 1.732 1h.768a.5.5 0 0 0 .5-.5V8.35a.5.5 0 0 0-.11-.312l-1.48-1.85A.5.5 0 0 0 13.02 6H12zm-9 1a1 1 0 1 0 0 2 1 1 0 0 0 0-2m9 0a1 1 0 1 0 0 2 1 1 0 0 0 0-2"/></symbol><symbol id="i-list-check" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M5 11.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5M3.854 2.146a.5.5 0 0 1 0 .708l-1.5 1.5a.5.5 0 0 1-.708 0l-.5-.5a.5.5 0 1 1 .708-.708L2 3.293l1.146-1.147a.5.5 0 0 1 .708 0m0 4a.5.5 0 0 1 0 .708l-1.5 1.5a.5.5 0 0 1-.708 0l-.5-.5a.5.5 0 1 1 .708-.708L2 7.293l1.146-1.147a.5.5 0 0 1 .708 0m0 4a.5.5 0 0 1 0 .708l-1.5 1.5a.5.5 0 0 1-.708 0l-.5-.5a.5.5 0 0 1 .708-.708l.146.147 1.146-1.147a.5.5 0 0 1 .708 0"/></symbol><symbol id="i-palette2" viewBox="0 0 16 16"><path d="M0 .5A.5.5 0 0 1 .5 0h5a.5.5 0 0 1 .5.5v5.277l4.147-4.131a.5.5 0 0 1 .707 0l3.535 3.536a.5.5 0 0 1 0 .708L10.261 10H15.5a.5.5 0 0 1 .5.5v5a.5.5 0 0 1-.5.5H3a3 3 0 0 1-2.121-.879A3 3 0 0 1 0 13.044m6-.21 7.328-7.3-2.829-2.828L6 7.188zM4.5 13a1.5 1.5 0 1 0-3 0 1.5 1.5 0 0 0 3 0M15 15v-4H9.258l-4.015 4zM0 .5v12.495zm0 12.495V13z"/></symbol><symbol id="i-dash" viewBox="0 0 16 16"><path d="M4 8a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7A.5.5 0 0 1 4 8"/></symbol><symbol id="i-plus-lg" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2"/></symbol><symbol id="i-arrow-right" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/></symbol><symbol id="i-arrow-left" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8"/></symbol><symbol id="i-cash-coin" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M11 15a4 4 0 1 0 0-8 4 4 0 0 0 0 8m5-4a5 5 0 1 1-10 0 5 5 0 0 1 10 0"/>
  <path d="M9.438 11.944c.047.596.518 1.06 1.363 1.116v.44h.375v-.443c.875-.061 1.386-.529 1.386-1.207 0-.618-.39-.936-1.09-1.1l-.296-.07v-1.2c.376.043.614.248.671.532h.658c-.047-.575-.54-1.024-1.329-1.073V8.5h-.375v.45c-.747.073-1.255.522-1.255 1.158 0 .562.378.92 1.007 1.066l.248.061v1.272c-.384-.058-.639-.27-.696-.563h-.668zm1.36-1.354c-.369-.085-.569-.26-.569-.522 0-.294.216-.514.572-.578v1.1zm.432.746c.449.104.655.272.655.569 0 .339-.257.571-.709.614v-1.195z"/>
  <path d="M1 0a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h4.083q.088-.517.258-1H3a2 2 0 0 0-2-2V3a2 2 0 0 0 2-2h10a2 2 0 0 0 2 2v3.528c.38.34.717.728 1 1.154V1a1 1 0 0 0-1-1z"/>
  <path d="M9.998 5.083 10 5a2 2 0 1 0-3.132 1.65 6 6 0 0 1 3.13-1.567"/></symbol><symbol id="i-credit-card" viewBox="0 0 16 16"><path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v1h14V4a1 1 0 0 0-1-1zm13 4H1v5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1z"/>
  <path d="M2 10a1 1 0 0 1 1-1h1a1 1 0 0 1 1 1v1a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1z"/></symbol><symbol id="i-check2" viewBox="0 0 16 16"><path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0"/></symbol><symbol id="i-info-circle" viewBox="0 0 16 16"><path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
  <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0"/></symbol><symbol id="i-collection" viewBox="0 0 16 16"><path d="M2.5 3.5a.5.5 0 0 1 0-1h11a.5.5 0 0 1 0 1zm2-2a.5.5 0 0 1 0-1h7a.5.5 0 0 1 0 1zM0 13a1.5 1.5 0 0 0 1.5 1.5h13A1.5 1.5 0 0 0 16 13V6a1.5 1.5 0 0 0-1.5-1.5h-13A1.5 1.5 0 0 0 0 6zm1.5.5A.5.5 0 0 1 1 13V6a.5.5 0 0 1 .5-.5h13a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-.5.5z"/></symbol><symbol id="i-chevron-down" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708"/></symbol><symbol id="i-check-lg" viewBox="0 0 16 16"><path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425z"/></symbol><symbol id="i-geo-alt" viewBox="0 0 16 16"><path d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A32 32 0 0 1 8 14.58a32 32 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10"/>
  <path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4m0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/></symbol><symbol id="i-arrows-fullscreen" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M5.828 10.172a.5.5 0 0 0-.707 0l-4.096 4.096V11.5a.5.5 0 0 0-1 0v3.975a.5.5 0 0 0 .5.5H4.5a.5.5 0 0 0 0-1H1.732l4.096-4.096a.5.5 0 0 0 0-.707m4.344 0a.5.5 0 0 1 .707 0l4.096 4.096V11.5a.5.5 0 1 1 1 0v3.975a.5.5 0 0 1-.5.5H11.5a.5.5 0 0 1 0-1h2.768l-4.096-4.096a.5.5 0 0 1 0-.707m0-4.344a.5.5 0 0 0 .707 0l4.096-4.096V4.5a.5.5 0 1 0 1 0V.525a.5.5 0 0 0-.5-.5H11.5a.5.5 0 0 0 0 1h2.768l-4.096 4.096a.5.5 0 0 0 0 .707m-4.344 0a.5.5 0 0 1-.707 0L1.025 1.732V4.5a.5.5 0 0 1-1 0V.525a.5.5 0 0 1 .5-.5H4.5a.5.5 0 0 1 0 1H1.732l4.096 4.096a.5.5 0 0 1 0 .707"/></symbol></svg>
<div id="light"></div>
<canvas class="smoke" id="smoke" aria-hidden="true"></canvas>
<div class="intro" aria-hidden="true"><div><img src="img/logo.jpg" alt=""></div></div>

<header id="hdr"><div class="wrap nav">
 <a class="brand" href="#top"><img src="img/mark.jpg" alt=""><span>BLACK STYLE</span></a>
 <nav id="menu" class="cap">
  <a href="#katalog"><svg class="bi" aria-hidden="true"><use href="#i-shop"/></svg><span data-t="nShop"><?=tx('nShop')?></span></a><a href="#daslar"><svg class="bi" aria-hidden="true"><use href="#i-gem"/></svg><span data-t="nStones"><?=tx('nStones')?></span></a><a href="#burc"><svg class="bi" aria-hidden="true"><use href="#i-stars"/></svg><span data-t="nZod"><?=tx('nZod')?></span></a><a href="#ozel"><svg class="bi" aria-hidden="true"><use href="#i-vector-pen"/></svg><span data-t="nCustom"><?=tx('nCustom')?></span></a><a href="#elaqe"><svg class="bi" aria-hidden="true"><use href="#i-telephone"/></svg><span data-t="nCont"><?=tx('nCont')?></span></a><a href="#admin" class="adl" id="adl" hidden><svg class="bi" aria-hidden="true"><use href="#i-gear"/></svg><span>Admin</span></a>
 </nav>
 <div class="tools cap">
  <div class="lang" id="lang">
   <button class="lbtn" id="lbtn" aria-haspopup="listbox" aria-expanded="false" aria-label="Dil / Язык"><span class="flag" id="lflag"><svg viewBox="0 0 30 20" aria-hidden="true"><rect width="30" height="20" fill="#3f9c35"/><rect width="30" height="13.34" fill="#ed2939"/><rect width="30" height="6.67" fill="#00b9e4"/><circle cx="14.2" cy="10" r="3" fill="#fff"/><circle cx="15" cy="10" r="2.45" fill="#ed2939"/><path fill="#fff" d="M18.3 8.6l.33.93.98.03-.78.6.28.94-.81-.56-.81.56.28-.94-.78-.6.98-.03z"/></svg></span><span class="lcode" id="lcode">AZ</span><svg class="bi chev" aria-hidden="true"><use href="#i-chevron-down"/></svg></button>
   <ul class="lmenu" id="lmenu" role="listbox" aria-label="Dil / Язык">
    <li role="option" data-l="az" aria-selected="true" tabindex="-1"><span class="flag"><svg viewBox="0 0 30 20" aria-hidden="true"><rect width="30" height="20" fill="#3f9c35"/><rect width="30" height="13.34" fill="#ed2939"/><rect width="30" height="6.67" fill="#00b9e4"/><circle cx="14.2" cy="10" r="3" fill="#fff"/><circle cx="15" cy="10" r="2.45" fill="#ed2939"/><path fill="#fff" d="M18.3 8.6l.33.93.98.03-.78.6.28.94-.81-.56-.81.56.28-.94-.78-.6.98-.03z"/></svg></span><span>Azərbaycanca</span><svg class="bi ok" aria-hidden="true"><use href="#i-check-lg"/></svg></li>
    <li role="option" data-l="ru" aria-selected="false" tabindex="-1"><span class="flag"><svg viewBox="0 0 30 20" aria-hidden="true"><rect width="30" height="20" fill="#d52b1e"/><rect width="30" height="13.34" fill="#0039a6"/><rect width="30" height="6.67" fill="#fff"/></svg></span><span>Русский</span><svg class="bi ok" aria-hidden="true"><use href="#i-check-lg"/></svg></li>
   </ul>
  </div>
  <button class="bag" id="openCart"><svg class="bi" aria-hidden="true"><use href="#i-bag"/></svg><span class="btxt" data-t="bag"><?=tx('bag')?></span><span class="badge" id="cnt">0</span></button>
  <button class="burger" id="burger" aria-label="Menyu" aria-expanded="false" aria-controls="menu"><svg class="bi" aria-hidden="true"><use href="#i-list"/></svg></button>
 </div>
</div></header>

<section class="hero" id="top">
 <div class="txt">
  <p class="cap mid fade" style="animation-delay:2.9s">Black Style · <span data-t="city"><?=tx('city')?></span> · <span data-t="est"><?=tx('est')?></span></p>
  <h1 id="h1"><?=tx('seoH1')?></h1>
  <p class="sub fade" style="animation-delay:3.6s" data-t="heroSub"><?=tx('heroSub')?></p>
  <div class="fade" style="animation-delay:3.8s;margin-top:38px"><a class="pill cap" href="#katalog"><span data-t="explore"><?=tx('explore')?></span><i><svg class="bi" aria-hidden="true"><use href="#i-arrow-right"/></svg></i></a></div>
  <div class="fade" style="animation-delay:4s"><div class="barcode" id="barcode" aria-hidden="true"></div><p class="cap mid" style="font-size:11.5px" data-t="handmade"><?=tx('handmade')?></p></div>
 </div>
 <div class="visual" id="visual">
  <img class="logo" src="img/logo-hero.webp" alt="Black Style loqosu" width="900" height="900" fetchpriority="high">
 </div>
 <div class="side cap mid">
  <span><span data-t="part"><?=tx('part')?></span> <b id="partN" style="font-weight:500;color:var(--ink)">01/13</b></span>
  <span class="vline"></span>
  <p id="sideList"></p>
 </div>
</section>

<div class="grid3">
 <div class="rv"><div class="ttl cap"><span class="tl"><svg class="bi" aria-hidden="true"><use href="#i-info-circle"/></svg><span data-t="about"><?=tx('about')?></span></span></div>
  <p data-t="aboutTx"><?=tx('aboutTx')?></p>
  <div class="bottom"><a class="arrow cap" href="#ozel" data-t="mission"><?=tx('mission')?></a></div>
  <div class="bgimg" style="background-image:url(img/p/hiss-tesbeh.jpg)"></div></div>
 <div class="rv" style="transition-delay:.12s"><div class="ttl cap"><span class="tl"><svg class="bi" aria-hidden="true"><use href="#i-collection"/></svg><span data-t="colls"><?=tx('colls')?></span></span></div>
  <ul class="cols cap" id="colList"></ul>
  <div class="bottom"><a class="arrow cap" href="#katalog" data-t="viewAll"><?=tx('viewAll')?></a></div></div>
 <div class="rv" style="transition-delay:.24s"><div class="ttl cap"><span class="tl"><svg class="bi" aria-hidden="true"><use href="#i-stars"/></svg><span data-t="world"><?=tx('world')?></span></span></div>
  <p data-t="worldTx"><?=tx('worldTx')?></p>
  <div class="bottom"><a class="arrow cap" href="#burc" data-t="findStone"><?=tx('findStone')?></a></div>
  <div class="globe" id="globe"></div></div>
</div>

<section class="sec" id="katalog"><div class="wrap">
 <div class="sech lineIn rv"><h2><svg class="bi" aria-hidden="true"><use href="#i-grid-3x3-gap"/></svg><span data-t="drops"><?=tx('drops')?></span></h2><div class="tabs cap" id="filters"></div></div>
 <div class="drops" id="grid"></div>
</div></section>

<section class="sec" id="daslar"><div class="wrap">
 <div class="sech lineIn rv"><h2><svg class="bi" aria-hidden="true"><use href="#i-gem"/></svg><span data-t="stonesH"><?=tx('stonesH')?></span></h2></div>
 <p class="big rv" data-t="stonesBig"><?=tx('stonesBig')?></p>
 <div class="stones rv" id="slist"></div>
 <div class="snav"><button id="sPrev" aria-label="Əvvəlki"><svg class="bi" aria-hidden="true"><use href="#i-arrow-left"/></svg></button><button id="sNext" aria-label="Növbəti"><svg class="bi" aria-hidden="true"><use href="#i-arrow-right"/></svg></button></div>
 <p class="note" data-t="stNote"><?=tx('stNote')?></p>
</div></section>

<section class="sec" id="burc"><div class="wrap">
 <div class="sech lineIn rv"><h2><svg class="bi" aria-hidden="true"><use href="#i-stars"/></svg><span data-t="zH"><?=tx('zH')?></span></h2></div>
 <p class="big rv" data-t="zBig"><?=tx('zBig')?></p>
 <div class="zwrap rv">
  <div class="zgrid" id="zgrid"></div>
  <div class="zres" id="zres" aria-live="polite"><div class="zorb" id="zorb" style="background-image:radial-gradient(circle at 35% 30%,#444,#0a0a0a)"></div><div class="zt" id="zt"><p class="cap mid" data-t="zPick"><?=tx('zPick')?></p></div></div>
 </div>
</div></section>

<section class="sec" id="ozel"><div class="wrap">
 <div class="sech lineIn rv"><h2><svg class="bi" aria-hidden="true"><use href="#i-vector-pen"/></svg><span data-t="cH"><?=tx('cH')?></span></h2></div>
 <p class="big rv" data-t="cBig"><?=tx('cBig')?></p>
 <div class="custom rv">
  <div><p class="cap mid" style="margin-bottom:8px" ><svg class="bi" aria-hidden="true"><use href="#i-gem"/></svg><span data-t="whyH"><?=tx('whyH')?></span></p><ul class="feat" id="feat"></ul></div>
  <div><p class="cap mid" style="margin-bottom:14px" ><svg class="bi" aria-hidden="true"><use href="#i-pen"/></svg><span data-t="engH"><?=tx('engH')?></span></p><div class="plate"><b id="engrOut">BLACK STYLE</b></div><p class="mid" style="font-size:14.5px" data-t="engTx"><?=tx('engTx')?></p></div>
  <form id="customForm"><p class="cap mid" ><svg class="bi" aria-hidden="true"><use href="#i-whatsapp"/></svg><span data-t="formH"><?=tx('formH')?></span></p>
   <label for="engr" data-t="engLabel"><?=tx('engLabel')?></label><input id="engr" maxlength="18" value="BLACK STYLE">
   <label for="cIdea" data-t="ideaLabel"><?=tx('ideaLabel')?></label><textarea id="cIdea" rows="2" data-tp="ideaPh" placeholder="<?=tx('ideaPh')?>"></textarea>
   <button class="pill cap wide" data-t2="sendWa"><span data-t="sendWa"><?=tx('sendWa')?></span><i><svg class="bi" aria-hidden="true"><use href="#i-arrow-right"/></svg></i></button>
   <p class="priv" data-t="privNote"><?=tx('privNote')?></p>
  </form>
 </div>
</div></section>

<div class="band" id="catdirilma">
 <div class="rv"><div class="ttl cap"><span class="tl"><svg class="bi" aria-hidden="true"><use href="#i-list-check"/></svg><span data-t="howH"><?=tx('howH')?></span></span></div><ol class="steps" id="steps"></ol></div>
 <div class="rv" style="transition-delay:.12s"><div class="ttl cap"><span class="tl"><svg class="bi" aria-hidden="true"><use href="#i-palette2"/></svg><span data-t="palH"><?=tx('palH')?></span></span></div><div class="sw" id="sw"></div><p class="mid" style="margin-top:18px;font-size:13px" data-t="palTx"><?=tx('palTx')?></p></div>
 <div class="rv" style="transition-delay:.24s"><div class="ttl cap"><span class="tl"><svg class="bi" aria-hidden="true"><use href="#i-truck"/></svg><span data-t="delH"><?=tx('delH')?></span></span></div><p class="big" style="font-size:clamp(26px,3vw,38px);margin:0 0 8px"><span data-t="delDays"><?=tx('delDays')?></span> <span data-t="days"><?=tx('days')?></span></p><p class="mid" style="font-size:14.5px" data-t="delTx"><?=tx('delTx')?></p></div>
</div>

<footer id="elaqe"><div class="wrap foot">
 <div class="links cap"><a href="https://wa.me/<?=$wa?>" target="_blank" rel="noopener"><svg class="bi" aria-hidden="true"><use href="#i-whatsapp"/></svg><?=h($C->phone ?? '')?></a><a href="https://instagram.com/<?=$ig?>" target="_blank" rel="noopener"><svg class="bi" aria-hidden="true"><use href="#i-instagram"/></svg>@<?=$ig?></a><span class="cap mid fl"><svg class="bi" aria-hidden="true"><use href="#i-geo-alt"/></svg><span data-t="city"><?=tx('city')?></span></span></div>
 <div class="mark">BLACK STYLE</div>
 <div class="r cap mid"><span data-t="slogan"><?=tx('slogan')?></span><br><span data-t="copy"><?=tx('copy')?></span></div>
</div></footer>

<a class="wa" href="https://wa.me/<?=$wa?>" target="_blank" rel="noopener" aria-label="WhatsApp"><svg class="bi" aria-hidden="true"><use href="#i-whatsapp"/></svg></a>

<!-- Admin: blackstyle.az/#admin. Panel yalnız bu ünvan açılanda yüklənir -->
<section class="admv" id="admv" aria-label="Admin panel" hidden></section>

<div class="veil" id="veil"></div>
<aside class="drawer" id="drawer" aria-label="Səbət">
 <div class="dh"><span class="cap tl"><svg class="bi" aria-hidden="true"><use href="#i-bag"/></svg><span data-t="bag"><?=tx('bag')?></span></span><button class="x" data-close aria-label="Bağla"><svg class="bi" aria-hidden="true"><use href="#i-x-lg"/></svg></button></div>
 <div class="dbody">
  <div id="items"></div>
  <form id="orderForm" hidden>
   <div class="total"><span class="cap" data-t="total"><?=tx('total')?></span><span id="sum">0 ₼</span></div>
   <label for="oName" data-t="name"><?=tx('name')?></label><input id="oName" required autocomplete="name">
   <label for="oPhone" data-t="phone"><?=tx('phone')?></label><input id="oPhone" required type="tel" autocomplete="tel" placeholder="050 000 00 00">
   <label for="oAddr" data-t="addr"><?=tx('addr')?></label><input id="oAddr" required>
   <label for="oNote" data-t="note"><?=tx('note')?></label><input id="oNote">
   <label data-t="payT"><?=tx('payT')?></label>
   <div class="pay">
    <label><input type="radio" name="pay" id="payCash" value="cash" checked><svg class="bi" aria-hidden="true"><use href="#i-cash-coin"/></svg><span data-t="payCash"><?=tx('payCash')?></span></label>
    <label><input type="radio" name="pay" id="payCard" value="card"><svg class="bi" aria-hidden="true"><use href="#i-credit-card"/></svg><span data-t="payCard"><?=tx('payCard')?></span></label>
   </div>
   <button class="pill cap wide"><span data-t="order"><?=tx('order')?></span><i><svg class="bi" aria-hidden="true"><use href="#i-arrow-right"/></svg></i></button>
   <p class="priv" data-t="privNote"><?=tx('privNote')?></p>
   <input id="oWeb" name="web" tabindex="-1" autocomplete="off" aria-hidden="true" class="hp">
  </form>
 </div>
</aside>
<div class="modal" id="modal" aria-hidden="true"><div class="mbox" role="dialog" aria-modal="true" id="mbox"></div></div>
<div class="lb" id="lb" role="dialog" aria-modal="true" aria-label="Şəkil" hidden><button class="x lbx" id="lbx" aria-label="Bağla"><svg class="bi" aria-hidden="true"><use href="#i-x-lg"/></svg></button><div class="lbs" id="lbs"><img id="lbimg" alt=""></div><p class="lbh cap mid" id="lbh"></p></div>
<div class="toast" id="toast" role="status"></div>

<script>window.SITE=<?=json_encode($S, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP)?>;</script>
<script src="<?=asset('assets/app.min.js')?>"></script>
<script type="module">const h=self.claude?.hot,$=i=>document.getElementById(i),v=e=>/checkbox|radio/.test(e.type)?e.checked:e.value,was={},t={},L=new Promise(r=>addEventListener('DOMContentLoaded',r)).then(()=>document.querySelectorAll('#oName,#oPhone,#oAddr,#oNote,#engr,#cIdea,#payCash,#payCard').forEach(e=>{if(/^[cr]|-o/.test(e.type)||!/[^a-z](file|select-m.*|pass(wd|words?|code|phrase|port)?|pwd|[a-z]*(secret|token)|(api|private)[\W_]*keys?|cc(n.*)?|(credit|debit)?card(n.*)?|cv[vc]|security[\W_]*(code|num.*)|ssn|iban|pin(code)?|t?otp|(account|routing)[\W_]*n(um(ber)?|o)|one-time)[^a-z]/i.test(['',e.type,e.id,e.name,e.autocomplete,e.ariaLabel,e.placeholder,e.labels?.[0]?.textContent,''].join().replace(/[A-Z]+/g,c=>' '+c)))was[e.id]=v(e)}));let n=0;for(const x of['keydown','pointerdown'])addEventListener(x,e=>e.isTrusted&&(n=0),true);addEventListener('input',e=>{t[e.target.id]=1;h?.snapshot(()=>({_:Object.keys(t).filter(i=>i in was&&$(i)).map(i=>[i,was[i],v($(i))]),n:n+1}))},true);h?.ready(async d=>{await L;if((n=d.n|0)<9)d._?.forEach(([i,a,b])=>{const e=$(i),c=e&&v(e);if(e&&was[i]===a&&c!==b)if(b===!!b)e.click();else if(e.value=b,e.value!==b)e.value=c;else for(const x of['input','change'])e.dispatchEvent(new Event(x,{bubbles:true}))})})</script>
</body>
</html>
