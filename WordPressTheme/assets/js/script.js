"use strict";

jQuery(function ($) {
  // この中であればWordpressでも「$」が使用可能になる

  // Drawer Menu
  var $drawer = $('.js-drawer');
  var $drawerOpen = $('.js-drawer-open');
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

  // Service Slider - CSSアニメーションと同期
  var $mainTrack = $('.p-service__slider-main-track');
  var $thumbs = $('.p-service__slider-thumb');
  var $dots = $('.p-service__slider-dot');
  var currentIndex = 0;
  var totalSlides = 4;
  var animationDuration = window.innerWidth <= 767 ? 16000 : 20000;
  var slideInterval = animationDuration / totalSlides;
  function updateActiveThumb(index) {
    $thumbs.removeClass('is-active');
    $thumbs.filter('[data-index="' + index + '"]').first().addClass('is-active');
  }
  function updateSlider(index) {
    currentIndex = index;
    $mainTrack.css('transform', 'translateX(-' + currentIndex * 100 + '%)');
    $dots.removeClass('is-active');
    $dots.eq(currentIndex).addClass('is-active');
    updateActiveThumb(currentIndex);
  }
  function startSlideSync() {
    setInterval(function () {
      var nextIndex = (currentIndex + 1) % totalSlides;
      updateSlider(nextIndex);
    }, slideInterval);
  }
  $dots.on('click', function () {
    updateSlider($(this).data('index'));
  });
  $thumbs.on('click', function () {
    updateSlider($(this).data('index'));
  });
  if ($mainTrack.length > 0) {
    startSlideSync();
  }
});