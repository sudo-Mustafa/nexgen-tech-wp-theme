<?php
/**
 * template-parts/portfolio-section.php
 * Reusable portfolio grid section — pulled into index.php
 * Usage: get_template_part('template-parts/portfolio-section');
 */

$portfolio_query = nexgen_get_portfolio(6);

if (!$portfolio_query->have_posts()) return;
?>

<!-- ══════════════════════════════════════════════
     PORTFOLIO SECTION
════════════════════════════════════════════════ -->
<section id="portfolio" class="relative py-32 bg-slate-950 overflow-hidden">

  <!-- Background grid -->
  <div class="absolute inset-0 opacity-[0.03] pointer-events-none"
       style="background-image: linear-gradient(#fff 1px,transparent 1px), linear-gradient(90deg,#fff 1px,transparent 1px); background-size: 60px 60px;"></div>

  <div class="relative z-10 max-w-7xl mx-auto px-6">

    <!-- Section Header -->
    <div class="text-center mb-16" data-gsap="fade-up">
      <p class="text-xs font-semibold text-cyan-400 uppercase tracking-[0.3em] mb-4">Our Work</p>
      <h2 class="text-5xl md:text-6xl font-black text-white leading-tight mb-6">
        Projects That <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-500">Speak</span>
      </h2>
      <p class="text-slate-400 text-lg max-w-2xl mx-auto">
        Real solutions. Real results. A selection of work we're proud to have shipped.
      </p>
    </div>

    <!-- Category Filter Tabs -->
    <?php
    $project_categories = get_terms(['taxonomy' => 'project_category', 'hide_empty' => true]);
    if (!empty($project_categories) && !is_wp_error($project_categories)) : ?>
      <div class="flex flex-wrap justify-center gap-3 mb-12" id="portfolio-filters">
        <button class="portfolio-filter active text-sm font-semibold px-5 py-2 rounded-full border border-cyan-500 text-cyan-400 hover:bg-cyan-500/10 transition-all" data-filter="all">
          All
        </button>
        <?php foreach ($project_categories as $cat) : ?>
          <button class="portfolio-filter text-sm font-semibold px-5 py-2 rounded-full border border-slate-700 text-slate-400 hover:border-cyan-500/50 hover:text-cyan-400 transition-all"
                  data-filter="<?php echo esc_attr($cat->slug); ?>">
            <?php echo esc_html($cat->name); ?>
          </button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- Portfolio Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="portfolio-grid">
      <?php while ($portfolio_query->have_posts()) : $portfolio_query->the_post();
        $client  = get_post_meta(get_the_ID(), '_nexgen_client', true);
        $url     = get_post_meta(get_the_ID(), '_nexgen_project_url', true);
        $year    = get_post_meta(get_the_ID(), '_nexgen_project_year', true);
        $tech    = get_post_meta(get_the_ID(), '_nexgen_tech_stack', true);
        $tech_arr = $tech ? array_slice(array_map('trim', explode(',', $tech)), 0, 3) : [];

        // Get first project category
        $cats = wp_get_post_terms(get_the_ID(), 'project_category');
        $cat_slug = !empty($cats) && !is_wp_error($cats) ? $cats[0]->slug : '';
        ?>
        <article class="portfolio-item group relative bg-slate-900 rounded-2xl border border-slate-800 overflow-hidden hover:border-cyan-500/40 transition-all duration-300 hover:-translate-y-1"
                 data-category="<?php echo esc_attr($cat_slug); ?>">

          <!-- Thumbnail -->
          <div class="aspect-video overflow-hidden relative">
            <?php if (has_post_thumbnail()) : ?>
              <?php the_post_thumbnail('medium_large', ['class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500']); ?>
            <?php else : ?>
              <!-- Placeholder gradient with initials -->
              <div class="w-full h-full bg-gradient-to-br from-slate-800 via-slate-900 to-slate-950 flex items-center justify-center">
                <span class="text-5xl font-black text-slate-700"><?php echo strtoupper(substr(get_the_title(), 0, 2)); ?></span>
              </div>
            <?php endif; ?>

            <!-- Hover overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6">
              <?php if ($url) : ?>
                <a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 bg-white text-slate-900 font-bold text-sm px-4 py-2 rounded-full hover:bg-cyan-400 transition-colors">
                  View Live
                  <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
              <?php endif; ?>
            </div>
          </div>

          <!-- Content -->
          <div class="p-6">
            <!-- Category + Year -->
            <div class="flex items-center justify-between mb-3">
              <?php if (!empty($cats) && !is_wp_error($cats)) : ?>
                <span class="text-xs font-semibold text-cyan-400 uppercase tracking-widest">
                  <?php echo esc_html($cats[0]->name); ?>
                </span>
              <?php endif; ?>
              <?php if ($year) : ?>
                <span class="text-xs text-slate-500"><?php echo esc_html($year); ?></span>
              <?php endif; ?>
            </div>

            <h3 class="text-xl font-bold text-white mb-2 group-hover:text-cyan-400 transition-colors">
              <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h3>

            <?php if ($client) : ?>
              <p class="text-sm text-slate-500 mb-4">Client: <span class="text-slate-300"><?php echo esc_html($client); ?></span></p>
            <?php endif; ?>

            <!-- Tech Stack Pills -->
            <?php if (!empty($tech_arr)) : ?>
              <div class="flex flex-wrap gap-2 mt-4 pt-4 border-t border-slate-800">
                <?php foreach ($tech_arr as $t) : ?>
                  <span class="text-xs text-slate-400 bg-slate-800 px-2 py-1 rounded-md"><?php echo esc_html($t); ?></span>
                <?php endforeach; ?>
                <?php
                $total_tech = count(array_map('trim', explode(',', $tech)));
                if ($total_tech > 3) echo '<span class="text-xs text-slate-500 px-2 py-1">+'.($total_tech-3).' more</span>';
                ?>
              </div>
            <?php endif; ?>
          </div>
        </article>
      <?php endwhile; wp_reset_postdata(); ?>
    </div>

    <!-- View All CTA -->
    <div class="text-center mt-14">
      <a href="<?php echo esc_url(get_post_type_archive_link('portfolio')); ?>"
         class="inline-flex items-center gap-2 border border-slate-700 text-slate-300 font-semibold px-8 py-4 rounded-full hover:border-cyan-500/50 hover:text-white transition-all">
        View All Projects
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
      </a>
    </div>

  </div>
</section>

<script>
// Portfolio filter JS
(function() {
  const btns  = document.querySelectorAll('.portfolio-filter');
  const items = document.querySelectorAll('.portfolio-item');

  btns.forEach(btn => {
    btn.addEventListener('click', () => {
      const filter = btn.dataset.filter;

      // Toggle active state
      btns.forEach(b => {
        b.classList.remove('active', 'border-cyan-500', 'text-cyan-400');
        b.classList.add('border-slate-700', 'text-slate-400');
      });
      btn.classList.add('active', 'border-cyan-500', 'text-cyan-400');
      btn.classList.remove('border-slate-700', 'text-slate-400');

      // Filter items
      items.forEach(item => {
        if (filter === 'all' || item.dataset.category === filter) {
          item.style.display = '';
          gsap.fromTo(item, {opacity: 0, y: 20}, {opacity: 1, y: 0, duration: 0.4});
        } else {
          item.style.display = 'none';
        }
      });
    });
  });
})();
</script>
