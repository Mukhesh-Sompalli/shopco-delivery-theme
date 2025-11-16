<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<div class="site">
  <div class="announcement">
    <?php echo esc_html( get_field('announcement_text','option') ?: 'Sign up and get 20% off your first order.' ); ?>
  </div>
  <header class="header" role="banner">
    <div class="logo"><?php $logo = get_field('site_logo','option'); if($logo){ echo '<img src="'.esc_url($logo['sizes']['thumbnail']).'" alt="'.esc_attr($logo['alt']).'" style="height:30px">'; } else { echo '<span>SHOP.CO</span>'; } ?></div>
    <div class="icons">
      <?php get_search_form(); ?>
      <a href="#">🛒</a>
    </div>
  </header>
