<?php
/**
 * Template Name: Online Sacred Yagyas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header(); ?>

<!-- 1. Hero Section (Matches About Us EXACTLY) -->
<section class="about-hero yagya-page-hero">
    <div class="about-hero-overlay"></div>
    <div class="container h-100 flex-center">
        <div class="about-hero-content text-center fade-in-up">
            <h1>Online Sacred Yagyas</h1>
            <p class="lead-text text-white" style="font-size: 1.2rem; max-width: 800px; margin: 0 auto; line-height: 1.6; opacity: 0.9;">Experience the Divine Power of Online Yagya</p>
            <div class="hero-divider"></div>
        </div>
    </div>
</section>

<div class="sacred-yagyas-container">

    <!-- 2. Yajna Services (Card Slider) -->
    <section class="yajna-services-section section-common">
        <div class="ast-container">
            <div class="text-center mb-5">
                <h2 class="section-title">Our Sacred Yajna Services</h2>
                <div class="section-divider-center"></div>
                <p class="section-subtitle">Performed with Vedic rituals by experienced priests for spiritual harmony</p>
            </div>

            <!-- Swiper Slider -->
            <div class="swiper yajna-services-slider">
                <div class="swiper-wrapper">
                    <?php
                    $services = array(
                        'Sudharshan Yajna',
                        'Vastu Shanti Yajna',
                        'Navgrah Shanti Yajna',
                        'Narshimha Yajna',
                        'Bhumi Pujan',
                        'All Sanskars'
                    );

                    foreach ($services as $service) : 
                        // WhatsApp number and message
                        $whatsapp_number = '917302660155'; // Format: country code + number without spaces or special characters
                        $whatsapp_message = urlencode( 'Hello, I am interested in booking ' . $service . '. Please provide more details.' );
                        $whatsapp_link = 'https://wa.me/' . $whatsapp_number . '?text=' . $whatsapp_message;
                    ?>
                        <div class="swiper-slide">
                            <div class="yajna-service-card">
                                <img src="/wp-content/uploads/2025/12/yajanaimg.webp" alt="<?php echo esc_attr($service); ?>" class="yajna-card-img" style="width: 100%; height: 200px; object-fit: cover;">
                                <div class="yajna-card-content">
                                    <h3><?php echo esc_html($service); ?></h3>
                                    <p class="yajna-desc">Vedic rituals for peace and prosperity.</p>
                                    <a href="<?php echo esc_url( $whatsapp_link ); ?>" class="yajna-btn" target="_blank" rel="noopener noreferrer">Book Now</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <!-- Pagination & Navigation -->
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>
    </section>

    <!-- 3. Upcoming Yagyas & Homas (Dynamic CMS) -->
    <section class="upcoming-yagyas-section section-common">
        <div class="ast-container">
            <div class="upcoming-header">
                <div class="upcoming-title-col">
                    <h2 class="section-title text-left">Upcoming Yagyas & Homas</h2>
                </div>
                <div class="upcoming-toggle-col">
                    <button class="toggle-btn active">Upcoming</button>
                    <button class="toggle-btn">Completed</button>
                </div>
            </div>

            <!-- Month Group -->
            <div class="yagya-month-group">
                <h3 class="month-title"><?php echo date('F Y'); ?> <span class="month-subtitle">Month of Renewal & Divine Resolutions</span></h3>
                
                <div class="yagya-events-grid">
                    <?php
                    // Dynamic Query for Yagyas
                    $yagya_query = new WP_Query(array(
                        'post_type'      => 'yagya',
                        'posts_per_page' => 6,
                        'post_status'    => 'publish',
                        'orderby'        => 'date',
                        'order'          => 'ASC' // Upcoming first
                    ));

                    if ($yagya_query->have_posts()) :
                        while ($yagya_query->have_posts()) : $yagya_query->the_post();
                            $date_meta = get_post_meta(get_the_ID(), 'yagya_date', true);
                            ?>
                            <div class="yagya-event-card" onclick="window.location.href='<?php the_permalink(); ?>'">
                                <div class="yagya-event-content">
                                    <span class="event-badge">Upcoming</span>
                                    <h3><?php the_title(); ?></h3>
                                    <div class="event-meta">
                                        <i class="far fa-calendar-alt"></i> <?php echo esc_html($date_meta ? $date_meta : 'Date TBA'); ?>
                                    </div>
                                    <a href="<?php the_permalink(); ?>" class="event-btn">View Details</a>
                                </div>
                            </div>
                            <?php
                        endwhile;
                        wp_reset_postdata();
                    else :
                        ?>
                        <div class="text-center" style="grid-column: 1 / -1;">
                            <p>No upcoming yagyas scheduled at the moment.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </section>

</div>

<?php get_footer(); ?>
