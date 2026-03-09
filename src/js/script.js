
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
  const $thumbsTrack = $('.p-service__slider-thumbs-track');
  const $thumbs = $('.p-service__slider-thumb');
  const $dots = $('.p-service__slider-dot');
  let mainIndex = 0;
  let thumbIndex = 0;
  const totalSlides = 4;
  const totalThumbs = 8; // サムネイル8枚（4枚×2セット）
  const slideInterval = window.innerWidth <= 767 ? 4000 : 5000;
  const thumbWidth = window.innerWidth <= 767 ? 90 : 143;

  function goToSlide(animate) {
    // メインスライダー
    if (animate) {
      $mainTrack.css('transition', 'transform 0.5s ease');
      $thumbsTrack.css('transition', 'transform 0.5s ease');
    } else {
      $mainTrack.css('transition', 'none');
      $thumbsTrack.css('transition', 'none');
    }

    $mainTrack.css('transform', 'translateX(-' + (mainIndex * 100) + '%)');
    $thumbsTrack.css('transform', 'translateX(-' + (thumbIndex * thumbWidth) + 'px)');

    // アクティブ状態
    $dots.removeClass('is-active');
    $dots.eq(mainIndex % totalSlides).addClass('is-active');
    $thumbs.removeClass('is-active');
    $thumbs.eq(thumbIndex).addClass('is-active');
  }

  function nextSlide() {
    mainIndex++;
    thumbIndex++;

    // メインスライダー
    if (mainIndex <= totalSlides) {
      // 通常の移動（0→1→2→3→4）
      goToSlide(true);

      // 4（複製）を表示したら、瞬時に0にリセット
      if (mainIndex === totalSlides) {
        setTimeout(function() {
          mainIndex = 0;
          $mainTrack.css('transition', 'none');
          $mainTrack.css('transform', 'translateX(0)');
        }, 500);
      }
    } else {
      // リセット後の状態から次へ（1に移動）
      mainIndex = 1;
      goToSlide(true);
    }

    // サムネイル
    if (thumbIndex >= totalThumbs) {
      // 8に達したらアニメーションで表示後、瞬時に0にリセット
      $thumbsTrack.css('transition', 'transform 0.5s ease');
      $thumbsTrack.css('transform', 'translateX(-' + (thumbIndex * thumbWidth) + 'px)');
      $thumbs.removeClass('is-active');
      $thumbs.eq(thumbIndex).addClass('is-active');

      setTimeout(function() {
        thumbIndex = 0;
        $thumbsTrack.css('transition', 'none');
        $thumbsTrack.css('transform', 'translateX(0)');
        $thumbs.removeClass('is-active');
        $thumbs.eq(0).addClass('is-active');
      }, 500);
    }
  }

  function startSlider() {
    setInterval(nextSlide, slideInterval);
  }

  // クリックイベント
  $dots.on('click', function() {
    mainIndex = $(this).data('index');
    thumbIndex = mainIndex;
    goToSlide(true);
  });

  $thumbs.on('click', function() {
    mainIndex = $(this).data('index');
    thumbIndex = $thumbs.index(this);
    goToSlide(true);
  });

  if ($mainTrack.length > 0) {
    startSlider();
  }

});
