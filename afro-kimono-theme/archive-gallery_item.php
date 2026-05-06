<?php
/**
 * Gallery Archive Template
 */

get_header();
?>

<main id="main" class="site-main">
    <header class="archive-header" style="background-color: var(--accent-cream); padding: 3rem 2rem; margin-bottom: 2rem;">
        <div class="container">
            <h1 class="archive-title"><?php esc_html_e( 'Gallery', 'afro-kimono' ); ?></h1>
            <p><?php esc_html_e( 'Explore our beautiful collection of Afro-Kimono wear in action.', 'afro-kimono' ); ?></p>
        </div>
    </header>

    <div class="container" style="padding: 2rem;">
        <?php
        if ( have_posts() ) {
            ?>
            <div class="gallery-grid" style="grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));">
                <?php
                while ( have_posts() ) {
                    the_post();
                    if ( has_post_thumbnail() ) {
                        ?>
                        <div class="gallery-item">
                            <?php the_post_thumbnail( 'large' ); ?>
                            <div class="gallery-overlay">
                                <a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                        <?php
                    }
                }
                ?>
            </div>

            <?php
            the_posts_pagination();
        } else {
            ?>
            <p><?php esc_html_e( 'No gallery items found.', 'afro-kimono' ); ?></p>
            <?php
        }
        ?>
    </div>
</main>

<?php
get_footer();
