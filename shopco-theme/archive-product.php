<?php get_header();
$term = get_queried_object();
?>
<main style="padding:14px;">
  <div style="display:flex;gap:12px;flex-wrap:wrap;">
    <section style="flex:1;min-width:260px;">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
        <h1 style="margin:0;"><?php echo $term ? esc_html($term->name) : 'Products'; ?></h1>
        <div style="color:#777;font-size:14px;">Sort by: <select><option>Most Popular</option><option>Newest</option><option>Price low → high</option></select></div>
      </div>
      <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:12px;">
        <?php if(have_posts()){ while(have_posts()){ the_post();
          $img = get_the_post_thumbnail_url(get_the_ID(),'product-thumb');
          $price = get_field('price', get_the_ID());
          $orig = get_field('original_price', get_the_ID());
        ?>
          <article style="background:#fff;border-radius:12px;padding:10px;box-shadow:0 4px 18px rgba(0,0,0,0.03);">
            <a href="<?php the_permalink(); ?>" style="text-decoration:none;color:inherit;">
              <div style="height:140px;background-image:url('<?php echo esc_url($img); ?>');background-size:contain;background-position:center;background-repeat:no-repeat;border-radius:8px;margin-bottom:8px;"></div>
              <h3 style="font-size:14px;margin:6px 0;"><?php the_title(); ?></h3>
              <div style="display:flex;align-items:center;justify-content:space-between;">
                <div style="font-weight:800;"><?php echo $price ? '$'.esc_html($price) : '$0'; ?></div>
                <?php if($orig): ?><div style="text-decoration:line-through;color:#888;"><?php echo '$'.esc_html($orig); ?></div><?php endif; ?>
              </div>
            </a>
          </article>
        <?php } } else { echo '<p>No products found.</p>'; } ?>
      </div>
      <div style="margin-top:18px;text-align:center;">
        <?php the_posts_pagination(array('mid_size'=>2,'prev_text'=>'← Prev','next_text'=>'Next →')); ?>
      </div>
    </section>
  </div>
</main>
<?php get_footer(); ?>
