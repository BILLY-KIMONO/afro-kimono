<?php
/**
 * 404 Page Template
 */

get_header();
?>

<main id="main" class="site-main">
    <div class="container" style="text-align: center; padding: 6rem 2rem;">
        <h1 style="font-size: 4rem; color: var(--primary-gold); margin-bottom: 1rem;">404</h1>
        <h2><?php esc_html_e( 'Page Not Found', 'afro-kimono' ); ?></h2>
        <p><?php esc_html_e( 'Sorry, the page you are looking for does not exist. It might have been moved or deleted.', 'afro-kimono' ); ?></p>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn" style="margin-top: 2rem;"><?php esc_html_e( 'Go Back Home', 'afro-kimono' ); ?></a>
    </div>
</main>

<?php
get_footer();
