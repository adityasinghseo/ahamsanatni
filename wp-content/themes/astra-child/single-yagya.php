<?php
/**
 * The template for displaying all single Yagya posts.
 *
 * @package Astra Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header(); 

// Fetch Post ID
$post_id = get_the_ID();

// =================================================================
// 1. DATA FETCHING (CMS-DRIVEN)
// Uses get_field() if ACF is active, or falls back to placeholders.
// =================================================================

$yagya_subtitle     = get_post_meta( $post_id, 'yagya_subtitle', true ) ?: 'Those who perform Yagya attain peace';
$hero_bg_url        = get_the_post_thumbnail_url( $post_id, 'full' ) ?: 'http://aham-sanatani.local/wp-content/uploads/2025/12/yagyas.webp';
$yagya_description  = get_post_meta( $post_id, 'yagya_description', true ) ?: 'Join us for this auspicious Yagya performed with strict Vedic rituals by experienced Brahmins. Sankalpa performed in your name ensures that you receive the complete spiritual fruit of the sacrifice, bringing peace, prosperity, and divine protection to your family.';

// Key Info Cards
// Key Info Cards
$info_date          = get_post_meta( $post_id, 'yagya_date', true );
$info_time          = get_post_meta( $post_id, 'yagya_time', true );
$info_location      = get_post_meta( $post_id, 'yagya_location', true );
$info_helpline      = get_post_meta( $post_id, 'yagya_helpline', true );

// Seva Options (Dynamic Fetch from Metabox)
$seva_options = array();

// Helper to check and add seva
for ($i = 1; $i <= 3; $i++) {
    $title = get_post_meta($post_id, "seva_{$i}_title", true);
    if ($title) {
        $inc_string = get_post_meta($post_id, "seva_{$i}_includes", true);
        $inc_array = $inc_string ? array_map('trim', explode(',', $inc_string)) : array();

        $seva_options[] = array(
            'title' => $title,
            'price' => get_post_meta($post_id, "seva_{$i}_price", true),
            'desc'  => get_post_meta($post_id, "seva_{$i}_desc", true),
            'includes' => $inc_array
        );
    }
}

// Fallback if no Seva added (Simulated for Demo)
if (empty($seva_options)) {
    $seva_options = array(
        array(
            'title' => 'Basic Sankalpa',
            'desc'  => 'Your name included in the group Sankalpa.',
            'price' => '₹ 501',
            'includes' => array('Group Sankalpa', 'Livestream Access')
        )
    );
}

?>

<!-- 1. HERO SECTION -->
<div class="yagya-detail-hero" style="background-image: url('<?php echo esc_url($hero_bg_url); ?>');">
    <div class="yagya-hero-overlay"></div>
    <div class="container h-100 flex-center">
        <div class="yagya-hero-content text-center fade-in-up">
            <span class="yagya-breadcrumb">Home / Yagyas / <?php the_title(); ?></span>
            <h1 class="yagya-title"><?php the_title(); ?></h1>
            <div class="hero-divider" style="margin: 0 auto 20px;"></div>
            <p class="yagya-subtitle"><?php echo esc_html($yagya_subtitle); ?></p>
        </div>
    </div>
</div>

<div class="yagya-detail-container">
    
    <!-- 2. MAIN CONTENT GRID -->
    <div class="ast-container">
        
        <!-- WRAPPER TO FIX LAYOUT STACKING -->
        <div class="yagya-layout-wrapper">

            <!-- Key Info Grid -->
            <div class="yagya-info-grid">
                <div class="info-card">
                    <i class="far fa-calendar-alt"></i>
                    <div class="info-text">
                        <span class="label">Date & Time</span>
                        <span class="value"><?php echo esc_html($info_date); ?> | <?php echo esc_html($info_time); ?></span>
                    </div>
                </div>
                <div class="info-card">
                    <i class="fas fa-map-marker-alt"></i>
                    <div class="info-text">
                        <span class="label">Location</span>
                        <span class="value"><?php echo esc_html($info_location); ?></span>
                    </div>
                </div>
                <div class="info-card">
                    <i class="fab fa-whatsapp"></i>
                    <div class="info-text">
                        <span class="label">Helpline</span>
                        <span class="value text-green"><?php echo esc_html($info_helpline); ?></span>
                    </div>
                </div>
            </div>

            <div class="yagya-content-layout">
                
                <!-- Left Column: Description & Details -->
                <div class="yagya-main-col">
                    
                    <section class="yagya-section">
                        <h2 class="section-heading">About This Sacred Yagya</h2>
                        <div class="section-divider-left"></div>
                        <div class="yagya-rich-text">
                            <?php 
                            // MAIN CONTENT LOOP
                            // Displays content entered in the standard WordPress Editor
                            if ( have_posts() ) : 
                                while ( have_posts() ) : the_post();
                                    the_content();
                                endwhile; 
                            else :
                                // Fallback if empty (for demo preservation)
                                echo '<p class="lead">' . esc_html($yagya_description) . '</p>';
                            endif; 
                            ?>
                        </div>
                    </section>
                </div>

                 <!-- Right Column: Seva / Booking -->
                 <div class="yagya-sidebar-col">
                    <div class="seva-booking-box sticky-sidebar">
                        <h3 class="box-title">Choose Your Seva</h3>
                        <div class="seva-list">
                            <?php foreach ($seva_options as $seva) : ?>
                                <div class="seva-card">
                                    <div class="seva-header">
                                        <h4 class="seva-title"><?php echo esc_html($seva['title']); ?></h4>
                                        <span class="seva-price"><?php echo esc_html($seva['price']); ?></span>
                                    </div>
                                    <p class="seva-desc"><?php echo esc_html($seva['desc']); ?></p>
                                    <div class="seva-includes">
                                        <?php foreach ($seva['includes'] as $item) : ?>
                                            <span><i class="fas fa-starOfLife"></i> <?php echo esc_html($item); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                    <button class="seva-btn">Book Now</button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="trust-badge">
                            <i class="fas fa-shield-alt"></i> 100% Secure & Verified Vedic Rituals
                        </div>
                    </div>
                </div>

            </div>
        </div> <!-- End Wrapper -->

    </div>

    <!-- 3. UPCOMING YAGYAS (Related) -->
    <section class="related-yagyas-section">
        <div class="ast-container">
            <h2 class="section-title text-center">Other Upcoming Yagyas</h2>
            <div class="section-divider-center"></div>
            
            <div class="related-grid">
                <?php
                $related_args = array(
                    'post_type'      => 'yagya',
                    'posts_per_page' => 2,
                    'post__not_in'   => array(get_the_ID()),
                    'orderby'        => 'date',
                    'order'          => 'ASC'
                );
                
                $related_query = new WP_Query($related_args);
                
                if ($related_query->have_posts()) :
                    while ($related_query->have_posts()) : $related_query->the_post();
                        $rel_img = get_the_post_thumbnail_url(get_the_ID(), 'medium') ?: 'http://aham-sanatani.local/wp-content/uploads/2025/12/yagyas.webp';
                        $rel_date = get_post_meta(get_the_ID(), 'yagya_date', true);
                        ?>
                        <div class="related-card">
                            <div class="related-img" style="background-image: url('<?php echo esc_url($rel_img); ?>');"></div>
                            <div class="related-content">
                                <h4><?php the_title(); ?></h4>
                                <span class="date"><i class="far fa-calendar"></i> <?php echo esc_html($rel_date ? $rel_date : 'Upcoming'); ?></span>
                            </div>
                            <a href="<?php the_permalink(); ?>" class="related-link"></a>
                        </div>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p class="text-center" style="grid-column: 1/-1;">No other upcoming yagyas at this time.</p>';
                endif;
                ?>
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>
