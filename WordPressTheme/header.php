<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="format-detection" content="telephone=no">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>

  <!-- Header -->
  <header class="l-header p-header">
    <div class="p-header__inner">
      <div class="p-header__logo">
        <a href="<?php echo esc_url(home_url('/')); ?>">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/logo.png" alt="雲動会">
        </a>
      </div>

      <div class="p-header__right">
        <nav class="p-header__nav">
          <ul class="p-header__menu">
            <li class="p-header__item">
              <a href="<?php echo esc_url(home_url('/about/')); ?>">
                <span class="p-header__item-en">About</span>
                <span class="p-header__item-ja">雲動会について</span>
              </a>
            </li>
            <li class="p-header__item">
              <a href="<?php echo esc_url(home_url('/service/')); ?>">
                <span class="p-header__item-en">Service</span>
                <span class="p-header__item-ja">連携医療機関</span>
              </a>
            </li>
            <li class="p-header__item">
              <a href="<?php echo esc_url(home_url('/news/')); ?>">
                <span class="p-header__item-en">News</span>
                <span class="p-header__item-ja">お知らせ</span>
              </a>
            </li>
          </ul>
        </nav>

        <div class="p-header__buttons">
          <a href="<?php echo esc_url(home_url('/recruit/')); ?>" class="p-header__btn p-header__btn--recruit">採用情報</a>
          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="p-header__btn p-header__btn--contact">問い合わせ</a>
        </div>
      </div>

      <button class="p-header__hamburger js-drawer-open" aria-label="メニューを開く">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
  </header>

  <!-- Drawer Menu -->
  <div class="p-drawer js-drawer">
    <div class="p-drawer__inner">
      <div class="p-drawer__logo">
        <a href="<?php echo esc_url(home_url('/')); ?>">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/logo.png" alt="雲動会">
        </a>
      </div>

      <nav class="p-drawer__nav">
        <div class="p-drawer__nav-group">
          <p class="p-drawer__nav-title">雲動会について</p>
          <ul class="p-drawer__nav-list">
            <li><a href="<?php echo esc_url(home_url('/about/')); ?>">・法人概要</a></li>
            <li><a href="<?php echo esc_url(home_url('/about/#philosophy')); ?>">・理念</a></li>
            <li><a href="<?php echo esc_url(home_url('/about/#greeting')); ?>">・代表のご挨拶</a></li>
          </ul>
        </div>
        <div class="p-drawer__nav-group">
          <p class="p-drawer__nav-title"><a href="<?php echo esc_url(home_url('/service/')); ?>">連携医療機関</a></p>
        </div>
        <div class="p-drawer__nav-group">
          <p class="p-drawer__nav-title">採用情報</p>
          <ul class="p-drawer__nav-list">
            <li><a href="<?php echo esc_url(home_url('/recruit/')); ?>">・募集職種</a></li>
          </ul>
        </div>
        <div class="p-drawer__nav-group">
          <p class="p-drawer__nav-title"><a href="<?php echo esc_url(home_url('/news/')); ?>">お知らせ</a></p>
        </div>
        <div class="p-drawer__nav-group">
          <p class="p-drawer__nav-title"><a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">プライバシーポリシー</a></p>
        </div>
      </nav>

      <div class="p-drawer__buttons">
        <a href="<?php echo esc_url(home_url('/recruit/')); ?>" class="p-drawer__btn p-drawer__btn--recruit">採用情報</a>
        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="p-drawer__btn p-drawer__btn--contact">問い合わせ</a>
      </div>
    </div>
  </div>