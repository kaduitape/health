/**
 * Vitalis Health — front-end behaviour
 *
 * Vanilla ES2019, no dependencies, ~7 KB minified. Every module is optional:
 * if its markup is absent the module exits immediately, so the same bundle
 * serves the home page, articles, reviews and archives.
 *
 * Conventions
 *  - All state lives in `is-*` classes; CSS owns every transition.
 *  - Nothing here is required to read the page: the site is fully functional
 *    with JavaScript disabled (progressive enhancement).
 *  - All listeners that fire on scroll/resize are rAF-throttled or passive.
 *
 * @package Vitalis
 */
(function () {
  'use strict';

  var doc = document;
  var root = doc.documentElement;
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /** Tiny helpers ---------------------------------------------------------- */
  function $(sel, ctx) { return (ctx || doc).querySelector(sel); }
  function $$(sel, ctx) { return Array.prototype.slice.call((ctx || doc).querySelectorAll(sel)); }
  function on(el, evt, fn, opts) { if (el) { el.addEventListener(evt, fn, opts); } }

  /** rAF throttle for scroll handlers. */
  function rafThrottle(fn) {
    var ticking = false;
    return function () {
      var args = arguments;
      if (ticking) { return; }
      ticking = true;
      window.requestAnimationFrame(function () {
        fn.apply(null, args);
        ticking = false;
      });
    };
  }

  /* =========================================================================
   * 1. Colour scheme
   * The initial theme is applied by an inline head script (see header.php) to
   * avoid a flash of the wrong theme; this only handles the toggle + storage.
   * ====================================================================== */
  function initTheme() {
    var toggles = $$('[data-theme-toggle]');
    if (!toggles.length) { return; }

    var systemDark = window.matchMedia('(prefers-color-scheme: dark)');

    function resolved() {
      return root.getAttribute('data-theme') || (systemDark.matches ? 'dark' : 'light');
    }

    function apply(theme) {
      root.setAttribute('data-theme', theme);
      try { window.localStorage.setItem('vitalis-theme', theme); } catch (e) {}
      toggles.forEach(function (btn) {
        btn.setAttribute('aria-pressed', String(theme === 'dark'));
        btn.setAttribute('aria-label', theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme');
      });
    }

    toggles.forEach(function (btn) {
      on(btn, 'click', function () { apply(resolved() === 'dark' ? 'light' : 'dark'); });
    });

    // Follow the OS while the visitor has not made an explicit choice.
    on(systemDark, 'change', function () {
      var stored = null;
      try { stored = window.localStorage.getItem('vitalis-theme'); } catch (e) {}
      if (!stored) { root.removeAttribute('data-theme'); }
    });
  }

  /* =========================================================================
   * 2. Sticky header — shadow on scroll, hide on scroll down
   * ====================================================================== */
  function initHeader() {
    var header = $('[data-header]');
    if (!header) { return; }

    var last = window.scrollY;
    var threshold = 12;

    var update = rafThrottle(function () {
      var y = window.scrollY;
      header.classList.toggle('is-stuck', y > 8);

      // Never hide while a menu/overlay is open or near the top of the page.
      var locked = doc.body.classList.contains('is-locked') || $('.v-mega.is-open');
      if (!locked && Math.abs(y - last) > threshold) {
        header.classList.toggle('is-hidden', y > last && y > 320);
        last = y;
      }
    });

    on(window, 'scroll', update, { passive: true });
  }

  /* =========================================================================
   * 3. Mega menu — hover on pointer devices, click/keyboard everywhere
   * ====================================================================== */
  function initMegaMenu() {
    var items = $$('[data-mega-parent]');
    if (!items.length) { return; }

    var openTimer = null;
    var closeTimer = null;

    function close(item) {
      var panel = $('.v-mega', item);
      var trigger = $('[aria-expanded]', item);
      if (panel) { panel.classList.remove('is-open'); }
      if (trigger) { trigger.setAttribute('aria-expanded', 'false'); }
    }

    function closeAll(except) {
      items.forEach(function (item) { if (item !== except) { close(item); } });
    }

    function open(item) {
      closeAll(item);
      var panel = $('.v-mega', item);
      var trigger = $('[aria-expanded]', item);
      if (panel) { panel.classList.add('is-open'); }
      if (trigger) { trigger.setAttribute('aria-expanded', 'true'); }
    }

    items.forEach(function (item) {
      var trigger = $('[aria-expanded]', item);

      on(trigger, 'click', function (e) {
        e.preventDefault();
        var isOpen = trigger.getAttribute('aria-expanded') === 'true';
        if (isOpen) { close(item); } else { open(item); }
      });

      // Pointer affordance with a small intent delay to stop flicker.
      on(item, 'mouseenter', function () {
        if (!window.matchMedia('(hover: hover)').matches) { return; }
        window.clearTimeout(closeTimer);
        openTimer = window.setTimeout(function () { open(item); }, 90);
      });

      on(item, 'mouseleave', function () {
        window.clearTimeout(openTimer);
        closeTimer = window.setTimeout(function () { close(item); }, 180);
      });

      // Keyboard: close and restore focus on Escape, close on focus-out.
      on(item, 'keydown', function (e) {
        if (e.key === 'Escape') { close(item); trigger.focus(); }
      });

      on(item, 'focusout', function (e) {
        if (!item.contains(e.relatedTarget)) { close(item); }
      });
    });

    on(doc, 'click', function (e) {
      if (!e.target.closest('[data-mega-parent]')) { closeAll(null); }
    });
  }

  /* =========================================================================
   * 4. Mobile drawer + focus trap
   * ====================================================================== */
  function initDrawer() {
    var drawer = $('[data-drawer]');
    if (!drawer) { return; }

    var openers = $$('[data-drawer-open]');
    var closers = $$('[data-drawer-close]', drawer);
    var panel = $('.v-drawer__panel', drawer);
    var lastFocused = null;

    function focusables() {
      return $$('a[href], button:not([disabled]), input, [tabindex]:not([tabindex="-1"])', panel);
    }

    function open() {
      lastFocused = doc.activeElement;
      drawer.classList.add('is-open');
      drawer.removeAttribute('aria-hidden');
      doc.body.classList.add('is-locked');
      openers.forEach(function (b) { b.setAttribute('aria-expanded', 'true'); });
      var f = focusables();
      if (f.length) { f[0].focus(); }
    }

    function close() {
      drawer.classList.remove('is-open');
      drawer.setAttribute('aria-hidden', 'true');
      doc.body.classList.remove('is-locked');
      openers.forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });
      if (lastFocused) { lastFocused.focus(); }
    }

    openers.forEach(function (b) { on(b, 'click', open); });
    closers.forEach(function (b) { on(b, 'click', close); });
    on($('.v-drawer__scrim', drawer), 'click', close);

    on(doc, 'keydown', function (e) {
      if (!drawer.classList.contains('is-open')) { return; }
      if (e.key === 'Escape') { close(); return; }
      if (e.key !== 'Tab') { return; }

      var f = focusables();
      if (!f.length) { return; }
      var first = f[0];
      var last = f[f.length - 1];

      if (e.shiftKey && doc.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && doc.activeElement === last) { e.preventDefault(); first.focus(); }
    });

    // Accordion groups inside the drawer.
    $$('[data-drawer-toggle]', drawer).forEach(function (btn) {
      on(btn, 'click', function () {
        var expanded = btn.getAttribute('aria-expanded') === 'true';
        var sub = doc.getElementById(btn.getAttribute('aria-controls'));
        btn.setAttribute('aria-expanded', String(!expanded));
        if (sub) { sub.classList.toggle('is-open', !expanded); }
      });
    });
  }

  /* =========================================================================
   * 5. Search overlay
   * ====================================================================== */
  function initSearch() {
    var overlay = $('[data-search]');
    if (!overlay) { return; }

    var input = $('input[type="search"]', overlay);
    var lastFocused = null;

    function open() {
      lastFocused = doc.activeElement;
      overlay.classList.add('is-open');
      overlay.removeAttribute('aria-hidden');
      doc.body.classList.add('is-locked');
      if (input) { window.setTimeout(function () { input.focus(); }, 60); }
    }

    function close() {
      overlay.classList.remove('is-open');
      overlay.setAttribute('aria-hidden', 'true');
      doc.body.classList.remove('is-locked');
      if (lastFocused) { lastFocused.focus(); }
    }

    $$('[data-search-open]').forEach(function (b) { on(b, 'click', open); });
    $$('[data-search-close]', overlay).forEach(function (b) { on(b, 'click', close); });

    on(overlay, 'click', function (e) { if (e.target === overlay) { close(); } });

    on(doc, 'keydown', function (e) {
      if (e.key === 'Escape' && overlay.classList.contains('is-open')) { close(); }
      // "/" focuses search, the convention on news sites — ignored while typing.
      if (e.key === '/' && !/^(INPUT|TEXTAREA|SELECT)$/.test(doc.activeElement.tagName)) {
        e.preventDefault();
        open();
      }
    });
  }

  /* =========================================================================
   * 6. Reading progress bar
   * ====================================================================== */
  function initProgress() {
    var bar = $('[data-progress]');
    var article = $('[data-article-body]');
    if (!bar || !article) { return; }

    var update = rafThrottle(function () {
      var rect = article.getBoundingClientRect();
      var total = rect.height - window.innerHeight;
      var read = Math.min(Math.max(-rect.top, 0), Math.max(total, 0));
      var pct = total > 0 ? (read / total) * 100 : 0;
      bar.style.width = pct.toFixed(2) + '%';
      bar.parentNode.setAttribute('aria-valuenow', Math.round(pct));
    });

    on(window, 'scroll', update, { passive: true });
    on(window, 'resize', update, { passive: true });
    update();
  }

  /* =========================================================================
   * 7. Table of contents scroll-spy
   * ====================================================================== */
  function initTocSpy() {
    var toc = $('[data-toc]');
    if (!toc || !('IntersectionObserver' in window)) { return; }

    var links = $$('a[href^="#"]', toc);
    if (!links.length) { return; }

    var map = {};
    var targets = [];

    links.forEach(function (link) {
      var id = decodeURIComponent(link.getAttribute('href').slice(1));
      var el = doc.getElementById(id);
      if (el) { map[id] = link; targets.push(el); }
    });

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) { return; }
        links.forEach(function (l) { l.classList.remove('is-active'); });
        var active = map[entry.target.id];
        if (active) {
          active.classList.add('is-active');
          // Keep the active item in view inside the sticky rail.
          var rail = active.closest('.v-article-rail');
          if (rail && rail.scrollHeight > rail.clientHeight) {
            var offset = active.offsetTop - rail.clientHeight / 2;
            rail.scrollTo({ top: Math.max(offset, 0), behavior: reduceMotion ? 'auto' : 'smooth' });
          }
        }
      });
    }, { rootMargin: '-15% 0px -70% 0px', threshold: 0 });

    targets.forEach(function (t) { observer.observe(t); });

    // Collapsible inline TOC (mobile).
    var inlineToggle = $('[data-toc-toggle]');
    if (inlineToggle) {
      on(inlineToggle, 'click', function () {
        var expanded = inlineToggle.getAttribute('aria-expanded') === 'true';
        inlineToggle.setAttribute('aria-expanded', String(!expanded));
        var list = inlineToggle.nextElementSibling;
        if (list) { list.hidden = expanded; }
      });
    }
  }

  /* =========================================================================
   * 8. Accordions (FAQ + policy pages) — one implementation, ARIA-correct
   * ====================================================================== */
  function initAccordions() {
    $$('[data-accordion-trigger]').forEach(function (trigger) {
      on(trigger, 'click', function () {
        var expanded = trigger.getAttribute('aria-expanded') === 'true';
        var panel = doc.getElementById(trigger.getAttribute('aria-controls'));
        trigger.setAttribute('aria-expanded', String(!expanded));
        if (panel) { panel.classList.toggle('is-open', !expanded); }
      });
    });
  }

  /* =========================================================================
   * 9. Scroll reveal + animated counters + score dials
   * ====================================================================== */
  function initReveal() {
    var els = $$('.v-reveal');
    if (!els.length) { return; }

    if (!('IntersectionObserver' in window) || reduceMotion) {
      els.forEach(function (el) { el.classList.add('is-visible'); });
      return;
    }

    var io = new IntersectionObserver(function (entries, obs) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) { return; }
        entry.target.classList.add('is-visible');
        obs.unobserve(entry.target);
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

    els.forEach(function (el, i) {
      // Stagger siblings for a calm cascade rather than a popcorn effect.
      if (!el.style.getPropertyValue('--reveal-delay')) {
        el.style.setProperty('--reveal-delay', (i % 4) * 70 + 'ms');
      }
      io.observe(el);
    });
  }

  function initCounters() {
    var counters = $$('[data-count-to]');
    if (!counters.length || !('IntersectionObserver' in window)) {
      counters.forEach(function (el) { el.textContent = el.getAttribute('data-count-to'); });
      return;
    }

    var io = new IntersectionObserver(function (entries, obs) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) { return; }
        obs.unobserve(entry.target);
        animate(entry.target);
      });
    }, { threshold: 0.4 });

    function animate(el) {
      var target = parseFloat(el.getAttribute('data-count-to'));
      var suffix = el.getAttribute('data-count-suffix') || '';
      var decimals = (el.getAttribute('data-count-to').split('.')[1] || '').length;

      if (reduceMotion) {
        el.textContent = target.toLocaleString('en-US', { minimumFractionDigits: decimals }) + suffix;
        return;
      }

      var duration = 1400;
      var start = null;

      function step(ts) {
        if (start === null) { start = ts; }
        var p = Math.min((ts - start) / duration, 1);
        // easeOutExpo
        var eased = p === 1 ? 1 : 1 - Math.pow(2, -10 * p);
        var value = target * eased;
        el.textContent = value.toLocaleString('en-US', {
          minimumFractionDigits: decimals,
          maximumFractionDigits: decimals
        }) + suffix;
        if (p < 1) { window.requestAnimationFrame(step); }
      }

      window.requestAnimationFrame(step);
    }

    counters.forEach(function (el) { io.observe(el); });
  }

  /** Review score dial + criterion bars fill when scrolled into view. */
  function initScores() {
    var dials = $$('[data-score]');
    var bars = $$('[data-criterion]');
    if (!dials.length && !bars.length) { return; }

    function fillDial(el) {
      var circle = $('.v-score__value', el);
      if (!circle) { return; }
      var r = circle.r.baseVal.value;
      var circumference = 2 * Math.PI * r;
      var score = parseFloat(el.getAttribute('data-score')) || 0;
      circle.style.setProperty('--dash', circumference);
      circle.style.strokeDasharray = circumference;
      circle.style.strokeDashoffset = circumference;
      // Force a style flush so the transition runs from the full offset.
      void circle.getBoundingClientRect();
      circle.style.strokeDashoffset = circumference * (1 - score / 10);
    }

    function fillBar(el) {
      var pct = parseFloat(el.getAttribute('data-criterion')) || 0;
      var fill = $('.v-criterion__fill', el);
      if (fill) { fill.style.width = (pct * 10) + '%'; }
    }

    if (!('IntersectionObserver' in window)) {
      dials.forEach(fillDial);
      bars.forEach(fillBar);
      return;
    }

    var io = new IntersectionObserver(function (entries, obs) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) { return; }
        obs.unobserve(entry.target);
        if (entry.target.hasAttribute('data-score')) { fillDial(entry.target); }
        else { fillBar(entry.target); }
      });
    }, { threshold: 0.3 });

    dials.concat(bars).forEach(function (el) { io.observe(el); });
  }

  /* =========================================================================
   * 10. Back to top
   * ====================================================================== */
  function initToTop() {
    var btn = $('[data-to-top]');
    if (!btn) { return; }

    var update = rafThrottle(function () {
      btn.classList.toggle('is-visible', window.scrollY > window.innerHeight);
    });

    on(window, 'scroll', update, { passive: true });
    on(btn, 'click', function () {
      window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
    });
    update();
  }

  /* =========================================================================
   * 11. Share buttons (Web Share API with clipboard fallback)
   * ====================================================================== */
  function initShare() {
    $$('[data-share-native]').forEach(function (btn) {
      on(btn, 'click', function () {
        var data = {
          title: doc.title,
          url: window.location.href
        };
        if (navigator.share) {
          navigator.share(data).catch(function () {});
        } else if (navigator.clipboard) {
          navigator.clipboard.writeText(data.url).then(function () {
            var label = btn.getAttribute('data-copied-label') || 'Link copied';
            btn.setAttribute('aria-label', label);
            btn.classList.add('is-copied');
            window.setTimeout(function () { btn.classList.remove('is-copied'); }, 2000);
          });
        }
      });
    });
  }

  /* =========================================================================
   * 12. Transparency notice (affiliate + cookie)
   * ====================================================================== */
  function initNotice() {
    var notice = $('[data-notice]');
    if (!notice) { return; }

    var key = 'vitalis-notice-ack';
    var seen = null;
    try { seen = window.localStorage.getItem(key); } catch (e) {}

    if (seen) { notice.remove(); return; }

    notice.hidden = false;
    $$('[data-notice-dismiss]', notice).forEach(function (btn) {
      on(btn, 'click', function () {
        try { window.localStorage.setItem(key, '1'); } catch (e) {}
        notice.hidden = true;
      });
    });
  }

  /* =========================================================================
   * 13. Video facade — click to swap the poster for the real iframe.
   * Keeps third-party player weight off the critical path entirely.
   * ====================================================================== */
  function initVideoFacades() {
    $$('[data-video-embed]').forEach(function (el) {
      on($('.v-video__play', el), 'click', function () {
        var src = el.getAttribute('data-video-embed');
        var title = el.getAttribute('data-video-title') || 'Video player';
        var iframe = doc.createElement('iframe');
        iframe.src = src + (src.indexOf('?') > -1 ? '&' : '?') + 'autoplay=1';
        iframe.title = title;
        iframe.loading = 'lazy';
        iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; picture-in-picture';
        iframe.allowFullscreen = true;
        iframe.setAttribute('style', 'position:absolute;inset:0;width:100%;height:100%;border:0;z-index:4');
        el.appendChild(iframe);
      });
    });
  }

  /* =========================================================================
   * Boot
   * ====================================================================== */
  function boot() {
    root.classList.add('js');
    initTheme();
    initHeader();
    initMegaMenu();
    initDrawer();
    initSearch();
    initProgress();
    initTocSpy();
    initAccordions();
    initReveal();
    initCounters();
    initScores();
    initToTop();
    initShare();
    initNotice();
    initVideoFacades();
  }

  if (doc.readyState === 'loading') {
    on(doc, 'DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
