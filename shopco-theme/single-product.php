<?php
get_header();
if( wp_is_mobile() ){ get_template_part('template-parts/product','compact'); return; }
global $post;
$price = get_field('price',$post->ID);
$orig = get_field('original_price',$post->ID);
$rating = get_field('rating',$post->ID);
$badge = get_field('product_badge',$post->ID);
$gallery = get_field('gallery',$post->ID);
$short = get_field('short_description',$post->ID);
$colors = get_field('product_colors',$post->ID);
$sizes = get_field('product_sizes',$post->ID);
?>
<main style="padding:16px;">
  <div style="display:flex;gap:20px;flex-wrap:wrap;">
    <div style="flex:0 0 48%; min-width:260px;">
      <div style="background:#f7f7f7;border-radius:12px;padding:16px;">
        <?php $main_img = $gallery && count($gallery)>0 ? $gallery[0]['sizes']['product-thumb'] : get_the_post_thumbnail_url($post->ID,'product-thumb'); ?>
        <div style="height:340px;background-image:url('<?php echo esc_url($main_img); ?>'); background-size:contain; background-repeat:no-repeat; background-position:center; border-radius:10px;"></div>
      </div>
    </div>
    <div style="flex:1;min-width:260px;">
      <h1 style="font-size:20px;margin:0 0 8px;"><?php the_title(); ?></h1>
      <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px;">
        <div><?php $stars = intval($rating); for($i=0;$i<5;$i++){ echo $i < $stars ? '★' : '☆'; } echo ' <small style="color:#666">('.($rating ? esc_html($rating).'/5' : '0/5').')</small>'; ?></div>
      </div>
      <div style="margin-bottom:12px;">
        <span style="font-weight:800;font-size:20px;"><?php echo $price ? '$'.esc_html($price) : '$0'; ?></span>
        <?php if($orig): ?><span style="text-decoration:line-through;margin-left:8px;color:#888"><?php echo '$'.esc_html($orig); ?></span><?php endif; ?>
        <?php if($badge): ?><span style="background:#ffecec;color:#b30;padding:4px 8px;border-radius:12px;margin-left:10px;font-size:12px;"><?php echo esc_html($badge); ?></span><?php endif; ?>
      </div>
      <p style="color:#555"><?php echo $short ? esc_html($short) : get_the_excerpt(); ?></p>
      <?php if($colors): ?><div style="margin:14px 0;"><div style="font-weight:700;margin-bottom:8px;">Select Colors</div><div style="display:flex;gap:8px;flex-wrap:wrap;"><?php foreach($colors as $c){ $hex = $c['color_hex'] ?? '#ddd'; $label = $c['color_label'] ?? ''; ?><div style="width:34px;height:34px;border-radius:50%;background:<?php echo esc_attr($hex); ?>;border:2px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,0.08);" title="<?php echo esc_attr($label); ?>"></div><?php } ?></div></div><?php endif; ?>
      <?php if($sizes): ?><div style="margin:10px 0;"><div style="font-weight:700;margin-bottom:8px;">Choose Size</div><div style="display:flex;gap:8px;flex-wrap:wrap;"><?php foreach($sizes as $s){ ?><button style="padding:8px 12px;border-radius:20px;border:1px solid #ddd;background:#fff;"><?php echo esc_html($s['size_label']); ?></button><?php } ?></div></div><?php endif; ?>
      <div style="display:flex;align-items:center;gap:12px;margin-top:16px;">
        <div class="qty" style="display:flex;align-items:center;gap:8px;">
          <button class="qty-minus" style="padding:6px 10px;border-radius:6px;border:1px solid #ddd;">−</button>
          <input type="number" value="1" min="1" style="width:56px;padding:6px;border:1px solid #eee;border-radius:6px;text-align:center;">
          <button class="qty-plus" style="padding:6px 10px;border-radius:6px;border:1px solid #ddd;">+</button>
        </div>
        <button style="background:#000;color:#fff;padding:12px 18px;border-radius:999px;border:none;">Add to Cart</button>
      </div>
      <div style="margin-top:28px;">
        <nav style="display:flex;gap:12px;border-bottom:1px solid #eee;padding-bottom:12px;">
          <a href="#details" style="font-weight:700">Product Details</a>
          <a href="#reviews" style="color:#777">Rating & Reviews</a>
          <a href="#faqs" style="color:#777">FAQs</a>
        </nav>
        <div id="details" style="padding-top:14px;"><?php the_content(); ?></div>
      </div>
    </div>
  </div>
</main>
<?php get_footer(); ?>
