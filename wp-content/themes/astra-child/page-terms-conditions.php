<?php
/**
 * Template Name: Terms & Conditions Template
 *
 * @package Astra Child
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

get_header(); 
?>

<!-- Terms & Conditions Hero Section -->
<section class="policy-hero">
    <div class="policy-hero-overlay"></div>
    <div class="container h-100 flex-center">
        <div class="policy-hero-content text-center">
            <h1>Terms & Conditions</h1>
        </div>
    </div>
</section>

<!-- Terms & Conditions Content -->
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
