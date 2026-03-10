<?php
// ============================================================
// functions.php — UPDATED FILE
// Replace your existing functions.php with this full version.
// All original code is preserved; new additions are commented.
// ============================================================

// ── ORIGINAL: Enqueue scripts & styles ──
function nexgen_scripts() {
    wp_enqueue_style('nexgen-style', get_stylesheet_uri());
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap', array(), null);
    wp_enqueue_script('tailwind', 'https://cdn.tailwindcss.com', array(), null, false);
    wp_enqueue_script('gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js', array(), null, true);
    wp_enqueue_script('gsap-st', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js', array('gsap'), null, true);
}
add_action('wp_enqueue_scripts', 'nexgen_scripts');


// ── NEW: Theme Setup ──
// Adds WordPress core features needed for a complete theme.
function nexgen_theme_setup() {
    // Enables the <title> tag to be managed by WordPress
    add_theme_support('title-tag');

    // Enables featured images on posts/pages
    add_theme_support('post-thumbnails');

    // Enables HTML5 markup for core elements
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style']);

    // Register navigation menus
    // In WP Admin → Appearance → Menus, assign menus to these locations.
    register_nav_menus([
        'primary-menu' => __('Primary Navigation', 'nexgen-tech'),
        'footer-menu'  => __('Footer Navigation', 'nexgen-tech'),
    ]);
}
add_action('after_setup_theme', 'nexgen_theme_setup');


// ── NEW: Widget Areas ──
// Registers a footer widget area visible under WP Admin → Appearance → Widgets.
function nexgen_widgets_init() {
    register_sidebar([
        'name'          => __('Footer Widgets', 'nexgen-tech'),
        'id'            => 'footer-widgets',
        'description'   => __('Widgets appear in the footer of the NEXGEN theme.', 'nexgen-tech'),
        'before_widget' => '<div class="footer-widget text-slate-400">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="text-white font-bold uppercase tracking-widest text-xs mb-4">',
        'after_title'   => '</h4>',
    ]);
}
add_action('widgets_init', 'nexgen_widgets_init');


// ── NEW: Excerpt length tweak (for blog posts if added later) ──
function nexgen_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'nexgen_excerpt_length');


// ── NEW: Custom "Read More" text ──
function nexgen_excerpt_more($more) {
    return '…';
}
add_filter('excerpt_more', 'nexgen_excerpt_more');


// ── NEW: Add body class for front page (useful for CSS targeting) ──
function nexgen_body_classes($classes) {
    if (is_front_page()) {
        $classes[] = 'nexgen-front-page';
    }
    return $classes;
}
add_filter('body_class', 'nexgen_body_classes');


// ── NEW: Load inc/ files ──
// Custom Post Types (Portfolio + Team Members)
require_once get_template_directory() . '/inc/custom-post-types.php';

// Theme Customizer (contact info, social links, brand colors, stats)
require_once get_template_directory() . '/inc/customizer.php';


// ── NEW: Flush rewrite rules on theme activation ──
// Required so CPT URLs (/portfolio/, /team/) work immediately.
function nexgen_rewrite_flush() {
    nexgen_register_portfolio_cpt();
    nexgen_register_team_cpt();
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'nexgen_rewrite_flush');


// ── NEW: Favicon support ──
function nexgen_favicon() {
    // Place a favicon.png in your theme root, or replace with your own URL.
    $favicon = get_template_directory_uri() . '/favicon.png';
    echo '<link rel="icon" type="image/png" href="' . esc_url($favicon) . '">' . "\n";
    echo '<link rel="shortcut icon" href="' . esc_url($favicon) . '">' . "\n";
}
add_action('wp_head', 'nexgen_favicon');


// ── NEW: i18n / Translation readiness ──
// Loads theme text domain from /languages/ folder.
function nexgen_load_textdomain() {
    load_theme_textdomain('nexgen-tech', get_template_directory() . '/languages');
}
add_action('after_setup_theme', 'nexgen_load_textdomain');
