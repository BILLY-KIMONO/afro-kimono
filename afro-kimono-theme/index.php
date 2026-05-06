<?php
/**
 * Main Template File
 */

get_header();
?>

<main id="main" class="site-main">
    <div class="container">
        <?php
        if ( have_posts() ) {
            while ( have_posts() ) {
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="entry-header">
                        <?php
                        if ( is_singular() ) {
                            the_title( '<h1 class="entry-title">', '</h1>' );
                        } else {
                            the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
                        }

                        if ( 'post' === get_post_type() ) {
                            ?>
                            <div class="entry-meta">
                                <?php
                                printf(
                                    esc_html__( 'Posted on %s', 'afro-kimono' ),
                                    '<time datetime="' . esc_attr( get_the_date( 'c' ) ) . '">' . esc_html( get_the_date() ) . '</time>'
                                );
                                ?>
                            </div>
                            <?php
                        }
                        ?>
                    </header>

                    <?php
                    if ( has_post_thumbnail() ) {
                        the_post_thumbnail( 'large' );
                    }
                    ?>

                    <div class="entry-content">
                        <?php
                        if ( is_singular() ) {
                            the_content();
                        } else {
                            the_excerpt();
                            ?>
                            <a href="<?php the_permalink(); ?>" class="read-more-link"><?php esc_html_e( 'Read More', 'afro-kimono' ); ?></a>
                            <?php
                        }
                        ?>
                    </div>
                </article>
                <?php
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
