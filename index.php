<?php
/* Black Style · sayt. Bütün mətnlər data/site.json-dan, məhsullar data/products.json-dan gəlir (admin.php ilə dəyişilir). */
declare(strict_types=1);
$S = json_decode((string)@file_get_contents(__DIR__ . '/data/site.json'));
if (!is_object($S) || !isset($S->t->az, $S->t->ru, $S->contact)) {
    http_response_code(503);
    exit('Sayt məlumatı (data/site.json) oxunmadı. Admin paneldə "Yedəklər" bölməsindən son surəti bərpa et.');
}
$A = $S->t->az;
$C = $S->contact;
function h($v): string { return htmlspecialchars(is_array($v) ? implode(' ', $v) : (string)$v, ENT_QUOTES, 'UTF-8'); }
function tx(string $k): string { global $A; return h($A->$k ?? ''); }
$wa = preg_replace('/\D/', '', (string)($C->wa ?? ''));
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
<style>
:root{--glass:rgba(232,228,218,.06);--glassH:rgba(232,228,218,.13);--glassB:rgba(232,228,218,.2);color-scheme:dark;--bg:#080808;--cell:#0d0d0d;--ink:#E8E4DA;--mid:#9a968d;--dim:#8a867e;--line:rgba(232,228,218,.13)}
*{box-sizing:border-box;min-width:0;margin:0;padding:0}
html{-webkit-text-size-adjust:100%;text-size-adjust:100%;overflow-x:clip;scroll-behavior:smooth;scroll-padding-top:70px}
body{background:var(--bg);color:var(--ink);font:300 16px/1.65 Oswald,sans-serif;overflow-x:clip}
a{color:inherit;text-decoration:none}
button{font:inherit;color:inherit;background:none;border:0;cursor:pointer}
img{display:block;max-width:100%}
.cap{font:500 12.5px/1.4 Oswald;letter-spacing:.22em;text-transform:uppercase}
.mid{color:var(--mid)}
.wrap{max-width:1280px;margin:auto;padding:0 24px}
:focus-visible{outline:1px solid var(--ink);outline-offset:3px}
.star{display:inline-block;color:var(--mid);font-size:14px;animation:tw 3s ease-in-out infinite}
@keyframes tw{50%{opacity:.25;transform:scale(.7) rotate(45deg)}}
.arrow{display:inline-flex;align-items:center;gap:14px;min-height:44px;transition:gap .25s}
.arrow::after{content:"";width:22px;height:1px;background:currentColor;box-shadow:0 0 0 0 transparent;position:relative}
.arrow:hover{gap:24px}
.glass,.pill,.card .add,.tabs button,.toast,.wa,.qty,.pay label,.snav button{background:var(--glass);-webkit-backdrop-filter:blur(14px) saturate(140%);backdrop-filter:blur(14px) saturate(140%);border:1px solid var(--glassB);box-shadow:inset 0 1px 0 rgba(255,255,255,.07),0 8px 30px rgba(0,0,0,.25)}
.pill{white-space:nowrap;display:inline-flex;align-items:center;justify-content:space-between;gap:40px;min-height:48px;padding:0 22px;border-radius:40px;color:var(--ink);transition:background .4s,box-shadow .4s,gap .4s}
.glass,.pill,.card .add,.tabs button,.wa,.snav button,.zgrid button{transition:background .25s,box-shadow .25s,border-color .25s,transform .25s}
.pill:hover,.card .add:hover,.tabs button:hover,.wa:hover,.snav button:hover{background:var(--glassH);box-shadow:inset 0 1px 0 rgba(255,255,255,.12),0 0 34px rgba(232,228,218,.14)}
.pill:hover{gap:56px}
.pill:active,.card .add:active,.tabs button:active{transform:scale(.97)}
.pill i{font-style:normal}

#light{position:fixed;left:-350px;top:-350px;width:700px;height:700px;border-radius:50%;pointer-events:none;z-index:1;background:radial-gradient(circle,rgba(232,228,218,.05),transparent 60%);will-change:transform}
body::after{content:"";position:fixed;inset:0;pointer-events:none;z-index:2;opacity:.05;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160'%3E%3Cfilter id='n'%3E%3CfeTurbulence baseFrequency='.85' numOctaves='3'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E")}

/* intro */
.intro{position:fixed;inset:0;z-index:100;background:var(--bg);display:grid;place-items:center;animation:out .9s 2.4s forwards}
.intro div{width:min(300px,60vw);aspect-ratio:1;position:relative;overflow:hidden;opacity:0;filter:brightness(.2) blur(8px);animation:emb 1.5s .2s forwards;-webkit-mask:radial-gradient(circle,#000 55%,transparent 70%);mask:radial-gradient(circle,#000 55%,transparent 70%)}
.intro div::after{content:"";position:absolute;inset:0;background:linear-gradient(115deg,transparent 40%,rgba(255,255,255,.4) 50%,transparent 60%);background-size:300% 100%;background-position:120% 0;animation:shine 1.2s 1.1s forwards}
@keyframes emb{to{opacity:1;filter:none}}
@keyframes shine{to{background-position:-120% 0}}
@keyframes out{to{opacity:0;visibility:hidden}}

/* header */
header{position:fixed;inset:0 0 auto;z-index:40;transition:background .4s,border-color .4s;border-bottom:1px solid transparent}
header.solid{background:rgba(8,8,8,.88);backdrop-filter:blur(10px);border-color:var(--line)}
.nav{display:grid;grid-template-columns:1fr auto 1fr;align-items:center;height:70px}
.brand{display:flex;align-items:center;gap:12px;font:600 16px Oswald;letter-spacing:.2em}
.brand img{width:46px;height:46px;border-radius:50%;flex:none;filter:brightness(1.35) contrast(1.15);box-shadow:0 0 0 1px rgba(232,228,218,.35),0 0 18px rgba(232,228,218,.12)}
.nav nav{display:flex;gap:34px}
.nav nav a{position:relative;opacity:.75;transition:opacity .3s}
.nav nav a:hover{opacity:1}
.nav nav a::after{content:"";position:absolute;left:0;right:0;bottom:-6px;height:1px;background:var(--ink);transform:scaleX(0);transform-origin:right;transition:transform .4s}
.nav nav a:hover::after{transform:scaleX(1);transform-origin:left}
.tools{display:flex;justify-content:flex-end;align-items:center;gap:20px}
.bi{width:1em;height:1em;fill:currentColor;flex:none;vertical-align:-.125em}
.lang{position:relative;flex:none}
.lbtn{position:relative;display:flex;align-items:center;gap:8px;height:40px;padding:0 12px 0 10px;border-radius:30px;background:var(--glass);-webkit-backdrop-filter:blur(14px);backdrop-filter:blur(14px);border:1px solid var(--glassB);font:500 12.5px Oswald;letter-spacing:.18em;color:var(--ink);transition:background .25s,box-shadow .25s}
.lbtn:hover,.lbtn[aria-expanded=true]{background:var(--glassH);box-shadow:0 0 24px rgba(232,228,218,.12)}
.lbtn::before{content:"";position:absolute;inset:-3px 0}
.flag{display:grid;place-items:center}.flag svg{width:22px;height:15px;border-radius:2px;box-shadow:0 0 0 1px rgba(232,228,218,.35)}
.lbtn .chev{font-size:11.5px;opacity:.7;transition:transform .25s}
.lbtn[aria-expanded=true] .chev{transform:rotate(180deg)}
.lmenu{position:absolute;right:0;top:calc(100% + 10px);min-width:200px;list-style:none;padding:6px;border-radius:14px;background:rgba(16,16,16,.82);-webkit-backdrop-filter:blur(22px) saturate(140%);backdrop-filter:blur(22px) saturate(140%);border:1px solid var(--glassB);box-shadow:0 24px 60px rgba(0,0,0,.55),inset 0 1px 0 rgba(255,255,255,.06);opacity:0;visibility:hidden;transform:translateY(-6px) scale(.98);transform-origin:top right;transition:opacity .2s,transform .2s,visibility 0s .2s;z-index:45}
.lmenu.on{opacity:1;visibility:visible;transform:none;transition-delay:0s}
.lmenu li{display:flex;align-items:center;gap:12px;min-height:44px;padding:0 12px;border-radius:10px;cursor:pointer;font:400 14.5px Oswald;letter-spacing:.04em;text-transform:none;color:var(--mid);transition:background .2s,color .2s}
.lmenu li:hover,.lmenu li:focus{background:var(--glass);color:var(--ink);outline:none}
.lmenu li[aria-selected=true]{color:var(--ink)}
.lmenu li .ok{margin-left:auto;font-size:14.5px;opacity:0}.lmenu li[aria-selected=true] .ok{opacity:1}
.bag{display:flex;align-items:center;gap:9px}.bag .bi{font-size:18px}
.badge{display:grid;place-items:center;min-width:20px;height:20px;padding:0 6px;border-radius:10px;background:var(--ink);color:#0b0b0b;font:600 11.5px Oswald;letter-spacing:0}
@media(max-width:560px){.btxt{display:none}.lcode{display:none}.lbtn{padding:0 10px}}
.burger .bi{font-size:24px}
.nav nav a{display:inline-flex;align-items:center;gap:8px}.nav nav a .bi{font-size:14.5px;opacity:.7}
.sech h2 .bi,.tl .bi{font-size:14.5px;margin-right:2px;opacity:.85}
.tl{display:inline-flex;align-items:center;gap:10px}
.custom p.cap .bi{margin-right:8px}
.feat li i .bi{font-size:18px;color:var(--ink);opacity:.85}
.steps li .bi{font-size:16px;color:var(--ink);margin-top:2px}
.pill i .bi{font-size:14px}
.snav .bi{font-size:16px}
.foot .links a{gap:10px}.foot .links .bi{font-size:16px}.fl{display:inline-flex;align-items:center;gap:8px;min-height:44px}
.wa .bi{width:24px;height:24px}
.x .bi{font-size:18px}
.card .add .bi{font-size:17px}
.qty .bi{font-size:14.5px}
.pay label .bi{font-size:18px;color:var(--ink);margin-top:1px}
.toast{display:flex;align-items:center;gap:10px}.toast .bi{font-size:16px}
.empty .big{font-size:34px;opacity:.4;margin-bottom:14px}
.bag,.brand span,.nav nav a{white-space:nowrap}
.tools{flex-wrap:nowrap}
.bag{min-height:44px}
#cnt.pop{display:inline-block;animation:pop .5s}
@keyframes pop{50%{transform:scale(1.8)}}
.burger{display:none;width:44px;height:44px}
@media(max-width:1200px){.nav{grid-template-columns:1fr auto}.nav nav{display:none}.burger{display:grid;place-items:center}
 .nav nav.open{display:flex;flex-direction:column;gap:0;position:absolute;top:70px;left:0;right:0;background:var(--bg);border-bottom:1px solid var(--line)}
 .nav nav.open a{padding:18px 24px;border-top:1px solid var(--line);font-size:14.5px}
 .nav nav.open{max-height:calc(100svh - 70px);overflow:auto}}
@media(max-width:560px){.brand span{display:none}}

/* hero */
.hero::before,.hero::after{content:"";position:absolute;inset:-20%;pointer-events:none;z-index:2;background:radial-gradient(40% 30% at 30% 60%,rgba(232,228,218,.05),transparent 70%),radial-gradient(35% 25% at 70% 40%,rgba(232,228,218,.045),transparent 70%);filter:blur(30px);animation:fog 26s ease-in-out infinite alternate}
.hero::after{animation-duration:34s;animation-direction:alternate-reverse;opacity:.7}
@keyframes fog{to{transform:translate(8%,-4%) scale(1.15)}}
.hero{position:relative;min-height:100svh;display:grid;grid-template-columns:1.05fr 1fr;align-items:center;padding:90px 0 50px;overflow:hidden;border-bottom:1px solid var(--line)}
.hero .txt{padding-left:max(24px,calc((100vw - 1280px)/2 + 24px));position:relative;z-index:3}
.hero h1{font:600 clamp(40px,6vw,88px)/1.02 Oswald;letter-spacing:.02em;margin:26px 0 18px;color:#e3dfd5;text-transform:uppercase;text-shadow:0 0 40px rgba(232,228,218,.08)}
.hero h1 .ln{display:block;overflow:hidden}
.hero h1 .ln span{display:inline-block;transform:translateY(110%);animation:rise 1.1s cubic-bezier(.2,.8,.2,1) forwards}
@keyframes rise{to{transform:none}}
.hero .sub{font:400 13.5px Oswald;letter-spacing:.3em;color:var(--mid);text-transform:uppercase}
.fade{opacity:0;animation:fin 1.2s forwards}
@keyframes fin{to{opacity:1}}
.barcode{display:flex;align-items:flex-end;gap:2px;height:30px;margin:46px 0 8px}
.barcode i{background:var(--ink);opacity:.8;height:100%}
.visual{position:relative;height:100%;min-height:520px;container-type:size}
.visual{z-index:3}
.visual .logo{position:absolute;inset:6%;width:88%;height:88%;max-width:none;object-fit:contain;display:block;animation:breathe 8s ease-in-out infinite}
@keyframes breathe{50%{transform:scale(1.025)}}
.visual svg{position:absolute;inset:0;width:100%;height:100%;overflow:visible;pointer-events:none}
.orbit{fill:none;stroke:rgba(232,228,218,.5);stroke-width:1;stroke-dasharray:3000;stroke-dashoffset:3000;animation:draw 3s 3s cubic-bezier(.6,0,.2,1) forwards}
@keyframes draw{to{stroke-dashoffset:0}}
.side{position:absolute;right:24px;top:110px;bottom:100px;display:flex;flex-direction:column;justify-content:space-between;align-items:flex-end;text-align:right;z-index:3}
.side .vline{width:1px;flex:1;max-height:160px;background:linear-gradient(var(--line),transparent);margin:14px 0}
.side p{line-height:2.1}
.corner{position:absolute;width:18px;height:18px;border-color:var(--mid);border-style:solid;opacity:.6}
@media(max-width:860px){.hero{grid-template-columns:1fr;padding-top:80px;text-align:left}.visual{min-height:0;height:auto;aspect-ratio:1;order:-1;margin:0 auto;width:min(100% - 20px,460px)}.hero .txt{padding:0 24px}.side{display:none}}

/* trio */
.grid3{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));border-bottom:1px solid var(--line)}
.grid3>div{padding:34px 28px;border-left:1px solid var(--line);position:relative;min-height:330px;display:flex;flex-direction:column;overflow:hidden}
.grid3>div:first-child{border-left:0}
@media(max-width:860px){.grid3{grid-template-columns:1fr}.grid3>div{border-left:0;border-top:1px solid var(--line);min-height:250px}}
.ttl{display:flex;justify-content:space-between;align-items:center;margin-bottom:22px}
.ttl::after{content:"+";font-size:14px;color:var(--mid)}
.grid3 p{color:var(--mid);max-width:30ch}
.grid3 .bottom{margin-top:auto;padding-top:26px}
.grid3 .bgimg{position:absolute;inset:0;background-size:cover;background-position:center;opacity:.38;filter:grayscale(.2);transition:opacity .8s,transform 1.6s,filter .8s;z-index:-1;-webkit-mask:linear-gradient(90deg,transparent 15%,#000 70%);mask:linear-gradient(90deg,transparent 15%,#000 70%)}
.grid3>div{isolation:isolate}
.grid3>div:hover .bgimg{opacity:.6;transform:scale(1.06);filter:grayscale(.3)}
.cols{list-style:none;display:grid;gap:2px}
.cols a{display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px solid var(--line);color:var(--mid);transition:color .3s,padding .3s}
.cols a:hover{color:var(--ink);padding-left:8px}
.globe{position:absolute;right:-70px;top:30px;width:300px;aspect-ratio:6/5;z-index:-1;opacity:.85;background:url(img/st/obsidian.webp) center/cover;-webkit-mask:radial-gradient(closest-side,#000 50%,transparent 100%);mask:radial-gradient(closest-side,#000 50%,transparent 100%);transition:transform 1.2s}
.grid3>div:hover .globe{transform:rotate(30deg) scale(1.05)}

/* sections */
.sec{border-bottom:1px solid var(--line);padding:26px 0 60px}
.sech{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px;padding:6px 0 26px}
.sech h2{font:500 12.5px Oswald;letter-spacing:.22em;text-transform:uppercase;display:flex;gap:10px}
.sech h2::after{content:"+";color:var(--mid)}
.big{text-transform:uppercase;font:600 clamp(28px,4vw,52px)/1.05 Oswald;margin:4px 0 30px;letter-spacing:.02em}
.tabs{display:flex;gap:8px;flex-wrap:wrap}
.tabs button{opacity:.6;min-height:44px;padding:0 16px;border-radius:30px;transition:opacity .3s,background .4s,box-shadow .4s}
.tabs button[aria-pressed=true]{opacity:1;background:var(--glassH);border-color:rgba(232,228,218,.4)}

.drops{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,220px),1fr));gap:18px}
@media(max-width:600px){.drops{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}}
.card{cursor:pointer;position:relative}
.card .ph{aspect-ratio:6/5;overflow:hidden;background:#000;position:relative;border:1px solid var(--line)}
.card .ph img{width:100%;height:100%;object-fit:cover;transform:scale(1.02);transition:filter .7s,transform 1.2s cubic-bezier(.2,.8,.2,1)}
.card:hover .ph img,.card:focus-visible .ph img{filter:brightness(1.08);transform:scale(1.09)}
.card .ph::before{content:"";position:absolute;inset:0 0 auto;height:24%;background:linear-gradient(#000,transparent);z-index:1;pointer-events:none}
.card .ph::after{content:"";position:absolute;inset:0;background:linear-gradient(115deg,transparent 42%,rgba(255,255,255,.12) 50%,transparent 58%);background-size:300% 100%;background-position:130% 0;transition:background-position 1.1s}
.card:hover .ph::after{background-position:-130% 0}
.card .add{position:absolute;right:10px;bottom:10px;width:44px;height:44px;border-radius:50%;display:grid;place-items:center;font-size:18px;opacity:0;transform:translateY(8px);transition:.4s;z-index:2}
.card:hover .add,.card:focus-within .add{opacity:1;transform:none}
@media(hover:none){.card .add{opacity:1;transform:none}}
.card h3{font:500 12.5px/1.5 Oswald;letter-spacing:.16em;text-transform:uppercase;margin-top:12px}
.card .pr{color:var(--mid);font-size:13.5px;letter-spacing:.1em}
.card.hide{display:none}

.rv{opacity:0;transform:translateY(30px);transition:opacity 1s,transform 1s cubic-bezier(.2,.8,.2,1)}
.rv.in{opacity:1;transform:none}
.lineIn{position:relative}
.lineIn::before{content:"";position:absolute;left:0;right:0;top:0;height:1px;background:var(--ink);opacity:.5;transform:scaleX(0);transform-origin:left;transition:transform 1.6s cubic-bezier(.6,0,.2,1)}
.lineIn.in::before{transform:scaleX(1)}

/* stones */
.stones{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px}
@media(max-width:1100px){.stones{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:760px){.stones{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;gap:12px;padding-bottom:10px;scrollbar-width:none}.stones::-webkit-scrollbar{display:none}.stone{flex:0 0 80%;scroll-snap-align:center}}
.stone{position:relative;border:1px solid var(--line);background:linear-gradient(#121212,#0b0b0b);text-align:center;padding:0 0 22px;overflow:hidden;transition:opacity 1s,border-color .5s,transform .8s cubic-bezier(.2,.8,.2,1),box-shadow .6s}
.stone.has{cursor:pointer}
.stone.has:focus-visible{outline:1px solid var(--ink);outline-offset:4px}
.stone:hover{border-color:rgba(232,228,218,.35);transform:translateY(-6px);box-shadow:0 24px 60px rgba(0,0,0,.6)}
.simg{position:relative;aspect-ratio:6/5;overflow:hidden}
.simg img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform 1.4s cubic-bezier(.2,.8,.2,1),opacity .8s}
.simg img.alt{opacity:0}
.stone:hover .simg img{transform:scale(1.08)}
.stone:hover .simg img.alt{opacity:1}
.simg::after{content:"";position:absolute;inset:0;background:linear-gradient(115deg,transparent 42%,rgba(255,255,255,.1) 50%,transparent 58%);background-size:300% 100%;background-position:130% 0;transition:background-position 1.2s}
.stone:hover .simg::after{background-position:-130% 0}
.stone h3{font:600 clamp(20px,1.9vw,26px) Oswald;letter-spacing:.06em;margin-top:4px;padding:0 14px}
.stone em{display:block;font:300 18px Oswald;color:#cfcabe;margin-top:2px}
.orn{display:flex;align-items:center;justify-content:center;gap:8px;margin:16px auto 8px;width:70%;color:var(--mid);font-size:7px}
.orn::before,.orn::after{content:"";flex:1;height:1px;background:linear-gradient(90deg,transparent,rgba(232,228,218,.4))}
.orn::after{transform:scaleX(-1)}
.stone .mh{font:500 11.5px Oswald;letter-spacing:.24em;color:var(--mid)}
.stone ul{list-style:none;margin:8px 0 14px;font:500 16px/1.45 Oswald;color:var(--ink)}
.sfoot{display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:10px;margin:0 16px;padding-top:12px;border-top:1px solid var(--line);font:500 10.5px Oswald;letter-spacing:.12em;text-transform:uppercase;color:var(--mid)}
.sfoot{font-size:11.5px}
.sfoot i{width:1px;height:16px;background:var(--line)}
.sfoot span:first-child{text-align:right}.sfoot span:last-child{text-align:left}
.snav{display:none;gap:8px;justify-content:flex-end;margin-top:10px}
.snav button{width:44px;height:44px;border-radius:50%}
@media(max-width:760px){.snav{display:flex}}
.note{margin-top:16px;font-size:13.5px;color:var(--dim)}

/* zodiac */
.zwrap{display:grid;grid-template-columns:1fr 1fr;border:1px solid var(--line)}
@media(max-width:860px){.zwrap{grid-template-columns:1fr}}
.zgrid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr))}
.zgrid button{min-height:86px;border-right:1px solid var(--line);border-bottom:1px solid var(--line);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px;transition:background .4s,color .4s}
.zgrid button span{font:22px/1 serif}
.zgrid button small{font-size:11.5px;letter-spacing:.16em;text-transform:uppercase;color:var(--mid)}
.zgrid button{transition:background .4s,box-shadow .4s}
.zgrid button:hover{background:var(--glass)}
.zgrid button[aria-pressed=true]{background:var(--glassH);box-shadow:inset 0 0 30px rgba(232,228,218,.12);-webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px)}
.zgrid button[aria-pressed=true] small{color:var(--ink)}
.zres{padding:34px;display:flex;flex-direction:column;justify-content:center;position:relative;overflow:hidden;min-height:300px}
.zorb{position:absolute;right:-50px;top:50%;width:min(340px,70%);aspect-ratio:6/5;transform:translateY(-50%);background:center/cover no-repeat;opacity:.9;-webkit-mask:radial-gradient(closest-side,#000 55%,transparent 100%);mask:radial-gradient(closest-side,#000 55%,transparent 100%)}
.zres.go .zorb{animation:orb 1.2s cubic-bezier(.2,1.2,.3,1)}
@keyframes orb{from{transform:translateY(-50%) scale(.3) rotate(-120deg);opacity:0}}
.zt{position:relative;max-width:68%}
.zres.go .zt>*{animation:upf .8s both}
.zres.go .zt>*:nth-child(2){animation-delay:.08s}.zres.go .zt>*:nth-child(3){animation-delay:.16s}.zres.go .zt>*:nth-child(4){animation-delay:.24s}
@keyframes upf{from{opacity:0;transform:translateY(16px)}}
.zt h3{font:600 clamp(26px,3.4vw,40px) Oswald;margin:10px 0 6px}
.zt ul{list-style:none;color:var(--mid);margin:10px 0 22px}

/* custom */
.custom{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));border:1px solid var(--line)}
.custom>*{padding:30px 26px;border-left:1px solid var(--line)}
.custom>:first-child{border-left:0}
@media(max-width:1180px) and (min-width:901px){.custom{grid-template-columns:1fr 1fr}.custom>:last-child{grid-column:1/-1;border-left:0;border-top:1px solid var(--line)}}
@media(max-width:900px){.custom{grid-template-columns:1fr}.custom>*{border-left:0;border-top:1px solid var(--line)}.custom>:first-child{border-top:0}}
.plate{aspect-ratio:16/10;border-radius:4px;background:linear-gradient(135deg,#e8cf86,#9c7628 40%,#f6e4a6 55%,#7d5c1d);box-shadow:inset 0 0 0 1px rgba(255,236,170,.35);display:grid;place-items:center;position:relative;overflow:hidden;margin-bottom:18px}
.plate::after{content:"";position:absolute;inset:0;background:linear-gradient(115deg,transparent 35%,rgba(255,255,255,.5) 50%,transparent 65%);background-size:300% 100%;animation:sheen 4s infinite}
@keyframes sheen{from{background-position:130% 0}60%,to{background-position:-130% 0}}
.plate b{font:600 clamp(20px,2.6vw,30px) Oswald;color:#3b2a0c;letter-spacing:.1em;text-shadow:0 1px 0 rgba(255,240,190,.55),0 -1px 0 rgba(60,40,5,.35);padding:10px;text-align:center;overflow-wrap:anywhere}
label{display:block;font-size:11.5px;letter-spacing:.2em;text-transform:uppercase;color:var(--mid);margin:16px 0 6px}
input,textarea{width:100%;background:transparent;border:0;border-bottom:1px solid var(--line);color:var(--ink);font:16px Oswald,sans-serif;padding:10px 0;min-height:44px;border-radius:0}
input:focus,textarea:focus{outline:none;border-color:var(--ink)}
.feat li{list-style:none;padding:14px 0;border-bottom:1px solid var(--line);display:flex;gap:14px}
.feat li b{font-weight:500;display:block;font-size:13.5px;letter-spacing:.16em;text-transform:uppercase}
.feat li span{color:var(--mid);font-size:14.5px}
.feat li i{font-style:normal;color:var(--dim);font-size:12.5px;padding-top:2px}

/* info band */
.band{display:grid;grid-template-columns:1fr 1.3fr 1fr;border-bottom:1px solid var(--line)}
.band>div{padding:30px 26px;border-left:1px solid var(--line)}
.band>div:first-child{border-left:0}
@media(max-width:900px){.band{grid-template-columns:1fr}.band>div{border-left:0;border-top:1px solid var(--line)}}
.steps{list-style:none;counter-reset:s}
.steps li{display:grid;grid-template-columns:40px 1fr;padding:10px 0;border-bottom:1px solid var(--line);color:var(--mid);font-size:14.5px}

.sw{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:8px;margin-top:8px}
.sw img{width:100%;aspect-ratio:1;object-fit:cover;border-radius:50%;border:1px solid var(--line);transition:transform .6s}
.sw div:hover img{transform:scale(1.12) rotate(8deg)}
.sw small{text-align:center}

.sw small{display:block;font-size:11.5px;letter-spacing:.1em;color:var(--dim);margin-top:6px}

footer{padding:34px 0 50px}
.foot{display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:30px}
@media(max-width:900px){.foot{grid-template-columns:1fr;text-align:center;justify-items:center}}
.foot .mark{font:600 clamp(26px,3.6vw,42px) Oswald;letter-spacing:.18em;text-align:center}
.foot .r{justify-self:end;text-align:right}
@media(max-width:760px){.foot .r{justify-self:center;text-align:center}}
.foot .links{display:flex;gap:22px;flex-wrap:wrap}

/* drawer & modal */
.veil{position:fixed;inset:0;background:rgba(0,0,0,.45);-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px);z-index:60;opacity:0;visibility:hidden;transition:.4s}
.veil.on{opacity:1;visibility:visible}
.drawer{position:fixed;top:0;right:0;bottom:0;width:min(440px,100%);background:rgba(14,14,14,.72);-webkit-backdrop-filter:blur(24px);backdrop-filter:blur(24px);border-left:1px solid var(--line);z-index:70;transform:translateX(100%);transition:transform .55s cubic-bezier(.7,0,.2,1),visibility 0s .55s;visibility:hidden;display:flex;flex-direction:column}
.drawer.on{transform:none;visibility:visible;transition-delay:0s}
.dh{display:flex;justify-content:space-between;align-items:center;padding:12px 24px;border-bottom:1px solid var(--line)}
.x{width:44px;height:44px;font-size:24px;font-weight:300}
.dbody{flex:1;overflow:auto;padding:6px 24px 24px}
.item{display:grid;grid-template-columns:64px 1fr auto;gap:14px;align-items:center;padding:14px 0;border-bottom:1px solid var(--line)}
.item img{width:64px;aspect-ratio:6/5;object-fit:cover}
.item h4{font:500 12.5px/1.5 Oswald;letter-spacing:.14em;text-transform:uppercase}
.qty{display:flex;align-items:center;border:1px solid var(--line);border-radius:30px}
.qty button{width:44px;height:44px}
.empty{padding:70px 0;text-align:center;color:var(--mid)}
.total{display:flex;justify-content:space-between;align-items:baseline;padding:20px 0 6px;font:600 20px Oswald}
.pay{display:grid;gap:8px;margin-top:4px}
.pay label{display:flex;gap:12px;align-items:flex-start;border:1px solid var(--line);padding:12px;margin:0;cursor:pointer;color:var(--ink);font-size:13.5px;letter-spacing:.04em;text-transform:none}
.pay input{width:auto;min-height:0;margin-top:3px}
.wide{width:100%;margin-top:22px;justify-content:space-between}
.modal{position:fixed;inset:0;z-index:70;display:grid;place-items:center;padding:16px;pointer-events:none}
.mbox{background:rgba(14,14,14,.75);-webkit-backdrop-filter:blur(24px);backdrop-filter:blur(24px);border:1px solid var(--line);width:min(980px,100%);max-height:92vh;overflow:auto;display:grid;grid-template-columns:1fr 1fr;opacity:0;visibility:hidden;transform:translateY(30px);transition:.5s cubic-bezier(.2,.8,.2,1);position:relative}
.modal.on{pointer-events:auto}.modal.on .mbox{opacity:1;visibility:visible;transform:none}
@media(max-width:760px){.mbox{grid-template-columns:1fr;max-height:88vh}.mbox>img{height:auto;max-height:44vh}.mtext{padding:24px 20px}.mtext h3{font-size:23px}}
.mbox>img{width:100%;height:100%;object-fit:cover}
.mtext{padding:34px 30px}
.mtext h3{font:600 28px/1.1 Oswald;margin:12px 0 4px}
.mtext .sub{font:300 19px Oswald;color:var(--mid)}
.mtext ul{list-style:none;margin:10px 0 16px}
.mtext li{padding:9px 0;border-bottom:1px solid var(--line);font-size:14.5px;color:var(--mid)}
.mtext li::before{content:"✦";margin-right:12px;font-size:10.5px;color:var(--ink)}
.mbox .x{position:absolute;top:6px;right:6px;background:rgba(8,8,8,.7);border-radius:50%}
.toast{position:fixed;left:50%;bottom:24px;pointer-events:none;max-width:calc(100% - 120px);text-align:center;transform:translate(-50%,140px);color:var(--ink);border-radius:30px;padding:13px 22px;z-index:90;font-size:12.5px;letter-spacing:.18em;text-transform:uppercase;opacity:0;transition:transform .5s cubic-bezier(.2,1.4,.4,1),opacity .3s}
.toast.on{transform:translate(-50%,0);opacity:1}
.wa{position:fixed;right:18px;bottom:18px;z-index:50;width:52px;height:52px;border-radius:50%;display:grid;place-items:center}
.wa::before{content:"";position:absolute;inset:-1px;border-radius:50%;border:1px solid rgba(232,228,218,.4);animation:ping 2.6s infinite}
@keyframes ping{to{transform:scale(1.6);opacity:0}}
.wa svg{width:24px;fill:var(--ink)}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important}.rv,.fade{opacity:1;transform:none}.hero h1 .ln span{transform:none}.orbit{stroke-dashoffset:0}.intro{display:none}}
@media(max-width:760px){body{font-size:16px;font-weight:400}.feat li span,.steps li,.mtext li,.pay label,.card .pr,.grid3 p:not(.cap),.band p.mid,.custom p.mid:not(.cap){font-size:16px!important}.note{font-size:14.5px}}
.links a{display:inline-flex;align-items:center;min-height:44px}
.sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}
.sk{aspect-ratio:6/5;border:1px solid var(--line);background:linear-gradient(100deg,#0d0d0d 30%,#171717 50%,#0d0d0d 70%) 0 0/300% 100%;animation:sk 1.4s linear infinite}
@keyframes sk{to{background-position:-150% 0}}
.mzoom{position:relative;cursor:zoom-in;overflow:hidden}.mzoom{aspect-ratio:4/5}.mzoom img{width:100%;height:100%;object-fit:cover;object-position:center 85%;display:block}
.mzoom .zi{position:absolute;right:12px;bottom:12px;width:40px;height:40px;border-radius:50%;display:grid;place-items:center;background:var(--glass);-webkit-backdrop-filter:blur(14px);backdrop-filter:blur(14px);border:1px solid var(--glassB);color:var(--ink);font-size:15px;pointer-events:none}
@media(max-width:760px){.mzoom{max-height:44vh}.mzoom img{object-position:center 85%}}
.simg{cursor:zoom-in}
.lb{position:fixed;inset:0;z-index:95;background:rgba(5,5,5,.94);-webkit-backdrop-filter:blur(10px);backdrop-filter:blur(10px);display:flex;align-items:center;justify-content:center;opacity:0;transition:opacity .25s}
.lb[hidden]{display:none!important}
.lb.on{opacity:1}
.lbs{width:100%;height:100%;overflow:auto;display:flex;align-items:center;justify-content:center;touch-action:pinch-zoom pan-x pan-y;-webkit-overflow-scrolling:touch}
.lbs img{max-width:100%;max-height:100%;object-fit:contain;cursor:zoom-in;transition:transform .25s;user-select:none;-webkit-user-drag:none}
.lbs.z{display:block}.lbs.z img{max-width:none;max-height:none;width:200%;cursor:zoom-out}
@media(min-width:761px){.lbs{padding:40px}.lbs.z{padding:0}}
.lbx{position:fixed;top:14px;right:14px;z-index:2;border-radius:50%;background:var(--glass);-webkit-backdrop-filter:blur(14px);backdrop-filter:blur(14px);border:1px solid var(--glassB);color:var(--ink)}
.lbh{position:fixed;bottom:16px;left:0;right:0;text-align:center;pointer-events:none;font-size:11px}
.smoke{position:fixed;inset:0;width:100%;height:100%;pointer-events:none;z-index:0;opacity:0;transition:opacity 2.5s}.smoke.on{opacity:1}
.hero,.grid3,.sec,.band,footer{position:relative;z-index:1}
</style>
<script type="application/ld+json">{"@context": "https://schema.org", "@type": "Store", "@id": "https://blackstyle.az/#store", "name": "Black Style", "url": "https://blackstyle.az/", "logo": "https://blackstyle.az/img/logo.jpg", "image": "https://blackstyle.az/img/og.jpg", "description": "Təbii daşdan əl işi qolbaqlar, təsbehlər və kulonlar, 925 gümüş. Bakı.", "slogan": "Xarizma. Cəsarət. Güc. Tərz.", "telephone": "+<?=$wa?>", "priceRange": <?=json_encode((string)($C->priceRange ?? ''), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG)?>, "currenciesAccepted": "AZN", "paymentAccepted": "Cash, Credit Card", "address": {"@type": "PostalAddress", "addressLocality": "Bakı", "addressCountry": "AZ"}, "areaServed": {"@type": "City", "name": "Bakı"}, "sameAs": ["https://instagram.com/<?=$ig?>"], "contactPoint": {"@type": "ContactPoint", "telephone": "+<?=$wa?>", "contactType": "sales", "availableLanguage": ["az", "ru"]}}</script>
</head>
<body>
<!-- Bootstrap Icons v1.13.2, MIT License, https://icons.getbootstrap.com -->
<svg xmlns="http://www.w3.org/2000/svg" style="display:none"><symbol id="i-bag" viewBox="0 0 16 16"><path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4zM2 5h12v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1z"/></symbol><symbol id="i-bag-plus" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M8 7.5a.5.5 0 0 1 .5.5v1.5H10a.5.5 0 0 1 0 1H8.5V12a.5.5 0 0 1-1 0v-1.5H6a.5.5 0 0 1 0-1h1.5V8a.5.5 0 0 1 .5-.5"/>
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
  <a href="#katalog"><svg class="bi" aria-hidden="true"><use href="#i-shop"/></svg><span data-t="nShop"><?=tx('nShop')?></span></a><a href="#daslar"><svg class="bi" aria-hidden="true"><use href="#i-gem"/></svg><span data-t="nStones"><?=tx('nStones')?></span></a><a href="#burc"><svg class="bi" aria-hidden="true"><use href="#i-stars"/></svg><span data-t="nZod"><?=tx('nZod')?></span></a><a href="#ozel"><svg class="bi" aria-hidden="true"><use href="#i-vector-pen"/></svg><span data-t="nCustom"><?=tx('nCustom')?></span></a><a href="#elaqe"><svg class="bi" aria-hidden="true"><use href="#i-telephone"/></svg><span data-t="nCont"><?=tx('nCont')?></span></a>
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
  </form>
 </div>
</aside>
<div class="modal" id="modal" aria-hidden="true"><div class="mbox" role="dialog" aria-modal="true" id="mbox"></div></div>
<div class="lb" id="lb" role="dialog" aria-modal="true" aria-label="Şəkil" hidden><button class="x lbx" id="lbx" aria-label="Bağla"><svg class="bi" aria-hidden="true"><use href="#i-x-lg"/></svg></button><div class="lbs" id="lbs"><img id="lbimg" alt=""></div><p class="lbh cap mid" id="lbh"></p></div>
<div class="toast" id="toast" role="status"></div>

<script>
{
const SITE=<?=json_encode($S, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP)?>;
const WA=String(SITE.contact.wa||'').replace(/\D/g,'');
const ST={};for(const [k,s] of Object.entries(SITE.stones||{}))ST[k]={img:s.img,alt:s.alt,poster:s.poster,az:[s.az.name,s.az.sub,(s.az.m||[]).filter(Boolean),s.az.zod],ru:[s.ru.name,s.ru.sub,(s.ru.m||[]).filter(Boolean),s.ru.zod]};
let P=[];
const Z=(SITE.zodiac||[]).map(z=>[z.sym,z.az,z.ru,(z.st||[]).filter(k=>ST[k])]);
const T=SITE.t;
let L='az',cart=[],filter='all',zSel=-1,firstRun=true;
try{L=localStorage.getItem('bs-lang')||'az';cart=JSON.parse(localStorage.getItem('bs-cart')||'[]')}catch(e){}
const $=s=>document.querySelector(s),$$=s=>[...document.querySelectorAll(s)],t=k=>T[L][k];
const ic=(n,c='')=>`<svg class="bi${c?' '+c:''}" aria-hidden="true"><use href="#i-${n}"/></svg>`;
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>'&#'+c.charCodeAt(0)+';');
const grad=c=>`radial-gradient(circle at 35% 30%,${c[0]},${c[1]} 55%,${c[2]})`;
const still=matchMedia('(prefers-reduced-motion:reduce)').matches;

/* barcode */
$('#barcode').innerHTML=Array.from({length:46},(_,i)=>`<i style="width:${[1,1,2,1,3,1,2][(i*7)%7]}px;opacity:${i%5?.85:.4}"></i>`).join('');

/* pointer parallax */
let tx=0,ty=0,cx=0,cy=0;
const light=$('#light');let lx=innerWidth/2,ly=innerHeight*.3,llx=lx,lly=ly;
addEventListener('pointermove',e=>{lx=e.clientX;ly=e.clientY;tx=(e.clientX/innerWidth-.5);ty=(e.clientY/innerHeight-.5)});
function frame(){
 cx+=(tx-cx)*.05;cy+=(ty-cy)*.05;
 $('#visual .logo').style.translate=`${cx*-14}px ${cy*-14}px`;
 llx+=(lx-llx)*.1;lly+=(ly-lly)*.1;light.style.transform=`translate3d(${llx}px,${lly}px,0)`;
 if(!still)requestAnimationFrame(frame)}
frame();
addEventListener('scroll',()=>{$('#hdr').classList.toggle('solid',scrollY>30);$('#visual').style.transform=`translate3d(0,${Math.min(scrollY,1000)*.15}px,0)`},{passive:true});


/* hero logo: pause offscreen, resume on return */
if('IntersectionObserver' in window){const hl=$('#visual .logo');new IntersectionObserver(([e])=>{hl.style.animationPlayState=e.isIntersecting?'running':'paused'}).observe($('.hero'))}

/* smoke */
(()=>{const cv=$('#smoke'),hero=$('.hero');if(!cv||!cv.getContext)return;const cx=cv.getContext('2d');
 const mob=matchMedia('(max-width:760px)').matches,N=mob?14:26,dpr=.5;
 // soft puff sprites, drawn once
 const sprite=(sz,seed)=>{const c=document.createElement('canvas');c.width=c.height=sz;const g=c.getContext('2d');let r=seed;const rnd=()=>(r=(r*9301+49297)%233280)/233280;
  for(let i=0;i<40;i++){const x=sz/2+(rnd()-.5)*sz*.55,y=sz/2+(rnd()-.5)*sz*.3,rad=sz*(.06+rnd()*.16),gr=g.createRadialGradient(x,y,0,x,y,rad);
   gr.addColorStop(0,'rgba(232,228,218,.10)');gr.addColorStop(1,'rgba(232,228,218,0)');g.fillStyle=gr;g.beginPath();g.arc(x,y,rad,0,7);g.fill()}return c};
 const SP=[sprite(256,7),sprite(256,31),sprite(256,77)];
 let W=0,H=0,P=[],run=false,raf=0,last=0;
 const size=()=>{W=innerWidth;H=innerHeight;cv.width=W*dpr;cv.height=H*dpr;cx.setTransform(dpr,0,0,dpr,0,0)};
 const spawn=(p,init)=>{p.x=W*(mob?.05+Math.random()*.9:.2+Math.random()*.8);p.s0=(mob?110:170)+Math.random()*(mob?110:200);p.y=init?Math.random()*H:H+p.s0*.2;
  p.vy=-H/((mob?13:16)+Math.random()*8);p.vx=(Math.random()-.5)*10;p.r=Math.random()*6.28;p.vr=(Math.random()-.5)*.12;p.life=Math.random()*20;p.img=SP[(Math.random()*3)|0];p.ph=Math.random()*6.28;return p};
 const init=()=>{size();P=Array.from({length:N},()=>spawn({},true))};
 const draw=dt=>{cx.clearRect(0,0,W,H);
  for(const p of P){p.life+=dt;p.y+=p.vy*dt;p.x+=(p.vx+Math.sin(p.life*.5+p.ph)*7)*dt;p.r+=p.vr*dt;
   const g=Math.min(1,Math.max(0,(H-p.y)/H));p.s=p.s0*(1+g*1.3);p.a=Math.min(1,g/.06+.15)*Math.min(1,Math.max(0,(1-g)/.1+.05));if(p.y<-p.s*.25)spawn(p,false);
   cx.save();cx.globalAlpha=p.a*(mob?.18:.22);cx.translate(p.x,p.y);cx.rotate(p.r);cx.drawImage(p.img,-p.s/2,-p.s/2,p.s,p.s);cx.restore()}
  };
 const loop=t=>{const dt=Math.min(.05,(t-last)/1000||0);last=t;draw(dt);if(run)raf=requestAnimationFrame(loop)};
 const start=()=>{if(run||still)return;run=true;last=performance.now();raf=requestAnimationFrame(loop)},stop=()=>{run=false;cancelAnimationFrame(raf)};
 init();if(still){for(let i=0;i<60;i++)draw(.1)}else draw(0);
 setTimeout(()=>cv.classList.add('on'),still?0:2600);
 start();
 document.addEventListener('visibilitychange',()=>document.hidden?stop():start());
 let rt;addEventListener('resize',()=>{clearTimeout(rt);rt=setTimeout(()=>{const w=innerWidth,h=innerHeight;if(w!==W||Math.abs(h-H)>80)init()},200)});
})();

/* reveal */
const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}}),{threshold:.1});
const watch=()=>$$('.rv:not(.in)').forEach(el=>io.observe(el));

/* catalog */
const shown=p=>filter==='all'||p.cat===filter||p.st===filter;
function renderCat(){
 $('#filters').innerHTML=['all','qolbaq','tesbeh','kulon'].map(f=>`<button data-f="${f}" aria-pressed="${f===filter}">${t(f)}</button>`).join('');
 $('#grid').innerHTML=!P.length?'<div class="sk"></div>'.repeat(8):P.map((p,i)=>`<article class="card rv ${shown(p)?'':'hide'}" data-id="${esc(p.id)}" style="transition-delay:${(i%5)*.07}s" tabindex="0">
  <div class="ph"><img src="${esc(p.img)}" alt="${esc(p[L])} · Black Style" width="840" height="700" loading="lazy" decoding="async"><button class="add" data-add="${esc(p.id)}" aria-label="${t('addCart')}">${ic('bag-plus')}</button></div>
  <h3>${esc(p[L])}</h3><div class="pr">${esc(p.p)} AZN</div></article>`).join('');
 const cnt=k=>P.filter(p=>p.cat===k).length;
 $('#colList').innerHTML=['qolbaq','tesbeh','kulon'].map(k=>`<li><a href="#katalog" data-cf="${k}"><span>${t(k)}</span><span>${String(cnt(k)).padStart(2,'0')}</span></a></li>`).join('')+`<li><a href="#ozel"><span>${t('custom')}</span><span>✦</span></a></li>`;
 $('#partN').textContent=`01/${String(P.length).padStart(2,'0')}`;
}
function applyFilter(){$$('#filters button').forEach(x=>x.setAttribute('aria-pressed',x.dataset.f===filter));$$('.card').forEach(c=>c.classList.toggle('hide',!shown(P.find(q=>q.id===c.dataset.id))))}
$('#filters').addEventListener('click',e=>{const b=e.target.closest('[data-f]');if(b){filter=b.dataset.f;applyFilter()}});
$('#colList').addEventListener('click',e=>{const a=e.target.closest('[data-cf]');if(a){filter=a.dataset.cf;applyFilter()}});
$('#grid').addEventListener('click',e=>{const a=e.target.closest('[data-add]');if(a){add(a.dataset.add);return}const c=e.target.closest('.card');if(c)openP(c.dataset.id)});
$('#grid').addEventListener('keydown',e=>{if(e.key==='Enter'&&e.target.classList.contains('card'))openP(e.target.dataset.id)});

/* structured data: products, real prices only */
function productLD(){const base=location.href.split('#')[0].split('?')[0].replace(/index\.html$/,''),el=document.createElement('script');el.type='application/ld+json';
 el.textContent=JSON.stringify({'@context':'https://schema.org','@type':'ItemList','itemListElement':P.map((p,i)=>({'@type':'ListItem',position:i+1,item:{'@type':'Product',name:p.az,description:p.daz||p.az,image:new URL(p.full||p.img,base).href,brand:{'@type':'Brand',name:'Black Style'},category:p.cat,
 offers:{'@type':'Offer',price:String(p.p),priceCurrency:'AZN',availability:'https://schema.org/InStock',url:base+'#katalog',seller:{'@id':base+'#store'}}}}))});document.head.appendChild(el)}

/* stones */
const poster=k=>ST[k].poster||ST[k].img;
function renderStones(){const keys=Object.keys(ST),mh=L==='az'?'ƏNƏNƏVİ MƏNALAR':'ТРАДИЦИОННЫЕ ЗНАЧЕНИЯ';
 $('#slist').innerHTML=keys.map((k,i)=>{const s=ST[k][L],has=P.some(p=>p.st===k);return `<article class="stone rv${has?' has':''}" data-sf="${k}"${has?' tabindex="0" role="link"':''} style="transition-delay:${(i%4)*.07}s"><div class="simg" data-zoom="${poster(k)}" role="button" tabindex="0" aria-label="${s[0]}: ${L==='az'?'posteri aç':'открыть постер'}"><img src="${ST[k].img}" alt="${s[0]} təbii daş" width="720" height="600" loading="lazy" decoding="async">${ST[k].alt?`<img class="alt" src="${ST[k].alt}" alt="" loading="lazy">`:''}</div><h3>${s[0]}</h3><em>${s[1]}</em><div class="orn"><span>◆</span></div><p class="mh">${mh}</p><ul>${s[2].map(m=>`<li>${m}</li>`).join('')}</ul><div class="sfoot"><span>${t('natural')}</span><i></i><span>${t('zodiac')}: ${s[3]}</span></div></article>`}).join('');
 $('#sw').innerHTML=(SITE.palette||[]).filter(k=>ST[k]).map(k=>`<div><img src="${ST[k].img}" alt="" loading="lazy"><small>${ST[k][L][0]}</small></div>`).join('');
 watch();
}
const goStone=c=>{if(c){filter=c.dataset.sf;applyFilter();$('#katalog').scrollIntoView({behavior:still?'auto':'smooth'})}};
$('#slist').addEventListener('click',e=>{if(e.target.closest('[data-zoom]'))return;goStone(e.target.closest('.stone.has'))});
$('#slist').addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' '){const c=e.target.closest('.stone.has');if(c){e.preventDefault();goStone(c)}}});
$('#sPrev').onclick=()=>$('#slist').scrollBy({left:-$('#slist').clientWidth*.8,behavior:'smooth'});
$('#sNext').onclick=()=>$('#slist').scrollBy({left:$('#slist').clientWidth*.8,behavior:'smooth'});

/* zodiac */
function renderZ(){$('#zgrid').innerHTML=Z.map((z,i)=>`<button data-z="${i}" aria-pressed="${i===zSel}"><span>${z[0]}&#xFE0E;</span><small>${L==='az'?z[1]:z[2]}</small></button>`).join('');if(zSel>=0)showZ(zSel,false)}
function showZ(i,anim=true){zSel=i;const z=Z[i],box=$('#zres'),nm=`${z[0]}&#xFE0E; ${L==='az'?z[1]:z[2]}`,k=z[3][0];
 $$('#zgrid button').forEach(b=>b.setAttribute('aria-pressed',+b.dataset.z===i));
 if(!k){$('#zorb').style.backgroundImage='radial-gradient(circle at 35% 30%,#555,#0a0a0a)';$('#zt').innerHTML=`<p class="cap mid">${nm}</p><h3>BLACK STYLE</h3><ul><li>${t('noStone')}</li></ul><a class="arrow cap" href="#ozel">${t('customOrder')}</a>`}
 else{const s=ST[k][L],more=z[3].slice(1).map(o=>ST[o][L][0]);$('#zorb').style.backgroundImage=`url(${ST[k].img})`;
  $('#zt').innerHTML=`<p class="cap mid">${nm} · ${t('yourStone')}</p><h3>${s[0]}</h3><ul>${s[2].map(m=>`<li>✦ ${m}</li>`).join('')}${more.length?`<li style="margin-top:8px">+ ${more.join(', ')}</li>`:''}</ul>`+
  (P.some(p=>p.st===k)?`<a class="arrow cap" href="#katalog" data-zf="${k}">${t('seeProd')}</a>`:`<a class="arrow cap" href="#ozel">${t('customOrder')}</a>`)}
 if(anim){box.classList.remove('go');void box.offsetWidth;box.classList.add('go')}}
$('#zgrid').addEventListener('click',e=>{const b=e.target.closest('[data-z]');if(b)showZ(+b.dataset.z)});
$('#zres').addEventListener('click',e=>{const a=e.target.closest('[data-zf]');if(a){filter=a.dataset.zf;applyFilter()}});

function renderMisc(){
 $('#feat').innerHTML=t('feat').map((f,i)=>`<li><i>${ic(['hand-index-thumb','palette','pen','gift'][i])}</i><div><b>${f[0]}</b><span>${f[1]}</span></div></li>`).join('');
 $('#steps').innerHTML=t('steps').map((s,i)=>`<li>${ic(['hand-index-thumb','whatsapp','tools','truck'][i])}<span>${s}</span></li>`).join('');
 $('#sideList').innerHTML=t('side').join('<br>');
 $('#h1').innerHTML=`<span class="sr">${t('seoH1')} </span>`+t('h1').map((w,i)=>`<span class="ln"><span style="animation-delay:${firstRun?2.9+i*.15:i*.1}s">${w}</span></span>`).join('');
}

/* modal */
const modal=$('#modal'),veil=$('#veil');
function openP(id){const p=P.find(q=>q.id===id);if(!p)return;const s=p.st&&ST[p.st]?ST[p.st][L]:null,ms=s?s[2]:((p.m&&p.m[L])||[]).filter(Boolean);
 $('#mbox').innerHTML=`<button class="mzoom" data-zoom="${esc(p.full||p.img)}" aria-label="${L==='az'?'Şəkli tam aç':'Открыть фото'}"><img src="${esc(p.full||p.img)}" alt="${esc(p[L])}"><span class="zi">${ic('arrows-fullscreen')}</span></button><div class="mtext"><p class="cap mid">${t(p.cat)}</p><h3>${esc(p[L])}</h3><p class="sub">${s?s[0]+' · '+s[1]:esc(L==='az'?p.daz:p.dru)}</p>
 ${ms.length?`<p class="cap mid" style="margin-top:22px">${t('meanings')}</p><ul>${ms.map(m=>`<li>${esc(m)}</li>`).join('')}</ul>`:''}
 ${s?`<p class="cap mid" style="font-size:10px">${t('natural')} · ${t('zodiac')}: ${s[3]}</p>`:''}
 <div class="total"><span>${esc(p.p)} AZN</span></div><button class="pill cap wide" data-add="${esc(p.id)}"><span>${t('addCart')}</span><i>${ic('bag-plus')}</i></button></div><button class="x" data-close aria-label="${L==='az'?'Bağla':'Закрыть'}">${ic('x-lg')}</button>`;
 modal.classList.add('on');veil.classList.add('on');modal.setAttribute('aria-hidden','false');document.body.style.overflow='hidden'}
$('#mbox').addEventListener('click',e=>{const a=e.target.closest('[data-add]');if(a){add(a.dataset.add);closeAll()}});
function closeAll(){modal.classList.remove('on');$('#drawer').classList.remove('on');veil.classList.remove('on');modal.setAttribute('aria-hidden','true');document.body.style.overflow='';$('#menu').classList.remove('open');$('#burger').setAttribute('aria-expanded','false')}
document.addEventListener('click',e=>{if(e.target.closest('[data-close]')||e.target===veil||e.target===modal)closeAll()});
/* lightbox */
const lb=$('#lb'),lbs=$('#lbs'),lbimg=$('#lbimg');let lbFrom=null;
function openLB(src,alt){lbFrom=document.activeElement;lbimg.src=src;lbimg.alt=alt||'';lbs.classList.remove('z');$('#lbh').textContent=L==='az'?'Böyütmək üçün toxun və ya iki barmaqla aç':'Нажмите или раздвиньте двумя пальцами для увеличения';lb.hidden=false;requestAnimationFrame(()=>lb.classList.add('on'));document.body.style.overflow='hidden';$('#lbx').focus()}
function closeLB(){lb.classList.remove('on');setTimeout(()=>{lb.hidden=true;lbimg.removeAttribute('src')},250);if(!modal.classList.contains('on')&&!$('#drawer').classList.contains('on'))document.body.style.overflow='';lbFrom&&lbFrom.focus&&lbFrom.focus()}
document.addEventListener('click',e=>{const z=e.target.closest('[data-zoom]');if(z){e.preventDefault();e.stopPropagation();const im=z.querySelector('img');openLB(z.dataset.zoom,im?im.alt:'')}},true);
document.addEventListener('keydown',e=>{if((e.key==='Enter'||e.key===' ')&&e.target.matches&&e.target.matches('.simg[data-zoom]')){e.preventDefault();e.target.click()}});
$('#lbx').addEventListener('click',closeLB);
lbs.addEventListener('click',e=>{if(e.target===lbimg){const z=!lbs.classList.contains('z');lbs.classList.toggle('z',z);if(z){const r=lbimg.getBoundingClientRect();lbs.scrollLeft=(r.width-lbs.clientWidth)*((e.clientX)/innerWidth);lbs.scrollTop=(r.height-lbs.clientHeight)*((e.clientY)/innerHeight)}}else closeLB()});
addEventListener('keydown',e=>{if(e.key==='Escape'){if(!lb.hidden){closeLB();return}closeAll()}});

/* cart */
const save=()=>{try{localStorage.setItem('bs-cart',JSON.stringify(cart))}catch(e){}};
function toast(m){const el=$('#toast');el.innerHTML=ic('check2')+'<span>'+esc(m)+'</span>';el.classList.add('on');clearTimeout(toast.h);toast.h=setTimeout(()=>el.classList.remove('on'),2200)}
function add(id){const it=cart.find(c=>c.id===id);it?it.q++:cart.push({id,q:1});save();renderCart();const b=$('#cnt');b.classList.remove('pop');void b.offsetWidth;b.classList.add('pop');toast(t('added'))}
function renderCart(){if(!P.length)return;cart=cart.filter(c=>P.some(p=>p.id===c.id)&&c.q>0);
 const n=cart.reduce((a,c)=>a+c.q,0),sum=cart.reduce((a,c)=>a+c.q*P.find(p=>p.id===c.id).p,0);$('#cnt').textContent=n;
 $('#items').innerHTML=n?cart.map(c=>{const p=P.find(q=>q.id===c.id);return `<div class="item"><img src="${esc(p.img)}" alt=""><div><h4>${esc(p[L])}</h4><small class="mid">${esc(p.p)} AZN</small></div><div class="qty"><button data-q="${esc(p.id)}" data-d="-1" aria-label="${L==='az'?'Azalt':'Меньше'}">${ic('dash')}</button><span>${c.q}</span><button data-q="${esc(p.id)}" data-d="1" aria-label="${L==='az'?'Artır':'Больше'}">${ic('plus-lg')}</button></div></div>`}).join(''):`<p class="empty cap">${ic('bag','big')}<br>${t('empty')}</p>`;
 $('#sum').textContent=sum+' AZN';$('#orderForm').hidden=!n}
$('#items').addEventListener('click',e=>{const b=e.target.closest('[data-q]');if(!b)return;const c=cart.find(x=>x.id===b.dataset.q);c.q+=+b.dataset.d;save();renderCart()});
$('#openCart').addEventListener('click',()=>{renderCart();$('#drawer').classList.add('on');veil.classList.add('on');document.body.style.overflow='hidden'});
function wa(text){const a=document.createElement('a');a.href='https://wa.me/'+WA+'?text='+encodeURIComponent(text);a.target='_blank';a.rel='noopener';document.body.appendChild(a);a.click();a.remove();toast(t('opened'))}
$('#orderForm').addEventListener('submit',e=>{e.preventDefault();
 const lines=cart.map(c=>{const p=P.find(q=>q.id===c.id);return `• ${p[L]} × ${c.q} = ${p.p*c.q} AZN`});
 wa([t('msgHi'),...lines,`${t('total')}: ${$('#sum').textContent}`,'',`${t('name')}: ${$('#oName').value}`,`${t('phone')}: ${$('#oPhone').value}`,`${t('addr')}: ${$('#oAddr').value}`,$('#oNote').value?`${t('note')}: ${$('#oNote').value}`:'',`${t('msgPay')}: ${$('#payCard').checked?t('msgCard'):t('msgCash')}`].filter(Boolean).join('\n'));
 closeAll()});
$('#engr').addEventListener('input',e=>$('#engrOut').textContent=e.target.value.toUpperCase()||'—');
$('#customForm').addEventListener('submit',e=>{e.preventDefault();wa(`${t('msgCustom')}\n${t('msgEng')}: ${$('#engr').value}\n${t('msgIdea')}: ${$('#cIdea').value}`)});

/* menu + language */
$('#burger').addEventListener('click',()=>$('#burger').setAttribute('aria-expanded',$('#menu').classList.toggle('open')));
$('#menu').addEventListener('click',e=>{if(e.target.closest('a')){$('#menu').classList.remove('open');$('#burger').setAttribute('aria-expanded','false')}});
function setLang(l){L=l;document.title=T[l].seoT;$('meta[name=description]').content=T[l].seoD;$('meta[property="og:locale"]').content=l==='az'?'az_AZ':'ru_RU';$('#toast').classList.remove('on');try{localStorage.setItem('bs-lang',l)}catch(e){}document.documentElement.lang=l;
 $$('#lmenu li').forEach(o=>o.setAttribute('aria-selected',o.dataset.l===l));$('#lflag').innerHTML=$(`#lmenu li[data-l=${l}] .flag`).innerHTML;$('#lcode').textContent=l.toUpperCase();
 $$('[data-t]').forEach(el=>{const v=T[l][el.dataset.t];if(typeof v==='string')el.textContent=v});
 $$('[data-tp]').forEach(el=>el.placeholder=T[l][el.dataset.tp]);
 renderCat();renderStones();renderZ();renderMisc();renderCart();
 if(!firstRun)$$('.rv').forEach(el=>el.getBoundingClientRect().top<innerHeight&&el.classList.add('in'));
 watch();firstRun=false}
/* language dropdown */
const lbtn=$('#lbtn'),lmenu=$('#lmenu');
const lOpen=o=>{lmenu.classList.toggle('on',o);lbtn.setAttribute('aria-expanded',o);if(o)(lmenu.querySelector('[aria-selected=true]')||lmenu.firstElementChild).focus()};
lbtn.addEventListener('click',e=>{e.stopPropagation();lOpen(!lmenu.classList.contains('on'))});
lmenu.addEventListener('click',e=>{const o=e.target.closest('[data-l]');if(o){setLang(o.dataset.l);lOpen(false);lbtn.focus()}});
lmenu.addEventListener('keydown',e=>{const items=[...lmenu.children],i=items.indexOf(document.activeElement);
 if(e.key==='ArrowDown'||e.key==='ArrowUp'){e.preventDefault();items[(i+(e.key==='ArrowDown'?1:items.length-1))%items.length].focus()}
 else if(e.key==='Enter'||e.key===' '){e.preventDefault();document.activeElement.click()}
 else if(e.key==='Escape'||e.key==='Tab'){lOpen(false);lbtn.focus()}});
document.addEventListener('click',e=>{if(!e.target.closest('#lang'))lOpen(false)});
setLang(L);
fetch('data/products.json?'+Date.now()).then(r=>r.json()).then(d=>{P=d.filter(p=>p.active!==false);productLD();renderCat();renderStones();if(zSel>=0)showZ(zSel,false);renderCart();watch()}).catch(()=>{$('#grid').innerHTML=`<p class="mid" style="grid-column:1/-1;padding:40px 0">${L==='az'?'Məhsullar yüklənmədi. Səhifəni yenilə və ya WhatsApp-a yaz: '+SITE.contact.phone+'':'Не удалось загрузить товары. Обновите страницу или напишите в WhatsApp: '+SITE.contact.phone+''}</p>`});
}
</script>
<script type="module">const h=self.claude?.hot,$=i=>document.getElementById(i),v=e=>/checkbox|radio/.test(e.type)?e.checked:e.value,was={},t={},L=new Promise(r=>addEventListener('DOMContentLoaded',r)).then(()=>document.querySelectorAll('#oName,#oPhone,#oAddr,#oNote,#engr,#cIdea,#payCash,#payCard').forEach(e=>{if(/^[cr]|-o/.test(e.type)||!/[^a-z](file|select-m.*|pass(wd|words?|code|phrase|port)?|pwd|[a-z]*(secret|token)|(api|private)[\W_]*keys?|cc(n.*)?|(credit|debit)?card(n.*)?|cv[vc]|security[\W_]*(code|num.*)|ssn|iban|pin(code)?|t?otp|(account|routing)[\W_]*n(um(ber)?|o)|one-time)[^a-z]/i.test(['',e.type,e.id,e.name,e.autocomplete,e.ariaLabel,e.placeholder,e.labels?.[0]?.textContent,''].join().replace(/[A-Z]+/g,c=>' '+c)))was[e.id]=v(e)}));let n=0;for(const x of['keydown','pointerdown'])addEventListener(x,e=>e.isTrusted&&(n=0),true);addEventListener('input',e=>{t[e.target.id]=1;h?.snapshot(()=>({_:Object.keys(t).filter(i=>i in was&&$(i)).map(i=>[i,was[i],v($(i))]),n:n+1}))},true);h?.ready(async d=>{await L;if((n=d.n|0)<9)d._?.forEach(([i,a,b])=>{const e=$(i),c=e&&v(e);if(e&&was[i]===a&&c!==b)if(b===!!b)e.click();else if(e.value=b,e.value!==b)e.value=c;else for(const x of['input','change'])e.dispatchEvent(new Event(x,{bubbles:true}))})})</script>
</body>
</html>
