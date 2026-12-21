/**
 * Pustaka PMI Jawa Tengah — Interactive 3D PDF Flipbook Reader
 * Uses PDF.js + StPageFlip with progressive rendering & automatic iframe fallback.
 */
(function () {
  var PDFJS_URL = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js';
  var PDFJS_WORKER = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
  var PAGEFLIP_URL = 'https://cdn.jsdelivr.net/npm/page-flip@2.0.7/dist/js/page-flip.browser.min.js';

  function loadScript(src) {
    return new Promise(function (resolve, reject) {
      var existing = document.querySelector('script[src="' + src + '"]');
      if (existing) {
        if (existing.dataset.loaded === '1') return resolve();
        existing.addEventListener('load', resolve);
        existing.addEventListener('error', reject);
        return;
      }
      var s = document.createElement('script');
      s.src = src;
      s.async = true;
      s.onload = function () {
        s.dataset.loaded = '1';
        resolve();
      };
      s.onerror = reject;
      document.head.appendChild(s);
    });
  }

  function initFlipbookContainer(container) {
    var pdfUrl = container.getAttribute('data-pdf-url');
    if (!pdfUrl) return;

    var stage = container.querySelector('.fb-stage');
    var bookHost = container.querySelector('.fb-book-host');
    var statusEl = container.querySelector('.fb-status');
    var pageInfoEl = container.querySelector('.fb-page-info');
    var btnPrev = container.querySelector('[data-fb-prev]');
    var btnNext = container.querySelector('[data-fb-next]');
    var btnMode = container.querySelector('[data-fb-mode]');
    var btnFullscreen = container.querySelector('[data-fb-fullscreen]');
    var fallbackWrap = container.querySelector('.fb-iframe-fallback');

    var pageFlip = null;
    var totalPages = 0;
    var isBookMode = true;

    function showFallback(reason) {
      isBookMode = false;
      if (stage) stage.hidden = true;
      if (fallbackWrap) fallbackWrap.hidden = false;
      if (btnMode) {
        btnMode.innerHTML = '<i class="fas fa-book-open" aria-hidden="true"></i><span>Mode Buku</span>';
      }
      if (reason && statusEl) {
        statusEl.textContent = reason;
      }
    }

    function showBookMode() {
      if (!pageFlip) return;
      isBookMode = true;
      if (fallbackWrap) fallbackWrap.hidden = true;
      if (stage) stage.hidden = false;
      if (btnMode) {
        btnMode.innerHTML = '<i class="fas fa-file-lines" aria-hidden="true"></i><span>Mode Scroll</span>';
      }
    }

    function updatePageIndicator() {
      if (!pageFlip || !pageInfoEl) return;
      var currentIdx = pageFlip.getCurrentPageIndex();
      var startPage = currentIdx + 1;
      var isPortrait = pageFlip.getOrientation && pageFlip.getOrientation() === 'portrait';
      if (!isPortrait && startPage > 1 && startPage < totalPages) {
        var rightPage = Math.min(startPage + 1, totalPages);
        pageInfoEl.textContent = 'Hal. ' + startPage + '–' + rightPage + ' / ' + totalPages;
      } else {
        pageInfoEl.textContent = 'Hal. ' + startPage + ' / ' + totalPages;
      }
    }

    if (btnMode) {
      btnMode.addEventListener('click', function () {
        if (isBookMode) {
          showFallback();
        } else {
          showBookMode();
        }
      });
    }

    if (btnFullscreen) {
      btnFullscreen.addEventListener('click', function () {
        if (!document.fullscreenElement) {
          if (container.requestFullscreen) {
            container.requestFullscreen().catch(function () {});
          }
        } else if (document.exitFullscreen) {
          document.exitFullscreen().catch(function () {});
        }
      });
    }

    Promise.all([loadScript(PDFJS_URL), loadScript(PAGEFLIP_URL)])
      .then(function () {
        if (!window.pdfjsLib || !window.St || !window.St.PageFlip) {
          throw new Error('Library pembaca buku gagal dimuat');
        }
        window.pdfjsLib.GlobalWorkerOptions.workerSrc = PDFJS_WORKER;

        if (statusEl) statusEl.textContent = 'Memuat dokumen PDF...';
        return window.pdfjsLib.getDocument({ url: pdfUrl, withCredentials: false }).promise;
      })
      .then(function (pdfDoc) {
        totalPages = pdfDoc.numPages;
        if (totalPages === 0) {
          throw new Error('PDF kosong');
        }

        return pdfDoc.getPage(1).then(function (firstPage) {
          var vp = firstPage.getViewport({ scale: 1 });
          var aspect = vp.width / vp.height;

          var pageWidth = 420;
          var pageHeight = Math.round(pageWidth / aspect);
          if (pageHeight > 600) {
            pageHeight = 600;
            pageWidth = Math.round(pageHeight * aspect);
          }

          var pageNodes = [];
          for (var i = 1; i <= totalPages; i++) {
            var pageDiv = document.createElement('div');
            pageDiv.className = 'fb-page' + (i === 1 ? ' fb-page-cover' : '');
            pageDiv.setAttribute('data-density', i === 1 || i === totalPages ? 'hard' : 'soft');
            pageDiv.innerHTML =
              '<div class="fb-page-inner">' +
                '<canvas class="fb-canvas"></canvas>' +
                '<div class="fb-page-loading"><i class="fas fa-spinner fa-spin"></i></div>' +
                '<span class="fb-page-num">' + i + '</span>' +
              '</div>';
            bookHost.appendChild(pageDiv);
            pageNodes.push(pageDiv);
          }

          pageFlip = new window.St.PageFlip(bookHost, {
            width: pageWidth,
            height: pageHeight,
            size: 'stretch',
            minWidth: 260,
            maxWidth: 560,
            minHeight: 360,
            maxHeight: 760,
            showCover: true,
            maxShadowOpacity: 0.45,
            mobileScrollSupport: false,
            usePortrait: true,
            flippingTime: 700
          });

          pageFlip.loadFromHTML(pageNodes);

          var rendered = {};
          function renderPage(num) {
            if (num < 1 || num > totalPages || rendered[num]) return;
            rendered[num] = true;

            pdfDoc.getPage(num).then(function (page) {
              var scale = Math.min(2, (pageWidth * 1.65) / page.getViewport({ scale: 1 }).width);
              var viewport = page.getViewport({ scale: scale });
              var node = pageNodes[num - 1];
              if (!node) return;
              var canvas = node.querySelector('canvas');
              var loader = node.querySelector('.fb-page-loading');
              if (!canvas) return;

              canvas.width = viewport.width;
              canvas.height = viewport.height;
              var ctx = canvas.getContext('2d', { alpha: false });
              return page.render({ canvasContext: ctx, viewport: viewport }).promise.then(function () {
                if (loader) loader.style.display = 'none';
              });
            }).catch(function () {});
          }

          function renderAround(index) {
            var base = index + 1;
            for (var p = Math.max(1, base - 2); p <= Math.min(totalPages, base + 4); p++) {
              renderPage(p);
            }
          }

          renderAround(0);
          if (statusEl) statusEl.style.display = 'none';
          updatePageIndicator();

          pageFlip.on('flip', function (e) {
            renderAround(e.data);
            updatePageIndicator();
          });

          if (btnPrev) {
            btnPrev.addEventListener('click', function () {
              pageFlip.flipPrev();
            });
          }

          if (btnNext) {
            btnNext.addEventListener('click', function () {
              pageFlip.flipNext();
            });
          }

          document.addEventListener('keydown', function (ev) {
            if (!isBookMode) return;
            if (ev.target && /INPUT|TEXTAREA|SELECT/.test(ev.target.tagName)) return;
            if (ev.key === 'ArrowRight') pageFlip.flipNext();
            if (ev.key === 'ArrowLeft') pageFlip.flipPrev();
          });
        });
      })
      .catch(function () {
        showFallback();
      });
  }

  function boot() {
    var containers = document.querySelectorAll('[data-flipbook]');
    containers.forEach(initFlipbookContainer);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
