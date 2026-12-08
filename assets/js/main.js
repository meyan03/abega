/* Cabinet ABEGA — scripts légers (aucune dépendance) */
(function () {
  var header = document.querySelector('.site-header');
  var isHome = document.body.classList.contains('page-home');
  function onScroll() {
    var y = window.scrollY || 0;
    header.classList.toggle('stuck', y > 120);
    if (isHome) header.classList.toggle('solid', y > 120);
  }
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  // Menu mobile
  var burger = document.querySelector('.burger');
  var nav = document.getElementById('nav');
  if (burger && nav) {
    burger.addEventListener('click', function () {
      var open = burger.getAttribute('aria-expanded') === 'true';
      burger.setAttribute('aria-expanded', String(!open));
      nav.classList.toggle('open', !open);
      document.body.style.overflow = open ? '' : 'hidden';
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('open')) burger.click();
    });
  }

  // Année automatique
  document.querySelectorAll('[data-year]').forEach(function (el) { el.textContent = new Date().getFullYear(); });

  // Prise de rendez-vous en ligne (Google Agenda). L'adresse se règle dans assets/js/rendez-vous.js.
  // Rien n'est chargé depuis Google tant que le visiteur n'a pas cliqué (pas de cookie tiers sans accord).
  var rdvUrl = String(window.ABEGA_RDV_URL || '').trim();
  var rdvOk = /^https:\/\/(calendar\.google\.com|calendar\.app\.google)\//.test(rdvUrl);
  document.querySelectorAll('[data-rdv-cta]').forEach(function (el) { el.hidden = !rdvOk; });
  var rdv = document.getElementById('rdv-module');
  if (rdv) {
    var q = function (sel) { return rdv.querySelector(sel); };
    q('[data-rdv-off]').hidden = rdvOk;
    q('[data-rdv-on]').hidden = !rdvOk;
    if (rdvOk) {
      var pageUrl = rdvUrl.replace(/([?&])gv=true(&|$)/, function (m, a, b) { return b ? a : ''; });
      var frameUrl = /calendar\.google\.com/.test(rdvUrl) && !/[?&]gv=true/.test(rdvUrl)
        ? rdvUrl + (rdvUrl.indexOf('?') < 0 ? '?' : '&') + 'gv=true' : rdvUrl;
      q('[data-rdv-link]').href = pageUrl;
      q('[data-rdv-load]').addEventListener('click', function () {
        var box = q('[data-rdv-frame]');
        var iframe = document.createElement('iframe');
        iframe.src = frameUrl;
        iframe.title = 'Prise de rendez-vous avec le Cabinet ABEGA (Google Agenda)';
        box.appendChild(iframe);
        box.hidden = false;
        q('[data-rdv-on]').hidden = true;
        iframe.focus();
      });
    }
  }

  // Formulaire de contact : validation côté client puis envoi à contact/envoi.php (PHP, hébergement OVH)
  var form = document.getElementById('contact-form');
  if (form) {
    var msg = form.querySelector('#message'), counter = form.querySelector('#count');
    if (msg && counter) msg.addEventListener('input', function () { counter.textContent = msg.value.length; });
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var ok = true, first = null;
      form.querySelectorAll('[required]').forEach(function (input) {
        var f = input.closest('.field');
        var valid = input.type === 'checkbox' ? input.checked : input.checkValidity() && input.value.trim() !== '';
        f.classList.toggle('invalid', !valid);
        input.setAttribute('aria-invalid', String(!valid));
        if (!valid && !first) first = input;
        ok = ok && valid;
      });
      var status = document.getElementById('form-status');
      var KO = 'Le message n’a pas pu être transmis. Merci de vérifier les champs signalés ou de contacter le Cabinet par téléphone.';
      var OK = 'Votre message a bien été transmis. Le Cabinet reviendra vers vous après un premier examen, sous réserve de sa disponibilité et des vérifications nécessaires.';
      function show(success, text) {
        status.className = 'form-status ' + (success ? 'ok' : 'ko');
        status.textContent = text;
        status.focus();
      }
      if (!ok) { show(false, KO); if (first) first.focus(); return; }
      var btn = form.querySelector('button[type="submit"]');
      if (btn) btn.disabled = true;
      fetch(form.getAttribute('action'), { method: 'POST', body: new FormData(form), headers: { 'Accept': 'application/json' } })
        .then(function (r) { return r.json().catch(function () { return { ok: false }; }); })
        .then(function (res) {
          if (res && res.ok) { show(true, OK); form.reset(); if (counter) counter.textContent = '0'; }
          else show(false, (res && res.message) || KO);
        })
        .catch(function () { show(false, KO); })
        .then(function () { if (btn) btn.disabled = false; });
    });
  }
})();
