<?php
/**
 * Template Name: Blog Page Template
 *
 * @package Astra Child
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

get_header(); 
?>

<!-- Blog Page Hero Section -->
<section class="blog-hero">
    <div class="blog-hero-overlay"></div>
    <div class="container h-100 flex-center">
        <div class="blog-hero-content text-center">
            <h1>Blog</h1>
        </div>
    </div>
</section>

<!-- Blog Posts Container -->
<div class="blog-posts-wrapper">
    <div class="container">
        
        <?php
        // Query blog posts
        $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
        
        $blog_args = array(
            'post_type'      => 'post',
            'posts_per_page' => 9,
            'paged'          => $paged,
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC',
        );
        
        $blog_query = new WP_Query( $blog_args );
        
        if ( $blog_query->have_posts() ) : 
        ?>
            
            <div class="blog-grid">
                
                <?php while ( $blog_query->have_posts() ) : $blog_query->the_post(); ?>
                    
                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'blog-card' ); ?>>
                        
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="blog-card-image">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail( 'large', array( 'class' => 'blog-thumbnail' ) ); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="blog-card-content">
                            
                            <div class="blog-meta">
                                <span class="blog-date">
                                    <i class="far fa-calendar-alt"></i>
                                    <?php echo get_the_date(); ?>
                                </span>
                                <span class="blog-author">
                                    <i class="far fa-user"></i>
                                    <?php the_author(); ?>
                                </span>
                            </div>
                            
                            <h2 class="blog-title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h2>
                            
                            <div class="blog-excerpt">
                                <?php echo wp_trim_words( get_the_excerpt(), 20, '...' ); ?>
                            </div>
                            
                            <a href="<?php the_permalink(); ?>" class="blog-read-more">
                                Read More <i class="fas fa-arrow-right"></i>
                            </a>
                            
                        </div>
                        
                    </article>
                    
                <?php endwhile; ?>
                
            </div>
            
            <!-- Pagination -->
            <div class="blog-pagination">
                <?php
                echo paginate_links( array(
                    'total'     => $blog_query->max_num_pages,
                    'current'   => $paged,
                    'mid_size'  => 2,
                    'prev_text' => '<i class="fas fa-chevron-left"></i> Previous',
                    'next_text' => 'Next <i class="fas fa-chevron-right"></i>',
                    'type'      => 'list',
                ) );
                ?>
            </div>
            
        <?php 
            wp_reset_postdata();
        else : 
        ?>
            
            <div class="no-posts-found">
                <p>No blog posts found.</p>
            </div>
            
        <?php endif; ?>
        
    </div>
</div>

<?php
get_footer();
