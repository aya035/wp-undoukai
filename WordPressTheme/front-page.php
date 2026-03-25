<?php get_header(); ?>

  <main>
    <!-- MV -->
    <section class="p-mv">
      <div class="p-mv__inner">
        <div class="p-mv__content">
          <h1 class="p-mv__title">
            <span class="p-mv__title-line">地域とともに、</span>
            <span class="p-mv__title-line">医療の安心を支え続ける。</span>
          </h1>
          <p class="p-mv__text">こころと身体の健康を支える<br class="u-mobile">医療体制づくりに取り組んでいます。</p>
        </div>
        <div class="p-mv__slider">
          <div class="p-mv__slider-track">
            <div class="p-mv__slide">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/mv-01.jpg" alt="">
            </div>
            <div class="p-mv__slide">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/mv-02.jpg" alt="">
            </div>
            <div class="p-mv__slide">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/mv-03.jpg" alt="">
            </div>
            <div class="p-mv__slide">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/mv-04.jpg" alt="">
            </div>
            <!-- 無限ループ用に複製 -->
            <div class="p-mv__slide">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/mv-01.jpg" alt="">
            </div>
            <div class="p-mv__slide">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/mv-02.jpg" alt="">
            </div>
            <div class="p-mv__slide">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/mv-03.jpg" alt="">
            </div>
            <div class="p-mv__slide">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/mv-04.jpg" alt="">
            </div>
          </div>
        </div>
      </div>
      <div class="p-mv__scroll">
        <span class="p-mv__scroll-line"></span>
        <span class="p-mv__scroll-text">Scroll down</span>
      </div>
    </section>

    <!-- About -->
    <section class="p-about">
      <div class="p-about__bg">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/about-bg.png" alt="">
      </div>
      <div class="p-about__inner l-inner">
        <div class="p-about__head js-fade-in">
          <span class="p-about__en">About</span>
          <span class="p-about__label">一般社団法人 雲動会について</span>
        </div>

        <h2 class="p-about__title">地域医療を支えるために、<br class="u-mobile">私たちが大切にしていること</h2>
        <span class="p-about__divider"></span>

        <div class="p-about__box js-fade-in">
          <p class="p-about__text">
            <strong>一般社団法人 雲動会は、</strong><br class="u-mobile">地域に暮らす方々が安心して日々を過ごせるよう、<br class="u-desktop">
            それぞれの専門性や地域性を尊重しながら、<br class="u-desktop">
            人と人とのつながりを大切にした体制づくりに取り組んできました。<br><br>
            私たちは、一人ひとりの患者さまに寄り添い、<br class="u-desktop">
            関わるすべての人が誠実に向き合える環境を大切にしています。<br><br>
            あおぞらグループは、一般社団法人 雲動会が運営・関与する医療機関の総称です。<br>
            これからも、地域に根ざした取り組みを通じて、安心と信頼を届け続けていきます。
          </p>
        </div>

        <div class="p-about__btn">
          <a href="<?php echo esc_url(home_url('/about/')); ?>">
            会社についてもっとみる
            <span class="p-about__btn-arrow"></span>
          </a>
        </div>
      </div>
    </section>

    <!-- Service -->
    <section class="p-service">
      <div class="p-service__bg">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/service-bg.jpg" alt="">
      </div>
      <div class="p-service__inner l-inner">
        <div class="p-service__head js-fade-in">
          <span class="p-service__en">Service</span>
          <span class="p-service__label">連携医療機関</span>
        </div>

        <div class="p-service__info">
          <h2 class="p-service__title">各クリニックでは、地域の医療ニーズに<br class="u-desktop">応じた診療体制を整えています</h2>
          <span class="p-service__divider"></span>
          <p class="p-service__text">一般社団法人 雲動会は、法人運営クリニックおよび関係のある医療機関と連携し、地域のニーズに応じた医療体制づくりを行っています。</p>
        </div>

        <div class="p-service__content js-fade-in">
          <div class="p-service__slider">
            <div class="p-service__slider-main">
              <div class="p-service__slider-main-track">
                <div class="p-service__slider-main-slide">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/service01.jpg" alt="">
                </div>
                <div class="p-service__slider-main-slide">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/service02.webp" alt="">
                </div>
                <div class="p-service__slider-main-slide">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/service03.jpg" alt="">
                </div>
                <div class="p-service__slider-main-slide">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/service04.webp" alt="">
                </div>
                <!-- 無限ループ用に複製 -->
                <div class="p-service__slider-main-slide">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/service01.jpg" alt="">
                </div>
              </div>
            </div>
            <div class="p-service__slider-thumbs">
              <div class="p-service__slider-thumbs-track">
                <button type="button" class="p-service__slider-thumb is-active" data-index="0">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/service01.jpg" alt="">
                </button>
                <button type="button" class="p-service__slider-thumb" data-index="1">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/service02.webp" alt="">
                </button>
                <button type="button" class="p-service__slider-thumb" data-index="2">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/service03.jpg" alt="">
                </button>
                <button type="button" class="p-service__slider-thumb" data-index="3">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/service04.webp" alt="">
                </button>
                <!-- 無限ループ用に複製1 -->
                <button type="button" class="p-service__slider-thumb" data-index="0">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/service01.jpg" alt="">
                </button>
                <button type="button" class="p-service__slider-thumb" data-index="1">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/service02.webp" alt="">
                </button>
                <button type="button" class="p-service__slider-thumb" data-index="2">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/service03.jpg" alt="">
                </button>
                <button type="button" class="p-service__slider-thumb" data-index="3">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/service04.webp" alt="">
                </button>
                <!-- 無限ループ用に複製2 -->
                <button type="button" class="p-service__slider-thumb" data-index="0">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/service01.jpg" alt="">
                </button>
                <button type="button" class="p-service__slider-thumb" data-index="1">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/service02.webp" alt="">
                </button>
                <button type="button" class="p-service__slider-thumb" data-index="2">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/service03.jpg" alt="">
                </button>
                <button type="button" class="p-service__slider-thumb" data-index="3">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/service04.webp" alt="">
                </button>
              </div>
            </div>
            <div class="p-service__slider-dots">
              <button type="button" class="p-service__slider-dot is-active" data-index="0"></button>
              <button type="button" class="p-service__slider-dot" data-index="1"></button>
              <button type="button" class="p-service__slider-dot" data-index="2"></button>
              <button type="button" class="p-service__slider-dot" data-index="3"></button>
            </div>
            <div class="p-service__btn">
              <a href="<?php echo esc_url(home_url('/service/')); ?>">
                運営施設
                <span class="p-about__btn-arrow"></span>
              </a>
            </div>
          </div>
          <div class="p-service__body">
            <h2 class="p-service__title">各クリニックでは、地域の医療ニーズ<br class="u-mobile">に応じた診療体制を整えています</h2>
            <span class="p-service__divider"></span>
            <p class="p-service__text">一般社団法人 雲動会は、法人運営クリニックおよび関係のある医療機関と連携し、地域のニーズに応じた医療体制づくりを行っています。</p>
            <div class="p-service__btn">
              <a href="<?php echo esc_url(home_url('/service/')); ?>">
                運営施設
                <span class="p-about__btn-arrow"></span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Recruit -->
    <section class="p-recruit">
      <div class="p-recruit__inner l-inner">
        <div class="p-recruit__head js-fade-in">
          <span class="p-recruit__en">Recruit</span>
          <span class="p-recruit__label">採用情報</span>
        </div>

        <h2 class="p-recruit__title">地域医療を支える一員として、<br class="u-mobile">私たちと一緒に働きませんか。</h2>
        <span class="p-recruit__divider"></span>
        <p class="p-recruit__text">法人運営クリニックを中心に、地域医療を支える医師・看護師・医療スタッフを募集しています。<br class="u-desktop">医療に真摯に向き合い、患者さま一人ひとりに誠実に向き合える方を歓迎します。</p>

        <div class="p-recruit__clinics js-fade-in">
          <a href="#" class="p-recruit__clinic">
            <span class="p-recruit__clinic-dot"></span>
            <span class="p-recruit__clinic-name">あおぞらクリニック<br class="u-desktop">（眼科 形成外科）</span>
            <span class="p-recruit__clinic-arrow"></span>
          </a>
          <a href="#" class="p-recruit__clinic">
            <span class="p-recruit__clinic-dot"></span>
            <span class="p-recruit__clinic-name">板橋区役所前<br>あおぞらクリニック整形外科</span>
            <span class="p-recruit__clinic-arrow"></span>
          </a>
          <a href="#" class="p-recruit__clinic">
            <span class="p-recruit__clinic-dot"></span>
            <span class="p-recruit__clinic-name">渋谷あおぞらクリニック<br>（美容外科／美容皮膚科）</span>
            <span class="p-recruit__clinic-arrow"></span>
          </a>
          <a href="#" class="p-recruit__clinic">
            <span class="p-recruit__clinic-dot"></span>
            <span class="p-recruit__clinic-name">千川あおぞらクリニック眼科</span>
            <span class="p-recruit__clinic-arrow"></span>
          </a>
        </div>

        <div class="p-recruit__image">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/recruit-image.jpg" alt="">
        </div>

        <div class="p-recruit__btn">
          <a href="<?php echo esc_url(home_url('/recruit/')); ?>">
            採用情報についてもっとみる
            <span class="p-about__btn-arrow"></span>
          </a>
        </div>
      </div>
    </section>

    <!-- News -->
    <section class="p-news">
      <div class="p-news__bg">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/news-bg.png" alt="">
      </div>
      <div class="p-news__inner l-inner">
        <div class="p-news__head js-fade-in">
          <span class="p-news__en">News</span>
          <span class="p-news__label">お知らせ</span>
          <p class="p-news__lead">診療に関するご案内や、<br>雲動会からのお知らせを掲載しています。</p>
          <span class="p-news__divider"></span>
          <div class="p-news__btn">
            <a href="<?php echo esc_url(home_url('/news/')); ?>">
              ニュース一覧
              <span class="p-about__btn-arrow"></span>
            </a>
          </div>
        </div>

        <div class="p-news__list js-fade-in">
          <?php
          $news_query = new WP_Query(array(
            'post_type' => 'post',
            'posts_per_page' => 3,
          ));
          if ($news_query->have_posts()) :
            while ($news_query->have_posts()) : $news_query->the_post();
          ?>
          <a href="<?php the_permalink(); ?>" class="p-news__item">
            <div class="p-news__item-meta">
              <time class="p-news__item-date" datetime="<?php echo get_the_date('Y-m-d'); ?>"><?php echo get_the_date('Y.m.d'); ?></time>
              <?php
              $categories = get_the_category();
              if ($categories) :
                $cat = $categories[0];
                $cat_name = $cat->name;
                $cat_slug = $cat->slug;
                $cat_style = '';
                $cat_class = '';

                // Check by slug or name for known categories
                if ($cat_slug === 'info' || $cat_slug === 'news' || $cat_name === 'お知らせ') {
                  $cat_class = 'p-news__item-cat--info';
                } elseif ($cat_slug === 'recruit' || $cat_name === '採用') {
                  $cat_class = 'p-news__item-cat--recruit';
                } else {
                  // Generate consistent random color based on category name
                  $hash = md5($cat_name);
                  $hue = hexdec(substr($hash, 0, 2)) * 360 / 255;
                  $cat_style = 'background-color: hsl(' . $hue . ', 50%, 55%);';
                }
              ?>
              <span class="p-news__item-cat <?php echo $cat_class; ?>" <?php if ($cat_style) echo 'style="' . esc_attr($cat_style) . '"'; ?>><?php echo esc_html($cat_name); ?></span>
              <?php endif; ?>
            </div>
            <p class="p-news__item-title"><?php the_title(); ?></p>
          </a>
          <?php
            endwhile;
            wp_reset_postdata();
          else :
          ?>
          <p class="p-news__empty">お知らせはありません。</p>
          <?php endif; ?>
          <div class="p-news__btn p-news__btn--sp">
            <a href="<?php echo esc_url(home_url('/news/')); ?>">
              ニュース一覧
              <span class="p-about__btn-arrow"></span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- Contact -->
    <section class="p-contact">
      <div class="p-contact__inner l-inner">
        <div class="p-contact__head js-fade-in">
          <span class="p-contact__en">Contact</span>
          <span class="p-contact__label">お問い合わせ</span>
        </div>
        <p class="p-contact__lead">一般社団法人 雲動会へのご質問・ご相談は、<br class="u-mobile">こちらのフォームよりお問い合わせください。</p>
        <span class="p-contact__divider"></span>

        <form class="p-contact__form js-fade-in" action="" method="post">
          <div class="p-contact__field">
            <label class="p-contact__field-label">
              お名前
              <span class="p-contact__required">必須</span>
            </label>
            <input type="text" name="name" class="p-contact__input" placeholder="例：山田　太郎" required>
          </div>
          <div class="p-contact__field">
            <label class="p-contact__field-label">
              ふりがな
              <span class="p-contact__required">必須</span>
            </label>
            <input type="text" name="furigana" class="p-contact__input" placeholder="例：やまだ　たろう" required>
          </div>
          <div class="p-contact__field">
            <label class="p-contact__field-label">
              メールアドレス
              <span class="p-contact__required">必須</span>
            </label>
            <input type="email" name="email" class="p-contact__input" placeholder="例：info@example.com" required>
          </div>
          <div class="p-contact__field">
            <label class="p-contact__field-label">
              確認のため、もう一度ご入力ください
              <span class="p-contact__required">必須</span>
            </label>
            <input type="email" name="email_confirm" class="p-contact__input" placeholder="例：info@example.com" required>
          </div>
          <div class="p-contact__field">
            <label class="p-contact__field-label">
              お問い合わせ内容
              <span class="p-contact__required">必須</span>
            </label>
            <textarea name="message" class="p-contact__textarea" placeholder="お問い合わせ内容をご記入ください。" required></textarea>
          </div>
          <div class="p-contact__submit">
            <button type="submit" class="p-contact__btn">送信する</button>
          </div>
        </form>
      </div>
    </section>
  </main>

<?php get_footer(); ?>
