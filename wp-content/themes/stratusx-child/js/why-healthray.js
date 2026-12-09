/* Healthray: Why Healthray page (/why-healthray/, temp-why-healthray-landing.php). No jQuery. The demo form is the normal NEW LEAD FORM. */
(function(){
  window.dataLayer=window.dataLayer||[];
  function pushEvent(name,extra){var d={event:name,page_type:'why_healthray'};for(var k in (extra||{}))d[k]=extra[k];window.dataLayer.push(d);}

  /* ---- GTM events: help number, "Book a free demo" buttons, jump link, links to other pages and certificates, questions, video */
  document.addEventListener('click',function(e){
    var a=e.target.closest&&e.target.closest('.hr-why a'); if(!a)return;
    var h=a.getAttribute('href')||'', where=(a.closest('section[id]')||{}).id||'top';
    if(h.indexOf('tel:')===0) pushEvent('why_call_click',{link_section:where});
    else if(h==='#a-form') pushEvent(where==='book'?'why_lastcall_click':'why_demo_click',{link_section:where});
    else if(h==='#answers') pushEvent('why_jump_click');
    else if(h.indexOf('http')===0) pushEvent('why_link_click',{link:h,link_section:where});
  });
  [].forEach.call(document.querySelectorAll('.hr-why #faq details'),function(d){d.addEventListener('toggle',function(){
    if(d.open){var q=d.querySelector('summary');pushEvent('why_faq_open',{question:q?q.textContent.trim():''});}});});
  var tv=document.getElementById('tourVideo'), seen=false;
  if(tv) tv.addEventListener('playing',function(){ if(!seen){ seen=true; pushEvent('why_video_play'); } });

  // logo strip: bed icon on every chip, then a hidden copy so the strip loops without a gap
  var bed='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7v12M3 15h18v4M21 15v-3a3 3 0 0 0-3-3h-7v6"/><circle cx="7" cy="11.5" r="2"/></svg>';
  document.querySelectorAll('#lglist .lg-badge').forEach(function(b){ b.insertAdjacentHTML('afterbegin',bed); });
  var copy=document.getElementById('lglist').cloneNode(true); copy.removeAttribute('id'); copy.setAttribute('aria-hidden','true');
  copy.querySelectorAll('img').forEach(function(i){ i.alt=''; });
  document.getElementById('lgtrack').appendChild(copy);

  // Section 3: video loads when it comes on screen, plays muted on a loop; play/pause and full screen buttons.
  var player=document.getElementById('player'), vid=document.getElementById('tourVideo'), vsrc=vid.querySelector('source'), vbtn=document.getElementById('tourBtn'), userPaused=false;
  var still=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function vload(){ if(!vsrc.getAttribute('src')){ vsrc.src=vsrc.getAttribute('data-src'); vid.load(); } }
  function vplay(){ vload(); var p=vid.play(); if(p&&p.catch) p.catch(function(){}); }
  vid.addEventListener('playing',function(){ player.classList.add('is-ready','is-playing'); vbtn.setAttribute('aria-label','Pause the video tour'); });
  vid.addEventListener('pause',function(){ player.classList.remove('is-playing'); vbtn.setAttribute('aria-label','Play the video tour'); });
  vbtn.addEventListener('click',function(){ if(vid.paused){ userPaused=false; vplay(); } else { userPaused=true; vid.pause(); } });
  document.getElementById('tourFs').addEventListener('click',function(){ vplay(); (player.requestFullscreen||player.webkitRequestFullscreen||function(){}).call(player); });
  if(!still && 'IntersectionObserver' in window){
    new IntersectionObserver(function(es){ es.forEach(function(e){ if(e.isIntersecting){ if(!userPaused) vplay(); } else if(!vid.paused){ vid.pause(); } }); },{threshold:.4}).observe(player);
  }
})();
