(function ($) {
  $(window).on('scroll', function () {
    const header = $('.header-lux');
    if ($(window).scrollTop() > 60) {
      header.addClass('is-scrolled');
    } else {
      header.removeClass('is-scrolled');
    }
  });
})(jQuery);
