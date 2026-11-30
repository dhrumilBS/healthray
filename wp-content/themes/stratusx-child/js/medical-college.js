(function(){
  window.dataLayer=window.dataLayer||[];
  function pushEvent(name,extra){var d={event:name,form:'medical_college_software_demo'};for(var k in (extra||{}))d[k]=extra[k];window.dataLayer.push(d);}
  var CODE='+91',MAX=10;
  function digits(v){var d=String(v).replace(/\D/g,'').replace(/^0+/,'');if(d.length>MAX&&d.indexOf('91')===0)d=d.slice(2);return d.length>MAX?d.slice(-MAX):d;}
  document.querySelectorAll('#a-form .mc-form, #myPopup .mc-form').forEach(function(box){
    var s1=box.querySelector('.mc-s1'),s2=box.querySelector('.mc-s2'),wrap=box.closest('.wpcf7')||box,f=box.closest('form');
    if(!s1||!s2) return;
    var bar=box.querySelector('.mc-bar'),lbl=box.querySelector('.mc-lbl'),pick=box.querySelector('.mc-pick'),bedIn=box.querySelector('[name="bed_size"]'),
        place=box.closest('#myPopup')?'popup':'hero',started=false;
    function step(n){s1.style.display=n===1?'':'none';s2.style.display=n===2?'':'none';if(bar)bar.style.width=n===1?'50%':'100%';if(lbl)lbl.textContent='STEP '+n+' OF 2';}
    box.querySelectorAll('.opts button[data-pick]').forEach(function(b){b.addEventListener('click',function(){
      var v=b.getAttribute('data-pick');
      if(bedIn)bedIn.value=v; if(pick)pick.textContent='Beds: '+v;
      box.querySelectorAll('.opts button').forEach(function(x){x.classList.toggle('is-picked',x===b);});
      step(2); var n=s2.querySelector('input:not([type="hidden"])'); if(n)n.focus({preventScroll:true});
      if(!started){started=true;pushEvent('mc_form_start',{bed_size:v,form_position:place});}
    });});
    box.querySelectorAll('.mc-change').forEach(function(b){b.addEventListener('click',function(){
      step(1); var o=s1.querySelector('.is-picked')||s1.querySelector('button'); if(o)o.focus({preventScroll:true});
    });});
    box.querySelectorAll('.field').forEach(function(fd){
      var l=fd.querySelector('label'),i=fd.querySelector('input:not([type="hidden"]),select');
      if(l&&i&&!i.hasAttribute('aria-label'))i.setAttribute('aria-label',l.textContent.replace('*','').trim());
    });
    var mob=box.querySelector('input[name="your-number"]');
    if(mob){
      var ph=document.createElement('span'),cc=document.createElement('span');
      ph.className='hr-phone';cc.className='hr-cc';cc.textContent=CODE;cc.setAttribute('aria-hidden','true');
      mob.parentNode.insertBefore(ph,mob);ph.appendChild(cc);ph.appendChild(mob);
      mob.value=digits(mob.value);mob.setAttribute('inputmode','numeric');mob.setAttribute('autocomplete','tel-national');mob.setAttribute('aria-label','WhatsApp number, India '+CODE);
      mob.addEventListener('input',function(){var d=mob.value.replace(/\D/g,'').replace(/^0+/,''),n=d.slice(0,d.indexOf('91')===0?MAX+2:MAX);if(n!==mob.value)mob.value=n;});
      mob.addEventListener('blur',function(){var n=digits(mob.value);if(n!==mob.value)mob.value=n;});
      if(f)f.addEventListener('formdata',function(e){var d=digits(mob.value);e.formData.set('your-number',d?CODE+' '+d:'');});
    }
    wrap.addEventListener('wpcf7invalid',function(){step(2);});
    wrap.addEventListener('wpcf7mailsent',function(){pushEvent('mc_form_sent',{bed_size:bedIn?bedIn.value:'',form_position:place});});
    wrap.addEventListener('wpcf7reset',function(){if(bedIn)bedIn.value='';if(pick)pick.textContent='';box.querySelectorAll('.opts button').forEach(function(x){x.classList.remove('is-picked');});step(1);});
  });
  (function(){var v=document.getElementById('walk'),sent=false;if(v)v.addEventListener('playing',function(){if(!sent){sent=true;pushEvent('mc_video_view');}});})();
  var bed='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7v12M3 15h18v4M21 15v-3a3 3 0 0 0-3-3h-7v6"/><circle cx="7" cy="11.5" r="2"/></svg>';
  document.querySelectorAll('#lglist .lg-badge').forEach(function(b){ b.insertAdjacentHTML('afterbegin',bed); });
  var copy=document.getElementById('lglist').cloneNode(true); copy.removeAttribute('id'); copy.setAttribute('aria-hidden','true');
  copy.querySelectorAll('img').forEach(function(i){ i.alt=''; });
  document.getElementById('lgtrack').appendChild(copy);
})();
(function(){
  var view=document.getElementById('cc6view'); if(!view) return;
  var tr=document.getElementById('cc6track'), cards=[].slice.call(tr.children), dots=document.getElementById('cc6dots'),
      pv=document.querySelector('.cc6prev'), nx=document.querySelector('.cc6next'), cur=0;
  cards.forEach(function(c,i){ var d=document.createElement('button'); d.type='button'; d.setAttribute('aria-label','Show point '+(i+1)); d.addEventListener('click',function(){ go(i); }); dots.appendChild(d);
    c.addEventListener('click',function(){ if(i!==cur) go(i); }); });
  function go(i){ cur=Math.max(0,Math.min(cards.length-1,i)); var c=cards[cur], vw=view.clientWidth;
    var x=c.offsetLeft-(vw-c.offsetWidth)/2, maxX=Math.max(0,tr.scrollWidth-vw); x=Math.max(0,Math.min(x,maxX)); tr.style.transform='translateX('+(-x)+'px)'; view.style.height=(c.offsetHeight+30)+'px';
    cards.forEach(function(k,j){ k.classList.toggle('on',j===cur); k.setAttribute('aria-hidden', j===cur?'false':'true'); });
    [].forEach.call(dots.children,function(d,j){ d.setAttribute('aria-current', j===cur?'true':'false'); }); pv.disabled=cur===0; nx.disabled=cur===cards.length-1; }
  pv.addEventListener('click',function(){ go(cur-1); }); nx.addEventListener('click',function(){ go(cur+1); });
  var sx=null; view.addEventListener('touchstart',function(e){ sx=e.touches[0].clientX; },{passive:true});
  view.addEventListener('touchend',function(e){ if(sx===null) return; var dx=e.changedTouches[0].clientX-sx; if(Math.abs(dx)>40) go(cur+(dx<0?1:-1)); sx=null; });
  addEventListener('resize',function(){ go(cur); }); addEventListener('load',function(){ go(cur); });
  go(0);
})();
(function(){
  var base=location.href.split('#')[0], txt='Have a look: Healthray for our teaching hospital. ABHA at registration, and the NMC numbers ready on one screen.';
  document.querySelectorAll('[data-share]').forEach(function(a){ a.href='https://wa.me/?text='+encodeURIComponent(txt+'\n'+base); a.target='_blank'; a.rel='noopener'; });
})();
(function(){
  var v=document.getElementById('walk'); if(!v) return; var fr=v.closest('.frame'),pb=document.getElementById('vplay');
  if(window.matchMedia&&matchMedia('(max-width:640px)').matches){v.poster=v.getAttribute('data-poster-phone');}
  var calm=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches, userPaused=false;
  function go(){v.preload='auto';v.play().catch(function(){fr.classList.add('paused');});}
  function toggle(){if(v.paused){userPaused=false;go();}else{userPaused=true;v.pause();fr.classList.add('paused');}}
  v.addEventListener('click',toggle); pb.addEventListener('click',toggle);
  v.addEventListener('playing',function(){fr.classList.remove('paused');});
  if(calm) fr.classList.add('paused');
  if('IntersectionObserver' in window){
    new IntersectionObserver(function(es){es.forEach(function(e){
      if(e.isIntersecting){ if(!calm&&!userPaused) go(); } else if(!v.paused){v.pause();}
    });},{threshold:.45}).observe(v);
  } else { fr.classList.add('paused'); }
})();
(function(){
  var mb=document.getElementById('mbar'),form=document.getElementById('a-form'),fin=document.getElementById('book'),formOut=false,finIn=false;
  if(!mb||!form||!fin||!('IntersectionObserver' in window)) return;
  var seen=0; function setBar(){ mb.classList.toggle('on',formOut&&!finIn&&seen===0); }
  var ctaIO=new IntersectionObserver(function(es){es.forEach(function(e){ if(e.isIntersecting&&!e.target._in) seen++; else if(!e.isIntersecting&&e.target._in) seen--; e.target._in=e.isIntersecting; }); seen=Math.max(0,seen); setBar();});
  document.querySelectorAll('section a.btn[href="#a-form"]').forEach(function(a){ ctaIO.observe(a); });
  new IntersectionObserver(function(es){es.forEach(function(e){formOut=!e.isIntersecting&&e.boundingClientRect.top<0;setBar();});}).observe(form);
  new IntersectionObserver(function(es){es.forEach(function(e){finIn=e.isIntersecting;setBar();});}).observe(fin);
})();
(function(){
  var calm=window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches;
  var ICON_PAUSE='<svg viewBox="0 0 16 16" aria-hidden="true"><rect x="3" y="2" width="3.5" height="12" rx="1" fill="currentColor"/><rect x="9.5" y="2" width="3.5" height="12" rx="1" fill="currentColor"/></svg>';
  var ICON_PLAY='<svg viewBox="0 0 16 16" aria-hidden="true"><path d="M4 2.5v11l9-5.5z" fill="currentColor"/></svg>';
  function pauseBtn(onToggle){
    var b=document.createElement('button'); b.type='button'; b.className='ms-pause';
    b.set=function(running){ b.innerHTML=running?ICON_PAUSE:ICON_PLAY; b.setAttribute('aria-label',running?'Pause the slides':'Play the slides'); };
    b.addEventListener('click',onToggle); return b;
  }
  function watch(el,cb){ if(!('IntersectionObserver' in window)){cb(true);return;} new IntersectionObserver(function(es){es.forEach(function(e){cb(e.isIntersecting);});},{threshold:.45}).observe(el); }
  (function(){
    var view=document.getElementById('cc6view'), dots=document.getElementById('cc6dots'), nx=document.querySelector('.cc6next');
    if(!view||!dots||!nx) return;
    var stopped=calm, inView=false, hover=false;
    var ctl=document.createElement('div'); ctl.className='ms-ctl'; dots.parentNode.insertBefore(ctl,dots); ctl.appendChild(dots);
    var pb=pauseBtn(function(){ stopped=!stopped; pb.set(!stopped); }); pb.set(!stopped); ctl.appendChild(pb);
    function user(e){ if(e.isTrusted&&!e.target.closest('.ms-pause')){ stopped=true; pb.set(false); } }
    [view, nx, document.querySelector('.cc6prev'), dots].forEach(function(n){ if(n){ n.addEventListener('pointerdown',user); n.addEventListener('touchstart',user,{passive:true}); } });
    view.addEventListener('mouseenter',function(){hover=true;}); view.addEventListener('mouseleave',function(){hover=false;});
    watch(view,function(v){inView=v;});
    setInterval(function(){ if(stopped||!inView||hover||document.hidden) return;
      if(nx.disabled){ dots.children[0]&&dots.children[0].click(); } else { nx.click(); } },5000);
  })();
  var mq=window.matchMedia('(max-width:640px)');
  function slider(track,label){
    if(!track) return; var items=[].slice.call(track.children), n=items.length; if(n<2) return;
    track.setAttribute('aria-roledescription','carousel'); track.setAttribute('aria-label',label);
    var ctl=document.createElement('div'); ctl.className='ms-ctl'; ctl.hidden=true;
    var dots=document.createElement('div'); dots.className='ms-dots'; ctl.appendChild(dots);
    items.forEach(function(it,i){ var d=document.createElement('button'); d.type='button'; d.setAttribute('aria-label','Show card '+(i+1)+' of '+n);
      d.addEventListener('click',function(){ stop(); go(i); }); dots.appendChild(d); });
    var stopped=calm, inView=false, cur=0, raf=0;
    var pb=pauseBtn(function(){ stopped=!stopped; pb.set(!stopped); }); pb.set(!stopped); ctl.appendChild(pb);
    track.parentNode.insertBefore(ctl,track.nextSibling);
    function on(){ return mq.matches; }
    function step(){ return n>1 ? items[1].offsetLeft-items[0].offsetLeft : track.clientWidth; }
    function fit(){ track.style.height = on() ? items[cur].offsetHeight+'px' : ''; }
    function mark(){ [].forEach.call(dots.children,function(d,j){ d.setAttribute('aria-current',j===cur?'true':'false'); }); fit(); }
    addEventListener('load',fit); addEventListener('resize',fit);
    if('ResizeObserver' in window){ var ro=new ResizeObserver(function(){ fit(); }); items.forEach(function(it){ ro.observe(it); }); }
    function go(i){ cur=(i+n)%n; track.scrollTo({left:items[cur].offsetLeft-items[0].offsetLeft, behavior:calm?'auto':'smooth'}); mark(); }
    function stop(){ stopped=true; pb.set(false); }
    track.addEventListener('scroll',function(){ cancelAnimationFrame(raf); raf=requestAnimationFrame(function(){ var c=Math.round(track.scrollLeft/step()); c=Math.max(0,Math.min(n-1,c)); if(c!==cur){cur=c;mark();} }); },{passive:true});
    ['pointerdown','touchstart','wheel'].forEach(function(t){ track.addEventListener(t,function(e){ if(e.isTrusted) stop(); },{passive:true}); });
    function apply(){ var m=on(); track.classList.toggle('ms-on',m); ctl.hidden=!m; if(m){ track.scrollLeft=items[cur].offsetLeft-items[0].offsetLeft; } mark(); }
    if(mq.addEventListener) mq.addEventListener('change',apply); else mq.addListener(apply);
    apply(); watch(track,function(v){inView=v;});
    setInterval(function(){ if(!on()||stopped||!inView||document.hidden) return; go(cur+1); },5000);
  }
  slider(document.querySelector('#nmc .c4grid'),'What NMC checks');
  slider(document.querySelector('#size .z5rows'),'How Healthray runs a teaching hospital');
})();
