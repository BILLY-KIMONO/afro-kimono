<?php
/**
 * Footer Template
 */
?>
    <footer id="colophon" class="site-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-widget">
                    <h3><?php esc_html_e( 'About Afro-Kimono', 'afro-kimono' ); ?></h3>
                    <p><?php esc_html_e( 'At Afro-Kimono, we celebrate Africa\'s vibrant culture through handcrafted kimono wear. Each piece honors tradition while embracing modern elegance.', 'afro-kimono' ); ?></p>
                </div>

                <div class="footer-widget">
                    <h3><?php esc_html_e( 'Quick Links', 'afro-kimono' ); ?></h3>
                    <ul>
                        <li><a href="<?php echo esc_url( home_url( '/shop' ) ); ?>"><?php esc_html_e( 'Shop', 'afro-kimono' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/gallery' ) ); ?>"><?php esc_html_e( 'Gallery', 'afro-kimono' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/blog' ) ); ?>"><?php esc_html_e( 'Blog', 'afro-kimono' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php esc_html_e( 'Contact', 'afro-kimono' ); ?></a></li>
                    </ul>
                </div>

                <div class="footer-widget">
                    <h3><?php esc_html_e( 'Contact Us', 'afro-kimono' ); ?></h3>
                    <p>
                        <a href="https://wa.me/<?php echo esc_attr( preg_replace( '/\D/', '', afro_kimono_get_option( 'afro_kimono_whatsapp' ) ) ); ?>">
                            <?php echo esc_html( afro_kimono_get_option( 'afro_kimono_whatsapp', '+254 758 415 360' ) ); ?>
                        </a>
                    </p>
                </div>

                <div class="footer-widget">
                    <h3><?php esc_html_e( 'Follow Us', 'afro-kimono' ); ?></h3>
                    <div class="social-links">
                        <?php
                        $social_links = afro_kimono_get_social_links();
                        foreach ( $social_links as $platform => $link ) {
                            if ( $link['url'] ) {
                                printf(
                                    '<a href="%s" class="social-link" target="_blank" rel="noopener noreferrer"><i class="%s"></i></a>',
                                    esc_url( $link['url'] ),
                                    esc_attr( $link['icon'] )
                                );
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'afro-kimono' ); ?></p>
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>
