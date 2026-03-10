<?php
// ============================================================
// 404.php — NEW FILE
// Place in: /wp-content/themes/nexgen-tech/404.php
// ============================================================
get_header(); ?>

<main class="h-screen flex flex-col justify-center items-center bg-white text-center px-6">
    <h1 class="text-[160px] md:text-[220px] font-black tracking-tighter leading-none text-slate-100">
        404
    </h1>
    <p class="text-2xl md:text-4xl font-black tracking-tighter text-slate-950 -mt-8 mb-4">
        Page Not <span class="text-cyan-500">Found.</span>
    </p>
    <p class="text-slate-400 text-lg mb-10 max-w-md">
        The page you're looking for doesn't exist or has been moved.
    </p>
    <a href="<?php echo esc_url(home_url('/')); ?>"
       class="bg-slate-950 hover:bg-slate-800 text-white text-sm font-black uppercase tracking-widest px-8 py-4 rounded-full transition-all duration-300 hover:scale-105">
        ← Back Home
    </a>
</main>

<?php get_footer(); ?>
