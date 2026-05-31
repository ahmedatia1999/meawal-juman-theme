<?php
/**
 * Enqueue scripts and styles
 */
 
 if ( ! function_exists( 'theme_scripts' ) ) {
    function theme_scripts() {
        // Enqueue jQuery
        wp_enqueue_script( 'jquery' );

        // Enqueue Bootstrap CSS file
        wp_enqueue_style( 'bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' );

        // Enqueue Bootstrap JS file
        wp_enqueue_script( 'bootstrap-js', 'https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js', array( 'jquery' ), '5.3.2', true );

        // Enqueue Font Awesome CSS file
        wp_enqueue_style( 'fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css' );


        // wp_enqueue_style('all-min', THEME_URL . '/assets/css/all.min.css', array(), null);

        // Enqueue Owl Carousel CSS files
        // wp_enqueue_style('owl-carousel', THEME_URL . '/assets/css/owl.carousel.min.css', array(), null);
        // wp_enqueue_style('owl-theme-default', THEME_URL . '/assets/css/owl.theme.default.min.css', array('owl-carousel'), null);

        // Enqueue Swiper CSS file
        wp_enqueue_style('swiper-bundle', THEME_URL . '/assets/css/swiper-bundle.min.css', array(), null);

        // Enqueue Animate CSS file
        wp_enqueue_style('animate', THEME_URL . '/assets/css/animate.css', array(), null);

        // Enqueue main stylesheet
        wp_enqueue_style( 'juman-style', get_template_directory_uri() . '/assets/css/style.css', array(), mt_rand() );
        wp_enqueue_style( 'donate-style', get_template_directory_uri() . '/assets/css/style-donate.css', array(), mt_rand() );
        wp_enqueue_style( 'juman-responsive', get_template_directory_uri() . '/assets/css/responsive.css', array(), mt_rand() );
        wp_enqueue_style( 'tom-select-style', 'https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css', array(), '2.3.1' );
        
        
        // Enqueue Leaflet CSS and JS files
        wp_enqueue_style('leaflet-css', 'https://unpkg.com/leaflet/dist/leaflet.css', array(), '1.7.1');
        wp_enqueue_script('leaflet-js', 'https://unpkg.com/leaflet/dist/leaflet.js', array(), '1.7.1', true);

        // remove swiper-css style
        wp_dequeue_style('swiper-css');

        // Enqueue main script file
        wp_enqueue_script( 'juman-script', get_template_directory_uri() . '/assets/js/script.js', array( 'jquery' ), mt_rand(), true );
        wp_enqueue_script( 'donate-script', get_template_directory_uri() . '/assets/js/script-donate.js', array( 'jquery' ), mt_rand(), true );
        wp_enqueue_script( 'swiper-script', get_template_directory_uri() . '/assets/js/swiper-bundle.min.js', array( 'jquery' ), mt_rand(), true );

        // Localize the script with new data
        wp_localize_script('juman-script', 'juman', array(
            'home_url' => esc_url(home_url('/')),
            'theme_url' => esc_url(THEME_URL),
            'ajaxurl' => admin_url('admin-ajax.php'),
            'device' => wp_is_mobile() ? 'mobile' : 'desktop',
        ));
        wp_enqueue_script( 'tom-select-complete', 'https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js', array( 'jquery' ), '2.3.1', true );

    }
}

// add action to enqueue scripts and styles in the last position
add_action( 'wp_enqueue_scripts', 'theme_scripts', 9999999 );

