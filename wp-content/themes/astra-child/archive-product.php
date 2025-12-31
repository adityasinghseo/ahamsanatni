<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * @package Astra Child
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="astra-child-shop-archive">
    <!-- Custom Shop/Archive Content Here -->
    <?php
    /**
     * Hook: woocommerce_before_main_content.
     *
     * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
     * @hooked woocommerce_breadcrumb - 20
     * @hooked WC_Structured_Data::generate_website_data() - 30
     */
    do_action( 'woocommerce_before_main_content' );
    ?>

    <header class="woocommerce-products-header">
        <?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
            <h1 class="woocommerce-products-header__title page-title"><?php woocommerce_page_title(); ?></h1>
        <?php endif; ?>

        <?php
        /**
         * Hook: woocommerce_archive_description.
         *
         * @hooked woocommerce_taxonomy_archive_description - 10
         * @hooked woocommerce_product_archive_description - 10
         */
        do_action( 'woocommerce_archive_description' );
        ?>
    </header>

    <?php
    /**
     * Category Chips Filter UI
     * Display product categories as clickable chips for easy navigation
     */
    $product_categories = get_terms( array(
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
        'orderby'    => 'name',
        'order'      => 'ASC',
    ) );

    if ( ! is_wp_error( $product_categories ) && ! empty( $product_categories ) ) {
        // Detect current category
        $current_cat_id = 0;
        if ( is_product_category() ) {
            $current_cat = get_queried_object();
            $current_cat_id = $current_cat->term_id;
        }
        ?>
        <div class="category-chips-wrapper">
            <div class="category-chips-container">
                <!-- All Products Chip -->
                <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" 
                   class="category-chip <?php echo ( is_shop() && ! is_product_category() ) ? 'active' : ''; ?>">
                    All Products
                </a>
                
                <!-- Category Chips -->
                <?php foreach ( $product_categories as $category ) : ?>
                    <a href="<?php echo esc_url( get_term_link( $category ) ); ?>" 
                       class="category-chip <?php echo ( $current_cat_id === $category->term_id ) ? 'active' : ''; ?>">
                        <?php echo esc_html( $category->name ); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
    }
    ?>

    <?php
    if ( woocommerce_product_loop() ) {

        /**
         * Hook: woocommerce_before_shop_loop.
         *
         * @hooked woocommerce_output_all_notices - 10
         * @hooked woocommerce_result_count - 20
         * @hooked woocommerce_catalog_ordering - 30
         */
        ?>
        <div class="woocommerce-before-shop-loop">
            <?php 
            /**
             * Manual Output for Strict Layout Control
             * (Bypassing default hooks to avoid extra wrappers/clears)
             */
            woocommerce_result_count(); 
            woocommerce_catalog_ordering(); 
            
            // Remove actions to prevent duplication if they are hooked elsewhere by theme
            remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
            remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
            ?>
        </div>
        <?php

        woocommerce_product_loop_start();

        if ( wc_get_loop_prop( 'total' ) ) {
            while ( have_posts() ) {
                the_post();

                /**
                 * Hook: woocommerce_shop_loop.
                 */
                do_action( 'woocommerce_shop_loop' );

                wc_get_template_part( 'content', 'product' );
            }
        }

        woocommerce_product_loop_end();

        /**
         * Hook: woocommerce_after_shop_loop.
         *
         * @hooked woocommerce_pagination - 10
         */
        do_action( 'woocommerce_after_shop_loop' );
    } else {
        /**
         * Hook: woocommerce_no_products_found.
         *
         * @hooked wc_no_products_found - 10
         */
        do_action( 'woocommerce_no_products_found' );
    }

    /**
     * Hook: woocommerce_after_main_content.
     *
     * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
     */
    do_action( 'woocommerce_after_main_content' );
    ?>
</div>

<?php
get_footer();
