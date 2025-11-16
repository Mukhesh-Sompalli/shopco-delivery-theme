<?php
$brands = get_field('brand_logos','option');
if($brands): ?>
  <div class="brand-strip" role="region">
    <?php foreach($brands as $b): $img = $b['logo'] ?? $b['brand_icon'] ?? null; if(!$img) continue; ?>
      <div class="brand-item"><img src="<?php echo esc_url($img['sizes']['thumbnail']); ?>" alt="<?php echo esc_attr($img['alt']); ?>"></div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
