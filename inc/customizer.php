<?php
/**
 * inc/customizer.php
 * WordPress Theme Customizer settings for NEXGEN Tech.
 * Lets clients edit contact info, social links, and colors
 * via WP Admin → Appearance → Customize.
 */

function nexgen_customizer_register($wp_customize) {

    // ─── SECTION: Contact Information ───────────────────
    $wp_customize->add_section('nexgen_contact', [
        'title'       => __('Contact Information', 'nexgen-tech'),
        'description' => __('Displayed in the footer contact section.', 'nexgen-tech'),
        'priority'    => 30,
    ]);

    $contact_fields = [
        'nexgen_contact_email'   => ['label' => 'Email Address',    'default' => 'hello@nexgen.tech',         'type' => 'email'],
        'nexgen_contact_phone'   => ['label' => 'Phone Number',     'default' => '+1 (555) 000-0000',         'type' => 'text'],
        'nexgen_contact_address' => ['label' => 'City / Location',  'default' => 'San Francisco, CA',         'type' => 'text'],
        'nexgen_contact_hours'   => ['label' => 'Business Hours',   'default' => 'Mon–Fri, 9am–6pm',          'type' => 'text'],
    ];

    foreach ($contact_fields as $id => $field) {
        $wp_customize->add_setting($id, [
            'default'           => $field['default'],
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ]);
        $wp_customize->add_control($id, [
            'label'   => __($field['label'], 'nexgen-tech'),
            'section' => 'nexgen_contact',
            'type'    => $field['type'],
        ]);
    }

    // ─── SECTION: Social Media Links ────────────────────
    $wp_customize->add_section('nexgen_social', [
        'title'    => __('Social Media Links', 'nexgen-tech'),
        'priority' => 35,
    ]);

    $social_fields = [
        'nexgen_social_linkedin'  => ['label' => 'LinkedIn URL',   'default' => 'https://linkedin.com/company/nexgen-tech'],
        'nexgen_social_twitter'   => ['label' => 'Twitter/X URL',  'default' => 'https://twitter.com/nexgentech'],
        'nexgen_social_instagram' => ['label' => 'Instagram URL',  'default' => 'https://instagram.com/nexgentech'],
        'nexgen_social_github'    => ['label' => 'GitHub URL',     'default' => ''],
    ];

    foreach ($social_fields as $id => $field) {
        $wp_customize->add_setting($id, [
            'default'           => $field['default'],
            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'refresh',
        ]);
        $wp_customize->add_control($id, [
            'label'   => __($field['label'], 'nexgen-tech'),
            'section' => 'nexgen_social',
            'type'    => 'url',
        ]);
    }

    // ─── SECTION: Brand Colors ──────────────────────────
    $wp_customize->add_section('nexgen_colors', [
        'title'    => __('Brand Colors', 'nexgen-tech'),
        'priority' => 40,
    ]);

    $color_fields = [
        'nexgen_color_accent'   => ['label' => 'Accent Color (Cyan)',  'default' => '#22d3ee'],
        'nexgen_color_secondary'=> ['label' => 'Secondary Color (Blue)', 'default' => '#3b82f6'],
    ];

    foreach ($color_fields as $id => $field) {
        $wp_customize->add_setting($id, [
            'default'           => $field['default'],
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'postMessage', // Live preview
        ]);
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, $id, [
            'label'   => __($field['label'], 'nexgen-tech'),
            'section' => 'nexgen_colors',
        ]));
    }

    // ─── SECTION: Stats Strip ───────────────────────────
    $wp_customize->add_section('nexgen_stats', [
        'title'       => __('Homepage Stats', 'nexgen-tech'),
        'description' => __('The four numbers shown in the stats strip on the homepage.', 'nexgen-tech'),
        'priority'    => 45,
    ]);

    $stats_fields = [
        'nexgen_stat_projects'    => ['label' => 'Projects Stat (e.g. "50+")',       'default' => '50+'],
        'nexgen_stat_founders'    => ['label' => 'Founders Stat (e.g. "3")',         'default' => '3'],
        'nexgen_stat_satisfaction'=> ['label' => 'Satisfaction Stat (e.g. "100%")',  'default' => '100%'],
        'nexgen_stat_services'    => ['label' => 'Services Stat (e.g. "6")',         'default' => '6'],
    ];

    foreach ($stats_fields as $id => $field) {
        $wp_customize->add_setting($id, [
            'default'           => $field['default'],
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ]);
        $wp_customize->add_control($id, [
            'label'   => __($field['label'], 'nexgen-tech'),
            'section' => 'nexgen_stats',
            'type'    => 'text',
        ]);
    }

    // ─── SECTION: Hero Content ──────────────────────────
    $wp_customize->add_section('nexgen_hero', [
        'title'    => __('Homepage Hero', 'nexgen-tech'),
        'priority' => 25,
    ]);

    $wp_customize->add_setting('nexgen_hero_badge', [
        'default'           => 'Next-Gen Digital Solutions',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('nexgen_hero_badge', [
        'label'   => __('Hero Badge Text', 'nexgen-tech'),
        'section' => 'nexgen_hero',
        'type'    => 'text',
    ]);

    $wp_customize->add_setting('nexgen_hero_cta_primary', [
        'default'           => 'Start a Project',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    $wp_customize->add_control('nexgen_hero_cta_primary', [
        'label'   => __('Primary CTA Button Text', 'nexgen-tech'),
        'section' => 'nexgen_hero',
        'type'    => 'text',
    ]);
}
add_action('customize_register', 'nexgen_customizer_register');


// ─────────────────────────────────────────────────────────
// Output customizer CSS dynamically (brand colors)
// ─────────────────────────────────────────────────────────
function nexgen_customizer_css() {
    $accent    = get_theme_mod('nexgen_color_accent', '#22d3ee');
    $secondary = get_theme_mod('nexgen_color_secondary', '#3b82f6');
    ?>
    <style type="text/css" id="nexgen-customizer-css">
      :root {
        --nexgen-accent: <?php echo sanitize_hex_color($accent); ?>;
        --nexgen-secondary: <?php echo sanitize_hex_color($secondary); ?>;
      }
    </style>
    <?php
}
add_action('wp_head', 'nexgen_customizer_css');


// ─────────────────────────────────────────────────────────
// Helper functions: retrieve customizer values with defaults
// ─────────────────────────────────────────────────────────
function nexgen_get_contact($key, $fallback = '') {
    return get_theme_mod('nexgen_contact_' . $key, $fallback);
}

function nexgen_get_social($platform, $fallback = '#') {
    $url = get_theme_mod('nexgen_social_' . $platform, $fallback);
    return $url ?: $fallback;
}

function nexgen_get_stat($key, $fallback = '') {
    return get_theme_mod('nexgen_stat_' . $key, $fallback);
}
