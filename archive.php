<?php
/**
 * The main template file.
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package testing
 */

/*
Template Name: blog
*/

get_header(); ?>

 
<div id="primary" class="content-area">
<style>
 
.container.post-category article {
    margin: 20px 0;
    border-bottom: 1px dashed #ccc;
    padding: 20px 0;
}

.container.post-category article h2 {
	font-size:30px;
}

@media only screen and (max-width:767px) {
	.container.post-category article h2 {
		font-size:25px;	
	}
}
</style>

    <main id="main" class="site-main" role="main">
	<section class="section blog-categories">
        <div class="container post-category">
		<div class="section-header align-center">
			<h2 class="section-header" data-text="Posts CATEGORIES">Posts <span>CATEGORIES</span></h2>
		</div>
        <?php
        // Safer than query_posts()
        $paged = ( get_query_var('paged') ) ? get_query_var('paged') : 1;
        $args = array(
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'posts_per_page' => 10,
            'paged'          => $paged,
        );
        $blog_query = new WP_Query( $args );

        if ( $blog_query->have_posts() ) :
            while ( $blog_query->have_posts() ) : $blog_query->the_post(); ?>

                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <h2 class="entry-title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h2>

                    <div class="entry-meta">
                        <span class="posted-on"><?php echo get_the_date(); ?></span>
                    </div>

                    <div class="entry-summary">
                        <?php the_excerpt(); ?>
                    </div>
                </article>

            <?php endwhile; ?>

            <div class="pagination">
                <?php
                echo paginate_links( array(
                    'total'   => $blog_query->max_num_pages,
                    'current' => $paged,
                ) );
                ?>
            </div>

        <?php else : ?>

            <p><?php esc_html_e( 'No posts found.', 'testing' ); ?></p>

        <?php endif;
        wp_reset_postdata(); ?>

        </div><!-- .container -->
		</section>
    </main>
</div>

<?php get_footer(); ?>