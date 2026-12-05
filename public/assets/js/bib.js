/* BIB IT HUB — small interactions for every page (no dependencies). */
(function () {
   'use strict';
   var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
   var hasIO = 'IntersectionObserver' in window;

   function onVisible(el, cb, threshold) {
      if (!hasIO) { cb(el); return; }
      var io = new IntersectionObserver(function (entries) {
         entries.forEach(function (e) { if (e.isIntersecting) { io.unobserve(e.target); cb(e.target); } });
      }, { threshold: threshold || 0.2 });
      io.observe(el);
   }

   /* 1. Rotating words: <b data-rotate='["A","B"]'> */
   document.querySelectorAll('[data-rotate]').forEach(function (el) {
      var words; try { words = JSON.parse(el.getAttribute('data-rotate')); } catch (e) { return; }
      if (!words || words.length < 2) return;
      var i = 0;
      setInterval(function () {
         i = (i + 1) % words.length;
         if (reduce) { el.textContent = words[i]; return; }
         el.classList.add('is-out');
         setTimeout(function () { el.textContent = words[i]; el.classList.remove('is-out'); }, 300);
      }, 2600);
   });

   /* 2. Count-up numbers: "14", "9+", "98%", "24/7" (only the first number animates) */
   document.querySelectorAll('.bib-stat__num').forEach(function (el) {
      var text = el.textContent.trim(), m = text.match(/^(\d+)(.*)$/);
      if (!m || reduce) return;
      var target = parseInt(m[1], 10), rest = m[2];
      el.textContent = '0' + rest;
      onVisible(el, function () {
         var start = null, dur = 1200;
         function step(t) {
            if (!start) start = t;
            var p = Math.min((t - start) / dur, 1), eased = 1 - Math.pow(1 - p, 3);
            el.textContent = Math.round(target * eased) + rest;
            if (p < 1) requestAnimationFrame(step);
         }
         requestAnimationFrame(step);
      }, 0.5);
   });

   /* 3. Tabs: [data-tabs] with buttons [data-tab="panel-id"] */
   document.querySelectorAll('[data-tabs]').forEach(function (box) {
      var tabs = box.querySelectorAll('[data-tab]');
      tabs.forEach(function (tab) {
         tab.addEventListener('click', function () {
            tabs.forEach(function (t) {
               var on = t === tab;
               t.classList.toggle('active', on);
               t.setAttribute('aria-selected', on ? 'true' : 'false');
               var panel = document.getElementById(t.getAttribute('data-tab'));
               if (panel) panel.classList.toggle('active', on);
            });
         });
      });
   });

   /* 4. Feature explorer (Garments ERP): hover / click a feature to read about it */
   document.querySelectorAll('[data-explorer]').forEach(function (box) {
      var buttons = box.querySelectorAll('button[data-text]'), out = box.querySelector('.bib-erp__detail span');
      function show(btn) {
         buttons.forEach(function (b) { b.classList.toggle('active', b === btn); });
         if (out) out.textContent = btn.getAttribute('data-text');
      }
      buttons.forEach(function (btn) {
         btn.addEventListener('click', function () { show(btn); });
         btn.addEventListener('mouseenter', function () { show(btn); });
         btn.addEventListener('focus', function () { show(btn); });
      });
   });

   /* 5. Gentle fade-up when sections scroll into view */
   if (!reduce && hasIO) {
      var targets = document.querySelectorAll('.bib-head, .bib-service, .bib-feature, .bib-plan, .bib-post, .bib-work, .bib-step, .bib-ind, .bib-faq, .bib-info-card, .bib-stat, .bib-split__img');
      document.documentElement.classList.add('bib-js');
      targets.forEach(function (el) {
         el.classList.add('bib-reveal');
         var col = el.closest('.row > *'); // stagger cards in the same row
         if (col) el.style.transitionDelay = (Array.prototype.indexOf.call(col.parentElement.children, col) % 4) * 90 + 'ms';
         onVisible(el, function () { el.classList.add('is-in'); }, 0.12);
      });
   }
})();
