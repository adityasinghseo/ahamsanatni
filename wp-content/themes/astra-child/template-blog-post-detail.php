<?php
/**
 * Template Name: Blog Post Detail Template
 * Template Post Type: post
 *
 * @package Astra Child
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

get_header(); 
?>

<!-- Single Post Container -->
<div class="single-post-wrapper">
    <div class="container">
        
        <?php while ( have_posts() ) : the_post(); ?>
            
            <!-- Post Header Card -->
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'single-post-card' ); ?>>
                
                <div class="post-header-card">
                    <h1 class="post-title"><?php the_title(); ?></h1>
                    
                    <div class="post-meta">
                        <span class="post-author">
                            <i class="far fa-user"></i>
                            <?php the_author(); ?>
                        </span>
                        <span class="post-date">
                            <i class="far fa-calendar-alt"></i>
                            <?php echo get_the_date(); ?>
                        </span>
                        <?php if ( has_category() ) : ?>
                            <span class="post-category">
                                <i class="far fa-folder"></i>
                                <?php the_category( ', ' ); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Featured Image Card -->
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="post-featured-image-card">
                        <?php the_post_thumbnail( 'large', array( 'class' => 'post-featured-image' ) ); ?>
                    </div>
                <?php endif; ?>
                
                <!-- Post Content Card -->
                <div class="post-content-card">
                    <?php the_content(); ?>
                    
                    <?php
                    wp_link_pages( array(
                        'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'astra-child' ),
                        'after'  => '</div>',
                    ) );
                    ?>
                </div>
                
                <!-- Post Tags -->
                <?php if ( has_tag() ) : ?>
                    <div class="post-tags-card">
                        <div class="tags-label">
                            <i class="fas fa-tags"></i> Tags:
                        </div>
                        <div class="tags-list">
                            <?php the_tags( '', '', '' ); ?>
                        </div>
                    </div>
                <?php endif; ?>
                
            </article>
            
            <!-- Comments Card -->
            <?php if ( comments_open() || get_comments_number() ) : ?>
                <div class="comments-card">
                    <?php comments_template(); ?>
                </div>
            <?php endif; ?>
            
        <?php endwhile; ?>
        
        <!-- Related Posts Section -->
        <?php
        $categories = get_the_category();
        if ( $categories ) {
            $category_ids = array();
            foreach ( $categories as $category ) {
                $category_ids[] = $category->term_id;
            }
            
            $related_args = array(
                'category__in'   => $category_ids,
                'post__not_in'   => array( get_the_ID() ),
                'posts_per_page' => 3,
                'orderby'        => 'rand',
            );
            
            $related_query = new WP_Query( $related_args );
            
            if ( $related_query->have_posts() ) :
        ?>
                <div class="related-posts-section">
                    <h2 class="related-posts-title">Related Posts</h2>
                    
                    <div class="related-posts-grid">
                        <?php while ( $related_query->have_posts() ) : $related_query->the_post(); ?>
                            
                            <article class="related-post-card">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <div class="related-post-image">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_post_thumbnail( 'medium', array( 'class' => 'related-thumbnail' ) ); ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="related-post-content">
                                    <h3 class="related-post-title">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_title(); ?>
                                        </a>
                                    </h3>
                                    
                                    <div class="related-post-meta">
                                        <span class="related-date">
                                            <i class="far fa-calendar-alt"></i>
                                            <?php echo get_the_date(); ?>
                                        </span>
                                    </div>
                                </div>
                            </article>
                            
                        <?php endwhile; ?>
                    </div>
                </div>
        <?php
                wp_reset_postdata();
            endif;
        }
        ?>
        
    </div>
</div>

<?php
get_footer();
