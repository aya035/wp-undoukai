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
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/clinic/ganka-keisei.jpg" alt="あおぞらクリニック眼科形成外科">
            </div>
            <div class="p-footer__clinic-body">
              <p class="p-footer__clinic-name">あおぞらクリニック<br>眼科 形成外科</p>
            </div>
          </a>
          <a href="#" class="p-footer__clinic" target="_blank" rel="noopener noreferrer">
            <div class="p-footer__clinic-img">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/clinic/itabashi.webp" alt="板橋区役所前あおぞらクリニック整形外科">
            </div>
            <div class="p-footer__clinic-body">
              <p class="p-footer__clinic-name">板橋区役所前<br>あおぞらクリニック<br>整形外科</p>
            </div>
          </a>
          <a href="#" class="p-footer__clinic" target="_blank" rel="noopener noreferrer">
            <div class="p-footer__clinic-img">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/clinic/shibuya.jpg" alt="渋谷あおぞらクリニック美容形成外科">
            </div>
            <div class="p-footer__clinic-body">
              <p class="p-footer__clinic-name">渋谷あおぞらクリニック<br>美容形成外科</p>
            </div>
          </a>
          <a href="#" class="p-footer__clinic" target="_blank" rel="noopener noreferrer">
            <div class="p-footer__clinic-img">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/clinic/senkawa.webp" alt="千川あおぞらクリニック眼科">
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

  <?php wp_footer(); ?>
</body>
</html>
