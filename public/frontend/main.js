$(document).ready(function () {
  // Default options for all carousels
  const defaultOptions = {
    loop: true,
    margin: 20,
    nav: true,
    dots: false,
    autoplay: false,
    autoplayTimeout: 4000,
    autoplayHoverPause: true,
    navText: [
      '<i class="fa fa-chevron-left"></i>',
      '<i class="fa fa-chevron-right"></i>'
    ],
    responsive: {
      0: { items: 1 },       
      576: { items: 2 },     
      768: { items: 3 },    
      992: { items: 4 },    
      1200: { items: 5 }     
    }
  };

  $('.brand-owl').on('mousedown touchstart', 'a', function (e) {
    e.stopPropagation();
});

  // Initialize every carousel that has `.owl-carousel`
  $('.owl-carousel').each(function () {
    let $carousel = $(this);

    // Allow override using data attributes
    let customOptions = $carousel.data('owl-options')
      ? JSON.parse($carousel.attr('data-owl-options'))
      : {};

    // Merge with default options
    let options = $.extend({}, defaultOptions, customOptions);

    $carousel.owlCarousel(options);
  });
});
