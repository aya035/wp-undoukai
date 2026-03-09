
jQuery(function ($) { // この中であればWordpressでも「$」が使用可能になる

  // Drawer Menu
  const $drawer = $('.js-drawer');
  const $drawerOpen = $('.js-drawer-open');

  $drawerOpen.on('click', function () {
    if ($drawer.hasClass('is-open')) {
      $drawer.removeClass('is-open');
      $(this).removeClass('is-open');
      $('body').css('overflow', '');
    } else {
      $drawer.addClass('is-open');
      $(this).addClass('is-open');
      $('body').css('overflow', 'hidden');
    }
  });

  // Close drawer when clicking on links
  $drawer.find('a').on('click', function () {
    $drawer.removeClass('is-open');
    $drawerOpen.removeClass('is-open');
    $('body').css('overflow', '');
  });

  // Service Slider
  const $mainTrack = $('.p-service__slider-main-track');
  const $thumbs = $('.p-service__slider-thumb');
  const $dots = $('.p-service__slider-dot');
  let currentIndex = 0;
  const totalSlides = 4;
  const animationDuration = window.innerWidth <= 767 ? 16000 : 20000;
  const slideInterval = animationDuration / totalSlides;

  function updateActiveThumb(index) {
    $thumbs.removeClass('is-active');
    $thumbs.filter('[data-index="' + index + '"]').first().addClass('is-active');
  }

  function updateSlider(index, instant) {
    if (instant) {
      $mainTrack.css('transition', 'none');
    } else {
      $mainTrack.css('transition', 'transform 0.5s ease');
    }
    currentIndex = index;
    $mainTrack.css('transform', 'translateX(-' + (currentIndex * 100) + '%)');
    $dots.removeClass('is-active');
    $dots.eq(currentIndex % totalSlides).addClass('is-active');
    updateActiveThumb(currentIndex % totalSlides);
  }

  function startSlideSync() {
    setInterval(function() {
      const nextIndex = currentIndex + 1;
      if (nextIndex > totalSlides) {
        // 5枚目（複製）から瞬時に1枚目へ
        updateSlider(0, true);
        setTimeout(function() {
          updateSlider(1, false);
        }, 50);
      } else if (nextIndex === totalSlides) {
        // 4枚目から5枚目（複製）へ
        updateSlider(nextIndex, false);
        setTimeout(function() {
          updateSlider(0, true);
        }, 500);
      } else {
        updateSlider(nextIndex, false);
      }
    }, slideInterval);
  }

  $dots.on('click', function() {
    updateSlider($(this).data('index'), false);
  });

  $thumbs.on('click', function() {
    updateSlider($(this).data('index'), false);
  });

  if ($mainTrack.length > 0) {
    startSlideSync();
  }

});
