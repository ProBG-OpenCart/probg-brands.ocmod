(function () {
  'use strict';

  function toInt(value, fallback) {
    var parsed = parseInt(value, 10);
    return isNaN(parsed) ? fallback : parsed;
  }

  function initialiseCarousel(root) {
    if (!root || root.getAttribute('data-probg-brands-ready') === '1') {
      return;
    }

    var viewport = root.querySelector('.probg-brands__viewport');
    var track = root.querySelector('.probg-brands__track');
    var items = track ? track.querySelectorAll('.probg-brands__item') : [];
    var previous = root.querySelector('[data-probg-brands-prev]');
    var next = root.querySelector('[data-probg-brands-next]');

    if (!viewport || !track || !items.length || !previous || !next) {
      return;
    }

    root.setAttribute('data-probg-brands-ready', '1');

    var index = 0;
    var timer = null;
    var autoplay = root.getAttribute('data-autoplay') === '1';
    var loop = root.getAttribute('data-loop') === '1';
    var interval = Math.max(1000, toInt(root.getAttribute('data-interval'), 5000));
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function getColumns() {
      var module = root.closest('.probg-brands');
      var styles = window.getComputedStyle(module || root);
      var property = '--probg-brands-cols-desktop';

      if (window.innerWidth <= 575) {
        property = '--probg-brands-cols-mobile';
      } else if (window.innerWidth <= 991) {
        property = '--probg-brands-cols-tablet';
      }

      return Math.max(1, toInt(styles.getPropertyValue(property), 1));
    }

    function getMaxIndex() {
      return Math.max(0, items.length - getColumns());
    }

    function update() {
      var maxIndex = getMaxIndex();

      if (index > maxIndex) {
        index = maxIndex;
      }

      if (index < 0) {
        index = 0;
      }

      var columns = getColumns();
      var step = viewport.clientWidth / columns;
      track.style.transform = 'translate3d(' + (-index * step) + 'px,0,0)';

      previous.disabled = maxIndex === 0 || (!loop && index === 0);
      next.disabled = maxIndex === 0 || (!loop && index === maxIndex);
    }

    function move(direction) {
      var maxIndex = getMaxIndex();

      if (maxIndex === 0) {
        index = 0;
        update();
        return;
      }

      if (direction > 0) {
        index = index >= maxIndex ? (loop ? 0 : maxIndex) : index + 1;
      } else {
        index = index <= 0 ? (loop ? maxIndex : 0) : index - 1;
      }

      update();
    }

    function stopAutoplay() {
      if (timer) {
        window.clearInterval(timer);
        timer = null;
      }
    }

    function startAutoplay() {
      stopAutoplay();

      if (!autoplay || reduceMotion || getMaxIndex() === 0) {
        return;
      }

      timer = window.setInterval(function () {
        move(1);
      }, interval);
    }

    previous.addEventListener('click', function () {
      move(-1);
      startAutoplay();
    });

    next.addEventListener('click', function () {
      move(1);
      startAutoplay();
    });

    root.addEventListener('mouseenter', stopAutoplay);
    root.addEventListener('mouseleave', startAutoplay);
    root.addEventListener('focusin', stopAutoplay);
    root.addEventListener('focusout', startAutoplay);

    var resizeTimer = null;
    window.addEventListener('resize', function () {
      window.clearTimeout(resizeTimer);
      resizeTimer = window.setTimeout(function () {
        update();
        startAutoplay();
      }, 120);
    });

    update();
    startAutoplay();
  }

  function initialiseAll() {
    var carousels = document.querySelectorAll('[data-probg-brands-carousel]');

    for (var i = 0; i < carousels.length; i++) {
      initialiseCarousel(carousels[i]);
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initialiseAll);
  } else {
    initialiseAll();
  }
})();
