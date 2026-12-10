/* Healthray: Contact page (/contact/, temp-contact.php). No jQuery. The form is the normal CF7 form (da67515).
   GTM events, and the logo strip loop. */
(function () {
  window.dataLayer = window.dataLayer || [];
  function pushEvent(name, extra) { var d = { event: name, page_type: 'contact' }; for (var k in (extra || {})) d[k] = extra[k]; window.dataLayer.push(d); }

  /* help number tap, form sent, questions */
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('.hr-contact a[href^="tel:"]'); if (a) pushEvent('contact_support_call_click');
  });
  document.addEventListener('wpcf7mailsent', function (e) {
    if (e.target && e.target.closest && e.target.closest('.hr-contact')) pushEvent('contact_form_sent', { form: 'contact_demo' });
  });
  /* questions: one answer open at a time (the first is open on load). name="contact-faq" does this in new browsers; this covers the rest */
  var qs = document.querySelectorAll('.hr-contact #faq details');
  [].forEach.call(qs, function (d) {
    d.addEventListener('toggle', function () {
      if (!d.open) return;
      [].forEach.call(qs, function (o) { if (o !== d && o.open) o.open = false; });
      var q = d.querySelector('summary'); pushEvent('contact_faq_open', { question: q ? q.textContent.trim() : '' });
    });
  });

  /* logo strip: bed icon on every badge, then a hidden copy so the strip loops without a gap */
  var bed = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7v12M3 15h18v4M21 15v-3a3 3 0 0 0-3-3h-7v6"/><circle cx="7" cy="11.5" r="2"/></svg>';
  [].forEach.call(document.querySelectorAll('.hr-contact .marquee-track'), function (t) {
    var l = t.querySelector('ul'); if (!l) return;
    [].forEach.call(l.querySelectorAll('.lg-badge'), function (b) { b.insertAdjacentHTML('afterbegin', bed); });
    var c = l.cloneNode(true); c.setAttribute('aria-hidden', 'true');
    [].forEach.call(c.querySelectorAll('img'), function (i) { i.alt = ''; });
    t.appendChild(c);
  });
})();