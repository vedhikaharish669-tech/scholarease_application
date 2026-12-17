/* ScholarEase: navigation, AJAX, validation and progress bar (jQuery). */
$(function () {
  'use strict';

  /* ---------- Mobile menu ---------- */
  $('.nav-toggle').on('click', function () {
    var open = $('#nav-menu').toggleClass('open').hasClass('open');
    $(this).attr({ 'aria-expanded': open, 'aria-label': open ? 'Close menu' : 'Open menu' });
  });
  $('#nav-menu a').on('click', function () {
    $('#nav-menu').removeClass('open');
    $('.nav-toggle').attr({ 'aria-expanded': false, 'aria-label': 'Open menu' });
  });

  /* ---------- Fallback for photos that cannot load ---------- */
  $('.photo img').each(function () {
    var img = this;
    function failed() { $(img).parent().addClass('failed').attr({ role: 'img', 'aria-label': img.alt }); }
    $(img).on('error', failed);
    if (img.complete && img.naturalWidth === 0) { failed(); }
  });

  /* ---------- Fade cards in while scrolling ---------- */
  if ('IntersectionObserver' in window) {
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          $(entry.target).removeClass('waiting');
          observer.unobserve(entry.target);
        }
      });
    });
    $('.reveal').addClass('waiting').each(function () { observer.observe(this); });
  }

  $('#print-result').on('click', function () { window.print(); });

  var $form = $('#application-form');
  if (!$form.length) { return; }          // the rest is only for the form page
  $form.attr('novalidate', 'novalidate'); // we show our own messages

  /* ---------- AJAX: load categories from JSON ---------- */
  var FALLBACK = ['General', 'OBC', 'SC', 'ST', 'EWS'];
  var $category = $('#category');
  var $status = $('#category-status');

  function fillCategories(list) {
    var wanted = $category.val() || $category.data('old');
    $category.empty().append($('<option>', { value: '', text: 'Select a category' }));
    $.each(list, function (i, item) {
      // text() / value are set safely, so JSON content is never treated as HTML
      $category.append($('<option>', { value: item.id, text: item.label })
        .data('description', item.description || ''));
    });
    if (wanted) { $category.val(wanted); }
    if (!$category.val()) { $category.prop('selectedIndex', 0); }
  }

  function useFallback() {
    fillCategories($.map(FALLBACK, function (name) { return { id: name, label: name }; }));
    $status.text('Could not load category details. A basic list is shown instead.');
    $('#retry-categories').prop('hidden', false);
    updateProgress();
  }

  function loadCategories() {
    $status.text('Loading categories…');
    $('#retry-categories').prop('hidden', true);
    $.getJSON('data/categories.json')
      .done(function (data) {
        if (!data || !Array.isArray(data.categories) || !data.categories.length) {
          useFallback();
          return;
        }
        fillCategories(data.categories);
        $status.text($category.find(':selected').data('description') || 'Categories loaded.');
        updateProgress();
      })
      .fail(useFallback);
  }
  $('#retry-categories').on('click', loadCategories);

  /* ---------- Validation rules ---------- */
  function value(name) { return $.trim($('[name="' + name + '"]').val() || ''); }
  function raw(name) { return $('[name="' + name + '"]').val() || ''; }
  function length(text) { return Array.from(text.replace(/\r\n/g, '\n')).length; }
  function today() {
    var d = new Date();
    d.setMinutes(d.getMinutes() - d.getTimezoneOffset());
    return d.toISOString().slice(0, 10);
  }

  // Each rule returns '' when valid, otherwise a friendly message.
  var rules = {
    full_name: function () {
      return /^(?=.*\p{L})[\p{L}\p{M} .'-]{2,60}$/u.test(value('full_name')) ? '' : 'Enter your full name (2 to 60 letters).';
    },
    email: function () {
      return /^[A-Za-z0-9._%+-]+@[A-Za-z0-9-]+(\.[A-Za-z0-9-]+)*\.[A-Za-z]{2,}$/.test(value('email')) ? '' : 'Enter a valid email address, like name@example.com.';
    },
    mobile: function () {
      return /^(\+91)?[6-9]\d{9}$/.test(value('mobile').replace(/[\s-]/g, '')) ? '' : 'Enter a 10-digit Indian mobile number starting with 6-9 (+91 optional).';
    },
    password: function () {
      return /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,64}$/.test(raw('password')) ? '' : 'Use 8 to 64 characters with a capital letter, small letter, number and symbol.';
    },
    confirm_password: function () {
      return raw('confirm_password') !== '' && raw('confirm_password') === raw('password') ? '' : 'Passwords do not match.';
    },
    dob: function () {
      var d = value('dob');
      return /^\d{4}-\d{2}-\d{2}$/.test(d) && d >= '1900-01-01' && d <= today() ? '' : 'Enter a valid date of birth that is not in the future.';
    },
    gender: function () { return $('[name="gender"]:checked').length ? '' : 'Please select your gender.'; },
    category: function () { return value('category') ? '' : 'Please select a scholarship category.'; },
    course: function () { return value('course') ? '' : 'Please select a course.'; },
    marks: function () {
      var m = value('marks');
      return /^\d{1,3}(\.\d{1,2})?$/.test(m) && Number(m) <= 100 ? '' : 'Enter marks between 0 and 100 (up to 2 decimals).';
    },
    institution: function () {
      var n = length(value('institution'));
      return n >= 2 && n <= 120 ? '' : 'Enter your institution name (2 to 120 characters).';
    },
    income: function () {
      return /^\d{1,9}(\.\d{1,2})?$/.test(value('income')) ? '' : 'Enter annual family income as a number, 0 or more, without commas.';
    },
    documents: function () { return $('[name="documents[]"]:checked').length ? '' : 'Select at least one document you have.'; },
    reason: function () {
      var n = length(value('reason'));
      return n >= 30 && n <= 600 ? '' : 'Write between 30 and 600 characters.';
    },
    declaration: function () { return $('#declaration').is(':checked') ? '' : 'You must accept the declaration.'; }
  };

  function fieldName(element) { return element.name.replace('[]', ''); }

  function validate(name) {
    var message = rules[name]();
    var $inputs = $('[name="' + name + '"], [name="' + name + '[]"]');
    var $box = $inputs.first().closest('.field');
    $box.toggleClass('invalid', !!message).toggleClass('valid', !message);
    $inputs.attr('aria-invalid', message ? 'true' : 'false');
    $('#' + name + '-error').text(message);
    return !message;
  }

  /* ---------- Live progress bar ---------- */
  function updateProgress() {
    var names = Object.keys(rules);
    var done = names.filter(function (name) { return rules[name]() === ''; }).length;
    var percent = Math.floor(done / names.length * 100);
    var message = percent === 100 ? 'Application ready!'
      : percent >= 76 ? 'Just a little more!'
      : percent >= 51 ? "You're almost there!"
      : percent >= 26 ? 'Great progress!'
      : "Let's get started!";
    $('.progress-fill').stop().animate({ width: percent + '%' }, 350).toggleClass('done', percent === 100);
    $('.progress').attr('aria-valuenow', percent);
    $('#progress-percent').text(percent + '%');
    $('#progress-message').text(message);
  }

  /* ---------- Events ---------- */
  $form.on('input change', 'input:not([type=hidden]), select, textarea', function (event) {
    var name = fieldName(this);
    var $box = $(this).closest('.field');
    // While typing, re-check only fields already marked wrong; on change, check them all.
    if (event.type === 'change' || $box.hasClass('invalid')) { validate(name); }
    if (name === 'password' && raw('confirm_password')) { validate('confirm_password'); }
    updateProgress();
  });

  $form.on('focusout', 'input:not([type=radio]):not([type=checkbox]), select, textarea', function () {
    if ($(this).val()) { validate(this.name); }
  });

  $category.on('change', function () {
    $status.text($(this).find(':selected').data('description') || '');
  });

  $('#reason').on('input', function () { $('#reason-count').text(length(this.value)); })
    .trigger('input');

  $form.on('submit', function (event) {
    var invalid = Object.keys(rules).filter(function (name) { return !validate(name); });
    if (invalid.length) {
      event.preventDefault();
      var $first = $('[name="' + invalid[0] + '"], [name="' + invalid[0] + '[]"]').first();
      $('html, body').animate({ scrollTop: $first.closest('.field').offset().top - 200 }, 400);
      $first[0].focus({ preventScroll: true });
      return;
    }
    $form.find('[type=submit]').prop('disabled', true).text('Submitting…');
  });

  // Re-enable the button if the student comes back with the Back button.
  $(window).on('pageshow', function () {
    $form.find('[type=submit]').prop('disabled', false)
      .html('Submit Application <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>');
    updateProgress();
  });

  loadCategories();
  updateProgress();
});
