<?php
$new_cat = get_field('new_arrivals_category','option');
$manual_products = get_field('new_arrivals_products','option');
?>
<h2 class="section-title" id="new-arrivals">New Arrivals</h2>
<div class="products">
<?php
if( $manual_products && is_array($manual_products) ){
  $selected = array_slice($manual_products, 0, 2);
  foreach($selected as $post){
    setup_postdata($post);
    $price = get_field('price');
    $img = get_the_post_thumbnail_url($post->ID,'product-thumb');
?>
  <div class="product">
    <div class="thumb" style="background-image:url('<?php echo esc_url($img); ?>')"></div>
    <h4><?php the_title(); ?></h4>
    <div class="price"><?php echo $price ? '$'.esc_html($price) : '$0'; ?></div>
  </div>
<?php
  }
  wp_reset_postdata();
} else {
  $args = array('post_type'=>'product','posts_per_page'=>2);
  if($new_cat){ $args['tax_query'] = array(array('taxonomy'=>'product_cat','field'=>'term_id','terms'=>$new_cat)); }
  $q = new WP_Query($args);
  if($q->have_posts()){
    while($q->have_posts()){ $q->the_post();
      $price = get_field('price');
      $img = get_the_post_thumbnail_url(get_the_ID(),'product-thumb');
?>
    <div class="product">
      <div class="thumb" style="background-image:url('<?php echo esc_url($img); ?>')"></div>
      <h4><?php the_title(); ?></h4>
      <div class="price"><?php echo $price ? '$'.esc_html($price) : '$0'; ?></div>
    </div>
<?php
    }
    wp_reset_postdata();
  } else {
    for($i=0;$i<2;$i++){ ?>
      <div class="product"><div class="thumb" style="background:#eee;height:140px;border-radius:8px;"></div><h4>Product title</h4><div class="price">$120</div></div>
<?php } }
}
?>
</div>
