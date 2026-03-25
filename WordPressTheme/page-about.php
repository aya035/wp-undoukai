<?php
/**
 * Template Name: About Page
 * Description: 会社について（About）ページのテンプレート
 */
get_header();
?>

<main class="p-about-page">
  <!-- About Hero -->
  <section class="p-about-page__hero">
    <div class="p-about-page__hero-bg">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about/about-hero-bg.png" alt="">
    </div>
    <div class="p-about-page__hero-content">
      <h1 class="p-about-page__hero-title">About</h1>
      <span class="p-about-page__hero-subtitle">一般社団法人 雲動会</span>
    </div>
  </section>

  <!-- Philosophy Section -->
  <section class="p-about-page__philosophy" id="philosophy">
    <div class="p-about-page__philosophy-bg">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about/philosophy-bg.png" alt="">
    </div>
    <div class="p-about-page__philosophy-overlay"></div>
    <div class="p-about-page__philosophy-inner">
      <!-- Philosophy -->
      <div class="p-about-page__philosophy-item">
        <span class="p-about-page__philosophy-bg-text">Philosophy</span>
        <span class="p-about-page__philosophy-label">雲動会の理念</span>
        <h2 class="p-about-page__philosophy-title">Philosophy</h2>
        <p class="p-about-page__philosophy-text">
          すべての人の心をあおぞらに。<br>
          一緒に働く仲間と大切な患者様・お客様　そこにかかわるすべての人に<br class="u-desktop">
          笑顔と幸せを提供する。
        </p>
      </div>
      <span class="p-about-page__philosophy-divider"></span>

      <!-- Mission -->
      <div class="p-about-page__philosophy-item">
        <span class="p-about-page__philosophy-bg-text">Mission</span>
        <span class="p-about-page__philosophy-label">使命</span>
        <h2 class="p-about-page__philosophy-title">Mission</h2>
        <h3 class="p-about-page__philosophy-heading">地域に根ざし、信頼される医療を届け続ける。</h3>
        <p class="p-about-page__philosophy-text">
          患者様一人ひとりに丁寧に向き合い、<br class="u-desktop">
          安心して相談できる医療を身近な場所で提供することを大切にしています。<br>
          医療の質と誠実な姿勢を積み重ねながら、<br class="u-desktop">
          地域にとって欠かせない存在であり続けることが、私たちの使命です。
        </p>
      </div>
      <span class="p-about-page__philosophy-divider"></span>

      <!-- Vision -->
      <div class="p-about-page__philosophy-item">
        <span class="p-about-page__philosophy-bg-text">Vision</span>
        <span class="p-about-page__philosophy-label">未来像</span>
        <h2 class="p-about-page__philosophy-title">Vision</h2>
        <h3 class="p-about-page__philosophy-heading">医療を、もっと身近で、あたたかなものに。</h3>
        <p class="p-about-page__philosophy-text">
          地域ごとの特性やニーズに寄り添いながら、<br class="u-desktop">
          安心・安全で質の高い医療を提供できる体制を整え、<br>
          人と地域の暮らしを支え続ける。<br class="u-desktop">
          信頼される医療グループを目指します。
        </p>
      </div>
      <span class="p-about-page__philosophy-divider"></span>

      <!-- Promise -->
      <div class="p-about-page__philosophy-item">
        <span class="p-about-page__philosophy-label">行動指針</span>
        <h2 class="p-about-page__philosophy-title">Promise</h2>
        <div class="p-about-page__promise-box">
          <h3 class="p-about-page__promise-title">私たちが守り続ける約束</h3>
          <ul class="p-about-page__promise-list">
            <li class="p-about-page__promise-item">
              <span class="p-about-page__promise-num">１</span>
              <div class="p-about-page__promise-content">
                <span class="p-about-page__promise-heading">誠実さを大切にし、学び続けます</span>
                <span class="p-about-page__promise-desc">謙虚な姿勢を忘れず、患者様や地域、仲間と誠実に向き合います。</span>
              </div>
            </li>
            <li class="p-about-page__promise-item">
              <span class="p-about-page__promise-num">２</span>
              <div class="p-about-page__promise-content">
                <span class="p-about-page__promise-heading">思いやりをもって人に接します</span>
                <span class="p-about-page__promise-desc">一人ひとりの想いに寄り添い、信頼関係を大切にします。</span>
              </div>
            </li>
            <li class="p-about-page__promise-item">
              <span class="p-about-page__promise-num">３</span>
              <div class="p-about-page__promise-content">
                <span class="p-about-page__promise-heading">チームの力を活かした医療を実践します</span>
                <span class="p-about-page__promise-desc">互いを尊重し、協力し合いながら、より良い医療を提供します。</span>
              </div>
            </li>
            <li class="p-about-page__promise-item">
              <span class="p-about-page__promise-num">４</span>
              <div class="p-about-page__promise-content">
                <span class="p-about-page__promise-heading">安全と質を第一に考えます</span>
                <span class="p-about-page__promise-desc">確かな医療技術と丁寧な対応を積み重ね、安心につなげます。</span>
              </div>
            </li>
            <li class="p-about-page__promise-item">
              <span class="p-about-page__promise-num">５</span>
              <div class="p-about-page__promise-content">
                <span class="p-about-page__promise-heading">目標を持ち、より良い医療を目指して挑戦し続けます</span>
                <span class="p-about-page__promise-desc">現状に満足せず、改善と工夫を重ねていきます。</span>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <!-- History -->
    <div class="p-about-page__history" id="history">
      <div class="p-about-page__history-bg">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about/history-bg.png" alt="">
      </div>
      <div class="p-about-page__history-inner">
        <span class="p-about-page__history-bg-text">History</span>
        <h2 class="p-about-page__history-title">沿革</h2>
        <dl class="p-about-page__history-list">
          <div class="p-about-page__history-item">
            <dt class="p-about-page__history-date">2023年2月</dt>
            <dd class="p-about-page__history-content">あおぞらクリニック眼科形成外科 開院</dd>
          </div>
          <div class="p-about-page__history-item">
            <dt class="p-about-page__history-date">2023年3月</dt>
            <dd class="p-about-page__history-content">あおぞらクリニック整形外科 開院</dd>
          </div>
          <div class="p-about-page__history-item">
            <dt class="p-about-page__history-date">2024年5月</dt>
            <dd class="p-about-page__history-content">渋谷あおぞらクリニック美容外科・美容皮膚科 開院</dd>
          </div>
          <div class="p-about-page__history-item">
            <dt class="p-about-page__history-date">2024年8月</dt>
            <dd class="p-about-page__history-content">一般社団法人雲動会 設立</dd>
          </div>
          <div class="p-about-page__history-item">
            <dt class="p-about-page__history-date">2024年2月</dt>
            <dd class="p-about-page__history-content">あおぞらクリニック眼科形成外科 加入</dd>
          </div>
          <div class="p-about-page__history-item">
            <dt class="p-about-page__history-date">2024年2月</dt>
            <dd class="p-about-page__history-content">あおぞらクリニック整形外科 加入</dd>
          </div>
          <div class="p-about-page__history-item">
            <dt class="p-about-page__history-date">2024年5月</dt>
            <dd class="p-about-page__history-content">渋谷あおぞらクリニック美容外科・美容皮膚科 加入</dd>
          </div>
          <div class="p-about-page__history-item">
            <dt class="p-about-page__history-date">2026年8月</dt>
            <dd class="p-about-page__history-content">新規開院予定</dd>
          </div>
        </dl>
      </div>
    </div>
  </section>

  <!-- Greeting Section -->
  <section class="p-about-page__greeting" id="greeting">
    <div class="p-about-page__greeting-inner">
      <h2 class="p-about-page__greeting-title">代表ご挨拶</h2>
      <div class="p-about-page__greeting-content">
        <div class="p-about-page__greeting-image">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about/greeting-image.png" alt="院長 野田 拓也">
        </div>
        <div class="p-about-page__greeting-body">
          <div class="p-about-page__greeting-lead">
            <p class="p-about-page__greeting-intro">日常の不安から専門的な治療まで、地域医療を身近に支える存在として</p>
            <p class="p-about-page__greeting-name">あおぞらクリニック眼科 形成外科　院長 野田 拓也<span>Takuya Noda</span></p>
          </div>
          <p class="p-about-page__greeting-text">
            地域に暮らす皆さまが安心して医療を受けられる環境づくりを大切にしています。<br>
            身近なかかりつけ医としての役割を大切にしながら、専門性に基づいた医療を提供することが、私たちの基本姿勢です。
          </p>
          <p class="p-about-page__greeting-text">
            雲動会では、専門性と安心感を両立した医療体制を整え、地域の皆さまの健康を長く支え続けられる存在でありたいと考えています。
          </p>
        </div>
      </div>
      <div class="p-about-page__greeting-info">
        <div class="p-about-page__greeting-info-row">
          <div class="p-about-page__greeting-info-item">
            <h3 class="p-about-page__greeting-info-title">資格</h3>
            <ul class="p-about-page__greeting-info-list">
              <li>日本眼科学会　眼科専門医</li>
              <li>難病指定医</li>
              <li>日本眼科学会CTR（水晶体嚢拡張リング）認定医</li>
            </ul>
          </div>
          <div class="p-about-page__greeting-info-item">
            <h3 class="p-about-page__greeting-info-title">専門</h3>
            <ul class="p-about-page__greeting-info-list">
              <li>眼科一般</li>
              <li>眼科手術全般</li>
              <li>眼形成外科領域の手術</li>
            </ul>
          </div>
        </div>
        <div class="p-about-page__greeting-info-row">
          <div class="p-about-page__greeting-info-item">
            <h3 class="p-about-page__greeting-info-title">経歴</h3>
            <ul class="p-about-page__greeting-info-list">
              <li>2014年　埼玉医科大学卒業<br>東京大学附属病院にて初期研修</li>
              <li>2016年　東大眼科教室　入局<br>東京都健康長寿医療センター 眼科 勤務<br>中川眼科本院 副院長<br>複数眼科クリニックにて非常勤医として診療に従事</li>
              <li>2023年　あおぞらクリニック眼科 形成外科　開業</li>
            </ul>
          </div>
          <div class="p-about-page__greeting-info-item">
            <h3 class="p-about-page__greeting-info-title">所属学会</h3>
            <ul class="p-about-page__greeting-info-list p-about-page__greeting-info-list--societies">
              <li>日本眼科学会</li>
              <li>日本緑内障学会</li>
              <li>日本網膜硝子体学会</li>
              <li>日本糖尿病眼学会</li>
              <li>日本近視学会</li>
              <li>日本眼科手術学会</li>
              <li>日本眼形成再建外科学会</li>
              <li>日本視野画像学会</li>
              <li>日本眼感染症学会</li>
              <li>日本眼科アレルギー学会</li>
              <li>日本神経眼科学会</li>
              <li>日本小児眼科学会</li>
              <li>日本坑加齢医学会</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Company Info Section -->
  <section class="p-about-page__company" id="company">
    <div class="p-about-page__company-inner">
      <h2 class="p-about-page__company-title">法人概要</h2>
      <table class="p-about-page__company-table">
        <tr>
          <th>法人名</th>
          <td>一般社団法人 雲動会</td>
        </tr>
        <tr>
          <th>設立年月日</th>
          <td>2024年8月</td>
        </tr>
        <tr>
          <th>代表者名</th>
          <td>野田 拓也</td>
        </tr>
        <tr>
          <th>住所</th>
          <td>東京都板橋区板橋２丁目６７番５号アクロスキューブ板橋２階</td>
        </tr>
        <tr>
          <th>事業内容</th>
          <td>
            医療機関（クリニック）の開設および運営<br>
            医療サービス提供<br>
            医療技術の研究と教育<br>
            地域医療への貢献
          </td>
        </tr>
        <tr>
          <th>運営形態</th>
          <td>一般社団法人</td>
        </tr>
      </table>
    </div>
  </section>

  <!-- CTA Button -->
  <div class="p-about-page__cta">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="p-about-page__cta-btn">
      TOPページに戻る
      <span class="p-about-page__cta-arrow"></span>
    </a>
  </div>
</main>

<?php get_footer(); ?>
