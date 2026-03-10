<?php
/**
 * search.php — Search Results Template
 */
get_header(); ?>

<main id="main-content" class="min-h-screen bg-slate-950 pt-24 pb-20">
  <div class="max-w-4xl mx-auto px-6">

    <!-- Search Header -->
    <div class="py-16 mb-12">
      <p class="text-xs font-semibold text-cyan-400 uppercase tracking-[0.3em] mb-4">Search Results</p>
      <?php if (have_posts()) : ?>
        <h1 class="text-5xl font-black text-white mb-3">
          "<?php echo esc_html(get_search_query()); ?>"
        </h1>
        <p class="text-slate-400">
          Found <?php global $wp_query; echo $wp_query->found_posts; ?> result<?php echo $wp_query->found_posts !== 1 ? 's' : ''; ?>
        </p>
      <?php else : ?>
        <h1 class="text-5xl font-black text-white mb-3">No Results</h1>
        <p class="text-slate-400">Nothing matched "<?php echo esc_html(get_search_query()); ?>"</p>
      <?php endif; ?>
    </div>

    <!-- Search Bar -->
    <div class="mb-12">
      <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>"
            class="flex gap-3">
        <input type="search" name="s"
               value="<?php echo esc_attr(get_search_query()); ?>"
               placeholder="Search again…"
               class="flex-1 bg-slate-900 border border-slate-700 text-white placeholder-slate-500 px-5 py-3 rounded-xl focus:outline-none focus:border-cyan-500 transition-colors">
        <button type="submit"
                class="bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-bold px-6 py-3 rounded-xl hover:opacity-90 transition-opacity">
          Search
        </button>
      </form>
    </div>

    <?php if (have_posts()) : ?>
      <div class="space-y-6">
        <?php while (have_posts()) : the_post(); ?>
          <article <?php post_class('group p-6 bg-slate-900 rounded-2xl border border-slate-800 hover:border-cyan-500/40 transition-all'); ?>>
            <div class="flex gap-4 items-start">
              <?php if (has_post_thumbnail()) : ?>
                <a href="<?php the_permalink(); ?>" class="flex-shrink-0 w-24 h-24 rounded-xl overflow-hidden">
                  <?php the_post_thumbnail('thumbnail', ['class' => 'w-full h-full object-cover']); ?>
                </a>
              <?php endif; ?>
              <div class="flex-1 min-w-0">
                <div class="flex items-center gap-3 mb-2">
                  <span class="text-xs text-cyan-400 uppercase tracking-widest font-semibold">
                    <?php echo esc_html(get_post_type_object(get_post_type())->labels->singular_name); ?>
                  </span>
                  <span class="text-slate-600">·</span>
                  <time class="text-xs text-slate-500"><?php echo get_the_date(); ?></time>
                </div>
                <h2 class="text-xl font-bold text-white mb-2 group-hover:text-cyan-400 transition-colors">
                  <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h2>
                <p class="text-slate-400 text-sm line-clamp-2">
                  <?php echo wp_trim_words(get_the_excerpt(), 25, '…'); ?>
                </p>
              </div>
            </div>
          </article>
        <?php endwhile; ?>
      </div>

      <!-- Pagination -->
      <div class="mt-12 flex justify-center">
        <?php echo paginate_links(['prev_text' => '← Prev', 'next_text' => 'Next →']); ?>
      </div>

    <?php else : ?>
      <!-- No results: suggestions -->
      <div class="text-center py-16">
        <p class="text-6xl mb-6">🤷</p>
        <h2 class="text-2xl font-black text-white mb-4">Try these instead</h2>
        <ul class="text-slate-400 space-y-2 mb-8">
          <li>Check your spelling</li>
          <li>Use more general terms</li>
          <li>Browse the homepage for our services</li>
        </ul>
        <a href="<?php echo esc_url(home_url('/')); ?>"
           class="inline-flex items-center gap-2 bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-bold px-6 py-3 rounded-full hover:opacity-90 transition-opacity">
          Go Home
        </a>
      </div>
    <?php endif; ?>

  </div>
</main>

<?php get_footer(); ?>
