<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/* Enqueue styles and scripts */
add_action('wp_enqueue_scripts','shopco_enqueue_assets');
function shopco_enqueue_assets(){
    wp_enqueue_style('shopco-style', get_template_directory_uri() . '/assets/css/style.css', [], filemtime( get_template_directory() . '/assets/css/style.css' ));
    wp_enqueue_script('shopco-product', get_template_directory_uri().'/assets/js/product.js', array('jquery'), '1.0', true);
}

/* Theme supports */
add_theme_support('post-thumbnails');
add_theme_support('title-tag');

/* Register Product CPT */
add_action('init','shopco_register_product_cpt');
function shopco_register_product_cpt(){
    $labels = array('name'=>'Products','singular_name'=>'Product');
    $args = array(
        'labels'=>$labels,
        'public'=>true,
        'has_archive'=>true,
        'show_in_rest'=>true,
        'supports'=>array('title','editor','thumbnail','excerpt'),
        'menu_icon'=>'dashicons-cart',
    );
    register_post_type('product',$args);
}

/* Product categories taxonomy */
add_action('init','shopco_register_product_taxonomy');
function shopco_register_product_taxonomy(){
    register_taxonomy('product_cat', array('product'), array(
        'hierarchical' => true,
        'labels' => array('name'=>'Product Categories','singular_name'=>'Product Category'),
        'show_in_rest' => true,
        'rewrite' => array('slug'=>'product-category'),
    ));
}

/* ACF Options Page (if ACF Pro installed) */
if( function_exists('acf_add_options_page') ){
    acf_add_options_page(array(
        'page_title'=>'Homepage Settings',
        'menu_title'=>'Homepage Settings',
        'menu_slug'=>'homepage-settings',
        'capability'=>'edit_posts',
        'redirect'=>false
    ));
}
