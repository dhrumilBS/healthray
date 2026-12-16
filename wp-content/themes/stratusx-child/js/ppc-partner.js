/* Partner Meta ads page (temp-ppc-partner-meta.php): ad-matched headline, form steps, earnings calculator, sticky bar. Loaded deferred. */
(function() {
  'use strict';
  var VARIANTS = {
    callout: {
      h: 'Already work with hospitals? ',
      a: 'Earn up to 40% commission, every year.'
    },
    asset: {
      h: 'Your hospital contacts can ',
      a: 'pay you every year.'
    },
    insight: {
      h: 'Hospitals ask you which software to buy. ',
      a: 'Now get paid for it.'
    },
    number: {
      h: 'One hospital deal can pay you ',
      a: 'up to ₹1,20,000 every year.',
      s: 'Introduce hospitals and clinics to Healthray. We do the demo, setup and support. On a ₹3 lakh hospital deal, you earn up to ₹1,20,000, every year they continue.'
    }
  };
  var params = new URLSearchParams(location.search);
  var v = (params.get('v') || 'callout').toLowerCase();
  if (!VARIANTS[v]) v = 'callout';
  var title = document.getElementById('hero-title');
  title.textContent = VARIANTS[v].h;
  var accent = document.createElement('span');
  accent.className = 'acc';
  accent.textContent = VARIANTS[v].a;
  title.appendChild(accent);
  if (VARIANTS[v].s) document.getElementById('hero-sub').textContent = VARIANTS[v].s;

  window.dataLayer = window.dataLayer || [];

  function track(event, data) {
    dataLayer.push(Object.assign({
      event: event,
      segment: 'partner',
      channel: 'meta',
      variant: v
    }, data || {}));
  }
  var reduceMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;

  var formHost = document.getElementById('hr-partner-cf7');
  var formHome = document.getElementById('hr-partner-form-home');
  var dialog = document.getElementById('hr-partner-modal');
  var modalSlot = document.getElementById('hr-partner-modal-slot');
  var previousFocus = null;
  var activeLocation = 'hero';

  function setTracking(loc) {
    activeLocation = loc || '';
    var values = {
      variant: v,
      cta_type: 'apply',
      cta_location: loc || ''
    };
    ['gclid', 'fbclid', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'].forEach(function(k) {
      var val = params.get(k);
      if (val) values[k] = val.slice(0, 200);
    });
    formHost.querySelectorAll('input[type="hidden"]').forEach(function(input) {
      var key = input.name.replace(/_cf7$/, '');
      if (Object.prototype.hasOwnProperty.call(values, key)) input.value = values[key];
    });
  }
  setTracking('hero');

  function openForm(e, loc) {
    e.preventDefault();
    previousFocus = e.currentTarget;
    setTracking(loc);
    track('cta_click', {
      cta_type: 'apply',
      cta_location: loc
    });
    if (typeof dialog.showModal !== 'function') {
      document.getElementById('start').scrollIntoView({
        behavior: reduceMotion ? 'auto' : 'smooth'
      });
      return;
    }
    modalSlot.appendChild(formHost);
    dialog.showModal();
    document.documentElement.classList.add('hr-partner-modal-open');
    focusFormStep();
  }
  document.querySelectorAll('.js-start').forEach(function(el) {
    el.setAttribute('aria-haspopup', 'dialog');
    el.setAttribute('aria-controls', 'hr-partner-modal');
    el.addEventListener('click', function(e) {
      openForm(e, el.dataset.cta);
    });
  });
  dialog.querySelector('.hr-partner-modal-close').addEventListener('click', function() {
    dialog.close();
  });
  dialog.addEventListener('click', function(e) {
    if (e.target !== dialog) return;
    var r = dialog.getBoundingClientRect();
    if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) dialog.close();
  });
  dialog.addEventListener('close', function() {
    formHome.appendChild(formHost);
    setTracking('hero');
    document.documentElement.classList.remove('hr-partner-modal-open');
    if (previousFocus) previousFocus.focus({
      preventScroll: true
    });
  });
  var started = false;
  formHost.addEventListener('input', function() {
    if (!started) {
      started = true;
      track('form_start');
    }
  });
  formHost.addEventListener('wpcf7mailsent', function() {
    track('form_success', {
      form: 'partner_ppc'
    });
  });

  var cf7Form = formHost.querySelector('form');
  var stepOne = formHost.querySelector('.hr-fstep-1');
  var stepTwo = formHost.querySelector('.hr-fstep-2');
  var currentStep = 1;

  function focusFormStep() {
    var scope = stepOne && stepTwo ? (currentStep === 1 ? stepOne : stepTwo) : formHost;
    var first = scope.querySelector('input:not([type="hidden"]):not([type="submit"]):not([disabled]),select,textarea') || scope.querySelector('button');
    if (first) first.focus({
      preventScroll: true
    });
  }

  if (cf7Form && stepOne && stepTwo) {
    var roleInput = cf7Form.querySelector('input[name="speciality"]');
    var roleButtons = stepOne.querySelectorAll('.hr-role-option');
    var roleBox = stepOne.querySelector('.hr-role');
    var roleError = stepOne.querySelector('.hr-role-err');
    var back = stepTwo.querySelector('.hr-back');
    var stepLabel = formHost.querySelector('.hr-fsteps-label');
    var pickedLabel = stepTwo.querySelector('.hr-picked-label');

    var countError = stepTwo.querySelector('.hr-count-err');
    var countInput = cf7Form.querySelector('input[name="bed_size"]');
    var countButtons = stepTwo.querySelectorAll('.hr-count-option');
    var countAllowed = ['1–5', '6–20', 'More than 20', 'None yet'];

    function countValue() {
      if (!countInput) return '';
      var checked = cf7Form.querySelector('input[name="bed_size"]:checked');
      if (checked) return checked.value;
      return countInput.type === 'radio' ? '' : countInput.value;
    }

    function validHospitalCount(showError) {
      if (!countButtons.length) return true;
      var selected = countAllowed.indexOf(countValue()) !== -1;
      if (countError && showError) countError.hidden = selected;
      return selected;
    }
    countButtons.forEach(function(btn) {
      btn.addEventListener('click', function() {
        countButtons.forEach(function(b) {
          var active = b === btn;
          b.classList.toggle('is-selected', active);
          b.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
        if (countInput) {
          countInput.value = btn.dataset.value;
          countInput.dispatchEvent(new Event('change', {
            bubbles: true
          }));
        }
        if (countError) countError.hidden = true;
      });
    });

    var mobileField = cf7Form.querySelector('input[name="your-number"]');
    var mobileError = stepTwo.querySelector('.hr-mobile-err');

    function normalizeMobile(value) {
      var digits = value.replace(/\D/g, '');
      if (digits.length === 12 && digits.slice(0, 2) === '91') return digits.slice(2);
      if (digits.length === 11 && digits.charAt(0) === '0') return digits.slice(1);
      return digits.slice(0, 10);
    }
    cf7Form.addEventListener('formdata', function(event) {
      var digits = mobileField ? normalizeMobile(mobileField.value) : '';
      event.formData.set('your-number', /^\d{10}$/.test(digits) ? '+91 ' + digits : '');
      if (countInput) event.formData.set('bed_size', countValue());
      if (roleInput) event.formData.set('speciality', roleInput.value);
    });

    var status = document.createElement('span');
    status.setAttribute('role', 'status');
    status.setAttribute('aria-live', 'polite');
    status.style.cssText = 'position:absolute;width:1px;height:1px;padding:0;overflow:hidden;clip-path:inset(50%);white-space:nowrap';
    formHost.appendChild(status);

    function chosenRole() {
      return roleInput && roleInput.value ? roleInput.value : '';
    }

    function clearRole() {
      if (roleInput) roleInput.value = '';
      roleButtons.forEach(function(b) {
        b.classList.remove('is-selected');
        b.setAttribute('aria-pressed', 'false');
      });
    }

    function showStep(step, focus) {
      currentStep = step;
      formHost.dataset.step = String(step);
      stepOne.hidden = step !== 1;
      stepTwo.hidden = step !== 2;
      var text = 'Step ' + step + ' of 2';
      if (stepLabel) stepLabel.textContent = text;
      status.textContent = text;
      if (pickedLabel) pickedLabel.textContent = chosenRole();
      if (focus) focusFormStep();
    }
    roleButtons.forEach(function(btn) {
      btn.addEventListener('click', function() {
        roleButtons.forEach(function(b) {
          var on = b === btn;
          b.classList.toggle('is-selected', on);
          b.setAttribute('aria-pressed', on ? 'true' : 'false');
        });
        if (roleInput) roleInput.value = btn.dataset.value;
        if (roleError) roleError.hidden = true;
        if (roleBox) roleBox.classList.remove('invalid');
        if (!started) {
          started = true;
          track('form_start');
        }
        track('form_step', {
          step: 2,
          partner_type: btn.dataset.value
        });
        showStep(2, true);
      });
    });
    if (back) back.addEventListener('click', function() {
      showStep(1, true);
    });

    function validMobile() {
      var valid = !!mobileField && /^[6-9]\d{9}$/.test(mobileField.value) && !/^(\d)\1{9}$/.test(mobileField.value) && mobileField.value !== '9876543210';
      if (mobileError) {
        mobileError.hidden = valid;
        mobileError.textContent = 'Please enter a valid 10-digit WhatsApp number.';
      }
      if (mobileField) {
        mobileField.setCustomValidity(valid ? '' : 'Please enter a valid 10-digit WhatsApp number.');
        mobileField.setAttribute('aria-invalid', valid ? 'false' : 'true');
      }
      return valid;
    }
    var nameField = cf7Form.querySelector('input[name="your-name"]');
    if (nameField && !nameField.getAttribute('autocomplete')) nameField.setAttribute('autocomplete', 'name');
    var emailField = cf7Form.querySelector('input[name="your-email"]');
    if (emailField && !emailField.getAttribute('autocomplete')) emailField.setAttribute('autocomplete', 'email');
    var cityField = cf7Form.querySelector('input[name="your-city"]');
    if (cityField && !cityField.getAttribute('autocomplete')) cityField.setAttribute('autocomplete', 'address-level2');
    if (mobileField) {
      if (!mobileField.getAttribute('autocomplete')) mobileField.setAttribute('autocomplete', 'tel-national');
      mobileField.setAttribute('inputmode', 'numeric');
      mobileField.setAttribute('pattern', '[0-9]{10}');
      mobileField.removeAttribute('maxlength');
      mobileField.value = normalizeMobile(mobileField.value);
      if (mobileError) {
        mobileError.id = 'hr-partner-mobile-error';
        var describedBy = (mobileField.getAttribute('aria-describedby') || '').split(/\s+/).filter(Boolean);
        if (describedBy.indexOf(mobileError.id) === -1) describedBy.push(mobileError.id);
        mobileField.setAttribute('aria-describedby', describedBy.join(' '));
      }
      mobileField.addEventListener('input', function(event) {
        mobileField.value = event.inputType === 'insertText' ? mobileField.value.replace(/\D/g, '').slice(0, 10) : normalizeMobile(mobileField.value);
        if (mobileError && !mobileError.hidden) {
          validMobile();
        } else {
          mobileField.setCustomValidity('');
          mobileField.setAttribute('aria-invalid', 'false');
        }
      });
    }

    [nameField, emailField, cityField, mobileField].forEach(function(field) {
      if (!field) return;
      field.addEventListener('input', function() {
        var okay = field.value.trim() !== '';
        if (field === emailField) okay = field.validity.valid;
        if (field === mobileField) okay = /^[6-9]\d{9}$/.test(field.value);
        if (!okay) return;
        field.classList.remove('wpcf7-not-valid');
        field.removeAttribute('aria-invalid');
        var wrap = field.closest('.wpcf7-form-control-wrap');
        if (wrap) {
          var tip = wrap.querySelector('.wpcf7-not-valid-tip');
          if (tip) tip.remove();
        }
        if (field === mobileField && mobileError) mobileError.hidden = true;
      });
    });

    cf7Form.addEventListener('submit', function(e) {
      if (currentStep === 1 || !chosenRole()) {
        e.preventDefault();
        e.stopImmediatePropagation();
        showStep(1, true);
        if (roleError) roleError.hidden = false;
        if (roleBox) roleBox.classList.add('invalid');
        return;
      }
      var mobileValid = validMobile();
      var countValid = validHospitalCount(true);
      if (!mobileValid || !countValid) {
        e.preventDefault();
        e.stopImmediatePropagation();
        if (!mobileValid && mobileField) mobileField.focus();
        else if (!countValid && countButtons.length) countButtons[0].focus();
      }
    }, true);

    cf7Form.addEventListener('reset', function() {
      setTimeout(function() {
        clearRole();
        if (roleError) roleError.hidden = true;
        if (roleBox) roleBox.classList.remove('invalid');
        if (mobileError) mobileError.hidden = true;
        if (countError) countError.hidden = true;
        if (countInput && countInput.type !== 'radio') countInput.value = '';
        countButtons.forEach(function(btn) {
          btn.classList.remove('is-selected');
          btn.setAttribute('aria-pressed', 'false');
        });
        if (mobileField) {
          mobileField.setCustomValidity('');
          mobileField.removeAttribute('aria-invalid');
        }
        showStep(1, false);
        setTracking(activeLocation);
      }, 0);
    });

    formHost.addEventListener('wpcf7invalid', function(e) {
      var invalid = e.detail && e.detail.apiResponse && e.detail.apiResponse.invalid_fields || [];
      var roleInvalid = invalid.some(function(field) {
        return field.field === 'speciality';
      });
      showStep(roleInvalid ? 1 : 2, true);
    });

    showStep(1, false);
  }

  var RATE = 0.40;
  var CLINIC_DEAL = 30000;
  var calc = {
    hosp: 3,
    clin: 10,
    deal: 300000
  };
  var hospRange = document.getElementById('calc-hosp');
  var clinRange = document.getElementById('calc-clin');

  function inr(n) {
    return '₹' + Math.round(n).toLocaleString('en-IN');
  }

  function setText(id, text) {
    var el = document.getElementById(id);
    if (el) el.textContent = text;
  }

  function updateCalc() {
    var yearly = calc.hosp * calc.deal * RATE + calc.clin * CLINIC_DEAL * RATE;
    var y1 = yearly,
      y2 = 2 * yearly,
      y3 = 3 * yearly;
    setText('calc-hosp-out', calc.hosp);
    setText('calc-clin-out', calc.clin);
    setText('calc-y1', inr(y1));
    setText('calc-y2', inr(y2));
    setText('calc-y3', inr(y3));
    setText('calc-total', inr(y1 + y2 + y3));
    setText('calc-month', inr(y3 / 12) + ' a month');
    document.getElementById('calc-bar1').style.width = y3 ? Math.round(y1 / y3 * 100) + '%' : '0%';
    document.getElementById('calc-bar2').style.width = y3 ? Math.round(y2 / y3 * 100) + '%' : '0%';
    document.querySelectorAll('#calc .preset').forEach(function(b) {
      b.classList.toggle('on', +b.dataset.h === calc.hosp && +b.dataset.c === calc.clin);
    });
    document.querySelectorAll('#calc .size').forEach(function(b) {
      b.classList.toggle('on', +b.dataset.deal === calc.deal);
    });
  }
  var calcUsed = false;

  function calcTouched() {
    if (!calcUsed) {
      calcUsed = true;
      track('calculator_use');
    }
  }
  document.querySelectorAll('#calc .preset').forEach(function(b) {
    b.addEventListener('click', function() {
      calc.hosp = +b.dataset.h;
      calc.clin = +b.dataset.c;
      hospRange.value = calc.hosp;
      clinRange.value = calc.clin;
      calcTouched();
      updateCalc();
    });
  });
  document.querySelectorAll('#calc .size').forEach(function(b) {
    b.addEventListener('click', function() {
      calc.deal = +b.dataset.deal;
      calcTouched();
      updateCalc();
    });
  });
  hospRange.addEventListener('input', function() {
    calc.hosp = +hospRange.value;
    calcTouched();
    updateCalc();
  });
  clinRange.addEventListener('input', function() {
    calc.clin = +clinRange.value;
    calcTouched();
    updateCalc();
  });
  setText('calc-top', inr(3 * (5 * 300000 * RATE + 20 * CLINIC_DEAL * RATE) / 12));
  updateCalc();

  var sticky = document.getElementById('sticky');
  var heroForm = document.getElementById('start');
  var stickyShown = false,
    ticking = false;

  function onScroll() {
    ticking = false;
    var r = heroForm.getBoundingClientRect();
    var show = r.bottom < 0 || r.top > innerHeight;
    if (show !== stickyShown) {
      stickyShown = show;
      sticky.classList.toggle('show', show);
      sticky.setAttribute('aria-hidden', show ? 'false' : 'true');
      sticky.querySelectorAll('a').forEach(function(a) {
        a.tabIndex = show ? 0 : -1;
      });
    }
  }
  addEventListener('scroll', function() {
    if (!ticking) {
      ticking = true;
      requestAnimationFrame(onScroll);
    }
  }, {
    passive: true
  });
  addEventListener('resize', onScroll);
  onScroll();

  var yr = document.getElementById('yr');
  if (yr) yr.textContent = new Date().getFullYear();
})();
