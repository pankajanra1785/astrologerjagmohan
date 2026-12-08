(function () {
  'use strict';

  var form = document.getElementById('booking-form');
  if (!form) return;

  var currentStep = 1;
  var totalSteps = 5;
  var feeAmountEl = document.getElementById('fee-amount');
  var paymentAmountEl = document.getElementById('payment-amount-display');
  var confirmHint = document.getElementById('confirm-hint');
  var reviewBox = document.getElementById('review-box');
  var serviceSelect = document.getElementById('service_slug');
  var progressItems = document.querySelectorAll('#booking-progress li');

  function formatINR(n) {
    try {
      return '₹' + Number(n).toLocaleString('en-IN');
    } catch (e) {
      return '₹' + n;
    }
  }

  function selectedOption() {
    return serviceSelect.options[serviceSelect.selectedIndex];
  }

  function selectedPrice() {
    var opt = selectedOption();
    if (!opt || !opt.value) return 1100;
    return parseInt(opt.getAttribute('data-price') || '1100', 10);
  }

  function selectedFields() {
    var opt = selectedOption();
    if (!opt || !opt.value) return ['birth'];
    return (opt.getAttribute('data-fields') || 'birth').split(',').filter(Boolean);
  }

  function updateFeeUI() {
    var price = selectedPrice();
    var label = formatINR(price);
    if (feeAmountEl) feeAmountEl.textContent = label;
    if (paymentAmountEl) paymentAmountEl.textContent = label;
    var opt = selectedOption();
    if (confirmHint) {
      confirmHint.hidden = !(opt && opt.getAttribute('data-confirm') === '1');
    }
    updateFieldGroups();
  }

  function updateFieldGroups() {
    var fields = selectedFields();
    form.querySelectorAll('.field-group').forEach(function (group) {
      var key = group.getAttribute('data-fields');
      var show = fields.indexOf(key) !== -1;
      // "notes" can accompany birth
      if (key === 'notes' && fields.indexOf('notes') !== -1) show = true;
      group.hidden = !show;
    });
  }

  function showStep(step) {
    currentStep = step;
    form.querySelectorAll('.booking-step').forEach(function (fs) {
      var s = parseInt(fs.getAttribute('data-step'), 10);
      var active = s === step;
      fs.classList.toggle('is-active', active);
      fs.hidden = !active;
    });
    progressItems.forEach(function (li) {
      var s = parseInt(li.getAttribute('data-step'), 10);
      li.classList.toggle('is-active', s === step);
      li.classList.toggle('is-complete', s < step);
    });
    if (step === 4) buildReview();
    form.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' });
  }

  function validateStep(step) {
    clearErrors();
    if (step === 1) {
      if (!serviceSelect.value) {
        return fail(serviceSelect, 'Please select a service.');
      }
      return true;
    }
    if (step === 2) {
      var name = form.full_name;
      var mobile = form.mobile;
      var email = form.email;
      if (!name.value.trim()) return fail(name, 'Full name is required.');
      if (!/^\+?[\d\s-]{10,20}$/.test(mobile.value.trim())) return fail(mobile, 'Enter a valid mobile number.');
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) return fail(email, 'Enter a valid email address.');
      return true;
    }
    if (step === 3) {
      var fields = selectedFields();
      if (fields.indexOf('kundli_matching') !== -1) {
        if (!form.p1_dob.value || !form.p2_dob.value) {
          return fail(form.p1_dob, 'Please provide date of birth for both persons.');
        }
      }
      if (fields.indexOf('prashna') !== -1) {
        if (!form.prashna_question.value.trim()) {
          return fail(form.prashna_question, 'Please enter your specific question.');
        }
      }
      return true;
    }
    if (step === 4) {
      if (!form.accept_privacy.checked) return fail(form.accept_privacy, 'Please accept the Privacy Policy.');
      if (!form.accept_terms.checked) return fail(form.accept_terms, 'Please accept the Terms and Refund Policy.');
      return true;
    }
    return true;
  }

  function fail(el, msg) {
    if (el && el.focus) el.focus();
    showFormError(msg);
    return false;
  }

  function showFormError(msg) {
    var existing = form.querySelector('.step-error');
    if (existing) existing.remove();
    var step = form.querySelector('.booking-step.is-active');
    if (!step) return;
    var div = document.createElement('div');
    div.className = 'alert alert-error step-error';
    div.setAttribute('role', 'alert');
    div.textContent = msg;
    step.insertBefore(div, step.querySelector('.step-actions'));
  }

  function clearErrors() {
    form.querySelectorAll('.step-error').forEach(function (el) { el.remove(); });
  }

  function buildReview() {
    if (!reviewBox) return;
    var opt = selectedOption();
    var rows = [
      ['Service', opt ? opt.textContent.replace(/\s—.*$/, '') : ''],
      ['Fee', formatINR(selectedPrice())],
      ['Name', form.full_name.value],
      ['Mobile', form.mobile.value],
      ['Email', form.email.value],
      ['WhatsApp', form.whatsapp_number.value || form.mobile.value],
      ['City / Country', [form.city.value, form.country.value].filter(Boolean).join(', ') || '—'],
      ['Consultation method', form.consultation_method.value],
      ['Preferred date/time', [form.preferred_date.value, form.preferred_time.value].filter(Boolean).join(' ') || 'Subject to confirmation']
    ];
    var fields = selectedFields();
    if (fields.indexOf('birth') !== -1) {
      rows.push(['Birth date', form.dob.value || '—']);
      rows.push(['Birth time accuracy', form.birth_time_accuracy.value]);
      rows.push(['Place of birth', form.pob.value || '—']);
    }
    if (fields.indexOf('kundli_matching') !== -1) {
      rows.push(['Person 1', [form.p1_name.value, form.p1_dob.value].filter(Boolean).join(' · ') || 'Provided']);
      rows.push(['Person 2', [form.p2_name.value, form.p2_dob.value].filter(Boolean).join(' · ') || 'Provided']);
    }
    var html = '<dl>';
    rows.forEach(function (r) {
      html += '<dt>' + escapeHtml(r[0]) + '</dt><dd>' + escapeHtml(r[1]) + '</dd>';
    });
    html += '</dl><p class="form-hint">Full birth details are sent securely to the server and are not shown in payment URLs.</p>';
    reviewBox.innerHTML = html;
  }

  function escapeHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  form.querySelectorAll('[data-next]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (!validateStep(currentStep)) return;
      if (currentStep < totalSteps) showStep(currentStep + 1);
    });
  });

  form.querySelectorAll('[data-prev]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (currentStep > 1) showStep(currentStep - 1);
    });
  });

  serviceSelect.addEventListener('change', updateFeeUI);
  updateFeeUI();

  // Expose helpers for payment.js
  window.BookingForm = {
    form: form,
    getPayload: function () {
      var data = new FormData(form);
      var obj = {};
      data.forEach(function (v, k) {
        obj[k] = v;
      });
      obj.accept_privacy = form.accept_privacy.checked ? 1 : 0;
      obj.accept_terms = form.accept_terms.checked ? 1 : 0;
      return obj;
    },
    selectedPrice: selectedPrice,
    showStep: showStep,
    setLoading: function (loading) {
      var payBtn = document.getElementById('pay-button');
      if (!payBtn) return;
      payBtn.classList.toggle('is-loading', loading);
      payBtn.disabled = loading;
      var label = payBtn.querySelector('.btn-label');
      var spin = payBtn.querySelector('.btn-loading');
      if (label) label.hidden = loading;
      if (spin) spin.hidden = !loading;
    },
    setStatus: function (msg, type) {
      var el = document.getElementById('payment-status');
      if (!el) return;
      el.textContent = msg || '';
      el.classList.remove('is-error', 'is-success');
      if (type) el.classList.add('is-' + type);
    }
  };
})();
