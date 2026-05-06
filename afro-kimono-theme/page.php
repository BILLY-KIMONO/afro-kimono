<?php
/**
 * Page Template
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
                    the_post_thumbnail( 'large' );
                }
                ?>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </article>
            <?php
        }
        ?>
    </div>
</main>

<?php
get_footer();
