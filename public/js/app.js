/* ============================================================
   BangunKu — interaksi front-end template Laravel
   Carousel hero, hitung mundur flash sale, pemilih jumlah,
   toast notifikasi, dan konfirmasi form.
   ============================================================ */
(function () {
  'use strict';

  /* ---------- Toast ---------- */
  var toastEl = document.querySelector('#toast');
  var toastTimer = null;

  function showToast(message) {
    if (!toastEl || !message) return;
    toastEl.textContent = message;
    toastEl.classList.add('on');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { toastEl.classList.remove('on'); }, 3400);
  }

  // Notifikasi dari session Laravel (flash message) dirender sebagai data-toast.
  if (toastEl && toastEl.dataset.toast) {
    showToast(toastEl.dataset.toast);
  }

  document.querySelectorAll('[data-toast]').forEach(function (el) {
    if (el.id === 'toast') return;
    el.addEventListener('click', function () { showToast(el.dataset.toast); });
  });

  /* ---------- Carousel hero ---------- */
  var hero = document.querySelector('#hero');
  if (hero) {
    var slides = Array.prototype.slice.call(hero.querySelectorAll('.slide'));
    var dotsWrap = document.querySelector('#heroDots');
    var index = 0;
    var timer = null;

    var dots = slides.map(function (_, i) {
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.setAttribute('aria-label', 'Banner ' + (i + 1));
      btn.innerHTML = '<i></i>';
      btn.addEventListener('click', function () { goTo(i); restart(); });
      if (dotsWrap) dotsWrap.appendChild(btn);
      return btn;
    });

    function goTo(i) {
      index = (i + slides.length) % slides.length;
      slides.forEach(function (slide, j) { slide.classList.toggle('on', j === index); });
      dots.forEach(function (dot, j) { dot.classList.toggle('on', j === index); });
    }

    function restart() {
      clearInterval(timer);
      timer = setInterval(function () { goTo(index + 1); }, 6000);
    }

    var prev = hero.querySelector('.prev');
    var next = hero.querySelector('.next');
    if (prev) prev.addEventListener('click', function () { goTo(index - 1); restart(); });
    if (next) next.addEventListener('click', function () { goTo(index + 1); restart(); });

    // Jeda saat kursor/fokus di hero, dan dukung geser (swipe) di ponsel.
    hero.addEventListener('mouseenter', function () { clearInterval(timer); });
    hero.addEventListener('mouseleave', restart);
    hero.addEventListener('focusin', function () { clearInterval(timer); });
    hero.addEventListener('focusout', restart);
    var touchX = null;
    hero.addEventListener('touchstart', function (e) { touchX = e.changedTouches[0].clientX; }, { passive: true });
    hero.addEventListener('touchend', function (e) {
      if (touchX === null) return;
      var dx = e.changedTouches[0].clientX - touchX;
      if (Math.abs(dx) > 42) { goTo(index + (dx < 0 ? 1 : -1)); restart(); }
      touchX = null;
    }, { passive: true });

    goTo(0);
    restart();
  }

  /* ---------- Hitung mundur flash sale (berakhir tengah malam) ---------- */
  var cdH = document.querySelector('#cdH');
  if (cdH) {
    var cdM = document.querySelector('#cdM');
    var cdS = document.querySelector('#cdS');
    var pad = function (n) { return String(n).padStart(2, '0'); };

    function tick() {
      var now = new Date();
      var end = new Date(now.getFullYear(), now.getMonth(), now.getDate() + 1);
      var diff = Math.max(0, Math.floor((end - now) / 1000));
      cdH.textContent = pad(Math.floor(diff / 3600));
      cdM.textContent = pad(Math.floor((diff % 3600) / 60));
      cdS.textContent = pad(diff % 60);
    }

    tick();
    setInterval(tick, 1000);
  }

  /* ---------- Pemilih jumlah (qty picker) ---------- */
  document.querySelectorAll('[data-qty-picker]').forEach(function (picker) {
    var input = picker.querySelector('input');
    var minus = picker.querySelector('[data-qty-minus]');
    var plus = picker.querySelector('[data-qty-plus]');
    var max = parseInt(input.getAttribute('max') || '999', 10);

    function clamp() {
      var value = parseInt(input.value || '1', 10);
      if (isNaN(value) || value < 1) value = 1;
      if (value > max) value = max;
      input.value = value;
    }

    function changed() { clamp(); input.dispatchEvent(new Event('change', { bubbles: true })); }
    if (minus) minus.addEventListener('click', function () { input.value = parseInt(input.value || '1', 10) - 1; changed(); });
    if (plus) plus.addEventListener('click', function () { input.value = parseInt(input.value || '1', 10) + 1; changed(); });
    input.addEventListener('change', clamp);
  });

  /* ---------- Form auto-submit (mis. ubah jumlah di keranjang) ---------- */
  document.querySelectorAll('form[data-auto-submit]').forEach(function (form) {
    var timer = null;
    form.addEventListener('change', function () {
      clearTimeout(timer);
      timer = setTimeout(function () { form.requestSubmit(); }, 450);
    });
  });

  /* ---------- Konfirmasi sebelum submit (dialog kustom, mis. hapus) ---------- */
  var confirmDialog = document.querySelector('#confirmDialog');
  var pendingForm = null;
  function closeConfirm() {
    if (!confirmDialog) return;
    confirmDialog.classList.remove('on');
    confirmDialog.hidden = true;
    pendingForm = null;
  }
  if (confirmDialog) {
    confirmDialog.querySelector('[data-confirm-cancel]').addEventListener('click', closeConfirm);
    confirmDialog.querySelector('[data-confirm-ok]').addEventListener('click', function () {
      var form = pendingForm;
      closeConfirm();
      if (form) { form.dataset.confirmed = '1'; form.requestSubmit(); }
    });
    confirmDialog.addEventListener('click', function (e) { if (e.target === confirmDialog) closeConfirm(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeConfirm(); });
  }
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (form.dataset.confirmed === '1') return;
      event.preventDefault();
      if (!confirmDialog) { if (window.confirm(form.dataset.confirm)) { form.dataset.confirmed = '1'; form.requestSubmit(); } return; }
      pendingForm = form;
      confirmDialog.querySelector('#confirmMessage').textContent = form.dataset.confirm;
      confirmDialog.hidden = false;
      confirmDialog.classList.add('on');
      confirmDialog.querySelector('[data-confirm-cancel]').focus();
    });
  });

  /* ---------- Status memuat pada tombol submit ---------- */
  document.querySelectorAll('form').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (event.defaultPrevented) return;
      var btn = form.querySelector('button[type="submit"]:not([disabled])');
      if (btn && !form.hasAttribute('data-auto-submit')) {
        btn.classList.add('is-loading');
        btn.setAttribute('aria-busy', 'true');
      }
    });
  });

  /* ---------- Newsletter (demo front-end) ---------- */
  var newsletter = document.querySelector('#newsletterForm');
  if (newsletter) {
    newsletter.addEventListener('submit', function (event) {
      event.preventDefault();
      showToast('Terima kasih! Promo terbaik akan dikirim ke email Anda.');
      newsletter.reset();
    });
  }
})();

/* ---------- Panel admin: menu ponsel & pratinjau gambar ---------- */
(function () {
  'use strict';

  var menuBtn = document.querySelector('[data-admin-menu]');
  var sidebar = document.querySelector('#adminSidebar');
  var backdrop = document.querySelector('#adminBackdrop');
  if (menuBtn && sidebar) {
    function setMenu(open) {
      sidebar.classList.toggle('on', open);
      if (backdrop) backdrop.classList.toggle('on', open);
      menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    menuBtn.addEventListener('click', function () {
      setMenu(!sidebar.classList.contains('on'));
    });
    if (backdrop) backdrop.addEventListener('click', function () { setMenu(false); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') setMenu(false);
    });
    sidebar.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () { setMenu(false); });
    });
  }

  document.querySelectorAll('[data-preview-input]').forEach(function (input) {
    input.addEventListener('change', function () {
      var preview = input.closest('.panel').querySelector('[data-image-preview]');
      if (!preview || !input.files || !input.files[0]) return;
      preview.src = URL.createObjectURL(input.files[0]);
      preview.hidden = false;
    });
  });
})();
