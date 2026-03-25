  <!-- Footer -->
  <footer class="l-footer p-footer">
    <div class="p-footer__bg">
      <picture>
        <source srcset="<?php echo get_template_directory_uri(); ?>/assets/images/common/footer-bg.webp" media="(min-width: 768px)">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/footer-bg-sp.jpg" alt="">
      </picture>
    </div>

    <div class="p-footer__content">
      <div class="p-footer__menu">
        <div class="p-footer__logo">
          <a href="<?php echo esc_url(home_url('/')); ?>">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/logo.png" alt="雲動会">
          </a>
        </div>

        <nav class="p-footer__nav">
          <div class="p-footer__nav-group">
            <p class="p-footer__nav-title">雲動会について</p>
            <ul class="p-footer__nav-list">
              <li><a href="<?php echo esc_url(home_url('/about/')); ?>">・法人概要</a></li>
              <li><a href="<?php echo esc_url(home_url('/about/#philosophy')); ?>">・理念</a></li>
              <li><a href="<?php echo esc_url(home_url('/about/#greeting')); ?>">・代表のご挨拶</a></li>
            </ul>
          </div>
          <div class="p-footer__nav-group">
            <p class="p-footer__nav-title"><a href="<?php echo esc_url(home_url('/service/')); ?>">連携医療機関</a></p>
          </div>
          <div class="p-footer__nav-group">
            <p class="p-footer__nav-title">採用情報</p>
            <ul class="p-footer__nav-list">
              <li><a href="<?php echo esc_url(home_url('/recruit/')); ?>">・募集職種</a></li>
            </ul>
          </div>
          <div class="p-footer__nav-group">
            <p class="p-footer__nav-title"><a href="<?php echo esc_url(home_url('/news/')); ?>">お知らせ</a></p>
          </div>
          <div class="p-footer__nav-group">
            <p class="p-footer__nav-title"><a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">プライバシーポリシー</a></p>
          </div>
        </nav>
      </div>

      <div class="p-footer__service">
        <div class="p-footer__service-head">
          <span class="p-footer__service-en">Service</span>
          <h2 class="p-footer__service-title">連携医療機関</h2>
        </div>
        <div class="p-footer__clinics">
          <a href="#" class="p-footer__clinic" target="_blank" rel="noopener noreferrer">
            <div class="p-footer__clinic-img">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/ganka-keisei.jpg" alt="あおぞらクリニック眼科形成外科">
            </div>
            <div class="p-footer__clinic-body">
              <p class="p-footer__clinic-name">あおぞらクリニック<br>眼科 形成外科</p>
            </div>
          </a>
          <a href="#" class="p-footer__clinic" target="_blank" rel="noopener noreferrer">
            <div class="p-footer__clinic-img">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/itabashi.webp" alt="板橋区役所前あおぞらクリニック整形外科">
            </div>
            <div class="p-footer__clinic-body">
              <p class="p-footer__clinic-name">板橋区役所前<br>あおぞらクリニック<br>整形外科</p>
            </div>
          </a>
          <a href="#" class="p-footer__clinic" target="_blank" rel="noopener noreferrer">
            <div class="p-footer__clinic-img">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/shibuya.jpg" alt="渋谷あおぞらクリニック美容形成外科">
            </div>
            <div class="p-footer__clinic-body">
              <p class="p-footer__clinic-name">渋谷あおぞらクリニック<br>美容形成外科</p>
            </div>
          </a>
          <a href="#" class="p-footer__clinic" target="_blank" rel="noopener noreferrer">
            <div class="p-footer__clinic-img">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/senkawa.webp" alt="千川あおぞらクリニック眼科">
            </div>
            <div class="p-footer__clinic-body">
              <p class="p-footer__clinic-name">千川あおぞらクリニック<br>眼科</p>
            </div>
          </a>
        </div>

        <div class="p-footer__divider"></div>

        <div class="p-footer__external">
          <div class="p-footer__external-clinics">
            <a href="#" class="p-footer__external-clinic" target="_blank" rel="noopener noreferrer">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/external-1.jpg" alt="外部リンク1">
            </a>
            <a href="#" class="p-footer__external-clinic" target="_blank" rel="noopener noreferrer">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/external-2.jpg" alt="外部リンク2">
            </a>
            <a href="#" class="p-footer__external-clinic" target="_blank" rel="noopener noreferrer">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/external-3.jpg" alt="外部リンク3">
            </a>
            <a href="#" class="p-footer__external-clinic" target="_blank" rel="noopener noreferrer">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/external-4.jpg" alt="外部リンク4">
            </a>
          </div>
        </div>
      </div>
    </div>

    <div class="p-footer__copyright">
      <small>@2026 一般社団法人 雲動会</small>
    </div>
  </footer>

  <!-- Fixed CTA -->
  <a href="<?php echo esc_url(home_url('/recruit/')); ?>" class="p-fixed-cta">
    <span class="p-fixed-cta__ja">募集状況</span>
    <span class="p-fixed-cta__en">Recruit</span>
    <svg class="p-fixed-cta__arrow" width="8" height="30" viewBox="0 0 8 30" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M3.32809 29.3536C3.52335 29.5488 3.83993 29.5488 4.03519 29.3536L7.21717 26.1716C7.41244 25.9763 7.41244 25.6597 7.21717 25.4645C7.02191 25.2692 6.70533 25.2692 6.51007 25.4645L3.68164 28.2929L0.853214 25.4645C0.657951 25.2692 0.341369 25.2692 0.146107 25.4645C-0.0491555 25.6597 -0.0491555 25.9763 0.146107 26.1716L3.32809 29.3536ZM3.68164 0L3.18164 0L3.18164 29H3.68164H4.18164L4.18164 0L3.68164 0Z" fill="white"/>
    </svg>
  </a>

  <?php wp_footer(); ?>
</body>
</html>
