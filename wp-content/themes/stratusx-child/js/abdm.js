/* Healthray: ABDM page (/abdm/, temp-abdm-landing.php). No jQuery. The demo form is the normal NEW LEAD FORM. */
(function(){
  window.dataLayer=window.dataLayer||[];
  function pushEvent(name,extra){var d={event:name,page_type:'abdm'};for(var k in (extra||{}))d[k]=extra[k];window.dataLayer.push(d);}

  /* ---- certificate: bigger view */
  var dlg=document.getElementById('cert-d');
  if(dlg){
    document.querySelectorAll('.hr-abdm .cert').forEach(function(b){ b.addEventListener('click',function(){
      if(dlg.showModal){ dlg.showModal(); } else { window.open(dlg.querySelector('.dl a').href,'_blank','noopener'); }
      pushEvent('abdm_certificate_open');
    }); });
    dlg.querySelector('.x').addEventListener('click',function(){ dlg.close(); });
    dlg.addEventListener('click',function(e){ if(e.target===dlg){ dlg.close(); } });
  }

  /* ---- "Book a free ABDM demo" links jump to the form */
  document.querySelectorAll('.hr-abdm .todemo').forEach(function(a){ a.addEventListener('click',function(e){
    e.preventDefault(); var t=document.getElementById('demo-form'); if(t){ t.scrollIntoView({behavior:'smooth',block:'center'}); }
    var where=(a.closest('section[id]')||{}).id||'top';
    pushEvent(where==='book-demo'?'abdm_lastcall_click':'abdm_case_demo_click');
  }); });

  /* ---- GTM events: "which case is yours" tabs, questions, outside links */
  document.addEventListener('click',function(e){
    if(!e.target.closest)return;
    var t=e.target.closest('.hr-abdm .rule .tab'); if(t){ pushEvent('abdm_case_click',{case_name:t.textContent.trim()}); return; }
    var a=e.target.closest('.hr-abdm a[href^="http"]'); if(!a)return;
    pushEvent('abdm_link_click',{link:a.getAttribute('href')});
  });
  [].forEach.call(document.querySelectorAll('.hr-abdm .ask details'),function(d){d.addEventListener('toggle',function(){
    if(d.open){var q=d.querySelector('summary');pushEvent('abdm_faq_open',{question:q?q.textContent.trim():''});}});});

  /* ---- section 2: pick what you run; the answers also change on their own */
  document.querySelectorAll('.hr-abdm .rule .rpick').forEach(function(pk){
    var tabs=[].slice.call(pk.querySelectorAll('.tab')), hold=pk.querySelector('.hold');
    var cur=0, held=false, over=false, seen=false, focus=false;
    /* time for each answer: long enough to read it (4 s + 1/4 s per word, at least 8 s) */
    var durs=tabs.map(function(t){ var n=(document.getElementById(t.getAttribute('aria-controls')).textContent.match(/\S+/g)||[]).length; return Math.max(8, Math.round(4+n/4)); });
    function open(i){ cur=i; pk.style.setProperty('--dur', durs[i]+'s'); tabs.forEach(function(x,n){ var on=n===i; x.setAttribute('aria-expanded', on?'true':'false'); document.getElementById(x.getAttribute('aria-controls')).classList.toggle('off', !on); }); }
    function sync(){ pk.classList.toggle('idle', held||over||focus||!seen); }
    function stop(){ pk.classList.remove('auto'); if(hold){ hold.hidden=true; } }
    pk.classList.add('js'); open(0);
    tabs.forEach(function(t,i){
      t.addEventListener('click',function(){ stop(); open(i); });
      t.addEventListener('keydown',function(e){ var n = e.key==='ArrowDown' ? i+1 : e.key==='ArrowUp' ? i-1 : -1; if(n>=0 && n<tabs.length){ e.preventDefault(); stop(); tabs[n].focus(); open(n); } });
      /* the thin line has filled: show the next answer */
      t.addEventListener('animationend',function(e){ if(e.animationName==='hr-abdm-s2fill' && pk.classList.contains('auto')){ open((cur+1)%tabs.length); } });
    });
    var calm = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if(calm || !('IntersectionObserver' in window)){ return; }
    pk.classList.add('auto'); sync();
    if(hold){
      hold.hidden=false;
      hold.addEventListener('click',function(){ held=!held; hold.setAttribute('aria-pressed', held?'true':'false'); hold.textContent = held ? 'Play' : 'Pause'; sync(); });
    }
    pk.addEventListener('pointerenter',function(e){ if(e.pointerType==='mouse'){ over=true; sync(); } });
    pk.addEventListener('pointerleave',function(){ over=false; sync(); });
    pk.addEventListener('focusin',function(e){ focus = e.target!==hold; sync(); });
    pk.addEventListener('focusout',function(){ focus=false; sync(); });
    new IntersectionObserver(function(en){ seen = en[0].isIntersecting; sync(); }, {threshold:.4}).observe(pk);
  });
})();
