<?php
/**
 * Template Name: Service Page
 * Description: 連携医療機関（Service）ページのテンプレート
 */
get_header();
?>

<main class="p-service-page">
  <!-- Hero (共通コンポーネント) -->
  <section class="p-subpage-hero">
    <div class="p-subpage-hero__bg">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/service-bg.jpg" alt="">
    </div>
    <div class="p-subpage-hero__content">
      <h1 class="p-subpage-hero__title">Service</h1>
      <span class="p-subpage-hero__subtitle">連携医療機関</span>
    </div>
  </section>

  <!-- Clinic Section -->
  <section class="p-service-page__clinic" id="clinic">
    <div class="p-service-page__clinic-inner">
      <div class="p-service-page__clinic-header">
        <span class="p-service-page__clinic-en">Clinic</span>
        <span class="p-service-page__clinic-ja">クリニック</span>
      </div>
      <p class="p-service-page__clinic-desc">
        地域に暮らす方々が安心して医療を受けられるよう、地域性や診療ニーズに応じたクリニック運営を行っています。<br>
        以下より、各院の所在地や診療時間などをご確認いただけます。
      </p>

      <!-- Clinic Cards -->
      <div class="p-service-page__cards">
        <!-- Card 1: あおぞらクリニック眼科 形成外科 -->
        <article class="p-service-page__card">
          <div class="p-service-page__card-image">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service/clinic-ganka.png" alt="あおぞらクリニック眼科 形成外科">
          </div>
          <div class="p-service-page__card-body">
            <h3 class="p-service-page__card-title">あおぞらクリニック　眼科 形成外科</h3>
            <span class="p-service-page__card-line"></span>
            <table class="p-service-page__card-table">
              <tr>
                <th>所在地</th>
                <td>東京都板橋区板橋2丁目67-5 アクロスキューブ板橋2階</td>
              </tr>
              <tr>
                <th>診療時間</th>
                <td>9:30 - 13:00、14:30 - 19:00<br>※土曜日・日曜日もお昼を行っています</td>
              </tr>
              <tr>
                <th>休診日</th>
                <td>公式HPの診療カレンダーをご確認ください</td>
              </tr>
              <tr>
                <th>TEL</th>
                <td>03-6905-4888<br>お電話は診療時間内のみ受け付けております</td>
              </tr>
              <tr>
                <th>最寄駅</th>
                <td>都営三田線 板橋区役所前駅 A3出口徒歩すぐ<br>東武東上線 大山駅徒歩 10分</td>
              </tr>
              <tr>
                <th>診療科目</th>
                <td>眼科・形成外科</td>
              </tr>
              <tr>
                <th>公式HP</th>
                <td>
                  <div class="p-service-page__card-hp">
                    <a href="#" class="p-service-page__card-logo" target="_blank" rel="noopener noreferrer">
                      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service/logo-ganka.png" alt="あおぞらクリニック 眼科 形成外科">
                    </a>
                    <span class="p-service-page__card-arrow"></span>
                  </div>
                </td>
              </tr>
            </table>
          </div>
        </article>

        <!-- Card 2: 板橋区役所前 あおぞらクリニック整形外科 -->
        <article class="p-service-page__card">
          <div class="p-service-page__card-image">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service/clinic-seikei.png" alt="板橋区役所前 あおぞらクリニック整形外科">
          </div>
          <div class="p-service-page__card-body">
            <h3 class="p-service-page__card-title">板橋区役所前 あおぞらクリニック　整形外科</h3>
            <span class="p-service-page__card-line"></span>
            <table class="p-service-page__card-table">
              <tr>
                <th>所在地</th>
                <td>東京都板橋区板橋2丁目67-5 アクロスキューブ板橋</td>
              </tr>
              <tr>
                <th>診療時間</th>
                <td>9:30 - 13:00（最終受付 12:30）<br>14:30 - 18:30（最終受付 18:00）</td>
              </tr>
              <tr>
                <th>休診日</th>
                <td>木曜日・日曜日・祝日</td>
              </tr>
              <tr>
                <th>TEL</th>
                <td>03-6905-4976<br>お電話は診療時間内のみ受け付けております</td>
              </tr>
              <tr>
                <th>最寄駅</th>
                <td>都営三田線 板橋区役所前駅 A3出口徒歩すぐ<br>東武東上線 大山駅徒歩 10分</td>
              </tr>
              <tr>
                <th>診療科目</th>
                <td>整形外科・スポーツ整形外科・リハビリテーション科</td>
              </tr>
              <tr>
                <th>公式HP</th>
                <td>
                  <div class="p-service-page__card-hp">
                    <a href="#" class="p-service-page__card-logo" target="_blank" rel="noopener noreferrer">
                      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service/logo-seikei.png" alt="あおぞらクリニック 整形外科">
                    </a>
                    <span class="p-service-page__card-arrow"></span>
                  </div>
                </td>
              </tr>
            </table>
          </div>
        </article>

        <!-- Card 3: 渋谷あおぞらクリニック美容外科・美容皮膚科 -->
        <article class="p-service-page__card">
          <div class="p-service-page__card-image">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service/clinic-shibuya.png" alt="渋谷あおぞらクリニック美容外科・美容皮膚科">
          </div>
          <div class="p-service-page__card-body">
            <h3 class="p-service-page__card-title">渋谷あおぞらクリニック　美容外科・美容皮膚科</h3>
            <span class="p-service-page__card-line"></span>
            <table class="p-service-page__card-table">
              <tr>
                <th>所在地</th>
                <td>東京都渋谷区道玄坂2-28-4　井門ビル 6F</td>
              </tr>
              <tr>
                <th>診療時間</th>
                <td>9:00 - 19:00</td>
              </tr>
              <tr>
                <th>休診日</th>
                <td>公式HPの診療カレンダーをご確認ください</td>
              </tr>
              <tr>
                <th>TEL</th>
                <td>03-6433-7447<br>お電話は診療時間内のみ受け付けております</td>
              </tr>
              <tr>
                <th>最寄駅</th>
                <td>地下鉄でご来院の方：渋谷駅A0出口 徒歩1分<br>JR線でご来院の方：渋谷駅ハチ公口 徒歩5分</td>
              </tr>
              <tr>
                <th>診療科目</th>
                <td>美容皮膚科・美容外科・皮膚科・形成外科</td>
              </tr>
              <tr>
                <th>公式HP</th>
                <td>
                  <div class="p-service-page__card-hp">
                    <a href="#" class="p-service-page__card-logo" target="_blank" rel="noopener noreferrer">
                      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service/logo-shibuya.png" alt="渋谷あおぞらクリニック">
                    </a>
                    <span class="p-service-page__card-arrow"></span>
                  </div>
                </td>
              </tr>
            </table>
          </div>
        </article>

        <!-- Card 4: 千川あおぞらクリニック眼科 -->
        <article class="p-service-page__card">
          <div class="p-service-page__card-image">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service/clinic-senkawa.png" alt="千川あおぞらクリニック眼科">
          </div>
          <div class="p-service-page__card-body">
            <h3 class="p-service-page__card-title">千川あおぞらクリニック　眼科</h3>
            <span class="p-service-page__card-line"></span>
            <table class="p-service-page__card-table">
              <tr>
                <th>所在地</th>
                <td>東京都豊島区要町3-39-5 AGILIA千川駅前 2F</td>
              </tr>
              <tr>
                <th>診療時間</th>
                <td>8:45〜12:00（最終受付11:30）、13:15〜17:30<br>※当院診療日の月・火・金の午後の診療17:15まで<br>受付終了質問のご来院になる方は、あらかじめお電話<br>いただきますようお願いいたします。</td>
              </tr>
              <tr>
                <th>休診日</th>
                <td>火曜・日曜・祝日</td>
              </tr>
              <tr>
                <th>TEL</th>
                <td>03-5926-8188<br>お電話は診療時間内のみ受け付けております</td>
              </tr>
              <tr>
                <th>最寄駅</th>
                <td>東京メトロ有楽町線・副都心線<br>千川駅2番出口徒歩すぐ</td>
              </tr>
              <tr>
                <th>診療科目</th>
                <td>眼科・眼形成</td>
              </tr>
              <tr>
                <th>公式HP</th>
                <td>
                  <div class="p-service-page__card-hp">
                    <a href="#" class="p-service-page__card-logo" target="_blank" rel="noopener noreferrer">
                      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/service/logo-senkawa.png" alt="千川あおぞらクリニック眼科">
                    </a>
                    <span class="p-service-page__card-arrow"></span>
                  </div>
                </td>
              </tr>
            </table>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- CTA Button -->
  <div class="p-about__btn">
    <a href="<?php echo esc_url(home_url('/')); ?>">
      TOPページに戻る
      <span class="p-about__btn-arrow"></span>
    </a>
  </div>
</main>

<?php get_footer(); ?>
