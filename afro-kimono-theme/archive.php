<?php
/**
 * Archive Template
 */

get_header();
?>

<main id="main" class="site-main">
    <header class="archive-header" style="background-color: var(--accent-cream); padding: 3rem 2rem; margin-bottom: 2rem;">
        <div class="container">
            <?php
            the_archive_title( '<h1 class="archive-title">', '</h1>' );
            the_archive_description( '<div class="archive-description">', '</div>' );
            ?>
        </div>
    </header>

    <div class="container">
        <?php
        if ( have_posts() ) {
            // Check if it's a product archive
            if ( is_post_type_archive( 'product' ) || is_product_taxonomy() ) {
                woocommerce_output_all_notices();

                do_action( 'woocommerce_archive_description' );

                if ( woocommerce_product_loop() ) {
                    do_action( 'woocommerce_before_shop_loop' );

                    woocommerce_product_loop_start();

                    while ( have_posts() ) {
                        the_post();
                        do_action( 'woocommerce_shop_loop' );
                        wc_get_template_part( 'content', 'product' );
                    }

                    woocommerce_product_loop_end();
                    do_action( 'woocommerce_after_shop_loop' );
                } else {
                    do_action( 'woocommerce_no_products_found' );
                }
            } else {
                // Regular posts archive
                echo '<div class="blog-grid">';

                while ( have_posts() ) {
                    the_post();
                    ?>
                    <article class="blog-post-card">
                        <?php
                        if ( has_post_thumbnail() ) {
                            the_post_thumbnail( 'medium', array( 'class' => 'blog-post-image' ) );
                        }
                        ?>
                        <div class="blog-post-content">
                            <div class="blog-post-meta">
                                <?php
                                printf(
                                    esc_html__( 'Posted on %s', 'afro-kimono' ),
                                    '<time datetime="' . esc_attr( get_the_date( 'c' ) ) . '">' . esc_html( get_the_date() ) . '</time>'
                                );
                                ?>
                            </div>
                            <h3 class="blog-post-title"><?php the_title(); ?></h3>
                            <p class="blog-post-excerpt"><?php echo wp_trim_words( get_the_excerpt(), 20 ); ?></p>
                            <a href="<?php the_permalink(); ?>" class="read-more-link"><?php esc_html_e( 'Read More', 'afro-kimono' ); ?></a>
                        </div>
                    </article>
                    <?php
                }

                echo '</div>';
            }

            the_posts_pagination();
        } else {
            ?>
            <p><?php esc_html_e( 'No posts found.', 'afro-kimono' ); ?></p>
            <?php
        }
        ?>
    </div>
</main>

<?php
get_footer();
