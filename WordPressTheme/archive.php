<?php
/**
 * News Archive Page
 * ニュース一覧ページ
 */
get_header();

// Get current category
$current_cat = get_query_var('cat');
$categories = get_categories(array(
  'taxonomy' => 'category',
  'hide_empty' => false,
));
?>

<main class="p-news-archive">
  <!-- Hero Section -->
  <section class="p-subpage-hero">
    <div class="p-subpage-hero__bg">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/news-bg.jpg" alt="">
    </div>
    <div class="p-subpage-hero__content">
      <h1 class="p-subpage-hero__title">News</h1>
      <span class="p-subpage-hero__subtitle">新着情報一覧</span>
    </div>
  </section>

  <!-- News Archive Content -->
  <section class="p-news-archive__content">
    <div class="p-news-archive__inner l-inner">
      <!-- Category Filter -->
      <div class="p-news-archive__filter">
        <span class="p-news-archive__filter-label">カテゴリを絞り込む</span>
        <div class="p-news-archive__filter-buttons">
          <a href="<?php echo get_post_type_archive_link('post'); ?>" class="p-news-archive__filter-btn <?php echo empty($current_cat) ? 'is-active' : ''; ?>">
            すべて
          </a>
          <?php foreach ($categories as $category) : ?>
            <a href="<?php echo get_category_link($category->term_id); ?>" class="p-news-archive__filter-btn <?php echo ($current_cat == $category->term_id) ? 'is-active' : ''; ?>">
              <?php echo esc_html($category->name); ?>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- News List -->
      <div class="p-news-archive__list">
        <?php if (have_posts()) : ?>
          <?php while (have_posts()) : the_post(); ?>
            <?php
            $categories = get_the_category();
            $category_name = !empty($categories) ? $categories[0]->name : '';
            $category_slug = !empty($categories) ? $categories[0]->slug : '';
            ?>
            <a href="<?php the_permalink(); ?>" class="p-news-archive__item">
              <div class="p-news-archive__item-thumb">
                <?php if (has_post_thumbnail()) : ?>
                  <?php the_post_thumbnail('medium'); ?>
                <?php else : ?>
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/no-image.jpg" alt="">
                <?php endif; ?>
              </div>
              <div class="p-news-archive__item-body">
                <div class="p-news-archive__item-meta">
                  <time class="p-news-archive__item-date" datetime="<?php echo get_the_date('Y-m-d'); ?>">
                    <?php echo get_the_date('Y.m.d'); ?>
                  </time>
                  <?php if ($category_name) : ?>
                    <span class="p-news-archive__item-cat p-news-archive__item-cat--<?php echo esc_attr($category_slug); ?>">
                      <?php echo esc_html($category_name); ?>
                    </span>
                  <?php endif; ?>
                </div>
                <h2 class="p-news-archive__item-title">
                  <span class="p-news-archive__item-arrow">＞</span>
                  <?php the_title(); ?>
                </h2>
              </div>
            </a>
          <?php endwhile; ?>
        <?php else : ?>
          <p class="p-news-archive__empty">現在、お知らせはありません。</p>
        <?php endif; ?>
      </div>

      <!-- Pagination -->
      <?php if (function_exists('wp_pagenavi')) : ?>
        <div class="p-news-archive__pagination">
          <?php wp_pagenavi(); ?>
        </div>
      <?php else : ?>
        <div class="p-news-archive__pagination">
          <?php
          the_posts_pagination(array(
            'mid_size' => 1,
            'prev_text' => '&lt;',
            'next_text' => '&gt;',
          ));
          ?>
        </div>
      <?php endif; ?>

      <!-- Back to TOP Button -->
      <div class="p-news-archive__cta">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="p-news-archive__cta-btn">
          TOPページに戻る
          <span class="p-news-archive__cta-arrow"></span>
        </a>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>
