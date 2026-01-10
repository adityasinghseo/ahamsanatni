<?php
/**
 * Template Name: Refund Policy Template
 *
 * @package Astra Child
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

get_header(); 
?>

<!-- Refund Policy Hero Section -->
<section class="policy-hero">
    <div class="policy-hero-overlay"></div>
    <div class="container h-100 flex-center">
        <div class="policy-hero-content text-center">
            <h1>Refund Policy</h1>
        </div>
    </div>
</section>

<!-- Refund Policy Content -->
<div class="policy-content-wrapper">
    <div class="container">
        <div class="policy-content">
            <?php
            while ( have_posts() ) : the_post();
                the_content();
            endwhile;
            ?>
        </div>
    </div>
</div>

<?php
get_footer();
