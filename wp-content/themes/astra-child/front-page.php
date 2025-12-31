<?php
/**
 * Front Page Template
 *
 * @package Astra Child
 */

get_header(); 
?>

<!-- Custom Homepage Wrapper -->
<div class="custom-homepage-wrapper">
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-bg" style="background-image: url('http://aham-sanatani.local/wp-content/uploads/2025/12/hero-banner.webp');">
            <!-- If the image has text built-in, we leave this empty. -->
        </div>
    </section>

    <!-- 3. Most Loved Products -->
    <section class="section-common most-loved-products">
        <div class="container">
            <h2 class="section-title">Most Loved Products</h2>
            <p class="section-subtitle">Discover our customers' favorite spiritual essentials and sacred items.</p>
            
            <!-- Swiper Slider Container -->
            <div class="swiper product-slider">
                <div class="swiper-wrapper">
                    <?php
                    // Query WooCommerce Products
                    $args = array(
                        'post_type' => 'product',
                        'posts_per_page' => 8, // Fetch 8 products
                        'orderby' => 'date',
                        'order' => 'DESC',
                    );
                    $loop = new WP_Query( $args );

                    if ( $loop->have_posts() ) {
                        while ( $loop->have_posts() ) : $loop->the_post();
                            global $product;
                            ?>
                            <div class="swiper-slide">
                                <div class="product-card">
                                    <div class="p-image">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php 
                                            if ( has_post_thumbnail() ) {
                                                the_post_thumbnail( 'woocommerce_thumbnail' );
                                            } else {
                                                echo '<div class="placeholder-img" style="height:300px; background:#eee;"></div>';
                                            }
                                            ?>
                                        </a>
                                    </div>
                                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                    <div class="price"><?php echo $product->get_price_html(); ?></div>
                                    
                                    <?php 
                                    // Add to Cart Button
                                    echo apply_filters( 'woocommerce_loop_add_to_cart_link', 
                                        sprintf( '<a href="%s" data-quantity="%s" class="%s btn-add" %s><i class="fas fa-shopping-bag"></i> %s</a>',
                                            esc_url( $product->add_to_cart_url() ),
                                            esc_attr( isset( $args['quantity'] ) ? $args['quantity'] : 1 ),
                                            esc_attr( isset( $args['class'] ) ? $args['class'] : 'button product_type_' . $product->get_type() ),
                                            isset( $args['attributes'] ) ? wc_implode_html_attributes( $args['attributes'] ) : '',
                                            esc_html( $product->add_to_cart_text() )
                                        ),
                                    $product, $args );
                                    ?>
                                </div>
                            </div><!-- .swiper-slide -->
                            <?php
                        endwhile;
                    } else {
                        echo '<p style="text-align:center; width:100%;">No products found.</p>';
                    }
                    wp_reset_postdata();
                    ?>
                </div>
            </div><!-- .swiper -->
        </div>
    </section>

    <!-- 4. Promotional Banner -->
    <section class="promo-banner-section">
        <div class="container">
            <div class="promo-content">
                <h2>Make Every Puja More Divine —<br>With Fresh Flowers & Pure Fragrance.</h2>
                <div class="promo-video-wrapper">
                     <video class="promo-video" autoplay muted loop playsinline>
                         <source src="http://aham-sanatani.local/wp-content/uploads/2025/12/Create_a_gentle_202512041317-1.mp4" type="video/mp4">
                         Your browser does not support the video tag.
                     </video>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Our Collections -->
    <section class="section-common our-collections">
        <div class="container">
            <h2 class="section-title">Our Collections</h2>
            <p class="section-subtitle">Explore our curated range of authentic puja items and spiritual products.</p>
            <!-- Curated Collection Grid (Categories + Products -> 9 Items) -->
            <div class="collection-grid">
                <?php
                // 1. Fixed Categories (4 Items)
                $fixed_items = array(
                    array(
                        'name' => 'Incense Fragrance',
                        'link' => home_url( '/product-category/incense-fragrance/' ),
                        'img'  => 'http://aham-sanatani.local/wp-content/uploads/2025/12/dhoop.webp',
                    ),
                    array(
                        'name' => 'Puja Essentials',
                        'link' => home_url( '/product-category/puja-essentials/' ),
                        'img'  => 'http://aham-sanatani.local/wp-content/uploads/2025/12/pujatem.webp',
                    ),
                    array(
                        'name' => 'Religious Items',
                        'link' => home_url( '/product-category/religious-items/' ),
                        'img'  => 'http://aham-sanatani.local/wp-content/uploads/2025/12/pujasankh.webp',
                    ),
                    array(
                        'name' => 'Ritual Items',
                        'link' => home_url( '/product-category/ritual-items/' ),
                        'img'  => 'http://aham-sanatani.local/wp-content/uploads/2025/12/flower.webp',
                    ),
                );

                // Output Fixed Items
                foreach ( $fixed_items as $item ) {
                    ?>
                    <a href="<?php echo esc_url( $item['link'] ); ?>" class="collection-card-link">
                        <div class="collection-card">
                            <div class="cc-image" style="background-image: url('<?php echo esc_url( $item['img'] ); ?>');"></div>
                            <div class="cc-label">
                                <span><?php echo esc_html( $item['name'] ); ?></span>
                            </div>
                        </div>
                    </a>
                    <?php
                }

                // 2. Fetch 5 Products to fill the grid (Total 9)
                $p_args = array(
                    'post_type'      => 'product',
                    'posts_per_page' => 5,
                    'orderby'        => 'date', // Fresh products
                    'order'          => 'DESC',
                );
                $p_query = new WP_Query( $p_args );

                if ( $p_query->have_posts() ) {
                    while ( $p_query->have_posts() ) {
                        $p_query->the_post();
                        // Get Product Image URL
                        $p_img = get_the_post_thumbnail_url( get_the_ID(), 'medium_large' );
                        if ( ! $p_img ) {
                            $p_img = wc_placeholder_img_src();
                        }
                        ?>
                        <a href="<?php the_permalink(); ?>" class="collection-card-link">
                            <div class="collection-card">
                                <div class="cc-image" style="background-image: url('<?php echo esc_url( $p_img ); ?>');"></div>
                                <div class="cc-label">
                                    <span><?php the_title(); ?></span>
                                </div>
                            </div>
                        </a>
                        <?php
                    }
                    wp_reset_postdata();
                }
                ?>
            </div>
        </div>
    </section>

    <!-- 6. Our Services -->
    <section class="section-common our-services">
        <div class="container">
            <h2 class="section-title">Our Services</h2>
            <p class="section-subtitle">Experience the divine through our curated spiritual services.</p>
            
            <div class="services-grid">
                <!-- Service 1: Yajna & Sanskar -->
                <div class="service-card-new">
                    <div class="service-image" style="background-image: url('https://test2.clickstraight.com/wp-content/uploads/2025/12/ChatGPT-Image-Dec-29-2025-07_37_58-PM.png');"></div>
                    <div class="service-content">
                        <h3>Yajna & Sanskar Services</h3>
                        <p>Perform traditional Vedic rituals with authentic guidance. Our experienced pandits conduct sacred ceremonies including Rudra Abhishek, Satyanarayan Katha, Griha Pravesh, and other important sanskars with complete devotion and proper Vedic procedures.</p>
                        <a href="#" class="btn-service">Book Now</a>
                    </div>
                </div>

                <!-- Service 2: Pilgrimage & Yatra -->
                <div class="service-card-new">
                    <div class="service-image" style="background-image: url('https://test2.clickstraight.com/wp-content/uploads/2025/12/ChatGPT-Image-Dec-29-2025-07_41_36-PM.png');"></div>
                    <div class="service-content">
                        <h3>Pilgrimage & Yatra Services</h3>
                        <p>Embark on spiritual journeys to sacred destinations. We organize well-planned yatras to Chardham, Kashi, Ayodhya, and other holy places with comfortable arrangements, experienced guides, and complete spiritual support for a divine experience.</p>
                        <a href="#" class="btn-service">Book Now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- 7. Bottom CTA -->
    <section class="bottom-cta-banner">
         <div class="cta-overlay"></div>
         <div class="container cta-content-wrapper">
             <div class="cta-text-content">
                 <span class="cta-badge">Special Offer</span>
                 <h3>Get 25% Off On Your First Purchase!</h3>
                 <p>Begin your spiritual journey with authentic puja essentials and sacred items</p>
                 <a href="/shop" class="btn-cta">Shop Now <i class="fas fa-arrow-right"></i></a>
             </div>
             <div class="cta-decoration">
                 <img src="http://aham-sanatani.local/wp-content/uploads/2025/12/calltoaction.webp" alt="Special Offer" class="cta-product-image">
             </div>
         </div>
    </section>

    <!-- 8. Testimonials (Auto Slider) -->
    <section class="section-common testimonials">
        <div class="container">
             <h2 class="section-title">Customers Reviews</h2>
             
             <!-- Swiper Container -->
             <div class="swiper testimonial-slider">
                 <div class="swiper-wrapper">
                     <!-- Slide 1 -->
                     <div class="swiper-slide">
                         <div class="t-card">
                             <div class="t-quote-icon"><i class="fas fa-quote-left"></i></div>
                             <p>"Absolutely divine fragrance! The dhoop cones are pure and long-lasting. It truly enhances the meditation experience."</p>
                             <div class="t-author">
                                 <div class="t-avatar">AS</div>
                                 <div class="t-info">
                                     <span>Aditi S.</span>
                                     <div class="stars">★★★★★</div>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <!-- Slide 2 -->
                     <div class="swiper-slide">
                         <div class="t-card">
                             <div class="t-quote-icon"><i class="fas fa-quote-left"></i></div>
                             <p>"Ordered the Havan Samagri. Very high quality standard. The packaging kept everything fresh. Highly recommended."</p>
                             <div class="t-author">
                                 <div class="t-avatar">RK</div>
                                 <div class="t-info">
                                     <span>Rahul K.</span>
                                     <div class="stars">★★★★★</div>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <!-- Slide 3 -->
                     <div class="swiper-slide">
                         <div class="t-card">
                             <div class="t-quote-icon"><i class="fas fa-quote-left"></i></div>
                             <p>"Packaging was beautiful and delivery was on time. The brass diyas are heavy and authentic. Jai Shri Ram!"</p>
                             <div class="t-author">
                                 <div class="t-avatar">VM</div>
                                 <div class="t-info">
                                     <span>Vikram M.</span>
                                     <div class="stars">★★★★★</div>
                                 </div>
                             </div>
                         </div>
                     </div>
                     <!-- Slide 4 -->
                     <div class="swiper-slide">
                         <div class="t-card">
                             <div class="t-quote-icon"><i class="fas fa-quote-left"></i></div>
                             <p>"Finally found a place for genuine organic kumkum. The texture and color are perfect for daily puja."</p>
                             <div class="t-author">
                                 <div class="t-avatar">PS</div>
                                 <div class="t-info">
                                     <span>Priya S.</span>
                                     <div class="stars">★★★★★</div>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
                 <!-- Pagination if needed -->
                 <div class="swiper-pagination"></div>
             </div>
        </div>
    </section>

</div><!-- .custom-homepage-wrapper -->

<?php
get_footer();
