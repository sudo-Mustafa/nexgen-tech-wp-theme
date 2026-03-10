<?php
/**
 * archive.php — Archive Template
 * Handles category, tag, date, author, and custom post type archives.
 */
get_header(); ?>

<main id="main-content" class="min-h-screen bg-slate-950 pt-24 pb-20">

  <!-- Archive Header -->
  <div class="max-w-6xl mx-auto px-6 mb-16">
    <div class="relative py-16 text-center">
      <div class="absolute inset-0 flex items-center justify-center opacity-5 pointer-events-none select-none">
        <span class="text-[12rem] font-black text-white leading-none">
          <?php
          if (is_category()) echo 'CAT';
          elseif (is_tag()) echo 'TAG';
          elseif (is_author()) echo 'BY';
          elseif (is_date()) echo get_the_date('Y');
          elseif (is_post_type_archive()) echo strtoupper(substr(get_post_type(), 0, 3));
          else echo 'ALL';
          ?>
        </span>
      </div>
      <div class="relative z-10">
        <p class="text-xs font-semibold text-cyan-400 uppercase tracking-[0.3em] mb-4">
          <?php
          if (is_category()) echo 'Category';
          elseif (is_tag()) echo 'Tag';
          elseif (is_author()) echo 'Author';
          elseif (is_date()) echo 'Archive';
          elseif (is_post_type_archive()) echo 'Portfolio';
          else echo 'Archive';
          ?>
        </p>
        <h1 class="text-5xl md:text-6xl font-black text-white mb-4">
          <?php
          if (is_category() || is_tag() || is_author()) {
            single_term_title();
          } elseif (is_post_type_archive()) {
            post_type_archive_title();
          } else {
            the_archive_title();
          }
          ?>
        </h1>
        <?php if (is_category() && category_description()) : ?>
          <p class="text-slate-400 text-lg max-w-xl mx-auto"><?php echo category_description(); ?></p>
        <?php elseif (is_tag() && tag_description()) : ?>
          <p class="text-slate-400 text-lg max-w-xl mx-auto"><?php echo tag_description(); ?></p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="max-w-6xl mx-auto px-6">
    <?php if (have_posts()) : ?>

      <!-- Post Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php while (have_posts()) : the_post(); ?>
          <article <?php post_class('group bg-slate-900 rounded-2xl border border-slate-800 overflow-hidden hover:border-cyan-500/40 transition-all duration-300 hover:-translate-y-1'); ?>>

            <?php if (has_post_thumbnail()) : ?>
              <a href="<?php the_permalink(); ?>" class="block aspect-video overflow-hidden">
                <?php the_post_thumbnail('medium_large', ['class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500']); ?>
              </a>
            <?php else : ?>
              <a href="<?php the_permalink(); ?>" class="block aspect-video bg-gradient-to-br from-slate-800 to-slate-900 flex items-center justify-center">
                <span class="text-4xl font-black text-slate-700"><?php echo strtoupper(substr(get_the_title(), 0, 2)); ?></span>
              </a>
            <?php endif; ?>

            <div class="p-6">
              <!-- Category -->
              <?php
              $cats = get_the_category();
              if ($cats) : ?>
                <a href="<?php echo esc_url(get_category_link($cats[0]->term_id)); ?>"
                   class="text-xs font-semibold text-cyan-400 uppercase tracking-widest hover:text-cyan-300 transition-colors">
                  <?php echo esc_html($cats[0]->name); ?>
                </a>
              <?php endif; ?>

              <h2 class="text-xl font-bold text-white mt-2 mb-3 group-hover:text-cyan-400 transition-colors line-clamp-2">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
              </h2>

              <p class="text-slate-400 text-sm leading-relaxed line-clamp-3 mb-4">
                <?php echo wp_trim_words(get_the_excerpt(), 20, '…'); ?>
              </p>

              <div class="flex items-center justify-between text-xs text-slate-500 pt-4 border-t border-slate-800">
                <time datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time>
                <span><?php echo ceil(str_word_count(get_the_content()) / 200); ?> min read</span>
              </div>
            </div>
          </article>
        <?php endwhile; ?>
      </div>

      <!-- Pagination -->
      <div class="mt-16 flex justify-center">
        <?php
        echo paginate_links([
          'prev_text' => '← Prev',
          'next_text' => 'Next →',
          'before_page_number' => '',
          'type' => 'list',
        ]);
        ?>
      </div>

    <?php else : ?>
      <!-- No Posts Found -->
      <div class="text-center py-24">
        <p class="text-8xl mb-6">🔍</p>
        <h2 class="text-3xl font-black text-white mb-4">Nothing here yet</h2>
        <p class="text-slate-400 mb-8">No posts found in this archive.</p>
        <a href="<?php echo esc_url(home_url('/')); ?>"
           class="inline-flex items-center gap-2 bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-bold px-6 py-3 rounded-full hover:opacity-90 transition-opacity">
          Back to Home
        </a>
      </div>
    <?php endif; ?>
  </div>

</main>

<?php get_footer(); ?>
