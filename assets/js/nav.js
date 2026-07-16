/**
 * nav.js — mobile hamburger toggle, nav scroll shadow, lazy-image fade-in.
 * Matches the Tailwind header markup (mobile menu toggles the `hidden` class).
 * Vanilla JS, no dependencies. Loaded deferred in the footer.
 */
document.addEventListener('DOMContentLoaded', function () {

  // ── Mobile hamburger ──
  var btn  = document.getElementById('sui-hamburger');
  var menu = document.getElementById('sui-mobile-menu');

  function setIcon(open) {
    var icon = btn && btn.querySelector('.material-symbols-outlined');
    if (icon) icon.textContent = open ? 'close' : 'menu';
  }

  if (btn && menu) {
    btn.addEventListener('click', function (e) {
      e.stopPropagation();
      var isOpen = menu.classList.toggle('hidden') === false;
      btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      setIcon(isOpen);
    });

    // Close when a menu link is clicked
    menu.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        menu.classList.add('hidden');
        btn.setAttribute('aria-expanded', 'false');
        setIcon(false);
      });
    });

    // Close on outside click
    document.addEventListener('click', function (e) {
      if (!btn.contains(e.target) && !menu.contains(e.target)) {
        menu.classList.add('hidden');
        btn.setAttribute('aria-expanded', 'false');
        setIcon(false);
      }
    });

    // Close on Escape
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !menu.classList.contains('hidden')) {
        menu.classList.add('hidden');
        btn.setAttribute('aria-expanded', 'false');
        setIcon(false);
      }
    });
  }

  // ── Nav scroll shadow after 20px ──
  var nav = document.querySelector('nav.sticky, nav[class*="sticky"]');
  if (nav) {
    var onScroll = function () {
      if (window.scrollY > 20) {
        nav.classList.add('shadow-md');
      } else {
        nav.classList.remove('shadow-md');
      }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // ── Lazy image fade-in ──
  document.querySelectorAll('img[loading="lazy"]').forEach(function (img) {
    if (img.complete) {
      img.classList.add('loaded');
    } else {
      img.addEventListener('load', function () { img.classList.add('loaded'); });
      img.addEventListener('error', function () { img.classList.add('loaded'); });
    }
  });

});
