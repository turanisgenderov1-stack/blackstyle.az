<?php header('Cache-Control: no-store'); header('X-Robots-Tag: noindex'); header('X-Frame-Options: SAMEORIGIN'); ?><!DOCTYPE html>
<html lang="az">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="robots" content="noindex">
<title>Black Style · Admin</title>
<link rel="icon" href="img/favicon.png">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&display=swap" rel="stylesheet">
<style>
:root{color-scheme:dark;--coal:#0B0C0B;--graf:#141615;--graf2:#1A1C1B;--silver:#BFB9A9;--plat:#E8E4DA;--line:rgba(191,185,169,.22);--ok:#7fbf8a;--bad:#e07a6a;--warn:#d9b86c}
*{box-sizing:border-box;min-width:0;margin:0}
html{-webkit-text-size-adjust:100%}
body{background:var(--coal);color:var(--plat);font:16px/1.5 Oswald,system-ui,sans-serif;padding-bottom:calc(90px + env(safe-area-inset-bottom))}
a{color:var(--plat)}
.top{position:sticky;top:0;z-index:20;background:var(--coal)}
header{display:flex;align-items:center;gap:10px;padding:10px 14px;border-bottom:1px solid var(--line)}
header h1{font:600 17px Oswald;letter-spacing:.12em;white-space:nowrap}
header .sp{margin-left:auto}
.tabs{display:flex;gap:6px;overflow-x:auto;padding:10px 14px;border-bottom:1px solid var(--line);scrollbar-width:none}
.tabs::-webkit-scrollbar{display:none}
.tabs button{flex:0 0 auto;border-color:var(--line);font-size:14px;letter-spacing:.04em}
.tabs button[aria-selected=true]{background:var(--plat);color:var(--coal);border-color:var(--plat)}
main{max-width:1100px;margin:auto;padding:18px 14px 40px}
button,.btn{font:500 15px Oswald;min-height:44px;padding:0 16px;border:1px solid var(--silver);background:none;color:var(--plat);cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:6px;text-decoration:none;border-radius:2px}
button.solid,.btn.solid{background:var(--plat);color:var(--coal);border-color:var(--plat)}
button.danger{border-color:var(--bad);color:var(--bad)}
button.sm{min-height:36px;padding:0 10px;font-size:14px}
button:disabled{opacity:.4;cursor:default}
button:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible,summary:focus-visible{outline:2px solid var(--plat);outline-offset:2px}
input,select,textarea{width:100%;font:16px Oswald;background:rgba(0,0,0,.25);color:var(--plat);border:1px solid var(--line);padding:9px 11px;min-height:44px;border-radius:2px}
textarea{resize:vertical;min-height:70px;line-height:1.4}
select option{background:var(--graf2)}
label,.lbl{display:block;font-size:13px;color:var(--silver);margin:12px 0 4px;letter-spacing:.02em}
h2{font:600 20px Oswald;margin-bottom:8px;letter-spacing:.04em}
h3{font:500 16px Oswald;margin:14px 0 4px;color:var(--silver);letter-spacing:.06em;text-transform:uppercase}
.box{border:1px solid var(--line);padding:18px;background:var(--graf);margin-bottom:18px}
.row{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 12px}
.row3{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:0 12px}
@media(max-width:640px){.row,.row3{grid-template-columns:1fr}}
.list{display:grid;gap:8px}
.it{display:grid;grid-template-columns:auto 64px 1fr auto;gap:10px;align-items:center;border:1px solid var(--line);padding:8px;background:var(--graf)}
.it img{width:64px;height:54px;object-fit:cover;background:#000}
.it b{display:block;line-height:1.25}
.it small{color:var(--silver)}
.it.off{opacity:.5}
.it .cb{width:24px;height:24px;min-height:24px;accent-color:var(--plat)}
@media(max-width:640px){.it{grid-template-columns:auto 56px 1fr}.it img{width:56px;height:48px}.it .acts{grid-column:1/-1;justify-content:flex-start}}
.acts{display:flex;gap:6px;flex-wrap:wrap;justify-content:flex-end}
.acts button{padding:0 12px}
.msg{padding:12px 14px;margin-bottom:14px;border:1px solid var(--line);white-space:pre-line}
.msg.ok{border-color:var(--ok);color:var(--ok)}.msg.bad{border-color:var(--bad);color:var(--bad)}
dialog{background:var(--graf2);color:var(--plat);border:1px solid var(--silver);width:min(760px,100vw);max-height:94vh;padding:0;margin:auto}
dialog::backdrop{background:rgba(0,0,0,.75)}
dialog form{padding:18px}
@media(max-width:640px){dialog{max-height:100dvh;height:100dvh;width:100vw;max-width:100vw;border:0}}
.prev{width:100%;aspect-ratio:6/5;object-fit:cover;background:#000;border:1px solid var(--line)}
.prevs{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}
.prevs img{width:100%;aspect-ratio:6/5;object-fit:cover;background:#000;border:1px solid var(--line)}
.bar{display:flex;gap:8px;flex-wrap:wrap;margin:14px 0;align-items:center}
.help{font-size:14px;color:var(--silver)}
.help li{margin:3px 0 3px 18px}
.chk{display:flex;align-items:center;gap:10px;margin-top:12px;color:var(--plat);font-size:15px}
.chk input{width:22px;min-height:22px;accent-color:var(--plat)}
.savebar{position:fixed;left:0;right:0;bottom:0;z-index:30;display:flex;gap:10px;align-items:center;justify-content:flex-end;padding:10px 14px calc(10px + env(safe-area-inset-bottom));background:rgba(11,12,11,.94);backdrop-filter:blur(8px);border-top:1px solid var(--line)}
.savebar .help{margin-right:auto}
.savebar.dirty .help{color:var(--warn)}
details.grp{border:1px solid var(--line);background:var(--graf);margin-bottom:10px}
details.grp>summary{cursor:pointer;padding:14px 16px;font:500 16px Oswald;letter-spacing:.04em;list-style:none;display:flex;justify-content:space-between;align-items:center;min-height:48px}
details.grp>summary::after{content:'+';font-size:22px;color:var(--silver)}
details.grp[open]>summary::after{content:'–'}
details.grp>.in{padding:0 16px 16px}
.fld{border-top:1px solid var(--line);padding-top:6px;margin-top:10px}
.fld .k{font-size:11px;color:#77736b;margin-left:6px}
.two{display:grid;grid-template-columns:1fr 1fr;gap:8px}
@media(max-width:640px){.two{grid-template-columns:1fr}}
.lang{font-size:11px;color:var(--silver);letter-spacing:.1em;display:block;margin:4px 0 2px}
.cnt{font-size:12px;color:var(--silver);text-align:right}.cnt.over{color:var(--warn)}
.drop{display:block;border:1px dashed var(--silver);padding:26px 16px;text-align:center;cursor:pointer;background:rgba(232,228,218,.03);margin:10px 0}
.drop.on{background:rgba(232,228,218,.1);border-style:solid}
.drop b{display:block;font-size:17px;font-weight:500}
.drop input{display:none}
.q{display:grid;grid-template-columns:96px 1fr;gap:12px;border:1px solid var(--line);padding:10px;background:var(--graf);margin-bottom:8px;position:relative}
.q img{width:96px;height:80px;object-fit:cover;background:#000}
.q .noimg{width:96px;height:80px;display:grid;place-items:center;border:1px dashed var(--line);font-size:12px;color:var(--silver);text-align:center}
.q .g{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:6px}
.q .g input,.q .g select{min-height:40px;padding:6px 8px;font-size:15px}
.q .g .w2{grid-column:span 2}
.q .tag{font-size:12px;color:var(--warn);letter-spacing:.06em}
.q .x{position:absolute;top:6px;right:6px}
@media(max-width:640px){.q{grid-template-columns:72px 1fr}.q img,.q .noimg{width:72px;height:60px}.q .g{grid-template-columns:1fr 1fr}.q .g .w2{grid-column:1/-1}}
progress{width:100%;height:10px;accent-color:var(--plat)}
.chips{display:flex;flex-wrap:wrap;gap:6px;margin-top:8px}
.chips button{min-height:38px;font-size:14px;border-color:var(--line);padding:0 10px}
.chips button[aria-pressed=true]{background:var(--plat);color:var(--coal);border-color:var(--plat)}
.chips button i{font-style:normal;font-size:11px;opacity:.7}
.zc{border:1px solid var(--line);background:var(--graf);padding:12px;margin-bottom:8px}
.zc .hd{display:grid;grid-template-columns:44px 1fr 1fr;gap:8px;align-items:center}
.zc .sym{font-size:26px;text-align:center}
.media{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:8px}
.media figure{border:1px solid var(--line);background:var(--graf);margin:0}
.media img{width:100%;aspect-ratio:1;object-fit:cover;display:block;background:#000}
.media figcaption{padding:6px;font-size:11px;color:var(--silver);word-break:break-all}
.media .acts{padding:0 6px 6px;justify-content:flex-start}
.bk{display:grid;grid-template-columns:1fr auto;gap:10px;align-items:center;border:1px solid var(--line);padding:10px;background:var(--graf);margin-bottom:6px}
.selbar{position:sticky;top:calc(var(--topH,110px) + 6px);z-index:15;background:var(--graf2);border:1px solid var(--silver);padding:10px;margin-bottom:10px;display:flex;flex-wrap:wrap;gap:8px;align-items:center}
.selbar input,.selbar select{width:auto;min-width:90px;flex:0 1 120px}
.filt{display:grid;grid-template-columns:1fr 160px;gap:8px;margin-bottom:10px}
@media(max-width:640px){.filt{grid-template-columns:1fr 130px}}
[hidden]{display:none!important}
img[src=""],img:not([src]){opacity:0}
.savebar button{white-space:nowrap}
/* saytın içində açılanda (#admin) */
.emb header h1,.emb #site{display:none}
.emb .top{display:grid;grid-template-columns:minmax(0,1fr) auto;align-items:center;border-bottom:1px solid var(--line)}
.emb .tabs{grid-area:1/1;border:0}
.emb header{grid-area:1/2;border:0;padding:0 14px 0 8px}
.kpi{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;margin-bottom:22px}
@media(max-width:640px){.kpi{grid-template-columns:repeat(2,minmax(0,1fr))}}
.kpi button{display:block;text-align:left;padding:14px 16px;border-color:var(--line);background:var(--graf);font-size:14px;color:var(--silver);line-height:1.35}
.kpi button b{display:block;font:600 28px/1.2 Oswald;color:var(--plat)}
.kpi button.hot{border-color:var(--warn)}.kpi button.hot b{color:var(--warn)}
.ord{border:1px solid var(--line);background:var(--graf);padding:14px;margin-bottom:8px}
.ord.new{border-left:3px solid var(--warn)}
.ord .hd{display:flex;gap:10px;align-items:flex-start;justify-content:space-between}
.ord .hd b{font-size:17px;font-weight:500;line-height:1.3;overflow-wrap:anywhere}
.ord .hd .sm{flex:none;font-weight:500}
.ord p{white-space:pre-line;overflow-wrap:anywhere;margin-top:6px}
.ord .late{color:var(--warn)}
.ord .ft{display:grid;grid-template-columns:minmax(0,200px) 1fr;gap:10px;margin-top:12px;align-items:center}
@media(max-width:640px){.ord .ft{grid-template-columns:1fr}.ord .ft .acts{justify-content:flex-start}}
.tabs .n{background:var(--warn);color:var(--coal);border-radius:10px;padding:0 7px;font-size:12px;line-height:19px}
.kpi+h2,.ords+h2{margin-top:22px}
</style>
</head>
<body>
<div class="top" id="top"><header><h1>BLACK STYLE · ADMIN</h1><span class="sp"></span><a class="btn sm" id="site" href="./" target="_blank" rel="noopener">Sayta bax</a><button class="sm" id="logout" hidden>Çıxış</button></header>
<nav class="tabs" id="tabs" role="tablist" hidden>
 <button role="tab" data-tab="home">İcmal</button>
 <button role="tab" data-tab="orders">Sifarişlər <span class="n" id="nNew" hidden></span></button>
 <button role="tab" data-tab="prod">Məhsullar</button>
 <button role="tab" data-tab="bulk">Toplu yükləmə</button>
 <button role="tab" data-tab="text">Bölmələr və mətnlər</button>
 <button role="tab" data-tab="stones">Daşlar</button>
 <button role="tab" data-tab="zod">Bürclər</button>
 <button role="tab" data-tab="contact">Əlaqə və SEO</button>
 <button role="tab" data-tab="media">Şəkillər</button>
 <button role="tab" data-tab="backup">Yedəklər</button>
</nav></div>
<main>
 <div id="msg" hidden></div>

 <section class="box" id="login">
  <h2>Giriş</h2>
  <label for="pw">Parol</label><input id="pw" type="password" autocomplete="current-password">
  <label class="chk"><input type="checkbox" id="rem" checked> Bu cihazda 30 gün yadda saxla</label>
  <div class="bar"><button class="solid" id="connect">Daxil ol</button></div>
 </section>

 <!-- İCMAL -->
 <section id="t-home" class="tab" hidden>
  <div class="kpi" id="kpi"></div>
  <h2>Yeni sifarişlər</h2>
  <div class="ords" id="hNew"></div>
  <h2>Sürətli keçid</h2>
  <div class="bar"><button data-go="add">+ Yeni məhsul</button><button data-go="bulk">Toplu yükləmə</button><button data-go="text">Sayt mətnləri</button><button data-go="contact">Əlaqə və SEO</button></div>
  <h2>Saytın kodu</h2>
  <p class="help" id="upInfo">Claude-un hazırladığı yeniliklər bu düymə ilə sayta düşür. Məhsulların, qiymətlərin və sifarişlərin yerində qalır.</p>
  <div class="bar"><button id="upGo">Saytı yenilə</button></div>
 </section>

 <!-- SİFARİŞLƏR -->
 <section id="t-orders" class="tab" hidden>
  <div class="bar"><button class="solid" id="oAdd">+ Sifarişi əl ilə yaz</button><button id="oCsv">Excel üçün endir (CSV)</button></div>
  <p class="help" style="margin-bottom:12px">Saytdan verilən sifarişlər bura özü düşür. Nömrə (№) WhatsApp mesajındakı nömrə ilə eynidir. Instagram və ya zənglə gələni əl ilə yaz.</p>
  <input id="oSearch" type="search" placeholder="Axtar: ad, telefon, №, məhsul" aria-label="Axtar">
  <div class="chips" id="oChips" style="margin-bottom:14px"></div>
  <div id="olist"></div>
 </section>

 <!-- MƏHSULLAR -->
 <section id="t-prod" class="tab" hidden>
  <div class="bar"><button class="solid" id="addNew">+ Yeni məhsul</button><span class="help" id="pCount"></span></div>
  <div class="filt"><input id="pSearch" type="search" placeholder="Axtar: ad, daş, id" aria-label="Axtar"><select id="pCat" aria-label="Kateqoriya"><option value="">Hamısı</option><option value="qolbaq">Qolbaq</option><option value="tesbeh">Təsbeh</option><option value="kulon">Kulon</option><option value="off">Gizlədilənlər</option></select></div>
  <div class="selbar" id="selbar" hidden>
   <label class="chk" style="margin:0"><input type="checkbox" id="selAll"> <span id="selN">0 seçilib</span></label>
   <input id="selPrice" type="number" min="0" inputmode="numeric" placeholder="Qiymət ₼" aria-label="Yeni qiymət"><button class="sm" id="selSetPrice">Qiyməti qoy</button>
   <select id="selCat" aria-label="Kateqoriya"><option value="">Kateqoriya…</option><option value="qolbaq">Qolbaq</option><option value="tesbeh">Təsbeh</option><option value="kulon">Kulon</option></select>
   <button class="sm" id="selShow">Göstər</button><button class="sm" id="selHide">Gizlət</button><button class="sm danger" id="selDel">Sil</button><button class="sm" id="selNone">Seçimi sıfırla</button>
  </div>
  <div class="list" id="list"></div>
 </section>

 <!-- TOPLU -->
 <section id="t-bulk" class="tab" hidden>
  <div class="box">
   <h2>Toplu məhsul yükləmə</h2>
   <ol class="help"><li>Bir neçə məhsul şəklini birdən seç və ya bura sürüklə. Hər şəkil bir məhsul olur.</li><li>Ad, kateqoriya, daş və qiymət fayl adından avtomatik doldurulur (məs: <b>pelenggozu-qolbaq.jpg</b>). Lazım olanı düzəlt.</li><li>"Hamısını sayta əlavə et" bas. Şəkillər avtomatik kiçildilir: kataloq üçün 840×700, tam baxış üçün 9:16 (900×1600).</li></ol>
   <label class="drop" id="dropP"><input type="file" id="fBulk" accept="image/*,.csv,.json,.txt" multiple><b>Şəkilləri seç və ya bura at</b><span class="help">CSV/JSON faylı da ata bilərsən</span></label>
   <div class="row3"><div><label for="dfQ">Standart qiymət: qolbaq ₼</label><input id="dfQ" type="number" min="0" inputmode="numeric"></div><div><label for="dfT">təsbeh ₼</label><input id="dfT" type="number" min="0" inputmode="numeric"></div><div><label for="dfK">kulon ₼</label><input id="dfK" type="number" min="0" inputmode="numeric"></div></div>
   <p class="help" style="margin-top:6px">Hiss daşı təsbeh avtomatik 200 ₼ qoyulur. Hamısı sonradan dəyişdirilə bilər.</p>
   <div id="queue" style="margin-top:14px"></div>
   <div id="qProg" hidden><progress id="qBar" value="0" max="1"></progress><p class="help" id="qTxt"></p></div>
   <div class="bar" id="qActs" hidden><button class="solid" id="qGo">Hamısını sayta əlavə et</button><button id="qClear">Siyahını təmizlə</button><span class="help" id="qInfo"></span></div>
  </div>
  <div class="box">
   <h2>CSV ilə toplu əlavə və yeniləmə</h2>
   <p class="help">Excel və ya Google Sheets-də cədvəl doldur, CSV kimi saxla və yuxarıdakı sahəyə şəkillərlə birlikdə at. Sütunlar: <b>id; sekil; az; ru; daz; dru; cat; p; st; active</b>.</p>
   <ul class="help"><li><b>id</b> mövcud məhsulun id-si olarsa, o məhsul yenilənir (məs: hamısının qiymətini birdən dəyişmək üçün). Boş qalarsa yeni məhsul yaranır.</li><li><b>sekil</b>: şəkil faylının adı (məs: aqat-qolbaq.jpg). Eyni adla şəkli də at.</li><li><b>cat</b>: qolbaq, tesbeh və ya kulon. <b>st</b>: daş kodu (Daşlar bölməsində görünür). <b>active</b>: 1 göstər, 0 gizlət.</li></ul>
   <div class="bar"><button id="csvExport">Bütün məhsulları CSV kimi endir</button><button id="csvTpl">Boş CSV nümunəsi</button></div>
  </div>
 </section>

 <!-- MƏTNLƏR -->
 <section id="t-text" class="tab" hidden>
  <p class="help" style="margin-bottom:12px">Saytın hər bölməsinin yazıları. Solda Azərbaycanca, sağda rusca. Dəyişib aşağıdakı "Sayta göndər" düyməsini bas.</p>
  <div id="groups"></div>
 </section>

 <!-- DAŞLAR -->
 <section id="t-stones" class="tab" hidden>
  <div class="bar"><button class="solid" id="addStone">+ Yeni daş</button><span class="help">Daşlar bölməsindəki kartlar, məhsul pəncərəsindəki mənalar və bürc nəticəsi buradan gəlir.</span></div>
  <div class="list" id="slist"></div>
 </section>

 <!-- BÜRCLƏR -->
 <section id="t-zod" class="tab" hidden>
  <p class="help" style="margin-bottom:12px">Hər bürc üçün daşları seç. İlk seçilən əsas daş kimi göstərilir, digərləri "+" ilə yazılır.</p>
  <div id="zlist"></div>
 </section>

 <!-- ƏLAQƏ / SEO -->
 <section id="t-contact" class="tab" hidden>
  <div class="box"><h2>Əlaqə</h2>
   <div class="row">
    <div><label for="cWa">WhatsApp nömrəsi (994 ilə, boşluqsuz)</label><input id="cWa" data-path="contact.wa" inputmode="numeric" placeholder="994553944114"></div>
    <div><label for="cPh">Saytda görünən telefon</label><input id="cPh" data-path="contact.phone" placeholder="055 394 41 14"></div>
    <div><label for="cIg">Instagram adı (@ olmadan)</label><input id="cIg" data-path="contact.instagram" placeholder="blackstyle.az"></div>
    <div><label for="cPr">Qiymət aralığı (Google üçün)</label><input id="cPr" data-path="contact.priceRange" placeholder="50-200 AZN"></div>
   </div>
   <p class="help" style="margin-top:10px">Sifarişlər bu WhatsApp nömrəsinə gedir. Səhv yazılsa, sayt göndərməyə icazə verməyəcək.</p>
  </div>
  <div class="box"><h2>SEO (Google və paylaşım)</h2><div id="seo"></div></div>
 </section>

 <!-- ŞƏKİLLƏR -->
 <section id="t-media" class="tab" hidden>
  <div class="box"><h2>Şəkil kitabxanası</h2>
   <p class="help">Bir neçə şəkli birdən yüklə (max 1600 px-ə kiçildilir). Linki kopyalayıb istənilən yerdə istifadə edə bilərsən. Məhsul və daş şəkilləri də burada görünür.</p>
   <label class="drop" id="dropM"><input type="file" id="fMedia" accept="image/*" multiple><b>Şəkilləri seç və ya bura at</b></label>
   <div id="mProg" hidden><progress id="mBar" value="0" max="1"></progress><p class="help" id="mTxt"></p></div>
  </div>
  <div class="media" id="mlist"></div>
 </section>

 <!-- YEDƏKLƏR -->
 <section id="t-backup" class="tab" hidden>
  <div class="box"><h2>Yedəklər</h2>
   <p class="help">Hər "Sayta göndər"dən əvvəl köhnə vəziyyət avtomatik saxlanılır (hər növdən son 40). Səhv bir şey etsən, buradan geri qaytar.</p>
   <div class="bar"><button id="dlNow">Hazırkı məlumatı kompüterə endir</button></div>
  </div>
  <div id="blist"></div>
 </section>
</main>

<div class="savebar" id="savebar" hidden><span class="help" id="dirty">Bütün dəyişikliklər saytdadır</span><button class="solid" id="saveAll" disabled>Sayta göndər</button></div>

<dialog id="dlg">
 <form method="dialog" id="pform">
  <h2 id="dlgT">Məhsul</h2>
  <img class="prev" id="pImg" alt="">
  <label for="fImg">Şəkil (telefondan seç)</label><input id="fImg" type="file" accept="image/*">
  <div class="row">
   <div><label for="fAz">Ad (AZ)</label><input id="fAz" required></div>
   <div><label for="fRu">Ad (RU)</label><input id="fRu"></div>
   <div><label for="fDaz">Qısa təsvir (AZ)</label><input id="fDaz" placeholder="Məs: Gümüş püsküllü"></div>
   <div><label for="fDru">Qısa təsvir (RU)</label><input id="fDru"></div>
   <div><label for="fCat">Kateqoriya</label><select id="fCat"><option value="qolbaq">Qolbaq</option><option value="tesbeh">Təsbeh</option><option value="kulon">Kulon</option></select></div>
   <div><label for="fP">Qiymət (₼)</label><input id="fP" type="number" min="0" step="1" required inputmode="numeric"></div>
   <div><label for="fSt">Daş</label><select id="fSt"></select></div>
  </div>
  <div id="mBox">
   <label>Daş siyahıda yoxdursa: 3 ənənəvi məna (AZ / RU)</label>
   <div class="row"><input id="m0" placeholder="Məna 1 (AZ)"><input id="r0" placeholder="Значение 1 (RU)"><input id="m1" placeholder="Məna 2 (AZ)"><input id="r1" placeholder="Значение 2 (RU)"><input id="m2" placeholder="Məna 3 (AZ)"><input id="r2" placeholder="Значение 3 (RU)"></div>
   <p class="help" style="margin-top:6px">Yalnız ənənəvi mənalar yaz, müalicə iddiası yazma.</p>
  </div>
  <label class="chk"><input type="checkbox" id="fAct" checked> Saytda göstər (stokda var)</label>
  <div class="bar"><button class="solid" id="pOk" value="ok">Yadda saxla</button><button value="cancel" formnovalidate>Ləğv et</button></div>
 </form>
</dialog>

<dialog id="odlg">
 <form method="dialog" id="oform">
  <h2 id="odlgT">Sifariş</h2>
  <div class="row">
   <div><label for="oName">Müştərinin adı</label><input id="oName" data-o="name" required maxlength="80"></div>
   <div><label for="oPhone">Telefon</label><input id="oPhone" data-o="phone" type="tel" maxlength="40"></div>
  </div>
  <label for="oWhat">Nə sifariş edib</label><textarea id="oWhat" data-o="what" rows="3" maxlength="2000"></textarea>
  <div class="row">
   <div><label for="oSum">Məbləğ (₼)</label><input id="oSum" data-o="sum" type="number" min="0" step="0.01" inputmode="decimal"></div>
   <div><label for="oPay">Ödəniş</label><select id="oPay" data-o="pay"><option value="">Seçilməyib</option><option value="cash">Nağd</option><option value="card">Onlayn kart</option></select></div>
   <div><label for="oNext">Nə vaxt əlaqə saxlamalı</label><input id="oNext" data-o="next" type="date"></div>
   <div><label for="oSrc">Haradan gəlib</label><select id="oSrc" data-o="src"><option value="wa">WhatsApp</option><option value="ig">Instagram</option><option value="tel">Zəng</option><option value="site">Sayt</option><option value="other">Başqa</option></select></div>
  </div>
  <label for="oAddr">Ünvan</label><input id="oAddr" data-o="addr" maxlength="200">
  <label for="oNote">Müştərinin qeydi</label><input id="oNote" data-o="note" maxlength="500">
  <label for="oMemo">Sənin qeydin (müştəri görmür)</label><textarea id="oMemo" data-o="memo" rows="2" maxlength="1000"></textarea>
  <p class="msg bad" id="oErr" style="margin:12px 0 0" hidden></p>
  <div class="bar"><button class="solid" id="oOk" value="ok">Yadda saxla</button><button value="cancel" formnovalidate>Ləğv et</button></div>
 </form>
</dialog>

<dialog id="sdlg">
 <form method="dialog" id="sform">
  <h2 id="sdlgT">Daş</h2>
  <div class="prevs"><div><span class="lbl">Kart şəkli</span><img id="sImg" alt=""></div><div><span class="lbl">Üzərinə gələndə (ixtiyari)</span><img id="sAlt" alt=""></div><div><span class="lbl">Poster (böyük)</span><img id="sPos" alt=""></div></div>
  <div class="row3">
   <div><label for="fsImg">Kart şəkli seç</label><input id="fsImg" type="file" accept="image/*"></div>
   <div><label for="fsAlt">İkinci şəkil</label><input id="fsAlt" type="file" accept="image/*"></div>
   <div><label for="fsPos">Poster seç</label><input id="fsPos" type="file" accept="image/*"></div>
  </div>
  <label class="chk"><input type="checkbox" id="sNoAlt"> İkinci şəkli sil</label>
  <div class="row">
   <div><label for="sKey">Kod (latın hərfləri, dəyişmir)</label><input id="sKey" pattern="[a-z0-9-]+" required></div>
   <div><label class="chk" style="margin-top:38px"><input type="checkbox" id="sPal"> "Daşların rəngi" blokunda göstər</label></div>
  </div>
  <h3>Azərbaycanca</h3>
  <div class="row"><div><label for="sAzN">Ad</label><input id="sAzN" required placeholder="PƏLƏNG GÖZÜ"></div><div><label for="sAzS">Alt yazı</label><input id="sAzS" placeholder="Cəsarətin daşı"></div></div>
  <div class="row3"><div><label for="sAz0">Məna 1</label><input id="sAz0"></div><div><label for="sAz1">Məna 2</label><input id="sAz1"></div><div><label for="sAz2">Məna 3</label><input id="sAz2"></div></div>
  <label for="sAzZ">Bürclər (yazı)</label><input id="sAzZ" placeholder="Şir · Oğlaq">
  <h3>Русский</h3>
  <div class="row"><div><label for="sRuN">Название</label><input id="sRuN" placeholder="ТИГРОВЫЙ ГЛАЗ"></div><div><label for="sRuS">Подзаголовок</label><input id="sRuS"></div></div>
  <div class="row3"><div><label for="sRu0">Значение 1</label><input id="sRu0"></div><div><label for="sRu1">Значение 2</label><input id="sRu1"></div><div><label for="sRu2">Значение 3</label><input id="sRu2"></div></div>
  <label for="sRuZ">Знаки</label><input id="sRuZ">
  <p class="help" style="margin-top:8px">Yalnız ənənəvi mənalar yaz, müalicə iddiası yazma. Bürc bölməsində hansı bürcə düşdüyünü "Bürclər" bölməsində seç.</p>
  <div class="bar"><button class="solid" id="sOk" value="ok">Yadda saxla</button><button value="cancel" formnovalidate>Ləğv et</button></div>
 </form>
</dialog>

<script>
{
const $=i=>document.getElementById(i);
const CAT={qolbaq:'Qolbaq',tesbeh:'Təsbeh',kulon:'Kulon'};
const CAT_RU={qolbaq:'Браслет',tesbeh:'Чётки',kulon:'Кулон'};
const CAT_AZ={qolbaq:'qolbaq',tesbeh:'təsbeh',kulon:'kulon'};
const SEO=[['seoT','Səhifə başlığı (Google-da görünən)',60],['seoD','Təsvir (Google-da başlığın altında)',160],['seoH1','Gizli əsas başlıq (H1, Google üçün)',90],['ogT','Paylaşım başlığı (WhatsApp, Facebook)',70],['ogD','Paylaşım təsviri',160]];
const GROUPS=[
 ['Menyu və yuxarı zolaq',[['nShop','Menyu: Mağaza'],['nStones','Menyu: Daşlar'],['nZod','Menyu: Bürc daşı'],['nCustom','Menyu: Özəl sifariş'],['nCont','Menyu: Əlaqə'],['bag','Səbət düyməsi'],['city','Şəhər'],['est','Hero üstündəki il yazısı']]],
 ['Hero (giriş ekranı)',[['h1','Böyük başlıq (sətir-sətir)'],['heroSub','Alt yazı'],['explore','Düymə'],['handmade','Barkod altındakı yazı'],['part','Sağda: "Kolleksiya" sözü'],['side','Sağdakı siyahı']]],
 ['Haqqımızda və 3 blok',[['about','Haqqımızda başlığı'],['aboutTx','Haqqımızda mətni'],['mission','Haqqımızda linki'],['colls','Kolleksiyalar başlığı'],['viewAll','Kolleksiyalar linki'],['world','3-cü blok başlığı'],['worldTx','3-cü blok mətni'],['findStone','3-cü blok linki']]],
 ['Kataloq və məhsul pəncərəsi',[['drops','Bölmə başlığı'],['all','Filtr: Hamısı'],['qolbaq','Kateqoriya: qolbaqlar'],['tesbeh','Kateqoriya: təsbehlər'],['kulon','Kateqoriya: kulonlar'],['custom','Kolleksiya siyahısında "özəl sifariş"'],['addCart','"Səbətə at" düyməsi'],['added','Səbətə əlavə bildirişi'],['meanings','Məhsul pəncərəsi: mənalar başlığı'],['natural','Məhsul pəncərəsi: "Təbii daş"'],['zodiac','Məhsul pəncərəsi: "Bürc"']]],
 ['Daşlar bölməsi (başlıqlar)',[['stonesH','Başlıq'],['stonesBig','Böyük yazı'],['stNote','Alt qeyd']]],
 ['Bürc bölməsi (başlıqlar)',[['zH','Başlıq'],['zBig','Böyük yazı'],['zPick','"Bürcünü seç"'],['yourStone','"Sənin daşın"'],['noStone','Daşı olmayan bürc üçün mətn'],['seeProd','"Məhsullara bax" linki'],['customOrder','"Özəl sifariş et" linki']]],
 ['Özəl sifariş və qravirovka',[['cH','Başlıq'],['cBig','Böyük yazı'],['whyH','"Niyə Black Style" başlığı'],['feat','Üstünlüklər (başlıq + mətn)'],['engH','Qravirovka başlığı'],['engTx','Qravirovka mətni'],['formH','Forma başlığı'],['engLabel','Qravirovka sahəsinin adı'],['ideaLabel','Dizayn sahəsinin adı'],['ideaPh','Dizayn sahəsində nümunə'],['sendWa','Göndər düyməsi']]],
 ['Necə işləyir, rənglər, çatdırılma',[['howH','"Necə işləyir" başlığı'],['steps','Addımlar'],['palH','"Daşların rəngi" başlığı'],['palTx','Rənglər mətni'],['delH','Çatdırılma başlığı'],['delDays','Çatdırılma müddəti (rəqəm)'],['days','"gün" sözü'],['delTx','Çatdırılma mətni']]],
 ['Səbət və sifariş forması',[['total','Cəmi'],['name','Ad sahəsi'],['phone','Telefon sahəsi'],['addr','Ünvan sahəsi'],['note','Qeyd sahəsi'],['payT','Ödəniş başlığı'],['payCash','Nağd ödəniş'],['payCard','Kartla ödəniş'],['order','Sifariş düyməsi'],['empty','Boş səbət'],['opened','"WhatsApp açılır" bildirişi']]],
 ['WhatsApp mesaj şablonları',[['msgHi','Səbət sifarişinin ilk sətri'],['msgCustom','Özəl sifarişin ilk sətri'],['msgEng','"Qravirovka" sözü'],['msgIdea','"Dizayn" sözü'],['msgPay','"Ödəniş" sözü'],['msgCash','Nağd'],['msgCard','Onlayn kart']]],
 ['Footer (aşağı hissə)',[['slogan','Şüar'],['copy','Müəllif hüququ sətri']]]
];
/* saytın menyusundakı "Admin" linki bu qeydə baxır (yalnız görünüş üçündür, icazə serverdə yoxlanır) */
const flag=(k,v)=>{try{v?localStorage.setItem(k,v):localStorage.removeItem(k)}catch(e){}};
const EMB=self!==top;document.body.classList.toggle('emb',EMB);
let P=[],S=null,csrf='',dirtyP=false,dirtyS=false,edit=null,newImg=null,sEdit=null,sNew={},queue=[],sel=new Set(),media=[];

const esc=s=>String(s??'').replace(/[&<>"']/g,c=>'&#'+c.charCodeAt(0)+';');
function say(t,k){const m=$('msg');m.className='msg '+(k||'');m.textContent=t;m.hidden=!t;if(t)scrollTo({top:0,behavior:'smooth'})}
async function api(a,body){const r=await fetch('api.php?a='+a,{method:body===undefined?'GET':'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','X-CSRF':csrf},body:body===undefined?undefined:JSON.stringify(body)});const j=await r.json().catch(()=>({}));if(r.status===401&&a!=='login'&&csrf){flag('bs-admin','');$('login').hidden=false}if(!r.ok)throw new Error(j.error||('Xəta '+r.status));return j}
const slug=s=>(s||'').toLowerCase().replace(/ə/g,'e').replace(/ı/g,'i').replace(/İ/g,'i').replace(/ö/g,'o').replace(/ü/g,'u').replace(/ş/g,'s').replace(/ç/g,'c').replace(/ğ/g,'g').normalize('NFKD').replace(/[\u0300-\u036f]/g,'').replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'').slice(0,40);
const uid=()=>Date.now().toString(36).slice(-5)+Math.random().toString(36).slice(2,5);
const cap=s=>{s=String(s||'').toLocaleLowerCase('az');return s.charAt(0).toLocaleUpperCase('az')+s.slice(1)};
const stoneName=(k,l='az')=>{const n=S.stones[k]?.[l]?.name;return n?(l==='az'?cap(n):n.charAt(0)+n.slice(1).toLocaleLowerCase('ru')):k};

/* ---------- vəziyyət ---------- */
function mark(k){if(k==='p')dirtyP=true;else dirtyS=true;updBar()}
function updBar(){const d=dirtyP||dirtyS,b=$('savebar');b.classList.toggle('dirty',d);$('saveAll').disabled=!d;
 $('dirty').textContent=d?'Göndərilməmiş dəyişiklik var'+(dirtyP&&dirtyS?' (məhsullar və mətnlər)':dirtyP?' (məhsullar)':' (sayt mətnləri)'):'Bütün dəyişikliklər saytdadır'}
async function saveAll(){const b=$('saveAll');b.disabled=true;b.textContent='Göndərilir…';const body={};
 if(dirtyP)body.products=P.map(({_prev,...p})=>p);if(dirtyS)body.site=S;
 try{await api('save',body);dirtyP=dirtyS=false;flag('bs-saved',String(Date.now()));say('Göndərildi! Sayt artıq yenidir.','ok')}
 catch(e){say('Göndərmək alınmadı: '+e.message,'bad')}
 b.textContent='Sayta göndər';updBar()}
$('saveAll').addEventListener('click',saveAll);
addEventListener('beforeunload',e=>{if(dirtyP||dirtyS){e.preventDefault();e.returnValue=''}});

/* ---------- giriş ---------- */
async function load(){say('Yüklənir…');
 try{const nc={cache:'no-store'},q='?'+Date.now();
  [P,S]=await Promise.all([fetch('data/products.json'+q,nc).then(r=>{if(!r.ok)throw new Error('products.json '+r.status);return r.json()}),fetch('data/site.json'+q,nc).then(r=>{if(!r.ok)throw new Error('site.json '+r.status);return r.json()})]);
  if(Array.isArray(S.stones))S.stones={};S.palette=S.palette||[];S.zodiac=S.zodiac||[];
  $('login').hidden=true;$('tabs').hidden=false;$('savebar').hidden=false;$('logout').hidden=false;say('');
  dirtyP=dirtyS=false;updBar();renderAll();showTab(location.hash.slice(1)||'home');flag('bs-admin','1');loadOrders()}
 catch(e){say('Məlumat oxunmadı: '+e.message,'bad')}}
async function login(){const pw=$('pw').value;if(!pw){say('Parolu yaz.','bad');return}
 $('connect').disabled=true;say('Yoxlanılır…');
 try{const r=await api('login',{password:pw,remember:$('rem').checked});csrf=r.csrf;$('pw').value='';if(S){$('login').hidden=true;flag('bs-admin','1');say('Yenidən daxil oldun. Göndərilməmiş dəyişikliklər yerindədir.','ok');loadOrders()}else await load()}
 catch(e){say('Daxil olmaq alınmadı: '+e.message,'bad')}
 $('connect').disabled=false}
$('connect').addEventListener('click',login);
$('pw').addEventListener('keydown',e=>{if(e.key==='Enter')login()});
$('logout').addEventListener('click',async()=>{if((dirtyP||dirtyS)&&!confirm('Göndərilməmiş dəyişikliklər itəcək. Çıxılsın?'))return;dirtyP=dirtyS=false;try{await api('logout',{})}catch(e){say('Çıxış alınmadı: '+e.message,'bad');return}flag('bs-admin','');history.replaceState(null,'',location.pathname+location.search);location.reload()});
api('status').then(r=>{if(r.ok){csrf=r.csrf;load()}else flag('bs-admin','')}).catch(()=>{});

/* ---------- tablar ---------- */
function showTab(t){if(!$('t-'+t))t='home';document.querySelectorAll('.tab').forEach(s=>s.hidden=s.id!=='t-'+t);document.querySelectorAll('#tabs button').forEach(b=>b.setAttribute('aria-selected',b.dataset.tab===t));
 history.replaceState(null,'','#'+t);if(t==='home'||t==='orders'){renderOrders();if(csrf)loadOrders()}if(t==='media')loadMedia();if(t==='backup')loadBackups();
 const b=document.querySelector(`#tabs [data-tab="${t}"]`);b&&b.scrollIntoView({block:'nearest',inline:'center'})}
$('tabs').addEventListener('click',e=>{const b=e.target.closest('[data-tab]');if(b){showTab(b.dataset.tab);say('')}});
const topH=()=>document.documentElement.style.setProperty('--topH',$('top').offsetHeight+'px');addEventListener('resize',topH);
function renderAll(){topH();renderProducts();renderGroups();renderSeo();renderStones();renderZod();fillContact();fillStoneSelect();loadDefaults()}

/* ümumi data-path bağlaması (mətnlər, əlaqə, bürc adları) */
function setPath(o,path,v){const ks=path.split('.');let c=o;for(let i=0;i<ks.length-1;i++){const k=ks[i];if(c[k]==null)c[k]=/^\d+$/.test(ks[i+1])?[]:{};c=c[k]}c[ks.at(-1)]=v}
function getPath(o,path){return path.split('.').reduce((c,k)=>c==null?c:c[k],o)}
document.addEventListener('input',e=>{const el=e.target;if(!el.dataset||!el.dataset.path||!S)return;setPath(S,el.dataset.path,el.value);mark('s');
 const c=el.parentElement.querySelector('.cnt');if(c){const max=+c.dataset.max;c.textContent=el.value.length+' / '+max;c.classList.toggle('over',el.value.length>max)}});

/* ---------- şəkil emalı (telefonda, serverə kiçik JPEG gedir) ---------- */
function readImg(file){return new Promise((res,rej)=>{const u=URL.createObjectURL(file),im=new Image();im.onload=()=>res(im);im.onerror=()=>{URL.revokeObjectURL(u);rej(new Error('Şəkil açılmadı: '+file.name))};im.src=u})}
function draw(im,W,H,mode,q=.85){let sw=im.naturalWidth,sh=im.naturalHeight,sx=0,sy=0,cw,ch;
 if(mode==='cover'){const r=W/H;if(sw/sh>r){const nw=sh*r;sx=(sw-nw)/2;sw=nw}else{const nh=sw/r;sy=(sh-nh)/2;sh=nh}cw=W;ch=H}
 else{const sc=Math.min(1,W/sw,H/sh);cw=Math.round(sw*sc);ch=Math.round(sh*sc)}
 const c=document.createElement('canvas');c.width=cw;c.height=ch;const g=c.getContext('2d');g.fillStyle='#000';g.fillRect(0,0,cw,ch);g.imageSmoothingQuality='high';g.drawImage(im,sx,sy,sw,sh,0,0,cw,ch);return c.toDataURL('image/jpeg',q)}
async function productImages(file){const im=await readImg(file);const r={thumb:draw(im,840,700,'cover'),full:draw(im,900,1600,'fit')};URL.revokeObjectURL(im.src);return r}
async function uploadProductImgs(id,imgs){const a=await api('upload',{id,kind:'m',image:imgs.thumb});const b=await api('upload',{id,kind:'full',image:imgs.full});return {img:a.path,full:b.path}}

/* ---------- MƏHSULLAR ---------- */
function fillStoneSelect(){$('fSt').innerHTML='<option value="">Siyahıda yoxdur / kulon</option>'+Object.keys(S.stones).map(k=>`<option value="${esc(k)}">${esc(stoneName(k))}</option>`).join('')}
$('fSt').addEventListener('change',()=>$('mBox').hidden=!!$('fSt').value);
function visible(p){const q=$('pSearch').value.trim().toLowerCase(),c=$('pCat').value;
 if(c==='off'&&p.active!==false)return false;if(c&&c!=='off'&&p.cat!==c)return false;
 if(q&&!(p.az+' '+(p.ru||'')+' '+p.id+' '+(p.st?stoneName(p.st):'')).toLowerCase().includes(q))return false;return true}
function renderProducts(){sel.forEach(id=>{if(!P.some(p=>p.id===id))sel.delete(id)});
 const vis=P.map((p,i)=>[p,i]).filter(([p])=>visible(p));
 $('pCount').textContent=`${P.length} məhsul · ${P.filter(p=>p.active!==false).length} saytda`;
 $('list').innerHTML=vis.map(([p,i])=>`<div class="it ${p.active===false?'off':''}"><input type="checkbox" class="cb" data-sel="${esc(p.id)}" ${sel.has(p.id)?'checked':''} aria-label="Seç: ${esc(p.az)}"><img src="${esc(p._prev||p.img||'')}" alt="" loading="lazy"><div><b>${esc(p.az)}</b><small>${CAT[p.cat]||''}${p.st?' · '+esc(stoneName(p.st)):''} · ${esc(p.p)} ₼${p.active===false?' · gizlədilib':''}</small></div>
 <div class="acts"><button class="sm" data-a="up" data-i="${i}" aria-label="Yuxarı" ${i?'':'disabled'}>↑</button><button class="sm" data-a="down" data-i="${i}" aria-label="Aşağı" ${i<P.length-1?'':'disabled'}>↓</button><button class="sm" data-a="edit" data-i="${i}">Dəyiş</button><button class="sm danger" data-a="del" data-i="${i}">Sil</button></div></div>`).join('')||'<p class="help">Məhsul tapılmadı.</p>';
 renderSel()}
function renderSel(){$('selbar').hidden=!sel.size;$('selN').textContent=sel.size+' seçilib';const vis=P.filter(visible);$('selAll').checked=vis.length>0&&vis.every(p=>sel.has(p.id))}
$('pSearch').addEventListener('input',renderProducts);$('pCat').addEventListener('change',renderProducts);
$('list').addEventListener('change',e=>{const c=e.target.closest('[data-sel]');if(!c)return;c.checked?sel.add(c.dataset.sel):sel.delete(c.dataset.sel);renderSel()});
$('selAll').addEventListener('change',e=>{P.filter(visible).forEach(p=>e.target.checked?sel.add(p.id):sel.delete(p.id));renderProducts()});
$('selNone').addEventListener('click',()=>{sel.clear();renderProducts()});
const each=f=>{P.forEach(p=>{if(sel.has(p.id))f(p)});mark('p');renderProducts()};
$('selSetPrice').addEventListener('click',()=>{const v=$('selPrice').value;if(v===''||+v<0){say('Qiyməti yaz.','bad');return}each(p=>p.p=Math.round(+v));say(`${sel.size} məhsulun qiyməti ${Math.round(+v)} ₼ oldu. "Sayta göndər" bas.`,'ok')});
$('selCat').addEventListener('change',e=>{if(!e.target.value)return;each(p=>p.cat=e.target.value);e.target.value=''});
$('selShow').addEventListener('click',()=>each(p=>p.active=true));
$('selHide').addEventListener('click',()=>each(p=>p.active=false));
$('selDel').addEventListener('click',e=>{const b=e.currentTarget;if(!b.dataset.c){b.dataset.c=1;b.textContent=`${sel.size} məhsul silinsin? Bir də bas`;setTimeout(()=>{delete b.dataset.c;b.textContent='Sil'},4000);return}
 delete b.dataset.c;b.textContent='Sil';P=P.filter(p=>!sel.has(p.id));sel.clear();mark('p');renderProducts()});
$('list').addEventListener('click',e=>{const b=e.target.closest('[data-a]');if(!b)return;const i=+b.dataset.i;
 if(b.dataset.a==='up'){[P[i-1],P[i]]=[P[i],P[i-1]];mark('p');renderProducts()}
 if(b.dataset.a==='down'){[P[i+1],P[i]]=[P[i],P[i+1]];mark('p');renderProducts()}
 if(b.dataset.a==='edit')openP(i);
 if(b.dataset.a==='del'){if(b.dataset.c){P.splice(i,1);mark('p');renderProducts()}else{b.dataset.c=1;b.textContent='Əminsən?'}}});

function openP(i){edit=i;newImg=null;const p=i==null?{cat:'qolbaq',st:'',p:defPrice('qolbaq',''),active:true}:P[i];
 $('dlgT').textContent=i==null?'Yeni məhsul':'Məhsulu dəyiş';
 $('fAz').value=p.az||'';$('fRu').value=p.ru||'';$('fDaz').value=p.daz||'';$('fDru').value=p.dru||'';$('fCat').value=p.cat;$('fP').value=p.p;$('fSt').value=p.st&&S.stones[p.st]?p.st:'';$('fAct').checked=p.active!==false;
 for(let k=0;k<3;k++){$('m'+k).value=p.m?.az?.[k]||'';$('r'+k).value=p.m?.ru?.[k]||''}
 $('mBox').hidden=!!$('fSt').value;$('pImg').src=p._prev||p.img||'';$('fImg').value='';$('dlg').showModal()}
$('addNew').addEventListener('click',()=>openP(null));
$('fImg').addEventListener('change',async e=>{const f=e.target.files[0];if(!f)return;try{newImg=await productImages(f);$('pImg').src=newImg.thumb}catch(err){say(err.message,'bad')}});
$('pform').addEventListener('submit',async e=>{if(e.submitter?.value!=='ok')return;e.preventDefault();
 const az=$('fAz').value.trim(),price=Math.max(0,Math.round(+$('fP').value||0));if(!az)return;
 if(edit==null&&!newImg){say('Yeni məhsul üçün şəkil seç.','bad');return}
 const p=edit==null?{id:(slug(az)||'mehsul')+'-'+uid()}:{...P[edit]};
 Object.assign(p,{az,ru:$('fRu').value.trim()||az,daz:$('fDaz').value.trim(),dru:$('fDru').value.trim()||$('fDaz').value.trim(),cat:$('fCat').value,p:price,st:$('fSt').value||null,active:$('fAct').checked});
 p.m=p.st?null:{az:[0,1,2].map(k=>$('m'+k).value.trim()),ru:[0,1,2].map(k=>$('r'+k).value.trim()||$('m'+k).value.trim())};
 if(newImg){$('pOk').disabled=true;$('pOk').textContent='Şəkil yüklənir…';
  try{Object.assign(p,await uploadProductImgs(p.id,newImg));p._prev=newImg.thumb}
  catch(err){say('Şəkil yüklənmədi: '+err.message,'bad');return}
  finally{$('pOk').disabled=false;$('pOk').textContent='Yadda saxla'}}
 if(edit==null)P.unshift(p);else P[edit]=p;
 $('dlg').close();mark('p');renderProducts();say('Yadda saxlandı. Sayta çıxması üçün aşağıdakı "Sayta göndər" düyməsini bas.','ok')});

/* ---------- TOPLU YÜKLƏMƏ ---------- */
const DEF={qolbaq:50,tesbeh:120,kulon:120};
function loadDefaults(){let d={};try{d=JSON.parse(localStorage.getItem('bs-adm-def')||'{}')}catch(e){}
 $('dfQ').value=d.qolbaq??DEF.qolbaq;$('dfT').value=d.tesbeh??DEF.tesbeh;$('dfK').value=d.kulon??DEF.kulon}
['dfQ','dfT','dfK'].forEach(i=>$(i).addEventListener('change',()=>{try{localStorage.setItem('bs-adm-def',JSON.stringify({qolbaq:+$('dfQ').value,tesbeh:+$('dfT').value,kulon:+$('dfK').value}))}catch(e){}}));
function defPrice(cat,st){if(cat==='tesbeh'&&st==='hiss')return 200;return Math.round(+({qolbaq:$('dfQ').value,tesbeh:$('dfT').value,kulon:$('dfK').value}[cat])||DEF[cat]||50)}
const baseName=n=>String(n||'').replace(/^.*[\\/]/,'').replace(/\.[a-z0-9]+$/i,'').toLowerCase();
function guess(fileName){const b=slug(baseName(fileName));
 const cat=/tesbeh|tasbeh|tesbih|chetki/.test(b)?'tesbeh':/kulon|asqi|pendant/.test(b)?'kulon':'qolbaq';
 let st='';for(const k of Object.keys(S.stones)){const n=slug(S.stones[k].az.name);if(b.includes(k)||(n&&b.includes(n.replace(/-/g,'')))||(n&&b.includes(n))){st=k;break}}
 const az=st?cap(stoneName(st))+' '+CAT_AZ[cat]:cap(baseName(fileName).replace(/[-_]+/g,' ').trim()||CAT[cat]);
 const ru=st?CAT_RU[cat]+' '+String(stoneName(st,'ru')).toLocaleLowerCase('ru'):az;
 return {az,ru,daz:'',dru:'',cat,st,p:defPrice(cat,st),active:true}}
function csvParse(txt){txt=txt.replace(/^\uFEFF/,'');const first=txt.split(/\r?\n/)[0]||'';const d=[';','\t',','].map(c=>[c,first.split(c).length]).sort((a,b)=>b[1]-a[1])[0][0];
 const rows=[];let row=[],f='',q=false;for(let i=0;i<txt.length;i++){const c=txt[i];
  if(q){if(c==='"'){if(txt[i+1]==='"'){f+='"';i++}else q=false}else f+=c}
  else if(c==='"')q=true;else if(c===d){row.push(f);f=''}else if(c==='\n'||c==='\r'){if(c==='\r'&&txt[i+1]==='\n')i++;row.push(f);rows.push(row);row=[];f=''}else f+=c}
 if(f||row.length){row.push(f);rows.push(row)}
 const head=(rows.shift()||[]).map(h=>slug(h).replace(/-/g,''));
 const alias={sekil:'sekil',seklin:'sekil',image:'sekil',file:'sekil',fayl:'sekil',ad:'az',adaz:'az',adru:'ru',name:'az',kateqoriya:'cat',category:'cat',qiymet:'p',price:'p',das:'st',stone:'st',aktiv:'active',tesvir:'daz',tesviraz:'daz',tesvirru:'dru'};
 return rows.filter(r=>r.some(x=>x.trim())).map(r=>{const o={};head.forEach((h,i)=>{o[alias[h]||h]=(r[i]??'').trim()});return o})}
const normCat=c=>{c=slug(c);return /tesb|tasb|chet/.test(c)?'tesbeh':/kulon|pend/.test(c)?'kulon':c?'qolbaq':''};
const normAct=v=>{v=String(v??'').trim().toLowerCase();return !(v==='0'||v==='xeyr'||v==='no'||v==='false'||v==='yox'||v==='gizli')};
function normStone(v){v=String(v||'').trim();if(!v)return '';if(S.stones[v])return v;const s=slug(v);return Object.keys(S.stones).find(k=>k===s||slug(S.stones[k].az.name)===s)||''}
function rowFromData(o){const r={};if(o.az)r.az=o.az;if(o.ru)r.ru=o.ru;if(o.daz!=null&&o.daz!=='')r.daz=o.daz;if(o.dru!=null&&o.dru!=='')r.dru=o.dru;
 if(o.cat)r.cat=normCat(o.cat);if(o.p!==undefined&&o.p!==''&&!isNaN(+o.p))r.p=Math.round(+o.p);if(o.st!==undefined&&o.st!=='')r.st=normStone(o.st);if(o.active!==undefined&&o.active!=='')r.active=normAct(o.active);if(o.img)r.img=o.img;if(o.full)r.full=o.full;return r}
async function addFiles(files){const imgs=[],data=[];for(const f of files){if(/^image\//.test(f.type)||/\.(jpe?g|png|webp|heic|heif|gif)$/i.test(f.name))imgs.push(f);else if(/\.(csv|txt|json)$/i.test(f.name))data.push(f)}
 for(const f of data){try{const txt=await f.text();let rows=/\.json$/i.test(f.name)?JSON.parse(txt):csvParse(txt);if(!Array.isArray(rows))rows=rows.products||[];addRows(rows)}catch(e){say('Fayl oxunmadı ('+f.name+'): '+e.message,'bad')}}
 for(const f of imgs){const bn=baseName(f.name);let r=queue.find(q=>!q.file&&q.want&&q.want===bn);
  if(r){r.file=f}else{r={key:uid(),file:f,want:bn,...guess(f.name)};queue.push(r)}
  r.url=URL.createObjectURL(f)}
 renderQueue()}
function addRows(rows){let n=0;for(const o of rows){const d=rowFromData(o),id=String(o.id||'').trim(),want=o.sekil?baseName(o.sekil):'';
  const ex=id&&P.find(p=>p.id===id);
  if(ex){queue.push({key:uid(),upd:id,want,...ex,_prev:undefined,...d});n++;continue}
  const byImg=want&&queue.find(q=>q.want===want&&!q.upd);
  if(byImg){Object.assign(byImg,d);if(d.cat&&d.p===undefined)byImg.p=defPrice(byImg.cat,byImg.st);n++;continue}
  const g={az:'',ru:'',daz:'',dru:'',cat:'qolbaq',st:'',p:undefined,active:true};const r={key:uid(),want,...g,...d};if(r.p===undefined)r.p=defPrice(r.cat,r.st);if(!r.ru)r.ru=r.az;queue.push(r);n++}
 say(n+' sətir oxundu.','ok')}
function renderQueue(){const opts=k=>'<option value="">—</option>'+Object.keys(S.stones).map(s=>`<option value="${esc(s)}" ${s===k?'selected':''}>${esc(stoneName(s))}</option>`).join('');
 $('queue').innerHTML=queue.map((r,i)=>`<div class="q" data-q="${i}">
  ${r.url||r.img?`<img src="${esc(r.url||r.img)}" alt="">`:`<div class="noimg">şəkil yoxdur${r.want?'<br>'+esc(r.want):''}</div>`}
  <div><p class="tag">${r.upd?'YENİLƏMƏ · '+esc(r.upd):'YENİ MƏHSUL'}${r.file?' · '+esc(r.file.name):''}</p>
  <div class="g"><input class="w2" data-f="az" value="${esc(r.az)}" placeholder="Ad (AZ)" aria-label="Ad AZ"><input class="w2" data-f="ru" value="${esc(r.ru)}" placeholder="Ad (RU)" aria-label="Ad RU">
  <input class="w2" data-f="daz" value="${esc(r.daz)}" placeholder="Qısa təsvir (AZ)" aria-label="Təsvir AZ"><input class="w2" data-f="dru" value="${esc(r.dru)}" placeholder="Təsvir (RU)" aria-label="Təsvir RU">
  <select data-f="cat" aria-label="Kateqoriya">${Object.entries(CAT).map(([k,v])=>`<option value="${k}" ${k===r.cat?'selected':''}>${v}</option>`).join('')}</select>
  <select data-f="st" aria-label="Daş">${opts(r.st)}</select><input data-f="p" type="number" min="0" inputmode="numeric" value="${esc(r.p)}" aria-label="Qiymət"><label class="chk" style="margin:0"><input type="checkbox" data-f="active" ${r.active!==false?'checked':''}> Göstər</label></div></div>
  <button class="sm x" data-qx="${i}" aria-label="Siyahıdan çıxar">✕</button></div>`).join('');
 const nNew=queue.filter(r=>!r.upd).length,nUpd=queue.length-nNew,miss=queue.filter(r=>!r.upd&&!r.file&&!r.img).length;
 $('qActs').hidden=!queue.length;$('qInfo').textContent=`${nNew} yeni, ${nUpd} yeniləmə`+(miss?` · ${miss} məhsulun şəkli yoxdur`:'');}
$('queue').addEventListener('input',e=>{const el=e.target,f=el.dataset.f,box=el.closest('[data-q]');if(!f||!box)return;const r=queue[+box.dataset.q];
 r[f]=f==='active'?el.checked:f==='p'?Math.round(+el.value||0):el.value;
 if(f==='cat'||f==='st'){if(!r.upd&&!r._pTouched){r.p=defPrice(r.cat,r.st);box.querySelector('[data-f=p]').value=r.p}}
 if(f==='p')r._pTouched=true});
$('queue').addEventListener('click',e=>{const b=e.target.closest('[data-qx]');if(!b)return;const r=queue.splice(+b.dataset.qx,1)[0];if(r?.url)URL.revokeObjectURL(r.url);renderQueue()});
$('qClear').addEventListener('click',()=>{queue.forEach(r=>r.url&&URL.revokeObjectURL(r.url));queue=[];renderQueue()});
function bindDrop(zone,input,fn){input.addEventListener('change',()=>{fn([...input.files]);input.value=''});
 ['dragenter','dragover'].forEach(ev=>zone.addEventListener(ev,e=>{e.preventDefault();zone.classList.add('on')}));
 ['dragleave','drop'].forEach(ev=>zone.addEventListener(ev,()=>zone.classList.remove('on')));
 zone.addEventListener('drop',e=>{e.preventDefault();fn([...e.dataTransfer.files])})}
bindDrop($('dropP'),$('fBulk'),addFiles);
$('qGo').addEventListener('click',async()=>{const bad=queue.findIndex(r=>!String(r.az||'').trim()||(!r.upd&&!r.file&&!r.img));
 if(bad>=0){say(`${bad+1}-ci sətirdə ad və ya şəkil yoxdur. Düzəlt və ya ✕ ilə çıxar.`,'bad');return}
 const go=$('qGo');go.disabled=true;$('qProg').hidden=false;const total=queue.length,added=[];let done=0,fail=[];
 for(const r of [...queue]){$('qTxt').textContent=`${done+1} / ${total}: ${r.az}`;$('qBar').value=done/total;
  try{const fields={az:r.az.trim(),ru:(r.ru||'').trim()||r.az.trim(),daz:(r.daz||'').trim(),dru:(r.dru||'').trim()||(r.daz||'').trim(),cat:r.cat||'qolbaq',p:Math.max(0,Math.round(+r.p||0)),st:r.st||null,active:r.active!==false};
   let p;if(r.upd){p=P.find(x=>x.id===r.upd);if(!p)throw new Error('id tapılmadı: '+r.upd);Object.assign(p,fields)}else{p={id:(slug(fields.az)||'mehsul')+'-'+uid(),...fields,m:null};if(r.img){p.img=r.img;p.full=r.full||r.img}}
   if(p.st||!p.m)p.m=null;
   if(r.file){const im=await productImages(r.file);Object.assign(p,await uploadProductImgs(p.id,im));p._prev=im.thumb}
   if(!r.upd)added.push(p);
   queue.splice(queue.indexOf(r),1);if(r.url)URL.revokeObjectURL(r.url)}
  catch(e){fail.push(r.az+': '+e.message)}
  done++;$('qBar').value=done/total}
 P=[...added,...P];dirtyP=true;renderQueue();renderProducts();
 $('qTxt').textContent='Sayta göndərilir…';
 try{await api('save',{products:P.map(({_prev,...p})=>p)});dirtyP=false;updBar();
  say(`Hazırdır: ${added.length} yeni məhsul əlavə olundu, ${done-added.length-fail.length} məhsul yeniləndi və saytda görünür.`+(fail.length?`\nAlınmayanlar (siyahıda qaldı):\n`+fail.join('\n'):''),fail.length?'bad':'ok')}
 catch(e){updBar();say('Şəkillər yükləndi, amma siyahı göndərilmədi: '+e.message+'. Aşağıdakı "Sayta göndər" düyməsini bas.','bad')}
 go.disabled=false;$('qProg').hidden=true});
function download(name,text,type){const a=document.createElement('a');a.href=URL.createObjectURL(new Blob([text],{type}));a.download=name;document.body.appendChild(a);a.click();setTimeout(()=>{URL.revokeObjectURL(a.href);a.remove()},500)}
const COLS=['id','sekil','az','ru','daz','dru','cat','p','st','active'];
const csvCell=v=>{v=String(v??'');return /[;"\n\r]/.test(v)?'"'+v.replace(/"/g,'""')+'"':v};
$('csvExport').addEventListener('click',()=>download('black-style-mehsullar.csv','\uFEFF'+[COLS.join(';'),...P.map(p=>COLS.map(c=>csvCell(c==='sekil'?'':c==='active'?(p.active===false?0:1):p[c])).join(';'))].join('\r\n'),'text/csv;charset=utf-8'));
$('csvTpl').addEventListener('click',()=>download('black-style-numune.csv','\uFEFF'+COLS.join(';')+'\r\n;aqat-qolbaq.jpg;Aqat qolbaq;Браслет агат;Gümüşü ara hissə;Серебристая вставка;qolbaq;50;aqat;1\r\n','text/csv;charset=utf-8'));

/* ---------- MƏTNLƏR ---------- */
function fieldHtml(k,label){const az=S.t.az[k],ru=S.t.ru[k];const v=az??ru;
 const inp=(l,val,path)=>{const s=String(val??'');return s.length>70?`<textarea data-path="${path}" rows="3">${esc(s)}</textarea>`:`<input data-path="${path}" value="${esc(s)}">`};
 let body;
 if(Array.isArray(v)&&Array.isArray(v[0]))body=v.map((_,i)=>`<div class="two"><div><span class="lang">AZ · ${i+1}</span>${inp('az',S.t.az[k]?.[i]?.[0],`t.az.${k}.${i}.0`)}${inp('az',S.t.az[k]?.[i]?.[1],`t.az.${k}.${i}.1`)}</div><div><span class="lang">RU · ${i+1}</span>${inp('ru',S.t.ru[k]?.[i]?.[0],`t.ru.${k}.${i}.0`)}${inp('ru',S.t.ru[k]?.[i]?.[1],`t.ru.${k}.${i}.1`)}</div></div>`).join('');
 else if(Array.isArray(v))body=v.map((_,i)=>`<div class="two"><div><span class="lang">AZ · ${i+1}</span>${inp('az',S.t.az[k]?.[i],`t.az.${k}.${i}`)}</div><div><span class="lang">RU · ${i+1}</span>${inp('ru',S.t.ru[k]?.[i],`t.ru.${k}.${i}`)}</div></div>`).join('');
 else body=`<div class="two"><div><span class="lang">AZ</span>${inp('az',az,`t.az.${k}`)}</div><div><span class="lang">RU</span>${inp('ru',ru,`t.ru.${k}`)}</div></div>`;
 return `<div class="fld"><span class="lbl">${esc(label)}<span class="k">${esc(k)}</span></span>${body}</div>`}
function renderGroups(){const used=new Set([...GROUPS.flatMap(g=>g[1].map(f=>f[0])),...SEO.map(s=>s[0])]);
 const rest=Object.keys(S.t.az).filter(k=>!used.has(k)).map(k=>[k,k]);
 const gs=rest.length?[...GROUPS,['Digər mətnlər',rest]]:GROUPS;
 $('groups').innerHTML=gs.map(([name,fs],gi)=>`<details class="grp" data-g="${gi}"><summary>${esc(name)}</summary><div class="in"></div></details>`).join('');
 $('groups').querySelectorAll('details').forEach(d=>d.addEventListener('toggle',()=>{if(d.open&&!d.dataset.done){d.dataset.done=1;d.querySelector('.in').innerHTML=gs[+d.dataset.g][1].filter(([k])=>k in S.t.az||k in S.t.ru).map(([k,l])=>fieldHtml(k,l)).join('')}}))}
function renderSeo(){$('seo').innerHTML=SEO.map(([k,l,max])=>`<div class="fld"><span class="lbl">${esc(l)}</span><div class="two">${['az','ru'].map(g=>{const v=String(S.t[g][k]??'');return `<div><span class="lang">${g.toUpperCase()}</span>${max>80?`<textarea data-path="t.${g}.${k}" rows="3">${esc(v)}</textarea>`:`<input data-path="t.${g}.${k}" value="${esc(v)}">`}<div class="cnt${v.length>max?' over':''}" data-max="${max}">${v.length} / ${max}</div></div>`}).join('')}</div></div>`).join('')}
function fillContact(){document.querySelectorAll('#t-contact [data-path^="contact."]').forEach(el=>el.value=getPath(S,el.dataset.path)??'')}

/* ---------- DAŞLAR ---------- */
function renderStones(){const ks=Object.keys(S.stones);
 $('slist').innerHTML=ks.map((k,i)=>{const s=S.stones[k],n=P.filter(p=>p.st===k).length;return `<div class="it"><span></span><img src="${esc(s.img)}" alt="" loading="lazy"><div><b>${esc(s.az.name)}</b><small>${esc(s.az.sub||'')} · ${n} məhsul · kod: ${esc(k)}</small></div>
 <div class="acts"><button class="sm" data-s="up" data-k="${esc(k)}" ${i?'':'disabled'} aria-label="Yuxarı">↑</button><button class="sm" data-s="down" data-k="${esc(k)}" ${i<ks.length-1?'':'disabled'} aria-label="Aşağı">↓</button><button class="sm" data-s="edit" data-k="${esc(k)}">Dəyiş</button><button class="sm danger" data-s="del" data-k="${esc(k)}">Sil</button></div></div>`}).join('')||'<p class="help">Daş yoxdur.</p>'}
function reorderStones(keys){const o={};keys.forEach(k=>o[k]=S.stones[k]);S.stones=o}
$('slist').addEventListener('click',e=>{const b=e.target.closest('[data-s]');if(!b)return;const k=b.dataset.k,ks=Object.keys(S.stones),i=ks.indexOf(k);
 if(b.dataset.s==='up'){[ks[i-1],ks[i]]=[ks[i],ks[i-1]];reorderStones(ks);mark('s');renderStones()}
 if(b.dataset.s==='down'){[ks[i+1],ks[i]]=[ks[i],ks[i+1]];reorderStones(ks);mark('s');renderStones()}
 if(b.dataset.s==='edit')openS(k);
 if(b.dataset.s==='del'){const n=P.filter(p=>p.st===k).length;if(!b.dataset.c){b.dataset.c=1;b.textContent=n?`${n} məhsulda var. Silinsin?`:'Əminsən?';return}
  delete S.stones[k];S.palette=S.palette.filter(x=>x!==k);S.zodiac.forEach(z=>z.st=(z.st||[]).filter(x=>x!==k));P.forEach(p=>{if(p.st===k){p.st=null;p.m=p.m||null;dirtyP=true}});mark('s');renderStones();renderZod();fillStoneSelect();renderProducts()}});
const SF=['N','S','0','1','2','Z'];
function openS(k){sEdit=k;sNew={};const s=k?S.stones[k]:{img:'',alt:'',poster:'',az:{name:'',sub:'',m:['','',''],zod:''},ru:{name:'',sub:'',m:['','',''],zod:''}};
 $('sdlgT').textContent=k?'Daşı dəyiş':'Yeni daş';$('sKey').value=k||'';$('sKey').readOnly=!!k;$('sPal').checked=!!k&&S.palette.includes(k);$('sNoAlt').checked=false;
 for(const l of ['az','ru']){const L=l==='az'?'Az':'Ru';$('s'+L+'N').value=s[l].name||'';$('s'+L+'S').value=s[l].sub||'';$('s'+L+'Z').value=s[l].zod||'';for(let i=0;i<3;i++)$('s'+L+i).value=s[l].m?.[i]||''}
 $('sImg').src=s.img||'';$('sAlt').src=s.alt||'';$('sPos').src=s.poster||'';['fsImg','fsAlt','fsPos'].forEach(i=>$(i).value='');$('sdlg').showModal()}
$('addStone').addEventListener('click',()=>openS(null));
$('sAzN').addEventListener('input',()=>{if(!sEdit)$('sKey').value=slug($('sAzN').value).slice(0,30)});
const sPick=(inp,key,W,H,mode,prev)=>$(inp).addEventListener('change',async e=>{const f=e.target.files[0];if(!f)return;try{const im=await readImg(f);sNew[key]=draw(im,W,H,mode);URL.revokeObjectURL(im.src);$(prev).src=sNew[key]}catch(err){say(err.message,'bad')}});
sPick('fsImg','img',720,600,'cover','sImg');sPick('fsAlt','alt',720,600,'cover','sAlt');sPick('fsPos','poster',900,1600,'fit','sPos');
$('sform').addEventListener('submit',async e=>{if(e.submitter?.value!=='ok')return;e.preventDefault();
 const k=sEdit||slug($('sKey').value).slice(0,30);if(!k){say('Daşın kodunu yaz.','bad');return}
 if(!sEdit&&S.stones[k]){say('Bu kodla daş artıq var: '+k,'bad');return}
 const old=sEdit?S.stones[k]:{};if(!sEdit&&!sNew.img){say('Yeni daş üçün kart şəkli seç.','bad');return}
 const s={img:old.img||'',alt:$('sNoAlt').checked?'':(old.alt||''),poster:old.poster||''};
 for(const l of ['az','ru']){const L=l==='az'?'Az':'Ru';s[l]={name:$('s'+L+'N').value.trim(),sub:$('s'+L+'S').value.trim(),m:[0,1,2].map(i=>$('s'+L+i).value.trim()),zod:$('s'+L+'Z').value.trim()}}
 if(!s.ru.name)s.ru.name=s.az.name;if(!s.az.name){say('Daşın adını yaz.','bad');return}
 const ok=$('sOk');ok.disabled=true;ok.textContent='Şəkil yüklənir…';
 try{for(const key of ['img','alt','poster'])if(sNew[key]){const r=await api('upload',{id:k+(key==='img'?'':'-'+key),kind:'st',image:sNew[key]});s[key]=r.path}}
 catch(err){say('Şəkil yüklənmədi: '+err.message,'bad');return}
 finally{ok.disabled=false;ok.textContent='Yadda saxla'}
 if(!s.poster)s.poster=s.img;
 S.stones[k]=s;S.palette=S.palette.filter(x=>x!==k);if($('sPal').checked)S.palette.push(k);
 $('sdlg').close();mark('s');renderStones();renderZod();fillStoneSelect();say('Daş yadda saxlandı. "Sayta göndər" bas.','ok')});

/* ---------- BÜRCLƏR ---------- */
function renderZod(){$('zlist').innerHTML=S.zodiac.map((z,i)=>`<div class="zc"><div class="hd"><span class="sym">${esc(z.sym)}</span><input data-path="zodiac.${i}.az" value="${esc(z.az)}" aria-label="Bürc adı AZ"><input data-path="zodiac.${i}.ru" value="${esc(z.ru)}" aria-label="Bürc adı RU"></div>
 <div class="chips">${Object.keys(S.stones).map(k=>{const at=(z.st||[]).indexOf(k);return `<button type="button" data-z="${i}" data-k="${esc(k)}" aria-pressed="${at>=0}">${esc(stoneName(k))}${at>=0?` <i>${at+1}</i>`:''}</button>`}).join('')}</div></div>`).join('')}
$('zlist').addEventListener('click',e=>{const b=e.target.closest('[data-z]');if(!b)return;const z=S.zodiac[+b.dataset.z];z.st=z.st||[];const k=b.dataset.k,at=z.st.indexOf(k);if(at>=0)z.st.splice(at,1);else z.st.push(k);mark('s');renderZod()});

/* ---------- ŞƏKİL KİTABXANASI ---------- */
async function loadMedia(){try{media=(await api('media')).items;renderMedia()}catch(e){say('Şəkillər oxunmadı: '+e.message,'bad')}}
function renderMedia(){const used=JSON.stringify(P)+JSON.stringify(S);
 $('mlist').innerHTML=media.map(m=>`<figure><img src="${esc(m.path)}" alt="" loading="lazy"><figcaption>${esc(m.path)} · ${Math.round(m.size/1024)} KB${used.includes(m.path)?' · istifadədə':''}</figcaption><div class="acts"><button class="sm" data-copy="${esc(m.path)}">Linki kopyala</button>${used.includes(m.path)?'':`<button class="sm danger" data-mdel="${esc(m.path)}">Sil</button>`}</div></figure>`).join('')||'<p class="help">Hələ yüklənmiş şəkil yoxdur.</p>'}
$('mlist').addEventListener('click',async e=>{const c=e.target.closest('[data-copy]');if(c){const url=new URL(c.dataset.copy,location.href).href;try{await navigator.clipboard.writeText(url);c.textContent='Kopyalandı'}catch(_){prompt('Link:',url)}return}
 const d=e.target.closest('[data-mdel]');if(d){if(!d.dataset.c){d.dataset.c=1;d.textContent='Əminsən?';return}try{await api('media_del',{path:d.dataset.mdel});media=media.filter(m=>m.path!==d.dataset.mdel);renderMedia()}catch(err){say(err.message,'bad')}}});
bindDrop($('dropM'),$('fMedia'),async files=>{files=files.filter(f=>/^image\//.test(f.type)||/\.(jpe?g|png|webp|heic|heif)$/i.test(f.name));if(!files.length)return;
 $('mProg').hidden=false;let ok=0,fail=[];for(let i=0;i<files.length;i++){$('mTxt').textContent=`${i+1} / ${files.length}: ${files[i].name}`;$('mBar').value=i/files.length;
  try{const im=await readImg(files[i]);const d=draw(im,1600,1600,'fit',.86);URL.revokeObjectURL(im.src);await api('upload',{id:slug(baseName(files[i].name))||'sekil',kind:'lib',image:d});ok++}catch(e){fail.push(files[i].name+': '+e.message)}}
 $('mProg').hidden=true;say(`${ok} şəkil yükləndi.`+(fail.length?'\nAlınmayanlar:\n'+fail.join('\n'):''),fail.length?'bad':'ok');loadMedia()});

/* ---------- SAYTIN KODU ---------- */
$('upGo').addEventListener('click',async()=>{if(dirtyP||dirtyS){say('Əvvəl dəyişikliklərini "Sayta göndər" ilə yadda saxla, sonra saytı yenilə.','bad');return}
 const b=$('upGo');b.disabled=true;b.textContent='Yenilənir…';
 try{const r=await fetch('update.php',{method:'POST'}),j=await r.json().catch(()=>({}));if(!r.ok)throw new Error(j.error||('Xəta '+r.status));
  if(j.updated){flag('bs-saved',String(Date.now()));await load();showTab('home');say('Sayt yeniləndi. Yeni admin görünüşü üçün səhifəni təzələ.','ok')}else say('Yenilik yoxdur, sayt ən son versiyadadır.','ok')}
 catch(e){say('Yenilənmədi: '+e.message,'bad')}b.disabled=false;b.textContent='Saytı yenilə'});

/* ---------- YEDƏKLƏR ---------- */
const fmtD=d=>`${d.slice(6,8)}.${d.slice(4,6)}.${d.slice(0,4)} ${d.slice(8,10)}:${d.slice(10,12)}`;
async function loadBackups(){try{const items=(await api('backups')).items;
 $('blist').innerHTML=items.map(b=>`<div class="bk"><div><b>${b.kind==='products'?'Məhsullar':'Sayt mətnləri, daşlar, əlaqə'}</b><br><small class="help">${fmtD(b.date)} · ${Math.round(b.size/1024)} KB</small></div><button class="sm" data-rest="${esc(b.name)}">Geri qaytar</button></div>`).join('')||'<p class="help">Hələ yedək yoxdur. İlk "Sayta göndər"dən sonra yaranacaq.</p>'}
 catch(e){say('Yedəklər oxunmadı: '+e.message,'bad')}}
$('blist').addEventListener('click',async e=>{const b=e.target.closest('[data-rest]');if(!b)return;if(!b.dataset.c){b.dataset.c=1;b.textContent='Əminsən? Bir də bas';return}
 b.disabled=true;try{await api('restore',{name:b.dataset.rest});flag('bs-saved',String(Date.now()));say('Geri qaytarıldı. Sayt həmin vəziyyətdədir.','ok');await load();showTab('backup')}catch(err){say('Alınmadı: '+err.message,'bad');b.disabled=false}});
$('dlNow').addEventListener('click',()=>{const d=new Date().toISOString().slice(0,10);download(`black-style-products-${d}.json`,JSON.stringify(P.map(({_prev,...p})=>p),null,1),'application/json');setTimeout(()=>download(`black-style-site-${d}.json`,JSON.stringify(S,null,1),'application/json'),400)});

/* ---------- SİFARİŞLƏR ---------- */
const OST=[['new','Yeni'],['ok','Təsdiqləndi'],['sent','Göndərildi'],['done','Çatdırıldı'],['no','Ləğv olundu']],OSR={site:'Sayt',wa:'WhatsApp',ig:'Instagram',tel:'Zəng',other:'Başqa'};
let O=null,oErr='',oFil='all',oQ='',oEdit=null;
const p2=n=>String(n).padStart(2,'0'),ymd=d=>`${d.getFullYear()}-${p2(d.getMonth()+1)}-${p2(d.getDate())}`,when=s=>{const d=new Date(s*1000);return `${p2(d.getDate())}.${p2(d.getMonth()+1)}.${d.getFullYear()} ${p2(d.getHours())}:${p2(d.getMinutes())}`};
const telN=p=>{const n=String(p||'').replace(/\D/g,'').replace(/^00/,'').replace(/^0(?=\d{9}$)/,'994').replace(/^(?=\d{9}$)/,'994');return /^\d{10,15}$/.test(n)?n:''};
const late=o=>o.next&&o.next<=ymd(new Date())&&(o.st==='new'||o.st==='ok');
const live=()=>(O||[]).filter(o=>!o.del);
async function loadOrders(){try{O=(await api('orders')).items;oErr=''}catch(e){oErr=e.message}renderOrders()}
function card(o){const n=telN(o.phone),d=when(o.at);
 return `<article class="ord ${o.del?'':o.st}" data-code="${esc(o.code)}"><div class="hd"><b>${esc(o.name||(o.kind==='custom'?'Özəl sifariş (ad WhatsApp mesajında)':'Adsız'))}</b><span class="sm">${o.sum?esc(o.sum)+' ₼':''}</span></div>
 <small class="help">№ ${esc(o.code)} · ${d} · ${OSR[o.src]||''}${o.pay?' · '+(o.pay==='card'?'Onlayn kart':'Nağd'):''}</small>
 ${o.what?`<p>${esc(o.what)}</p>`:''}${o.phone||o.addr?`<p class="help">${esc([o.phone,o.addr].filter(Boolean).join('\n'))}</p>`:''}${o.note?`<p class="help">Müştərinin qeydi: ${esc(o.note)}</p>`:''}${o.memo?`<p class="help">Sənin qeydin: ${esc(o.memo)}</p>`:''}${o.next?`<p class="${late(o)?'late':'help'}">Əlaqə: ${esc(o.next.split('-').reverse().join('.'))}</p>`:''}
 <div class="ft">${o.del?`<span class="help">${Math.max(0,Math.ceil((o.del+30*86400-Date.now()/1000)/86400))} gündən sonra silinəcək</span><div class="acts"><button class="sm" data-op="back">Bərpa et</button><button class="sm danger" data-op="purge">Birdəfəlik sil</button></div>`
 :`<select data-st aria-label="Vəziyyət">${OST.map(([k,v])=>`<option value="${k}"${o.st===k?' selected':''}>${v}</option>`).join('')}</select><div class="acts">${n?`<a class="btn" href="https://wa.me/${n}" target="_blank" rel="noopener">WhatsApp</a>`:''}<button data-op="edit">Dəyiş</button><button class="danger" data-op="trash">Sil</button></div>`}</div></article>`}
function renderOrders(){const L=live(),n=k=>L.filter(o=>o.st===k).length,nw=n('new'),lt=L.filter(late).length,mon=ymd(new Date()).slice(0,7);
 $('nNew').hidden=!nw;$('nNew').textContent=nw;
 const sold=L.filter(o=>['ok','sent','done'].includes(o.st)&&ymd(new Date(o.at*1000)).slice(0,7)===mon).reduce((a,o)=>a+(+o.sum||0),0),v=x=>O?x:oErr?'–':'…';
 $('kpi').innerHTML=[[v(nw),'Yeni sifariş','o:new',nw],[v(lt),'Əlaqə vaxtı çatıb','o:late',lt],[v(n('ok')+n('sent')),'Yoldadır və ya hazırlanır','o:ok'],[v(Math.round(sold*100)/100+' ₼'),'Bu ayın satışı','o:all'],[P.filter(p=>p.active!==false).length,'Saytda məhsul','prod'],[P.filter(p=>p.active===false).length,'Gizlədilən məhsul','off']].map(([a,b,g,hot])=>`<button data-go="${g}" class="${hot?'hot':''}"><b>${a}</b>${b}</button>`).join('');
 const err=oErr?`<p class="msg bad">Sifarişlər oxunmadı: ${esc(oErr)}</p>`:'';
 $('hNew').innerHTML=err||(!O?'<p class="help">Yüklənir…</p>':L.filter(o=>o.st==='new').slice(0,5).map(card).join('')||'<p class="help">Yeni sifariş yoxdur.</p>');
 const F=[['all','Hamısı',()=>1],['late','Əlaqə vaxtı',late],...OST.map(([k,t])=>[k,t,o=>o.st===k])],T=(O||[]).filter(o=>o.del);
 $('oChips').innerHTML=F.map(([k,t,f])=>`<button type="button" data-f="${k}" aria-pressed="${oFil===k}">${t} ${L.filter(f).length}</button>`).join('')+`<button type="button" data-f="del" aria-pressed="${oFil==='del'}">Səbət ${T.length}</button>`;
 const q=oQ.toLocaleLowerCase('az'),qd=q.replace(/\D/g,''),src=oFil==='del'?T:L.filter((F.find(f=>f[0]===oFil)||F[0])[2]);
 const R=src.filter(o=>!q||[o.name,o.phone,o.code,o.what,o.addr,o.note,o.memo].join(' ').toLocaleLowerCase('az').includes(q)||(qd.length>3&&String(o.phone).replace(/\D/g,'').includes(qd)));
 $('olist').innerHTML=(oFil==='del'?'<p class="help" style="margin-bottom:10px">Silinən sifarişlər burada 30 gün qalır.</p>':'')+(err||(!O?'<p class="help">Yüklənir…</p>':R.map(card).join('')||`<p class="help">${src.length?'Heç nə tapılmadı.':'Burada sifariş yoxdur.'}</p>`))}
$('oSearch').addEventListener('input',e=>{oQ=e.target.value.trim();renderOrders()});
$('oChips').addEventListener('click',e=>{const b=e.target.closest('[data-f]');if(b){oFil=b.dataset.f;renderOrders()}});
$('t-home').addEventListener('click',e=>{const b=e.target.closest('[data-go]');if(!b)return;const g=b.dataset.go;say('');
 if(g.startsWith('o:')){oFil=g.slice(2);oQ=$('oSearch').value='';showTab('orders')}
 else if(g==='add'){showTab('prod');$('addNew').click()}
 else if(g==='off'||g==='prod'){showTab('prod');$('pCat').value=g==='off'?'off':'';$('pCat').dispatchEvent(new Event('input',{bubbles:true}));$('pCat').dispatchEvent(new Event('change',{bubbles:true}))}
 else showTab(g)});
const oFail=e=>{say('Alınmadı: '+e.message,'bad');loadOrders()};
for(const id of ['hNew','olist']){
 $(id).addEventListener('change',async e=>{const s=e.target.closest('[data-st]');if(!s)return;s.disabled=true;try{await api('order_save',{code:s.closest('.ord').dataset.code,st:s.value});await loadOrders()}catch(x){oFail(x)}});
 $(id).addEventListener('click',async e=>{const b=e.target.closest('[data-op]');if(!b)return;const code=b.closest('.ord').dataset.code,op=b.dataset.op;
  if(op==='edit'){openO(O.find(o=>o.code===code));return}
  if(op!=='back'&&!b.dataset.c){b.dataset.c=1;b.textContent=op==='purge'?'Tam silinsin?':'Əminsən?';return}
  b.disabled=true;try{await api('order_move',{code,op});await loadOrders()}catch(x){oFail(x)}})}
function openO(o){oEdit=o;$('odlgT').textContent=o?'Sifariş № '+o.code:'Yeni sifariş';$('oErr').hidden=true;document.querySelectorAll('[data-o]').forEach(i=>i.value=o?.[i.dataset.o]??(i.dataset.o==='src'?'wa':''));$('odlg').showModal()}
$('oAdd').addEventListener('click',()=>openO(null));
$('oform').addEventListener('submit',async e=>{if(e.submitter?.value==='cancel')return;e.preventDefault();const b={code:oEdit?.code||''};document.querySelectorAll('[data-o]').forEach(i=>b[i.dataset.o]=i.dataset.o==='sum'?Number(i.value||0):i.value.trim());
 $('oOk').disabled=true;try{await api('order_save',b);$('odlg').close();await loadOrders()}catch(x){$('oErr').textContent=x.message;$('oErr').hidden=false}$('oOk').disabled=false});
/* = + - @ ilə başlayan mətn Excel-də düstur kimi işləməsin */
$('oCsv').addEventListener('click',()=>{const c=v=>{v=String(v??'');if(/^[=+\-@\t]/.test(v))v="'"+v;return '"'+v.replace(/"/g,'""')+'"'};
 download(`sifarisler-${ymd(new Date())}.csv`,'\ufeff'+[['№','Tarix','Ad','Telefon','Ünvan','Sifariş','Məbləğ','Ödəniş','Vəziyyət','Mənbə','Müştərinin qeydi','Qeyd'],...live().map(o=>[o.code,when(o.at),o.name,o.phone,o.addr,o.what,o.sum,o.pay==='card'?'Kart':o.pay==='cash'?'Nağd':'',OST.find(x=>x[0]===o.st)?.[1],OSR[o.src],o.note,o.memo])].map(r=>r.map(c).join(';')).join('\r\n'),'text/csv')});
/* panel açıq qalanda yeni sifariş özü görünür; dialoq və ya yarımçıq təsdiq varsa gözləyir */
setInterval(()=>{if(!document.hidden&&innerHeight&&csrf&&O&&!document.querySelector('dialog[open],.ord [data-c]')&&!document.activeElement?.closest?.('.ord'))loadOrders()},60000);

}
</script>
</body>
</html>
