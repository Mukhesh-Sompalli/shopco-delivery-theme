<?php
/* compact product template (mobile) */
global $post;
$price = get_field('price',$post->ID);
$orig = get_field('original_price',$post->ID);
$rating = get_field('rating',$post->ID);
$gallery = get_field('gallery',$post->ID);
$colors = get_field('product_colors',$post->ID);
$sizes = get_field('product_sizes',$post->ID);
get_header();
?>
<main style="padding:14px;">
  <div style="background:#f7f7f7;border-radius:12px;padding:18px;text-align:center;">
    <?php $main = $gallery && count($gallery) ? $gallery[0]['sizes']['product-thumb'] : get_the_post_thumbnail_url($post->ID,'product-thumb'); ?>
    <div style="height:320px;background-image:url('<?php echo esc_url($main); ?>');background-size:contain;background-repeat:no-repeat;"></div>
  </div>
  <h2 style="font-size:20px;margin:14px 0 6px;"><?php the_title(); ?></h2>
  <div style="display:flex;align-items:center;gap:8px;margin-bottom:10px;">
    <?php for($i=0;$i<5;$i++){ echo ($i < intval($rating)) ? '★' : '☆'; } ?>
    <small style="color:#666"> <?php echo $rating ? esc_html($rating).'/5' : '0/5'; ?></small>
  </div>
  <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
    <div style="font-weight:800;font-size:18px;"><?php echo $price ? '$'.esc_html($price) : '$0'; ?></div>
    <?php if($orig): ?><div style="text-decoration:line-through;color:#888"><?php echo '$'.esc_html($orig); ?></div><?php endif; ?>
  </div>
  <p style="color:#555"><?php echo get_field('short_description') ? esc_html(get_field('short_description')) : get_the_excerpt(); ?></p>
  <?php if($colors): ?><div style="margin-top:12px;"><div style="font-weight:700;margin-bottom:8px;">Color</div><div style="display:flex;gap:8px;"><?php foreach($colors as $c){ ?><div style="width:36px;height:36px;border-radius:50%;background:<?php echo esc_attr($c['color_hex'] ?? '#ddd'); ?>;border:2px solid #fff;"></div><?php } ?></div></div><?php endif; ?>
  <?php if($sizes): ?><div style="margin-top:12px;"><div style="font-weight:700;margin-bottom:8px;">Size</div><div style="display:flex;gap:8px;flex-wrap:wrap;"><?php foreach($sizes as $s){ ?><button style="padding:8px 12px;border-radius:12px;border:1px solid #ddd;"><?php echo esc_html($s['size_label']); ?></button><?php } ?></div></div><?php endif; ?>
  <div style="display:flex;align-items:center;gap:12px;margin-top:18px;">
    <div class="qty" style="display:flex;align-items:center;gap:8px;">
      <button class="qty-minus" style="padding:6px;border-radius:6px;border:1px solid #ddd;">−</button>
      <input type="number" value="1" min="1" style="width:56px;padding:6px;border:1px solid #eee;border-radius:6px;text-align:center;">
      <button class="qty-plus" style="padding:6px;border-radius:6px;border:1px solid #ddd;">+</button>
    </div>
    <button style="flex:1;background:#000;color:#fff;padding:12px;border-radius:999px;border:none;">Add to Cart</button>
  </div>
  <div style="margin-top:22px;">
    <h3 style="margin-bottom:8px;">Product Details</h3>
    <div><?php the_content(); ?></div>
  </div>
</main>
<?php get_footer(); ?>
