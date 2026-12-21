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

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () {
      initResponsiveNavbar();
      initPasswordToggles();
    });
  } else {
    initResponsiveNavbar();
    initPasswordToggles();
  }
})();
