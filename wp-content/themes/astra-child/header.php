<?php
/**
 * The header for our theme.
 *
 * Displays all of the <head> section and everything up to <div id="content">
 *
 * @package Astra Child
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary"><?php echo esc_html__( 'Skip to content', 'astra' ); ?></a>

    <!-- CUSTOM GLOBAL HEADER -->
    <header id="masthead" class="site-header custom-global-header">
        
        <!-- =========================
             MOBILE HEADER (Visible < 992px)
             ========================= -->
        <div class="mobile-header-bar">
            <!-- Left: Grid for toggler -->
            <div class="mobile-left">
                <button class="mobile-nav-toggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>

            <!-- Center: Logo -->
            <div class="mobile-center">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <img src="http://aham-sanatani.local/wp-content/uploads/2025/12/logoahamsanatani.webp" alt="Aham Sanatani" class="mobile-logo">
                </a>
            </div>

            <!-- Right: Cart -->
            <div class="mobile-right">
                <a href="<?php echo wc_get_cart_url(); ?>" class="mobile-cart-icon">
                    <i class="fas fa-shopping-bag"></i>
                    <span class="cart-count badge"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
                </a>
            </div>
        </div>

        <!-- Mobile Menu Drawer (Off-Canvas) -->
        <div class="mobile-menu-overlay"></div>
        <div class="mobile-menu-container">
            <div class="mobile-menu-header">
                <span class="menu-title">Menu</span>
                <button class="mobile-menu-close"><i class="fas fa-times"></i></button>
            </div>
            <div class="mobile-menu-content">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'mobile-nav-list',
                    'fallback_cb'    => false, 
                ) );
                ?>
                <!-- Fallback if no menu assigned -->
                <?php if ( ! has_nav_menu( 'primary' ) ) : ?>
                    <ul class="mobile-nav-list">
                        <li><a href="<?php echo home_url('/'); ?>">Home</a></li>
                        <li><a href="<?php echo home_url('/shop'); ?>">Shop</a></li>
                        <li><a href="<?php echo home_url('/about'); ?>">About</a></li>
                        <li class="menu-item-has-children">
                            <a href="#">Booking</a>
                            <ul class="sub-menu">
                                <li><a href="<?php echo home_url('/yagya-page-url/'); ?>">Book Yagya</a></li>
                                <li><a href="<?php echo home_url('/yatra/'); ?>">Book Yatra</a></li>
                            </ul>
                        </li>
                        <li><a href="<?php echo home_url('/contact'); ?>">Contact</a></li>
                    </ul>
                <?php endif; ?>
            </div>
        </div>


        <!-- =========================
             DESKTOP HEADER (Visible > 992px)
             ========================= -->
        <div class="desktop-header-wrapper">
            <!-- Top Row: Socials - Logo - Search -->
            <div class="header-top-row">
                <div class="container header-grid">
                    
                    <!-- Social Icons -->
                    <div class="header-socials">
                        <a href="#" class="social-icon insta"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon fb"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon yt"><i class="fab fa-youtube"></i></a>
                    </div>

                    <!-- Logo -->
                    <div class="site-branding">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                            <img src="http://aham-sanatani.local/wp-content/uploads/2025/12/logoahamsanatani.webp" alt="Aham Sanatani" class="custom-logo">
                        </a>
                    </div>

                    <!-- Search Bar -->
                    <div class="header-search">
                        <form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                            <input type="search" class="search-field" placeholder="Search..." value="<?php echo get_search_query(); ?>" name="s" />
                            <button type="submit" class="search-submit"><i class="fas fa-search"></i></button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Bottom Row: Navigation - Cart -->
            <div class="header-bottom-row">
                <div class="container flex-row">
                    
                    <!-- Navigation -->
                    <nav id="site-navigation" class="main-navigation">
                        <?php
                        wp_nav_menu( array(
                            'theme_location' => 'primary',
                            'menu_id'        => 'primary-menu',
                            'container'      => false,
                            'fallback_cb'    => false, // Fallback to manual links if menu not set
                        ) );
                        ?>
                        <!-- Fallback manual links if no menu assigned yet -->
                        <?php if ( ! has_nav_menu( 'primary' ) ) : ?>
                        <ul id="primary-menu" class="menu">
                            <li><a href="<?php echo home_url('/'); ?>">Home</a></li>
                            <li><a href="<?php echo home_url('/about'); ?>">About</a></li>
                            <li><a href="<?php echo home_url('/shop'); ?>">Shop</a></li>
                            <li><a href="<?php echo home_url('/product-category/puja-essentials'); ?>">Puja Essentials</a></li>
                            <li><a href="<?php echo home_url('/product-category/ritual-items'); ?>">Ritual Items</a></li>
                            <li class="menu-item-has-children">
                                <a href="#">Booking</a>
                                <ul class="sub-menu">
                                    <li><a href="<?php echo home_url('/yagya-page-url/'); ?>">Book Yagya</a></li>
                                    <li><a href="<?php echo home_url('/yatra/'); ?>">Book Yatra</a></li>
                                </ul>
                            </li>
                            <li><a href="<?php echo home_url('/'); ?>">Blog</a></li>
                            <li><a href="<?php echo home_url('/contact'); ?>">Contact</a></li>
                        </ul>
                        <?php endif; ?>
                    </nav>

                    <!-- Cart Button -->
                    <div class="header-cart">
                        <a href="<?php echo wc_get_cart_url(); ?>" class="cart-pill">
                            <span class="cart-price"><?php echo WC()->cart->get_cart_total(); ?></span>
                            <span class="cart-icon-wrap">
                                <i class="fas fa-shopping-bag"></i>
                                <span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div><!-- .desktop-header-wrapper -->

    </header><!-- #masthead -->

    <div id="content" class="site-content">
