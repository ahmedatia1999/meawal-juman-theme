<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <link rel="preload" href="<?php echo THEME_URL;?>/assets/fonts/18-Khebrat-Musamim-Regular.ttf" as="font" type="font/ttf" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Kufi+Arabic:wght@100..900&display=swap" rel="stylesheet">
    <?php wp_head(); ?>

    <!--[if lt IE 9]><script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script><![endif]-->
    <!--[if lt IE 9]><script src="js/respond.js"></script><![endif]-->

</head>


<?php

function add_language_class_to_body( $classes ) {
    $current_lang = substr( get_locale(), 0, 2 );

    // Add language class to body
    if( $current_lang == 'ar' ) {
        $classes[] = 'ar'; // Arabic
    } else {
        $classes[] = 'en'; // English or other languages
    }
    
    return $classes;
}
add_filter( 'body_class', 'add_language_class_to_body' );

?>
<body <?php body_class(); ?>>

    <div class="main-wrapper">
  
    <header id="header">
<?php



if(is_front_page()){
    $header_slug = 'header';
} else {
    $header_slug = 'header';
}

$header_query = new WP_Query(array(
    'post_type'         => 'header',
    'posts_per_page'    => 1,
    'name'              => $header_slug,
));

if ($header_query->have_posts()) {
    while ($header_query->have_posts()) : $header_query->the_post();
        the_content();
    endwhile;
    wp_reset_postdata();
}


?>

</header>
<div id="content">
