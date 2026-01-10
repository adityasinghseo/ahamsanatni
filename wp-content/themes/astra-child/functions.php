<?php
add_action('wp_enqueue_scripts', function () {
    // 1. Parent/Child Theme Default Style
    wp_enqueue_style(
        'astra-child-style',
        get_stylesheet_uri(),
        ['astra-theme-css'],
        '1.0'
    );

    // 2. Google Fonts (Cinzel for headings, Lato for body to match "Divine" feel)
    wp_enqueue_style( 
        'astra-child-fonts', 
        'https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Lato:wght@300;400;700&display=swap', 
        [], 
        null 
    );

    // 3. Custom Design CSS
    wp_enqueue_style(
        'astra-child-custom',
        get_stylesheet_directory_uri() . '/assets/css/custom.css',
        ['astra-child-style'],
        '1.0'
    );

    // 3.1 Cart Redesign CSS
    if ( is_cart() ) {
        wp_enqueue_style(
            'astra-child-cart-redesign',
            get_stylesheet_directory_uri() . '/assets/css/cart-redesign.css',
            ['astra-child-custom'],
            '1.0'
        );
    }

    // 3.2 Cart & Checkout Structure Fixes
    if ( is_cart() || is_checkout() ) {
        wp_enqueue_style(
            'astra-child-cart-structure',
            get_stylesheet_directory_uri() . '/assets/css/cart-checkout-structure.css',
            ['astra-child-custom'], // Load after custom
            '1.0'
        );
    }

    // 4. Pilgrimage Page CSS
    wp_enqueue_style(
        'astra-child-pilgrimage',
        get_stylesheet_directory_uri() . '/assets/css/pilgrimage.css',
        ['astra-child-custom'],
        '1.0'
    );

    // 5. Online Sacred Yagyas Page CSS
    wp_enqueue_style(
        'astra-child-sacred-yagyas',
        get_stylesheet_directory_uri() . '/assets/css/sacred-yagyas.css',
        ['astra-child-custom'],
        '1.0'
    );

    // 5.1 Single Yagya Details CSS
    if ( is_singular('yagya') ) {
        wp_enqueue_style(
            'astra-child-single-yagya',
            get_stylesheet_directory_uri() . '/assets/css/single-yagya.css',
            ['astra-child-custom'],
            '1.0'
        );
    }

    // 5.2 Blog Archive CSS (ONLY for blog pages)
    if ( is_home() || is_archive() && !is_post_type_archive('product') && !is_post_type_archive('yagya') || is_page_template('page-blog.php') ) {
        wp_enqueue_style(
            'astra-child-blog',
            get_stylesheet_directory_uri() . '/assets/css/blog.css',
            ['astra-child-custom'],
            '1.0'
        );
    }

    // 5.3 Policy Pages CSS (ONLY for policy page templates)
    if ( is_page_template('page-privacy-policy.php') || is_page_template('page-terms-conditions.php') || is_page_template('page-refund-policy.php') ) {
        wp_enqueue_style(
            'astra-child-policy-pages',
            get_stylesheet_directory_uri() . '/assets/css/policy-pages.css',
            ['astra-child-custom'],
            '1.0'
        );
    }

    // 5.4 Single Post CSS (ONLY for single blog posts)
    if ( is_single() && !is_singular('product') && !is_singular('yagya') ) {
        wp_enqueue_style(
            'astra-child-single-post',
            get_stylesheet_directory_uri() . '/assets/css/single-post.css',
            ['astra-child-custom'],
            '1.0'
        );
    }

    // 6. FontAwesome (for Icons)
    wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css' );

    // 5. Custom JS (Mobile Toggle)
    wp_enqueue_script(
        'astra-child-js',
        get_stylesheet_directory_uri() . '/assets/js/custom.js',
        [],
        '1.0',
        true
    );

    // 6. SwiperJS (For Product Slider)
    wp_enqueue_style( 'swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css' );
    wp_enqueue_script( 'swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', [], '11.0', true );
});

/**
 * Force Full Width Layout on Front Page
 * This removes the default Astra container margins/padding.
 */
add_filter( 'astra_content_layout', function( $layout ) {
    if ( is_front_page() ) {
        return 'page-builder';
    }
    return $layout;
});

add_filter( 'astra_get_content_layout', function( $layout ) {
    if ( is_front_page() ) {
        return 'page-builder';
    }
    return $layout;
});

// Remove title on front page
add_filter( 'astra_the_title_enabled', function( $enabled ) {
    if ( is_front_page() ) {
        return false;
    }
    return $enabled;
});

/**
 * Force Full Width Layout on Single Blog Posts
 * This removes the default Astra container and enables our custom card design.
 */
add_filter( 'astra_content_layout', function( $layout ) {
    if ( is_single() && !is_singular('product') && !is_singular('yagya') ) {
        return 'page-builder';
    }
    return $layout;
}, 20);

add_filter( 'astra_get_content_layout', function( $layout ) {
    if ( is_single() && !is_singular('product') && !is_singular('yagya') ) {
        return 'page-builder';
    }
    return $layout;
}, 20);

// Remove default title on single blog posts (we have our own in the template)
add_filter( 'astra_the_title_enabled', function( $enabled ) {
    if ( is_single() && !is_singular('product') && !is_singular('yagya') ) {
        return false;
    }
    return $enabled;
}, 20);

/**
 * Automatically assign Blog Post Detail Template to all blog posts
 * This bypasses Astra's default single.php template
 */
add_filter( 'template_include', function( $template ) {
    if ( is_single() && !is_singular('product') && !is_singular('yagya') && get_post_type() === 'post' ) {
        $custom_template = locate_template( 'template-blog-post-detail.php' );
        if ( $custom_template ) {
            return $custom_template;
        }
    }
    return $template;
}, 99);

/**
 * Add custom body class to blog post detail pages for isolated CSS targeting
 */
add_filter( 'body_class', function( $classes ) {
    if ( is_single() && !is_singular('product') && !is_singular('yagya') && get_post_type() === 'post' ) {
        $classes[] = 'blog-post-detail-page';
    }
    return $classes;
});

/**
 * Register 'Yagya' Custom Post Type
 */
function register_yagya_post_type() {
    $labels = array(
        'name'               => 'Yagyas',
        'singular_name'      => 'Yagya',
        'menu_name'          => 'Yagyas',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Yagya',
        'edit_item'          => 'Edit Yagya',
        'new_item'           => 'New Yagya',
        'view_item'          => 'View Yagya',
        'search_items'       => 'Search Yagyas',
        'not_found'          => 'No Yagyas found',
        'not_found_in_trash' => 'No Yagyas found in Trash',
    );

    $args = array(
        'labels'              => $labels,
        'public'              => true,
        'has_archive'         => true,
        'publicly_queryable'  => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'query_var'           => true,
        'rewrite'             => array( 'slug' => 'yagya' ),
        'capability_type'     => 'post',
        'hierarchical'        => false,
        'menu_icon'           => 'dashicons-fire', // Fire icon for Yagya
        'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
    );

    register_post_type( 'yagya', $args );
}
add_action( 'init', 'register_yagya_post_type' );

/**
 * Load Custom Metaboxes
 */
require_once get_stylesheet_directory() . '/inc/yagya-metaboxes.php';
