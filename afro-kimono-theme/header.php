<?php
/**
 * Header Template
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header id="masthead" class="site-header">
        <div class="container">
            <div class="site-branding">
                <?php
                if ( has_custom_logo() ) {
                    the_custom_logo();
                }
                ?>
                <div>
                    <p class="site-title">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                            <?php bloginfo( 'name' ); ?>
                        </a>
                    </p>
                    <p class="site-description"><?php bloginfo( 'description' ); ?></p>
                </div>
            </div>

            <nav id="site-navigation" class="main-navigation">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'menu_id'        => 'primary-menu',
                    'fallback_cb'    => function() {
                        echo '<ul>';
                        echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">Home</a></li>';
                        echo '<li><a href="' . esc_url( home_url( '/shop' ) ) . '">Shop</a></li>';
                        echo '<li><a href="' . esc_url( home_url( '/gallery' ) ) . '">Gallery</a></li>';
                        echo '<li><a href="' . esc_url( home_url( '/blog' ) ) . '">Blog</a></li>';
                        echo '<li><a href="' . esc_url( home_url( '/contact' ) ) . '">Contact</a></li>';
                        echo '</ul>';
                    }
                ) );
                ?>
            </nav>
        </div>
    </header>
