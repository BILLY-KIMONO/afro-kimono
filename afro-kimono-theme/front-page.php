<?php
/**
 * Front Page Template
 */

get_header();
?>

<main id="main" class="site-main">
    <!-- Hero Banner Section -->
    <section class="hero-banner">
        <h1><?php esc_html_e( 'Afro‑Kimono', 'afro-kimono' ); ?></h1>
        <p class="tagline"><?php echo esc_html( afro_kimono_get_option( 'afro_kimono_homepage_tagline', 'Handcrafted African Wear Rooted in Heritage and Color.' ) ); ?></p>
        <div class="hero-cta">
            <a href="<?php echo esc_url( home_url( '/shop' ) ); ?>" class="btn"><?php esc_html_e( 'Shop Now', 'afro-kimono' ); ?></a>
            <a href="<?php echo esc_url( home_url( '/#about' ) ); ?>" class="btn btn-secondary"><?php esc_html_e( 'Learn More', 'afro-kimono' ); ?></a>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-section">
        <div class="container">
            <div class="about-content">
                <div>
                    <img src="<?php echo esc_url( AFRO_KIMONO_URI . '/images/placeholder-about.jpg' ); ?>" alt="<?php esc_attr_e( 'About Afro-Kimono', 'afro-kimono' ); ?>">
                </div>
                <div class="about-text">
                    <h2><?php esc_html_e( 'Our Story', 'afro-kimono' ); ?></h2>
                    <p><?php esc_html_e( 'At Afro‑Kimono, we celebrate Africa\'s vibrant culture through handcrafted kimono wear infused with authentic African colors, patterns, and heritage. Each piece is designed to honor tradition while embracing modern elegance — a statement of pride, artistry, and identity.', 'afro-kimono' ); ?></p>
                    <p><?php printf( esc_html__( 'Founded by %s, our brand connects African craftsmanship with global fashion, bringing the richness of our heritage to the world.', 'afro-kimono' ), esc_html( afro_kimono_get_option( 'afro_kimono_founder_name', 'Billy Kimono' ) ) ); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="container">
            <h2><?php esc_html_e( 'What Our Customers Say', 'afro-kimono' ); ?></h2>
            <?php afro_kimono_display_testimonials(); ?>
        </div>
    </section>

    <!-- Shop Section (WooCommerce) -->
    <?php
    if ( class_exists( 'WooCommerce' ) ) {
        ?>
        <section class="shop-section">
            <div class="container">
                <div class="shop-header">
                    <h2><?php esc_html_e( 'Featured Products', 'afro-kimono' ); ?></h2>
                    <p><?php esc_html_e( 'Discover our latest handcrafted collections', 'afro-kimono' ); ?></p>
                </div>
                <?php
                echo do_shortcode( '[products limit="8" columns="4" orderby="date" order="DESC"]' );
                ?>
                <div style="text-align: center; margin-top: 2rem;">
                    <a href="<?php echo esc_url( home_url( '/shop' ) ); ?>" class="btn"><?php esc_html_e( 'View All Products', 'afro-kimono' ); ?></a>
                </div>
            </div>
        </section>
        <?php
    }
    ?>

    <!-- Gallery Section -->
    <section class="gallery-section">
        <div class="container">
            <h2 style="text-align: center; margin-bottom: 2rem;"><?php esc_html_e( 'Gallery', 'afro-kimono' ); ?></h2>
            <div class="gallery-grid">
                <?php
                $gallery_items = new WP_Query( array(
                    'post_type'      => 'gallery_item',
                    'posts_per_page' => 6,
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                ) );

                if ( $gallery_items->have_posts() ) {
                    while ( $gallery_items->have_posts() ) {
                        $gallery_items->the_post();
                        if ( has_post_thumbnail() ) {
                            ?>
                            <div class="gallery-item">
                                <?php the_post_thumbnail( 'medium' ); ?>
                                <div class="gallery-overlay">
                                    <a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                            <?php
                        }
                    }
                    wp_reset_postdata();
                } else {
                    echo '<p>' . esc_html__( 'No gallery items found.', 'afro-kimono' ) . '</p>';
                }
                ?>
            </div>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="<?php echo esc_url( home_url( '/gallery' ) ); ?>" class="btn"><?php esc_html_e( 'View Full Gallery', 'afro-kimono' ); ?></a>
            </div>
        </div>
    </section>

    <!-- Blog Section -->
    <section class="blog-section">
        <div class="container">
            <h2 style="text-align: center; margin-bottom: 2rem;"><?php esc_html_e( 'Latest Articles', 'afro-kimono' ); ?></h2>
            <div class="blog-grid">
                <?php
                $blog_posts = new WP_Query( array(
                    'post_type'      => 'post',
                    'posts_per_page' => 3,
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                ) );

                if ( $blog_posts->have_posts() ) {
                    while ( $blog_posts->have_posts() ) {
                        $blog_posts->the_post();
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
                    wp_reset_postdata();
                } else {
                    echo '<p>' . esc_html__( 'No blog posts found.', 'afro-kimono' ) . '</p>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter-section">
        <div class="container">
            <div class="newsletter-content">
                <h2><?php esc_html_e( 'Subscribe to Our Newsletter', 'afro-kimono' ); ?></h2>
                <p><?php esc_html_e( 'Get exclusive updates, new collections, and heritage stories delivered to your inbox.', 'afro-kimono' ); ?></p>
                
                <?php
                // Simple newsletter form (you can integrate with MailChimp, ConvertKit, etc.)
                ?>
                <form class="newsletter-form" method="post">
                    <input type="email" name="newsletter_email" placeholder="<?php esc_attr_e( 'Enter your email', 'afro-kimono' ); ?>" required>
                    <button type="submit" name="subscribe"><?php esc_html_e( 'Subscribe', 'afro-kimono' ); ?></button>
                </form>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <h2 style="text-align: center;"><?php esc_html_e( 'Get In Touch', 'afro-kimono' ); ?></h2>
            <div class="contact-grid">
                <div class="contact-info">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <h3><?php esc_html_e( 'WhatsApp/Call', 'afro-kimono' ); ?></h3>
                            <a href="https://wa.me/<?php echo esc_attr( preg_replace( '/\D/', '', afro_kimono_get_option( 'afro_kimono_whatsapp' ) ) ); ?>">
                                <?php echo esc_html( afro_kimono_get_option( 'afro_kimono_whatsapp', '+254 758 415 360' ) ); ?>
                            </a>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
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
                </div>

                <div class="contact-form">
                    <h3><?php esc_html_e( 'Send Us a Message', 'afro-kimono' ); ?></h3>
                    <?php
                    // Contact form shortcode (use Contact Form 7 or similar plugin)
                    if ( shortcode_exists( 'contact-form-7' ) ) {
                        echo do_shortcode( '[contact-form-7]' );
                    } else {
                        ?>
                        <form method="post">
                            <input type="text" name="contact_name" placeholder="<?php esc_attr_e( 'Your Name', 'afro-kimono' ); ?>" required>
                            <input type="email" name="contact_email" placeholder="<?php esc_attr_e( 'Your Email', 'afro-kimono' ); ?>" required>
                            <textarea name="contact_message" placeholder="<?php esc_attr_e( 'Your Message', 'afro-kimono' ); ?>" required></textarea>
                            <button type="submit"><?php esc_html_e( 'Send Message', 'afro-kimono' ); ?></button>
                        </form>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();
