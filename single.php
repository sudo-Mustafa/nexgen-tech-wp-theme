<?php
/**
 * single.php — Single Post Template
 * Displays individual blog posts for NEXGEN Tech theme.
 */
get_header(); ?>

<main id="main-content" class="min-h-screen bg-slate-950 pt-24 pb-20">
  <article <?php post_class('max-w-3xl mx-auto px-6'); ?> id="post-<?php the_ID(); ?>">

    <!-- Breadcrumb -->
    <nav class="text-sm text-slate-500 mb-8" aria-label="Breadcrumb">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-cyan-400 transition-colors">Home</a>
      <span class="mx-2">/</span>
      <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="hover:text-cyan-400 transition-colors">Blog</a>
      <span class="mx-2">/</span>
      <span class="text-slate-300"><?php the_title(); ?></span>
    </nav>

    <!-- Post Header -->
    <header class="mb-10">
      <?php if (has_post_thumbnail()) : ?>
        <div class="rounded-2xl overflow-hidden mb-8 aspect-video">
          <?php the_post_thumbnail('large', ['class' => 'w-full h-full object-cover']); ?>
        </div>
      <?php endif; ?>

      <!-- Categories -->
      <div class="flex flex-wrap gap-2 mb-4">
        <?php
        $categories = get_the_category();
        foreach ($categories as $cat) : ?>
          <a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>"
             class="text-xs font-semibold text-cyan-400 bg-cyan-400/10 px-3 py-1 rounded-full uppercase tracking-widest hover:bg-cyan-400/20 transition-colors">
            <?php echo esc_html($cat->name); ?>
          </a>
        <?php endforeach; ?>
      </div>

      <h1 class="text-4xl md:text-5xl font-black text-white leading-tight mb-6">
        <?php the_title(); ?>
      </h1>

      <!-- Meta -->
      <div class="flex items-center gap-4 text-slate-400 text-sm border-b border-slate-800 pb-6">
        <div class="flex items-center gap-2">
          <?php echo get_avatar(get_the_author_meta('ID'), 32, '', '', ['class' => 'rounded-full']); ?>
          <span class="text-white font-medium"><?php the_author(); ?></span>
        </div>
        <span>·</span>
        <time datetime="<?php echo get_the_date('c'); ?>" class="text-slate-400">
          <?php echo get_the_date(); ?>
        </time>
        <span>·</span>
        <span><?php echo ceil(str_word_count(get_the_content()) / 200); ?> min read</span>
      </div>
    </header>

    <!-- Post Content -->
    <div class="prose prose-invert prose-cyan max-w-none
                prose-headings:font-black prose-headings:text-white
                prose-p:text-slate-300 prose-p:leading-relaxed
                prose-a:text-cyan-400 prose-a:no-underline hover:prose-a:underline
                prose-strong:text-white prose-code:text-cyan-300
                prose-pre:bg-slate-900 prose-pre:border prose-pre:border-slate-800
                prose-blockquote:border-l-cyan-500 prose-blockquote:text-slate-400
                prose-img:rounded-xl">
      <?php the_content(); ?>
    </div>

    <!-- Post Footer: Tags -->
    <?php
    $tags = get_the_tags();
    if ($tags) : ?>
      <footer class="mt-10 pt-6 border-t border-slate-800">
        <div class="flex flex-wrap gap-2">
          <span class="text-slate-500 text-sm mr-2">Tags:</span>
          <?php foreach ($tags as $tag) : ?>
            <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"
               class="text-xs text-slate-400 bg-slate-800 px-3 py-1 rounded-full hover:text-white hover:bg-slate-700 transition-colors">
              #<?php echo esc_html($tag->name); ?>
            </a>
          <?php endforeach; ?>
        </div>
      </footer>
    <?php endif; ?>

    <!-- Author Bio -->
    <div class="mt-12 p-6 bg-slate-900 rounded-2xl border border-slate-800 flex gap-4 items-start">
      <?php echo get_avatar(get_the_author_meta('ID'), 64, '', '', ['class' => 'rounded-full flex-shrink-0']); ?>
      <div>
        <p class="text-xs uppercase tracking-widest text-cyan-400 mb-1">Written by</p>
        <h3 class="text-white font-bold text-lg"><?php the_author(); ?></h3>
        <p class="text-slate-400 text-sm mt-1"><?php the_author_meta('description'); ?></p>
      </div>
    </div>

    <!-- Post Navigation -->
    <nav class="mt-12 grid grid-cols-2 gap-4" aria-label="Post navigation">
      <?php
      $prev = get_previous_post();
      $next = get_next_post();
      if ($prev) : ?>
        <a href="<?php echo esc_url(get_permalink($prev)); ?>"
           class="group p-4 bg-slate-900 rounded-xl border border-slate-800 hover:border-cyan-500/50 transition-all col-start-1">
          <span class="text-xs text-slate-500 uppercase tracking-widest block mb-1">← Previous</span>
          <span class="text-white font-semibold group-hover:text-cyan-400 transition-colors line-clamp-2">
            <?php echo esc_html($prev->post_title); ?>
          </span>
        </a>
      <?php endif;
      if ($next) : ?>
        <a href="<?php echo esc_url(get_permalink($next)); ?>"
           class="group p-4 bg-slate-900 rounded-xl border border-slate-800 hover:border-cyan-500/50 transition-all col-start-2 text-right">
          <span class="text-xs text-slate-500 uppercase tracking-widest block mb-1">Next →</span>
          <span class="text-white font-semibold group-hover:text-cyan-400 transition-colors line-clamp-2">
            <?php echo esc_html($next->post_title); ?>
          </span>
        </a>
      <?php endif; ?>
    </nav>

    <!-- Comments -->
    <?php if (comments_open() || get_comments_number()) : ?>
      <div class="mt-12">
        <?php comments_template(); ?>
      </div>
    <?php endif; ?>

  </article>
</main>

<?php get_footer(); ?>
