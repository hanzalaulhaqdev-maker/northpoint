/* NorthPoint — front-end behaviour (jQuery + a pinch of vanilla) */
$(function () {

  // Navbar condenses after scrolling past the fold
  var $nav = $('#mainNav');
  $(window).on('scroll', function () {
    $nav.toggleClass('np-scrolled', window.scrollY > 40);
  });

  // Collapse the mobile menu after tapping a link
  $('.navbar-nav a, .np-navbar .btn').on('click', function () {
    var col = document.getElementById('navMenu');
    if (col && col.classList.contains('show') && window.bootstrap) {
      bootstrap.Collapse.getInstance(col).hide();
    }
  });

  // Highlight the nav link of the section in view
  var sectionIds = ['services', 'process', 'stories', 'commercial'];
  var $links = $('.np-nav-links .nav-link');
  var current = '';
  $(window).on('scroll', function () {
    var found = '';
    sectionIds.forEach(function (id) {
      var el = document.getElementById(id);
      if (el && el.getBoundingClientRect().top <= 140) found = id;
    });
    if (found !== current) {
      current = found;
      $links.removeClass('np-active');
      if (found) $links.filter('[href$="#' + found + '"]').addClass('np-active');
    }
  });

  // Reveal-on-scroll
  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var revealEls = document.querySelectorAll('.np-reveal');
  if (reduced || !('IntersectionObserver' in window)) {
    revealEls.forEach(function (el) { el.classList.add('np-in'); });
  } else {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('np-in'); io.unobserve(en.target); }
      });
    }, { threshold: 0.12 });
    revealEls.forEach(function (el) { io.observe(el); });
  }

  // Emergency form — AJAX submit with inline feedback
  var $form = $('#emergencyForm');
  if (!$form.length) return;
  var $status = $('#formStatus');
  var $btn = $('#formSubmit');

  function flag($el, bad) { $el.toggleClass('np-invalid', bad); return !bad; }

  $form.on('submit', function (ev) {
    ev.preventDefault();
    $status.removeClass('ok err').text('');

    var ok = true;
    ok = flag($('#f-name'), !$.trim($('#f-name').val())) && ok;
    ok = flag($('#f-phone'), !/^[0-9()+\-.\s]{7,30}$/.test($.trim($('#f-phone').val()))) && ok;
    ok = flag($('#f-email'), !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test($.trim($('#f-email').val()))) && ok;
    ok = flag($('#f-service'), !$('#f-service').val()) && ok;
    if (!ok) { $status.addClass('err').text('Please fix the highlighted fields.'); return; }

    $btn.prop('disabled', true).css('opacity', .7);

    $.ajax({
      url: $form.attr('action'),
      method: 'POST',
      data: $form.serialize(),
      dataType: 'json'
    }).done(function (res) {
      if (res && res.ok) {
        $form[0].reset();
        $status.addClass('ok').text('Request received — we will call you back shortly.');
      } else {
        $status.addClass('err').text((res && res.error) || 'Something went wrong — please call 1-800-555-0199.');
      }
    }).fail(function () {
      $status.addClass('err').text('Network issue — please call 1-800-555-0199.');
    }).always(function () {
      $btn.prop('disabled', false).css('opacity', 1);
    });
  });

  // Clear the invalid flag as the user types
  $form.on('input change', '.np-input', function () {
    $(this).removeClass('np-invalid');
  });
});
