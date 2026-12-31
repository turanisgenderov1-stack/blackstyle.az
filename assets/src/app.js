/* Black Style · sayt skripti. Məlumat window.SITE-dan (tools/build.js yazır). Dəyişəndən sonra: node tools/build.js --min */
{
const SITE=window.SITE;
const ROOT=document.documentElement.dataset.root||'',RU=document.documentElement.lang==='ru';/* /ru/ səhifəsində şəkillər ../ ilə açılır */
const at=u=>u&&!/^(https?:|data:|\/)/.test(u)?ROOT+u:u;
const WA=String(SITE.contact.wa||'').replace(/\D/g,'');
const ST={};for(const [k,s] of Object.entries(SITE.stones||{}))ST[k]={img:at(s.img),alt:at(s.alt),poster:at(s.poster),mohs:s.mohs,az:[s.az.name,s.az.sub,(s.az.m||[]).filter(Boolean),s.az.zod,s.az.care],ru:[s.ru.name,s.ru.sub,(s.ru.m||[]).filter(Boolean),s.ru.zod,s.ru.care]};
let P=[];
const Z=(SITE.zodiac||[]).map(z=>[z.sym,z.az,z.ru,(z.st||[]).filter(k=>ST[k])]);
const T=SITE.t;
let L='az',cart=[],filter='all',zSel=-1,firstRun=true;
try{L=RU?'ru':localStorage.getItem('bs-lang')||'az';cart=JSON.parse(localStorage.getItem('bs-cart')||'[]')}catch(e){}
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

/* hero fon videosu: səhifə açılandan sonra yüklənir; qənaət rejimində və hərəkət azaldılanda yalnız şəkil qalır */
(()=>{const v=$('#hv');if(!v||still||navigator.connection?.saveData||/2g/.test(navigator.connection?.effectiveType||''))return;
 const go=()=>{v.src=matchMedia('(max-width:860px)').matches?v.dataset.m:v.dataset.src;v.play().catch(()=>{});if('IntersectionObserver' in window)new IntersectionObserver(([e])=>e.isIntersecting?v.play().catch(()=>{}):v.pause()).observe(v)};
 document.readyState==='complete'?go():addEventListener('load',go)})();

/* smoke */
(()=>{const cv=$('#smoke'),hero=$('.hero');if(!cv||!cv.getContext)return;const cx=cv.getContext('2d');
 const mob=matchMedia('(max-width:760px)').matches,N=mob?8:15,dpr=.5;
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
 setTimeout(()=>cv.classList.add('on'),still?0:900);
 start();
 document.addEventListener('visibilitychange',()=>document.hidden?stop():start());
 let rt;addEventListener('resize',()=>{clearTimeout(rt);rt=setTimeout(()=>{const w=innerWidth,h=innerHeight;if(w!==W||Math.abs(h-H)>80)init()},200)});
})();

/* Google Analytics 4: yalnız admin-də "Google Analytics ID" yazılanda yüklənir, admin brauzeri sayılmır */
const GA=String(SITE.contact.ga||'').trim();
let gaOn=/^G-[A-Z0-9]{4,}$/.test(GA)&&location.hash!=='#admin';try{if(localStorage.getItem('bs-admin'))gaOn=false}catch(e){}
/* Meta Pixel: eyni qayda ilə, yalnız admin-də ID yazılanda */
const PX=String(SITE.contact.px||'').trim();
let pxOn=/^\d{10,20}$/.test(PX)&&location.hash!=='#admin';try{if(localStorage.getItem('bs-admin'))pxOn=false}catch(e){}
const PXE={view_item:'ViewContent',add_to_cart:'AddToCart',order_whatsapp:'InitiateCheckout',custom_order_whatsapp:'Lead',whatsapp_click:'Contact'};
const track=(n,o)=>{if(gaOn)gtag('event',n,o);if(pxOn&&PXE[n])fbq('track',PXE[n],o.items?{content_type:'product',content_ids:o.items.map(i=>i.item_id),value:o.value,currency:'AZN'}:{})};
const gi=(p,q=1,m='')=>({item_id:p.id,item_name:p.az,item_category:p.cat,price:price(p,m),quantity:q});
function gtag(){dataLayer.push(arguments)}
if(pxOn){const f=window.fbq=function(){f.callMethod?f.callMethod(...arguments):f.queue.push(arguments)};window._fbq=f;f.push=f;f.loaded=true;f.version='2.0';f.queue=[];fbq('init',PX);fbq('track','PageView');addEventListener('load',()=>{const s=document.createElement('script');s.async=true;s.src='https://connect.facebook.net/en_US/fbevents.js';document.head.append(s)})}
if(gaOn){window.dataLayer=window.dataLayer||[];gtag('js',new Date());gtag('config',GA);addEventListener('load',()=>{const s=document.createElement('script');s.async=true;s.src='https://www.googletagmanager.com/gtag/js?id='+GA;document.head.append(s)})}
document.addEventListener('click',e=>{const a=e.target.closest('.wa,.links a[href*="wa.me"],[data-wa]');if(a)track('whatsapp_click',{place:a.dataset.wa||(a.classList.contains('wa')?'float':'footer')})});

/* reveal */
const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}}),{threshold:.1});
const watch=()=>$$('.rv:not(.in)').forEach(el=>io.observe(el));

/* catalog */
const shown=p=>filter==='all'||p.cat===filter||p.st===filter||filter[0]==='z'&&inZ(p,+filter.slice(1));
const inZ=(p,i)=>!!Z[i]&&Z[i][3].includes(p.st);
let sort=0;const sorted=()=>sort?[...P].sort((a,b)=>(price(a)-price(b))*(sort==1?1:-1)):P;
const dsc=p=>L==='az'?p.daz:p.dru;
const mini=p=>`<button class="mini" data-open="${esc(p.id)}"><img src="${esc(p.img)}" alt="" width="840" height="700" loading="lazy"><b>${esc(p[L])}</b><span>${from(p)}</span></button>`;
function renderCat(){
 $('#filters').innerHTML=['all','qolbaq','tesbeh','kulon'].map(f=>`<button data-f="${f}" aria-pressed="${f===filter}">${t(f)}</button>`).join('');
 $('#sort').innerHTML=t('sortO').map((o,i)=>`<option value="${i}"${i===+sort?' selected':''}>${esc(o)}</option>`).join('');$('#sort').setAttribute('aria-label',t('sort'));
 $('#grid').innerHTML=!P.length?'<div class="sk"></div>'.repeat(8):sorted().map((p,i)=>`<article class="card rv ${shown(p)?'':'hide'}" data-id="${esc(p.id)}" style="transition-delay:${(i%4)*.07}s" tabindex="0">
  <div class="ph"><img src="${esc(p.img)}" alt="${esc(p[L])} · Black Style" width="840" height="700" loading="lazy" decoding="async"><button class="add" data-add="${esc(p.id)}" aria-label="${t('addCart')}">${ic('bag-plus')}</button></div>
  <h3>${esc(p[L])}</h3>${dsc(p)?`<p class="ds">${esc(dsc(p))}</p>`:''}<div class="pr">${from(p)}</div></article>`).join('');
 const cnt=k=>P.filter(p=>p.cat===k).length;
 $('#colList').innerHTML=['qolbaq','tesbeh','kulon'].map(k=>`<li><a href="#katalog" data-cf="${k}"><span>${t(k)}</span><span>${String(cnt(k)).padStart(2,'0')}</span></a></li>`).join('')+`<li><a href="#ozel"><span>${t('custom')}</span><span>✦</span></a></li>`;
 $('#partN').textContent=`01/${String(P.length).padStart(2,'0')}`;
}
function applyFilter(){$$('#filters button').forEach(x=>x.setAttribute('aria-pressed',x.dataset.f===filter));$$('.card').forEach(c=>c.classList.toggle('hide',!shown(P.find(q=>q.id===c.dataset.id))))}
$('#filters').addEventListener('click',e=>{const b=e.target.closest('[data-f]');if(b){filter=b.dataset.f;applyFilter()}});
$('#sort').addEventListener('change',e=>{sort=+e.target.value;renderCat();watch()});
$('#colList').addEventListener('click',e=>{const a=e.target.closest('[data-cf]');if(a){filter=a.dataset.cf;applyFilter()}});
$('#grid').addEventListener('click',e=>{const a=e.target.closest('[data-add]');if(a){const p=P.find(q=>q.id===a.dataset.add);choose(p)?openP(p.id):add(p.id);return}const c=e.target.closest('.card');if(c)openP(c.dataset.id)});
$('#grid').addEventListener('keydown',e=>{if(e.key==='Enter'&&e.target.classList.contains('card'))openP(e.target.dataset.id)});

/* structured data: products, real prices only */
function productLD(){const base=location.href.split('#')[0].split('?')[0].replace(/index\.html$/,''),el=document.createElement('script');el.type='application/ld+json';
 el.textContent=JSON.stringify({'@context':'https://schema.org','@type':'ItemList','itemListElement':P.map((p,i)=>({'@type':'ListItem',position:i+1,item:{'@type':'Product',name:p.az,description:p.daz||p.az,image:new URL(p.full||p.img,base).href,brand:{'@type':'Brand',name:'Black Style'},category:p.cat,
 offers:{'@type':'Offer',price:String(p.p),priceCurrency:'AZN',availability:'https://schema.org/InStock',url:'https://blackstyle.az/mehsul/'+p.id+'/',seller:{'@id':base+'#store'}}}}))});document.head.appendChild(el)}

/* stones */
const poster=k=>ST[k].poster||ST[k].img;
function renderStones(){const keys=Object.keys(ST),mh=L==='az'?'ƏNƏNƏVİ MƏNALAR':'ТРАДИЦИОННЫЕ ЗНАЧЕНИЯ';
 $('#slist').innerHTML=keys.map((k,i)=>{const s=ST[k][L],has=P.some(p=>p.st===k);return `<article class="stone rv${has?' has':''}" data-sf="${k}"${has?' tabindex="0" role="link"':''} style="transition-delay:${(i%4)*.07}s"><div class="simg" data-zoom="${poster(k)}" role="button" tabindex="0" aria-label="${s[0]}: ${L==='az'?'posteri aç':'открыть постер'}"><img src="${ST[k].img}" alt="${s[0]} təbii daş" width="720" height="600" loading="lazy" decoding="async">${ST[k].alt?`<img class="alt" src="${ST[k].alt}" alt="" loading="lazy">`:''}</div><h3>${s[0]}</h3><em>${s[1]}</em><div class="orn"><span>◆</span></div><p class="mh">${mh}</p><ul>${s[2].map(m=>`<li>${m}</li>`).join('')}</ul>${s[4]?`<p class="care">${ST[k].mohs?`${t('mohs')}: ${esc(ST[k].mohs)}. `:''}${esc(s[4])}</p>`:''}<div class="sfoot"><span>${t('natural')}</span><i></i><span>${t('zodiac')}: ${s[3]}</span></div></article>`}).join('');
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
  (P.some(p=>inZ(p,i))?`<p class="cap mid">${t('zProd')}</p><div class="minis">${P.filter(p=>inZ(p,i)).sort((a,b)=>z[3].indexOf(a.st)-z[3].indexOf(b.st)).slice(0,6).map(mini).join('')}</div><a class="arrow cap" href="#katalog" data-zf="z${i}">${t('seeProd')}</a>`:`<a class="arrow cap" href="#ozel">${t('customOrder')}</a>`)}
 if(anim){box.classList.remove('go');void box.offsetWidth;box.classList.add('go')}}
$('#zgrid').addEventListener('click',e=>{const b=e.target.closest('[data-z]');if(b)showZ(+b.dataset.z)});
$('#zres').addEventListener('click',e=>{const m=e.target.closest('[data-open]');if(m){openP(m.dataset.open);return}const a=e.target.closest('[data-zf]');if(a){filter=a.dataset.zf;applyFilter()}});

function renderMisc(){
 $('#feat').innerHTML=t('feat').map((f,i)=>`<li><i>${ic(['hand-index-thumb','palette','pen','gift'][i])}</i><div><b>${f[0]}</b><span>${f[1]}</span></div></li>`).join('');
 $('#steps').innerHTML=t('steps').map((s,i)=>`<li>${ic(['hand-index-thumb','whatsapp','tools','truck'][i])}<span>${s}</span></li>`).join('');
 $('#sideList').innerHTML=t('side').join('<br>');
 $('#trust').innerHTML=t('trust').map(x=>`<li>${ic('check2')}${esc(x)}</li>`).join('');
 $('#ret').hidden=!t('retTx');
 $('#faq').innerHTML=[...t('faq'),...(t('retTx')?[[t('retH'),t('retTx')]]:[])].filter(x=>x[0]&&x[1]).map(([q,a])=>row(esc(q),`<p>${esc(a)}</p>`)).join('');
 const G=['<path d="M22 6c-4 12-4 40 0 56M50 6c4 12 4 40 0 56"/><ellipse cx="36" cy="34" rx="17" ry="6" stroke-width="3"/>','<path d="M8 40c14-16 42-16 56 0" stroke-width="3"/><path d="M36 14v14m-5-5 5 5 5-5"/>','<path d="M6 24h60" stroke-width="3"/><path d="M6 36h60v16H6zM16 36v7M26 36v10M36 36v7M46 36v10M56 36v7"/>'];
 $('#guide').innerHTML=t('guide').map((g,i)=>`<li><svg viewBox="0 0 72 68" aria-hidden="true">${G[i]||''}</svg><span><b>${i+1}</b>${esc(g)}</span></li>`).join('');
 const mm=[...new Set([...beadO({cat:'qolbaq'}),...beadO({cat:'tesbeh'})].map(x=>x[0]))].sort((a,b)=>a-b);$('#mmrow').innerHTML=mm.map(z=>`<div><i style="width:${z*5}px;height:${z*5}px"></i><span>${esc(z)}${mmT()}</span></div>`).join('');
 const cs=$('#cStone'),sv=cs.value;cs.innerHTML=[['',t('stoneAny')],...Object.keys(ST).map(k=>[k,ST[k][L][0]])].map(([v,n])=>`<option value="${esc(v)}">${esc(n)}</option>`).join('');cs.value=sv;
 $('#h1').innerHTML=`<span class="sr">${t('seoH1')} </span>`+t('h1').map((w,i)=>`<span class="ln"><span style="${firstRun?`--i:${i*.1}s`:`animation-delay:${i*.1}s`}">${w}</span></span>`).join('');
}

/* modal */
const modal=$('#modal'),veil=$('#veil');
const sized=p=>p.cat==='qolbaq'||/biləklik/i.test(p.az);
const num=v=>String(v||'').replace(',','.').replace(/[^\d.]/g,'').slice(0,5);
const pUrl=id=>'https://blackstyle.az/'+(L==='ru'?'ru/':'')+'mehsul/'+id+'/';
const sizes=()=>String(SITE.contact.sizes||'16, 17, 18, 19, 20').split(/[,;\s]+/).filter(Boolean);
/* daş ölçüsü: məhsulun öz "mm" sahəsi, boşdursa təsbeh üçün contact.beads, qolbaq üçün contact.beadsQ. Bir ölçü = məlumat, bir neçə = seçim */
/* "8, 10+3, 12+8": 8 mm əsas qiymətə, 10 mm +3 AZN, 12 mm +8 AZN */
const beadO=p=>String(p.mm||({tesbeh:SITE.contact.beads,qolbaq:SITE.contact.beadsQ}[p.cat])||'').replace(/\s*\+\s*/g,'+').split(/[,;\s]+/).map(x=>{const[a,b]=x.split('+');return[num(a),+num(b)||0]}).filter(x=>x[0]);
const beads=p=>beadO(p).map(x=>x[0]);
const price=(p,m='')=>+p.p+((beadO(p).find(x=>x[0]===m)||beadO(p)[0]||[0,0])[1]);
const from=p=>beadO(p).some(x=>x[1])?(L==='az'?price(p)+' AZN-dən':'от '+price(p)+' AZN'):price(p)+' AZN';
const choose=p=>sized(p)||beads(p).length>1;
const mmT=()=>L==='az'?' mm':' мм';
const row=(h,body,v='',id='')=>`<details class="row"${id?` id="${id}"`:''}><summary><span>${h}</span>${v?`<em>${esc(v)}</em>`:''}${ic('plus-lg')}</summary><div>${body}</div></details>`;
let mFrom=null;
function openP(id){const p=P.find(q=>q.id===id);if(!p)return;history.replaceState(null,'','#mehsul-'+id);track('view_item',{currency:'AZN',value:price(p),items:[gi(p)]});const s=p.st&&ST[p.st]?ST[p.st][L]:null,ms=s?s[2]:((p.m&&p.m[L])||[]).filter(Boolean);
 $('#mbox').className='mbox '+(sized(p)?'szd':p.cat);$('#mbox').innerHTML=`<button class="mzoom" data-zoom="${esc(p.full||p.img)}" aria-label="${L==='az'?'Şəkli tam aç':'Открыть фото'}"><img src="${esc(p.full||p.img)}" alt="${esc(p[L])}"><span class="zi">${ic('arrows-fullscreen')}</span></button><div class="mtext"><p class="cap mid">${t(p.cat)}</p><h3>${esc(p[L])}</h3>${dsc(p)?`<p class="sub">${esc(dsc(p))}</p>`:''}
 ${sized(p)?`<fieldset class="sizes" id="mSizes"><legend class="cap mid">${t('size')}</legend><div class="chips">${sizes().map(z=>`<label><input type="radio" name="mSz" value="${esc(z)}"><span>${esc(z)}</span></label>`).join('')}<label><input type="radio" name="mSz" value="" aria-label="${esc(t('sizeNo'))}"><span>?</span></label></div><p class="hint" id="mSzMsg" role="status"></p></fieldset>`:''}
 ${beads(p).length>1?`<fieldset class="sizes" id="mBeads"><legend class="cap mid">${t('bead')}</legend><div class="chips">${beadO(p).map(([z,d])=>`<label><input type="radio" name="mMm" value="${esc(z)}"><span>${esc(z)}${d?`<small>+${d} AZN</small>`:''}</span></label>`).join('')}</div><p class="hint" id="mMmMsg" role="status"></p></fieldset>`:''}
 <div class="acc">${beads(p).length===1?`<p class="row fix"><span>${t('bead').replace(/,.*/,'')}</span><em>${esc(beads(p)[0])}${mmT()}</em></p>`:''}${row(t('delH'),`<p>${esc(t('delTx'))}</p>`,`${t('delDays')} ${t('days')}, ${t('delSh')}`)}${s||ms.length?row(s?t('stoneMean'):t('meanings'),`${s?`<p>${esc(s[0])} · ${esc(s[1])}</p>`:''}${ms.length?`${s?`<p class="cap mid">${t('meanings')}</p>`:''}<ul>${ms.map(m=>`<li>${esc(m)}</li>`).join('')}</ul>`:''}${s&&s[4]?`<p>${ST[p.st].mohs?`${t('mohs')}: ${esc(ST[p.st].mohs)}. `:''}${esc(s[4])}</p>`:''}${s?`<p class="mid" style="margin-top:8px">${t('natural')} · ${t('zodiac')}: ${esc(s[3])}</p>`:''}`):''}${sized(p)?row(t('sizeQ'),`<p>${esc(t('sizeHow'))}</p><label for="mSize">${t('sizeEx')}</label><input id="mSize" inputmode="decimal" maxlength="5" autocomplete="off" placeholder="17,5">`,'','mHow'):''}${t('retTx')?row(t('retH'),`<p>${esc(t('retTx'))}</p>`):''}<a class="row" href="${waUrl(`${t('msgAsk')}\n${p[L]}, ${price(p)} AZN\n${pUrl(p.id)}`)}" target="_blank" rel="noopener" data-wa="product"><span>${t('askWa')}</span>${ic('whatsapp')}</a></div>
 ${(()=>{const o=P.filter(q=>q.id!==p.id),l=[...o.filter(q=>p.st&&q.st===p.st),...o.filter(q=>q.cat===p.cat&&!(p.st&&q.st===p.st))].slice(0,6);return l.length?`<p class="cap mid">${t('similar')}</p><div class="minis">${l.map(mini).join('')}</div>`:''})()}
 <div class="buy"><b id="mP" aria-live="polite">${price(p)} AZN</b><button class="pill main cap" data-add="${esc(p.id)}"><span>${t('addCart')}</span><i>${ic('bag-plus')}</i></button></div></div><button class="x" data-close aria-label="${L==='az'?'Bağla':'Закрыть'}">${ic('x-lg')}</button>`;
 modal.classList.add('on');veil.classList.add('on');$('#mbox').scrollTop=0;if(!modal.classList.contains('on'))mFrom=document.activeElement;$('#mbox').focus({preventScroll:true});modal.setAttribute('aria-hidden','false');document.body.style.overflow='hidden'}
$('#mbox').addEventListener('click',e=>{const m=e.target.closest('[data-open]');if(m){openP(m.dataset.open);return}const a=e.target.closest('[data-add]');if(!a)return;const c=$('#mSizes'),r=c&&$('#mSizes input:checked'),z=num($('#mSize')?.value)||(r?r.value:'');
 if(c&&!r&&!z){$('#mSzMsg').textContent=t('sizePick');c.classList.add('need');c.scrollIntoView({block:'center',behavior:'smooth'});return}
 const bb=beads(P.find(p=>p.id===a.dataset.add)),bc=$('#mBeads'),bv=bc?$('#mBeads input:checked')?.value:bb[0];
 if(bc&&!bv){$('#mMmMsg').textContent=t('beadPick');bc.classList.add('need');bc.scrollIntoView({block:'center',behavior:'smooth'});return}
 add(a.dataset.add,z,bv);closeAll()});
$('#mbox').addEventListener('toggle',e=>{if(e.target.open)e.target.scrollIntoView({block:'nearest',behavior:'smooth'})},true);
$('#mbox').addEventListener('change',e=>{if(e.target.name==='mMm'){$('#mP').textContent=price(P.find(p=>p.id===$('#mbox [data-add]').dataset.add),e.target.value)+' AZN';$('#mBeads').classList.remove('need');$('#mMmMsg').textContent='';return}if(e.target.name!=='mSz')return;$('#mSizes').classList.remove('need');$('#mSzMsg').textContent=e.target.value?'':t('sizeNoTx');$('#mSize').value='';if(!e.target.value)$('#mHow').open=true});
$('#mbox').addEventListener('input',e=>{if(e.target.id!=='mSize')return;const z=num(e.target.value),q=$('#mSizes');q.classList.remove('need');$('#mSzMsg').textContent=z?`${t('msgSize')}: ${z} ${L==='az'?'sm':'см'}`:'';q.querySelectorAll('input').forEach(i=>i.checked=!!z&&i.value===z)});
function closeAll(){if(modal.classList.contains('on')&&mFrom){mFrom.focus?.({preventScroll:true});mFrom=null}if(location.hash.startsWith('#mehsul-'))history.replaceState(null,'',location.pathname+location.search);modal.classList.remove('on');$('#drawer').classList.remove('on');veil.classList.remove('on');modal.setAttribute('aria-hidden','true');document.body.style.overflow='';$('#menu').classList.remove('open');$('#burger').setAttribute('aria-expanded','false')}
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
function add(id,s='',m=''){const p=P.find(x=>x.id===id),it=cart.find(c=>c.id===id&&(c.s||'')===s&&(c.m||'')===m);it?it.q++:cart.push({id,q:1,s,m});save();$('#done').hidden=true;track('add_to_cart',{currency:'AZN',value:price(p,m),items:[gi(p,1,m)]});renderCart();const b=$('#cnt');b.classList.remove('pop');void b.offsetWidth;b.classList.add('pop');toast(t('added'))}
function renderCart(){if(!P.length)return;cart=cart.filter(c=>P.some(p=>p.id===c.id)&&c.q>0);
 const n=cart.reduce((a,c)=>a+c.q,0),sum=cart.reduce((a,c)=>a+c.q*price(P.find(p=>p.id===c.id),c.m),0);$('#cnt').textContent=n;
 $('#items').innerHTML=n?cart.map((c,i)=>{const p=P.find(q=>q.id===c.id),B=beads(p),sz=sized(p),bd=B.length>1;return `<div class="item"><img src="${esc(p.img)}" alt=""><div><h4>${esc(p[L])}</h4><p class="ipr">${price(p,c.m)*c.q} AZN</p></div><div class="qty"><button data-q="${i}" data-d="-1" aria-label="${L==='az'?'Azalt':'Меньше'}">${ic('dash')}</button><span>${c.q}</span><button data-q="${i}" data-d="1" aria-label="${L==='az'?'Artır':'Больше'}">${ic('plus-lg')}</button></div>${sz||bd?`<details class="opt"${bd&&!c.m?' open':''}><summary><span>${[sz&&`${t('wrist')}: ${c.s?esc(c.s)+(L==='az'?' sm':' см'):t('msgNoSize')}`,B.length&&`${t('beadS')}: ${c.m||!bd?esc(c.m||B[0])+mmT():t('msgNoSize')}`].filter(Boolean).join(' · ')}</span><u>${t('edit')}</u></summary><div>${sz?`<label>${t('size')}<input class="sz" data-sz="${i}" inputmode="decimal" maxlength="5" autocomplete="off" value="${esc(c.s||'')}" placeholder="${esc(t('sizePh'))}"></label>`:''}${bd?`<label>${t('bead')}<select data-mm="${i}"><option value="">${t('beadNo')}</option>${beadO(p).map(([z,d])=>`<option value="${esc(z)}"${z===c.m?' selected':''}>${esc(z)}${mmT()}${d?` (+${d} AZN)`:''}</option>`).join('')}</select></label>`:''}</div></details>`:''}</div>`}).join(''):`<p class="empty cap">${ic('bag','big')}<br>${t('empty')}</p>`;
 $('#sum').textContent=sum+' AZN';$('#orderForm').hidden=!n;$('#bagN').textContent=n?`${n} ${t('pcs')}`:'';$('#oDel').textContent=oMetro.value==='-'?t('delAsk'):`${t('delDays')} ${t('days')}, ${t('delSh')}`}
const oMetro=$('#oMetro');
function renderMetro(){const v=oMetro.value;oMetro.innerHTML=`<option value="" disabled${v?'':' selected'}>${t('metroPick')}</option>`+String(SITE.contact.metro||'').split(',').map(x=>x.trim()).filter(Boolean).map(x=>`<option>${esc(x)}</option>`).join('')+`<option value="-">${t('metroOther')}</option>`;if(v)oMetro.value=v}
oMetro.addEventListener('change',()=>{const o=oMetro.value==='-';$('#oAddrW').hidden=!o;$('#oAddr').required=o;renderCart()});
$('#items').addEventListener('click',e=>{const b=e.target.closest('[data-q]');if(!b)return;const c=cart[+b.dataset.q],d=+b.dataset.d;c.q+=d;if(d<0){const p=P.find(x=>x.id===c.id);track('remove_from_cart',{currency:'AZN',value:price(p,c.m),items:[gi(p,1,c.m)]})}save();renderCart()});
$('#items').addEventListener('change',e=>{if(e.target.dataset.sz){renderCart();return}const f=e.target.closest('[data-mm]');if(f){cart[+f.dataset.mm].m=f.value;save();renderCart()}});
$('#items').addEventListener('input',e=>{const f=e.target.closest('[data-sz]');if(f){cart[+f.dataset.sz].s=num(f.value);save()}});
$('#openCart').addEventListener('click',()=>{$('#done').hidden=true;renderCart();if(cart.length)track('view_cart',{currency:'AZN',value:total(),items:cart.map(c=>gi(P.find(p=>p.id===c.id),c.q,c.m))});$('#drawer').classList.add('on');veil.classList.add('on');document.body.style.overflow='hidden'});
const waUrl=x=>'https://wa.me/'+WA+'?text='+encodeURIComponent(x);
const total=()=>cart.reduce((a,c)=>a+c.q*price(P.find(p=>p.id===c.id),c.m),0);
function wa(text){const a=document.createElement('a');a.href=waUrl(text);a.target='_blank';a.rel='noopener';document.body.appendChild(a);a.click();a.remove();toast(t('opened'))}
/* sifariş yalnız WhatsApp mesajı kimi gedir; nömrə mesajları ayırmaq üçündür */
const newCode=()=>'№ '+[...crypto.getRandomValues(new Uint8Array(5))].map(x=>'ABCDEFGHJKMNPQRSTUVWXYZ23456789'[x%31]).join('');
$('#orderForm').addEventListener('submit',e=>{e.preventDefault();
 const no=newCode();
 const lines=cart.map(c=>{const p=P.find(q=>q.id===c.id);return `• ${p[L]} × ${c.q} = ${price(p,c.m)*c.q} AZN${sized(p)?` (${t('msgSize')}: ${c.s?c.s+(L==='az'?' sm':' см'):t('msgNoSize')})`:''}${beads(p).length?` (${t('msgBead')}: ${c.m||beads(p).length===1?(c.m||beads(p)[0])+mmT():t('msgNoSize')})`:''}`});
 const msg=[t('msgHi'),no,...lines,`${t('total')}: ${$('#sum').textContent}`,'',oMetro.value==='-'?`${t('addrOther')}: ${$('#oAddr').value}`:`${t('metro')}: ${oMetro.value}`,$('#oNote').value?`${t('note')}: ${$('#oNote').value}`:'',`${t('msgPay')}: ${$('#payCard').checked?t('msgCard'):t('msgCash')}`].filter(Boolean).join('\n');
 track('order_whatsapp',{currency:'AZN',value:total(),payment_type:$('#payCard').checked?'card_link':'on_delivery',items:cart.map(c=>gi(P.find(p=>p.id===c.id),c.q,c.m))});
 wa(msg);
 const d=$('#done');d.innerHTML=`<p class="cap mid">${esc(no)}</p><h3>${t('doneH')}</h3><p class="mid">${t('doneTx')}</p><a class="pill main cap wide" href="${waUrl(msg)}" target="_blank" rel="noopener"><span>${t('doneAgain')}</span><i>${ic('whatsapp')}</i></a><button type="button" class="pill cap wide" id="doneClear"><span>${t('doneClear')}</span><i>${ic('check2')}</i></button>`;
 d.hidden=false;$('.dbody').scrollTop=0;d.focus();
 $('#doneClear').onclick=()=>{cart=[];save();renderCart();d.hidden=true;closeAll()}});
$('#engr').addEventListener('input',e=>$('#engrOut').textContent=e.target.value.toUpperCase()||'BLACK STYLE');
$('#customForm').addEventListener('submit',e=>{e.preventDefault();const no=newCode();const st=$('#cStone'),sz=num($('#cSize').value),en=$('#engr').value.trim(),id=$('#cIdea').value.trim();track('custom_order_whatsapp',{stone:st.value||'advice'});
 wa([t('msgCustom'),no,`${t('stone')}: ${st.selectedOptions[0].textContent}`,sz&&`${t('msgSize')}: ${sz} ${L==='az'?'sm':'см'}`,en&&`${t('msgEng')}: ${en}`,id&&`${t('msgIdea')}: ${id}`].filter(Boolean).join('\n'))});

/* admin: #admin panelni saytın içində açır. "Admin" linki yalnız giriş etmiş brauzerdə görünür (admin.html yazır: bs-admin, bs-saved) */
const admv=$('#admv');let stale=false;
const owner=()=>{let v='';try{v=localStorage.getItem('bs-admin')||''}catch(e){}$('#adl').hidden=!v};
const goHash=()=>{const s=location.hash.length>1&&document.getElementById(location.hash.slice(1));s?s.scrollIntoView({behavior:'instant'}):scrollTo({top:0,behavior:'instant'})};
function route(){const on=location.hash==='#admin',was=!admv.hidden;if(on===was)return;
 if(!on&&stale){try{sessionStorage.setItem('bs-go','1')}catch(e){}location.reload();return}
 closeAll();admv.hidden=!on;document.documentElement.classList.toggle('adm',on);
 if(on&&!admv.firstChild){const f=document.createElement('iframe');f.title='Admin panel';f.src=ROOT+'admin.html?sayt=1';admv.append(f)}
 if(!on){goHash()}}
addEventListener('hashchange',route);
addEventListener('storage',e=>{if(e.key==='bs-admin')owner();if(e.key==='bs-saved')stale=true});
owner();route();

/* menu + language */
$('#burger').addEventListener('click',()=>$('#burger').setAttribute('aria-expanded',$('#menu').classList.toggle('open')));
$('#menu').addEventListener('click',e=>{if(e.target.closest('a')){$('#menu').classList.remove('open');$('#burger').setAttribute('aria-expanded','false')}});
if('IntersectionObserver' in window){const as=$$('#menu a[href^="#"]:not(.adl)'),o=new IntersectionObserver(es=>es.forEach(e=>{const a=as.find(x=>x.hash==='#'+e.target.id);if(a)e.isIntersecting?a.setAttribute('aria-current','true'):a.removeAttribute('aria-current')}),{rootMargin:'-45% 0px -54% 0px'});as.forEach(a=>{const s=$(a.hash);if(s)o.observe(s)})}
function setLang(l){L=l;document.title=T[l].seoT;$('meta[name=description]').content=T[l].seoD;$('meta[property="og:locale"]').content=l==='az'?'az_AZ':'ru_RU';$('#toast').classList.remove('on');try{localStorage.setItem('bs-lang',l)}catch(e){}document.documentElement.lang=l;
 $$('#lmenu li').forEach(o=>o.setAttribute('aria-selected',o.dataset.l===l));$('#lflag').innerHTML=$(`#lmenu li[data-l=${l}] .flag`).innerHTML;$('#lcode').textContent=l.toUpperCase();
 $$('[data-t]').forEach(el=>{const v=T[l][el.dataset.t];if(typeof v==='string')el.textContent=v});
 renderMetro();$$('[data-tp]').forEach(el=>el.placeholder=T[l][el.dataset.tp]);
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
fetch(ROOT+'data/products.json?'+Date.now()).then(r=>r.json()).then(d=>{P=d.filter(p=>p.active!==false);P.forEach(p=>{p.img=at(p.img);p.full=at(p.full)});productLD();renderCat();renderStones();if(zSel>=0)showZ(zSel,false);renderCart();watch();if(location.hash.startsWith('#mehsul-'))openP(location.hash.slice(8));try{if(sessionStorage.getItem('bs-go')){sessionStorage.removeItem('bs-go');goHash()}}catch(e){}}).catch(()=>{$('#grid').innerHTML=`<p class="mid" style="grid-column:1/-1;padding:40px 0">${L==='az'?'Məhsullar yüklənmədi. Səhifəni yenilə və ya WhatsApp-a yaz: '+SITE.contact.phone+'':'Не удалось загрузить товары. Обновите страницу или напишите в WhatsApp: '+SITE.contact.phone+''}</p>`});
}
