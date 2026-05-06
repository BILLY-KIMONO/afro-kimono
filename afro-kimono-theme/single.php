<?php
/**
 * Single Post Template
 */

get_header();
?>

<main id="main" class="site-main">
    <div class="container" style="max-width: 800px; padding: 4rem 2rem;">
        <?php
        while ( have_posts() ) {
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header">
                    <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
                    <div class="entry-meta">
                        <?php
                        printf(
                            esc_html__( 'Posted on %s by %s', 'afro-kimono' ),
                            '<time datetime="' . esc_attr( get_the_date( 'c' ) ) . '">' . esc_html( get_the_date() ) . '</time>',
                            '<span class="author">' . esc_html( get_the_author() ) . '</span>'
                        );
                        ?>
                    </div>
                </header>

                <?php
                if ( has_post_thumbnail() ) {
                    the_post_thumbnail( 'large' );
                }
                ?>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>

                <?php
                wp_link_pages( array(
                    'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'afro-kimono' ),
                    'after'  => '</div>',
                ) );
                ?>
            </article>

            <?php
            if ( comments_open() || get_comments_number() ) {
                comments_template();
            }
        }
        ?>

        <nav style="margin-top: 3rem;">
            <div style="display: flex; justify-content: space-between; gap: 1rem;">
                <div><?php previous_post_link( '%link', '← ' . esc_html__( 'Previous Post', 'afro-kimono' ) ); ?></div>
                <div><?php next_post_link( '%link', esc_html__( 'Next Post', 'afro-kimono' ) . ' →' ); ?></div>
            </div>
        </nav>
    </div>
</main>

<?php
get_footer();
