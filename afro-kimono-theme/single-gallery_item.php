<?php
/**
 * Single Gallery Item Template
 */

get_header();
?>

<main id="main" class="site-main">
    <div class="container" style="padding: 4rem 2rem;">
        <?php
        while ( have_posts() ) {
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header">
                    <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
                </header>

                <?php
                if ( has_post_thumbnail() ) {
                    ?>
                    <div style="margin: 2rem 0; text-align: center;">
                        <?php the_post_thumbnail( 'large' ); ?>
                    </div>
                    <?php
                }
                ?>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </article>

            <nav style="margin-top: 3rem; display: flex; justify-content: space-between;">
                <div><?php previous_post_link( '%link', '← ' . esc_html__( 'Previous Image', 'afro-kimono' ) ); ?></div>
                <div><a href="<?php echo esc_url( home_url( '/gallery' ) ); ?>" class="btn"><?php esc_html_e( 'Back to Gallery', 'afro-kimono' ); ?></a></div>
                <div><?php next_post_link( '%link', esc_html__( 'Next Image', 'afro-kimono' ) . ' →' ); ?></div>
            </nav>
            <?php
        }
        ?>
    </div>
</main>

<?php
get_footer();
