<?php
// ============================================================
// page.php — NEW FILE
// Place in: /wp-content/themes/nexgen-tech/page.php
// Handles all static WordPress pages (About, Privacy, etc.)
// ============================================================
get_header(); ?>

<main class="pt-28 pb-32 px-6 md:px-20 min-h-screen bg-white">
    <div class="max-w-3xl mx-auto">
        <?php while (have_posts()) : the_post(); ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

            <h1 class="text-5xl md:text-7xl font-black tracking-tighter mb-10">
                <?php the_title(); ?>
            </h1>

            <div class="prose prose-slate prose-lg max-w-none text-slate-600 leading-relaxed">
                <?php the_content(); ?>
            </div>

        </article>

        <?php endwhile; ?>
    </div>
</main>

<?php get_footer(); ?>
