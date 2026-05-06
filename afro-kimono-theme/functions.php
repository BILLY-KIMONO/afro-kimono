<?php
/**
 * Afro-Kimono Theme Functions
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define theme constants
define( 'AFRO_KIMONO_VERSION', '1.0.0' );
define( 'AFRO_KIMONO_DIR', get_template_directory() );
define( 'AFRO_KIMONO_URI', get_template_directory_uri() );

/**
 * Theme Setup
 */
function afro_kimono_setup() {
    // Add theme support
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ) );
    
    // Add WooCommerce support
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    // Register navigation menus
    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', 'afro-kimono' ),
        'footer' => esc_html__( 'Footer Menu', 'afro-kimono' ),
    ) );
}
add_action( 'after_setup_theme', 'afro_kimono_setup' );

/**
 * Enqueue Styles and Scripts
 */
function afro_kimono_enqueue_scripts() {
    // Google Fonts
    wp_enqueue_style( 'google-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap' );
    
    // Font Awesome for icons
    wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css' );
    
    // Main theme stylesheet
    wp_enqueue_style( 'afro-kimono-style', AFRO_KIMONO_URI . '/style.css', array(), AFRO_KIMONO_VERSION );
    
    // Custom scripts
    wp_enqueue_script( 'afro-kimono-script', AFRO_KIMONO_URI . '/js/main.js', array(), AFRO_KIMONO_VERSION, true );
    
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'afro_kimono_enqueue_scripts' );

/**
 * Register Widget Areas
 */
function afro_kimono_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__( 'Primary Sidebar', 'afro-kimono' ),
        'id'            => 'primary-sidebar',
        'description'   => esc_html__( 'Main sidebar for pages and posts', 'afro-kimono' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Widget 1', 'afro-kimono' ),
        'id'            => 'footer-1',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Widget 2', 'afro-kimono' ),
        'id'            => 'footer-2',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Widget 3', 'afro-kimono' ),
        'id'            => 'footer-3',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'afro_kimono_widgets_init' );

/**
 * Custom Post Types
 */
function afro_kimono_register_post_types() {
    // Gallery Custom Post Type
    register_post_type( 'gallery_item', array(
        'labels'             => array(
            'name'          => esc_html__( 'Gallery', 'afro-kimono' ),
            'singular_name' => esc_html__( 'Gallery Item', 'afro-kimono' ),
            'add_new_item'  => esc_html__( 'Add New Gallery Item', 'afro-kimono' ),
        ),
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => array( 'slug' => 'gallery' ),
        'supports'           => array( 'title', 'thumbnail', 'excerpt' ),
        'show_in_rest'       => true,
    ) );

    // Testimonials Custom Post Type
    register_post_type( 'testimonial', array(
        'labels'             => array(
            'name'          => esc_html__( 'Testimonials', 'afro-kimono' ),
            'singular_name' => esc_html__( 'Testimonial', 'afro-kimono' ),
            'add_new_item'  => esc_html__( 'Add New Testimonial', 'afro-kimono' ),
        ),
        'public'             => true,
        'has_archive'        => false,
        'supports'           => array( 'title', 'editor' ),
        'show_in_rest'       => true,
    ) );
}
add_action( 'init', 'afro_kimono_register_post_types' );

/**
 * Register Custom Taxonomies
 */
function afro_kimono_register_taxonomies() {
    // Gallery Category
    register_taxonomy( 'gallery_category', 'gallery_item', array(
        'labels'            => array(
            'name'          => esc_html__( 'Gallery Categories', 'afro-kimono' ),
            'singular_name' => esc_html__( 'Gallery Category', 'afro-kimono' ),
        ),
        'public'            => true,
        'show_in_rest'      => true,
        'rewrite'           => array( 'slug' => 'gallery-category' ),
    ) );

    // Product Category (for custom filtering if not using WooCommerce)
    register_taxonomy( 'product_category_custom', 'product', array(
        'labels'            => array(
            'name'          => esc_html__( 'Product Categories', 'afro-kimono' ),
            'singular_name' => esc_html__( 'Product Category', 'afro-kimono' ),
        ),
        'public'            => true,
        'show_in_rest'      => true,
        'rewrite'           => array( 'slug' => 'product-category-custom' ),
    ) );
}
add_action( 'init', 'afro_kimono_register_taxonomies' );

/**
 * Custom Metabox for Testimonials
 */
function afro_kimono_add_testimonial_metabox() {
    add_meta_box(
        'testimonial_meta',
        esc_html__( 'Testimonial Details', 'afro-kimono' ),
        'afro_kimono_testimonial_metabox_callback',
        'testimonial',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'afro_kimono_add_testimonial_metabox' );

function afro_kimono_testimonial_metabox_callback( $post ) {
    wp_nonce_field( 'afro_kimono_testimonial_meta_nonce', 'testimonial_nonce' );
    
    $author = get_post_meta( $post->ID, '_testimonial_author', true );
    $location = get_post_meta( $post->ID, '_testimonial_location', true );
    ?>
    <p>
        <label for="testimonial_author"><?php esc_html_e( 'Author Name:', 'afro-kimono' ); ?></label>
        <input type="text" id="testimonial_author" name="testimonial_author" value="<?php echo esc_attr( $author ); ?>" style="width: 100%;">
    </p>
    <p>
        <label for="testimonial_location"><?php esc_html_e( 'Location:', 'afro-kimono' ); ?></label>
        <input type="text" id="testimonial_location" name="testimonial_location" value="<?php echo esc_attr( $location ); ?>" style="width: 100%;">
    </p>
    <?php
}

function afro_kimono_save_testimonial_meta( $post_id ) {
    if ( ! isset( $_POST['testimonial_nonce'] ) || ! wp_verify_nonce( $_POST['testimonial_nonce'], 'afro_kimono_testimonial_meta_nonce' ) ) {
        return;
    }

    if ( isset( $_POST['testimonial_author'] ) ) {
        update_post_meta( $post_id, '_testimonial_author', sanitize_text_field( $_POST['testimonial_author'] ) );
    }

    if ( isset( $_POST['testimonial_location'] ) ) {
        update_post_meta( $post_id, '_testimonial_location', sanitize_text_field( $_POST['testimonial_location'] ) );
    }
}
add_action( 'save_post', 'afro_kimono_save_testimonial_meta' );

/**
 * Theme Customizer
 */
function afro_kimono_customize_register( $wp_customize ) {
    // Add theme options section
    $wp_customize->add_section( 'afro_kimono_theme_options', array(
        'title'       => esc_html__( 'Afro-Kimono Options', 'afro-kimono' ),
        'description' => esc_html__( 'Customize your site appearance', 'afro-kimono' ),
    ) );

    // Homepage tagline
    $wp_customize->add_setting( 'afro_kimono_homepage_tagline', array(
        'default'           => 'Handcrafted African Wear Rooted in Heritage and Color.',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'afro_kimono_homepage_tagline', array(
        'label'       => esc_html__( 'Homepage Tagline', 'afro-kimono' ),
        'section'     => 'afro_kimono_theme_options',
        'type'        => 'textarea',
    ) );

    // Founder Name
    $wp_customize->add_setting( 'afro_kimono_founder_name', array(
        'default'           => 'Billy Kimono',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'afro_kimono_founder_name', array(
        'label'       => esc_html__( 'Founder Name', 'afro-kimono' ),
        'section'     => 'afro_kimono_theme_options',
        'type'        => 'text',
    ) );

    // WhatsApp Number
    $wp_customize->add_setting( 'afro_kimono_whatsapp', array(
        'default'           => '+254 758 415 360',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'afro_kimono_whatsapp', array(
        'label'       => esc_html__( 'WhatsApp Number', 'afro-kimono' ),
        'section'     => 'afro_kimono_theme_options',
        'type'        => 'text',
    ) );

    // Instagram Handle
    $wp_customize->add_setting( 'afro_kimono_instagram', array(
        'default'           => 'Afro‑Kimono',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'afro_kimono_instagram', array(
        'label'       => esc_html__( 'Instagram Handle', 'afro-kimono' ),
        'section'     => 'afro_kimono_theme_options',
        'type'        => 'text',
    ) );

    // Facebook Page
    $wp_customize->add_setting( 'afro_kimono_facebook', array(
        'default'           => 'Afro‑Kimono',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'afro_kimono_facebook', array(
        'label'       => esc_html__( 'Facebook Page', 'afro-kimono' ),
        'section'     => 'afro_kimono_theme_options',
        'type'        => 'text',
    ) );

    // TikTok Handle
    $wp_customize->add_setting( 'afro_kimono_tiktok', array(
        'default'           => 'Afro‑Kimono',
        'sanitize_callback' => 'sanitize_text_field',
    ) );

    $wp_customize->add_control( 'afro_kimono_tiktok', array(
        'label'       => esc_html__( 'TikTok Handle', 'afro-kimono' ),
        'section'     => 'afro_kimono_theme_options',
        'type'        => 'text',
    ) );
}
add_action( 'customize_register', 'afro_kimono_customize_register' );

/**
 * Helper Functions
 */

/**
 * Get theme option with fallback
 */
function afro_kimono_get_option( $option_name, $default = '' ) {
    return get_theme_mod( $option_name, $default );
}

/**
 * Display testimonials carousel
 */
function afro_kimono_display_testimonials() {
    $testimonials = new WP_Query( array(
        'post_type'      => 'testimonial',
        'posts_per_page' => -1,
    ) );

    if ( $testimonials->have_posts() ) {
        echo '<div class="testimonials-carousel">';
        while ( $testimonials->have_posts() ) {
            $testimonials->the_post();
            $author = get_post_meta( get_the_ID(), '_testimonial_author', true );
            $location = get_post_meta( get_the_ID(), '_testimonial_location', true );
            ?>
            <div class="testimonial-card">
                <p><?php the_content(); ?></p>
                <div class="testimonial-author">— <?php echo esc_html( $author ); ?></div>
                <div class="testimonial-location"><?php echo esc_html( $location ); ?></div>
            </div>
            <?php
        }
        echo '</div>';
        wp_reset_postdata();
    }
}

/**
 * Get social media links
 */
function afro_kimono_get_social_links() {
    return array(
        'whatsapp' => array(
            'url'  => 'https://wa.me/' . preg_replace( '/\D/', '', afro_kimono_get_option( 'afro_kimono_whatsapp' ) ),
            'icon' => 'fab fa-whatsapp',
        ),
        'instagram' => array(
            'url'  => 'https://instagram.com/' . afro_kimono_get_option( 'afro_kimono_instagram' ),
            'icon' => 'fab fa-instagram',
        ),
        'facebook' => array(
            'url'  => 'https://facebook.com/' . afro_kimono_get_option( 'afro_kimono_facebook' ),
            'icon' => 'fab fa-facebook',
        ),
        'tiktok' => array(
            'url'  => 'https://tiktok.com/@' . afro_kimono_get_option( 'afro_kimono_tiktok' ),
            'icon' => 'fab fa-tiktok',
        ),
    );
}
