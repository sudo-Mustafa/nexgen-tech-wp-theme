<?php
/**
 * inc/custom-post-types.php
 * Registers Portfolio Projects and Team Members CPTs.
 * Included via functions.php
 */

// ─────────────────────────────────────────────────────────
// 1. PORTFOLIO PROJECTS CPT
// ─────────────────────────────────────────────────────────
function nexgen_register_portfolio_cpt() {
    $labels = [
        'name'               => 'Portfolio Projects',
        'singular_name'      => 'Project',
        'menu_name'          => 'Portfolio',
        'add_new'            => 'Add New Project',
        'add_new_item'       => 'Add New Project',
        'edit_item'          => 'Edit Project',
        'new_item'           => 'New Project',
        'view_item'          => 'View Project',
        'search_items'       => 'Search Projects',
        'not_found'          => 'No projects found',
        'not_found_in_trash' => 'No projects found in trash',
        'all_items'          => 'All Projects',
    ];

    register_post_type('portfolio', [
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => ['slug' => 'portfolio'],
        'supports'           => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'menu_icon'          => 'dashicons-portfolio',
        'menu_position'      => 5,
        'show_in_rest'       => false,  // Enables Gutenberg + REST API
        'taxonomies'         => ['project_category', 'post_tag'],
    ]);
}
add_action('init', 'nexgen_register_portfolio_cpt');

// Portfolio Taxonomy: Project Category
function nexgen_register_project_taxonomy() {
    $labels = [
        'name'              => 'Project Categories',
        'singular_name'     => 'Project Category',
        'search_items'      => 'Search Categories',
        'all_items'         => 'All Categories',
        'edit_item'         => 'Edit Category',
        'update_item'       => 'Update Category',
        'add_new_item'      => 'Add New Category',
        'new_item_name'     => 'New Category Name',
        'menu_name'         => 'Categories',
    ];

    register_taxonomy('project_category', 'portfolio', [
        'labels'            => $labels,
        'hierarchical'      => true,    // Like categories (not tags)
        'public'            => true,
        'rewrite'           => ['slug' => 'project-category'],
        'show_in_rest'      => true,
    ]);
}
add_action('init', 'nexgen_register_project_taxonomy');


// ─────────────────────────────────────────────────────────
// 2. TEAM MEMBERS CPT
// ─────────────────────────────────────────────────────────
function nexgen_register_team_cpt() {
    $labels = [
        'name'               => 'Team Members',
        'singular_name'      => 'Team Member',
        'menu_name'          => 'Team',
        'add_new'            => 'Add New Member',
        'add_new_item'       => 'Add New Team Member',
        'edit_item'          => 'Edit Team Member',
        'new_item'           => 'New Team Member',
        'view_item'          => 'View Team Member',
        'search_items'       => 'Search Team',
        'not_found'          => 'No team members found',
        'not_found_in_trash' => 'No team members found in trash',
    ];

    register_post_type('team_member', [
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => false,  // No public archive needed
        'rewrite'            => ['slug' => 'team'],
        'supports'           => ['title', 'editor', 'thumbnail', 'custom-fields'],
        'menu_icon'          => 'dashicons-groups',
        'menu_position'      => 6,
        'show_in_rest'       => false,
    ]);
}
add_action('init', 'nexgen_register_team_cpt');


// ─────────────────────────────────────────────────────────
// 3. CUSTOM META BOXES
// ─────────────────────────────────────────────────────────

// Portfolio meta: client name, project URL, year
function nexgen_portfolio_meta_boxes() {
    add_meta_box(
        'nexgen_portfolio_details',
        'Project Details',
        'nexgen_portfolio_meta_callback',
        'portfolio',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'nexgen_portfolio_meta_boxes');

function nexgen_portfolio_meta_callback($post) {
    wp_nonce_field('nexgen_portfolio_save', 'nexgen_portfolio_nonce');
    $client  = get_post_meta($post->ID, '_nexgen_client', true);
    $url     = get_post_meta($post->ID, '_nexgen_project_url', true);
    $year    = get_post_meta($post->ID, '_nexgen_project_year', true);
    $tech    = get_post_meta($post->ID, '_nexgen_tech_stack', true);
    ?>
    <p style="margin-bottom:8px">
      <label style="display:block;font-weight:600;margin-bottom:4px">Client Name</label>
      <input type="text" name="nexgen_client" value="<?php echo esc_attr($client); ?>" style="width:100%" />
    </p>
    <p style="margin-bottom:8px">
      <label style="display:block;font-weight:600;margin-bottom:4px">Live URL</label>
      <input type="url" name="nexgen_project_url" value="<?php echo esc_url($url); ?>" placeholder="https://" style="width:100%" />
    </p>
    <p style="margin-bottom:8px">
      <label style="display:block;font-weight:600;margin-bottom:4px">Year</label>
      <input type="number" name="nexgen_project_year" value="<?php echo esc_attr($year); ?>" min="2000" max="2099" style="width:100%" />
    </p>
    <p style="margin-bottom:8px">
      <label style="display:block;font-weight:600;margin-bottom:4px">Tech Stack (comma-separated)</label>
      <input type="text" name="nexgen_tech_stack" value="<?php echo esc_attr($tech); ?>" placeholder="React, Node.js, MySQL" style="width:100%" />
    </p>
    <?php
}

function nexgen_portfolio_meta_save($post_id) {
    if (!isset($_POST['nexgen_portfolio_nonce']) ||
        !wp_verify_nonce($_POST['nexgen_portfolio_nonce'], 'nexgen_portfolio_save') ||
        defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ||
        !current_user_can('edit_post', $post_id)) {
        return;
    }
    $fields = ['nexgen_client' => '_nexgen_client', 'nexgen_project_url' => '_nexgen_project_url', 'nexgen_project_year' => '_nexgen_project_year', 'nexgen_tech_stack' => '_nexgen_tech_stack'];
    foreach ($fields as $post_key => $meta_key) {
        if (isset($_POST[$post_key])) {
            update_post_meta($post_id, $meta_key, sanitize_text_field($_POST[$post_key]));
        }
    }
}
add_action('save_post_portfolio', 'nexgen_portfolio_meta_save');


// Team member meta: role, LinkedIn, email, order
function nexgen_team_meta_boxes() {
    add_meta_box(
        'nexgen_team_details',
        'Member Details',
        'nexgen_team_meta_callback',
        'team_member',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'nexgen_team_meta_boxes');

function nexgen_team_meta_callback($post) {
    wp_nonce_field('nexgen_team_save', 'nexgen_team_nonce');
    $role      = get_post_meta($post->ID, '_nexgen_member_role', true);
    $linkedin  = get_post_meta($post->ID, '_nexgen_linkedin', true);
    $email     = get_post_meta($post->ID, '_nexgen_member_email', true);
    $order     = get_post_meta($post->ID, '_nexgen_member_order', true);
    ?>
    <p style="margin-bottom:8px">
      <label style="display:block;font-weight:600;margin-bottom:4px">Role / Title</label>
      <input type="text" name="nexgen_member_role" value="<?php echo esc_attr($role); ?>" placeholder="CEO & Co-Founder" style="width:100%" />
    </p>
    <p style="margin-bottom:8px">
      <label style="display:block;font-weight:600;margin-bottom:4px">LinkedIn URL</label>
      <input type="url" name="nexgen_linkedin" value="<?php echo esc_url($linkedin); ?>" placeholder="https://linkedin.com/in/…" style="width:100%" />
    </p>
    <p style="margin-bottom:8px">
      <label style="display:block;font-weight:600;margin-bottom:4px">Email (optional)</label>
      <input type="email" name="nexgen_member_email" value="<?php echo esc_attr($email); ?>" style="width:100%" />
    </p>
    <p style="margin-bottom:8px">
      <label style="display:block;font-weight:600;margin-bottom:4px">Display Order</label>
      <input type="number" name="nexgen_member_order" value="<?php echo esc_attr($order ?: 0); ?>" min="0" style="width:100%" />
    </p>
    <?php
}

function nexgen_team_meta_save($post_id) {
    if (!isset($_POST['nexgen_team_nonce']) ||
        !wp_verify_nonce($_POST['nexgen_team_nonce'], 'nexgen_team_save') ||
        defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ||
        !current_user_can('edit_post', $post_id)) {
        return;
    }
    $fields = ['nexgen_member_role' => '_nexgen_member_role', 'nexgen_linkedin' => '_nexgen_linkedin', 'nexgen_member_email' => '_nexgen_member_email', 'nexgen_member_order' => '_nexgen_member_order'];
    foreach ($fields as $post_key => $meta_key) {
        if (isset($_POST[$post_key])) {
            update_post_meta($post_id, $meta_key, sanitize_text_field($_POST[$post_key]));
        }
    }
}
add_action('save_post_team_member', 'nexgen_team_meta_save');


// ─────────────────────────────────────────────────────────
// 4. HELPER FUNCTION: Get latest portfolio projects
// Usage: nexgen_get_portfolio(6) — returns WP_Query object
// ─────────────────────────────────────────────────────────
function nexgen_get_portfolio($count = 6, $category = '') {
    $args = [
        'post_type'      => 'portfolio',
        'posts_per_page' => $count,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'post_status'    => 'publish',
    ];
    if ($category) {
        $args['tax_query'] = [[
            'taxonomy' => 'project_category',
            'field'    => 'slug',
            'terms'    => $category,
        ]];
    }
    return new WP_Query($args);
}

// ─────────────────────────────────────────────────────────
// 5. HELPER FUNCTION: Get team members (ordered)
// Usage: nexgen_get_team() — returns WP_Query object
// ─────────────────────────────────────────────────────────
function nexgen_get_team($count = -1) {
    return new WP_Query([
        'post_type'      => 'team_member',
        'posts_per_page' => $count,
        'orderby'        => 'meta_value_num',
        'meta_key'       => '_nexgen_member_order',
        'order'          => 'ASC',
        'post_status'    => 'publish',
    ]);
}
