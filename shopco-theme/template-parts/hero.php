<?php
$hero_image = get_field('hero_image','option');
$hero_heading = get_field('hero_heading','option');
$hero_sub = get_field('hero_subheading','option');
$hero_btn_text = get_field('hero_button_text','option');
$hero_btn_link = get_field('hero_button_link','option');
?>
<section class="hero">
  <div class="hero-left">
    <h1><?php echo esc_html($hero_heading ?: 'Find clothes that matches your style'); ?></h1>
    <p><?php echo esc_html($hero_sub ?: 'Browse our curated collection.'); ?></p>
    <?php if($hero_btn_text && $hero_btn_link): ?>
      <a class="btn" href="<?php echo esc_url($hero_btn_link); ?>"><?php echo esc_html($hero_btn_text); ?></a>
    <?php else: ?>
      <a class="btn" href="#new-arrivals">Shop Now</a>
    <?php endif; ?>
  </div>
  <div class="hero-img" style="background-image:url('<?php echo $hero_image ? esc_url($hero_image['sizes']['hero-thumb']) : get_template_directory_uri().'/assets/images/placeholder-hero.jpg'; ?>')"></div>
</section>
