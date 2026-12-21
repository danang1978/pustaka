/**
 * DJIH & Pustaka PMI Jawa Tengah — Modern UI Interactions
 * - Responsive popover navigation (Modern Web Guidance pattern)
 * - Feature-detected @oddbird/popover-polyfill fallback
 * - Password visibility toggle on auth forms
 */
(function () {
  // Feature-detect native Popover API and load polyfill only when missing
  if (typeof HTMLElement !== 'undefined' && !Object.hasOwn(HTMLElement.prototype, 'popover')) {
    import('https://unpkg.com/@oddbird/popover-polyfill@latest/dist/popover.min.js').catch(function () {});
  }

  function initResponsiveNavbar() {
    var header = document.querySelector('.site-header');
    if (!header) return;

    var inner = header.querySelector('.header-inner');
    var menu = header.querySelector('#site-menu');
    if (!inner || !menu) return;

    var lastCollapsedWidth = 0;

    function syncNavLayout(forceMeasure) {
      var isCurrentlyWide = header.classList.contains('is-wide');
      var headerWidth = header.clientWidth;

      if (!isCurrentlyWide && !forceMeasure && headerWidth <= lastCollapsedWidth) {
        return;
      }

      var wasOpen = false;
      try {
        wasOpen = menu.matches(':popover-open');
      } catch (e) {
        wasOpen = menu.classList.contains(':popover-open');
      }

      header.classList.add('is-measuring');
      header.classList.add('is-wide');
      menu.removeAttribute('popover');

      // Measure whether brand + nav + auth buttons fit comfortably on one row
      var fitsInline = inner.scrollWidth <= inner.clientWidth + 1 && window.innerWidth >= 900;

      if (fitsInline) {
        header.classList.add('is-wide');
        menu.removeAttribute('popover');
      } else {
        header.classList.remove('is-wide');
        menu.setAttribute('popover', 'auto');
        lastCollapsedWidth = headerWidth;
        if (wasOpen && typeof menu.showPopover === 'function') {
          try {
            menu.showPopover();
          } catch (e) {}
        }
      }

      requestAnimationFrame(function () {
        header.classList.remove('is-measuring');
      });
    }

    syncNavLayout(true);

    if (typeof ResizeObserver !== 'undefined') {
      var ro = new ResizeObserver(function () {
        syncNavLayout(false);
      });
      ro.observe(header);
      ro.observe(menu);
    } else {
      window.addEventListener('resize', function () {
        syncNavLayout(true);
      });
    }

    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(function () {
        syncNavLayout(true);
      });
    }
  }

  function initPasswordToggles() {
    var toggles = document.querySelectorAll('[data-toggle-password]');
    toggles.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var targetId = btn.getAttribute('data-toggle-password');
        var input = document.getElementById(targetId);
        if (!input) return;

        var isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        btn.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
        btn.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');

        var icon = btn.querySelector('i');
        if (icon) {
          icon.className = isPassword ? 'fas fa-eye-slash' : 'fas fa-eye';
        }
      });
    });
  }

  function initHeaderScrollShadow() {
    var header = document.querySelector('.site-header');
    if (!header) return;
    function onScroll() {
      header.classList.toggle('is-scrolled', window.scrollY > 12);
    }
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  function initScrollReveal() {
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      return;
    }
    if (typeof IntersectionObserver === 'undefined') return;

    var targets = document.querySelectorAll(
      '.category-card, .ebook-card-modern, .document-card, .feature-page-card, .contact-card, .pillar-card'
    );
    if (!targets.length) return;

    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.08, rootMargin: '0px 0px -24px 0px' });

    targets.forEach(function (el, idx) {
      el.classList.add('reveal-up');
      el.style.transitionDelay = Math.min((idx % 6) * 45, 225) + 'ms';
      io.observe(el);
    });
  }

  function initStatCounters() {
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      return;
    }
    var counters = document.querySelectorAll('.stat-tile-value');
    counters.forEach(function (el) {
      var raw = (el.textContent || '').replace(/[^\d]/g, '');
      var target = parseInt(raw, 10);
      if (!target || target <= 1) return;

      var duration = 650;
      var start = performance.now();
      function step(now) {
        var progress = Math.min((now - start) / duration, 1);
        var eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = Math.round(eased * target).toLocaleString('en-US');
        if (progress < 1) {
          requestAnimationFrame(step);
        } else {
          el.textContent = target.toLocaleString('en-US');
        }
      }
      requestAnimationFrame(step);
    });
  }

  function initAll() {
    initResponsiveNavbar();
    initPasswordToggles();
    initHeaderScrollShadow();
    initScrollReveal();
    initStatCounters();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAll);
  } else {
    initAll();
  }
})();
