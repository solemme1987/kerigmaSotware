<?php
$footer_cta_heading    = get_sub_field('heading');
$footer_cta_text       = get_sub_field('text');
$has_link              = get_sub_field('agregar_links') ? get_sub_field('agregar_links') : 'false';
$links_group           = get_sub_field('cta_links');
?>

<section class="c-footer-cta o-container  u-bg-primary">
  <div class="o-row u-color-surface-light">

    <div class="c-footer-cta__content">
      <h2 class="c-footer-cta__heading u-color-surface-light">
        <?php echo esc_html_e($footer_cta_heading); ?>
      </h2>
      <p class="c-footer-cta__text u-color-surface-light">
        <?php echo esc_html_e($footer_cta_text); ?>
      </p>
    </div>

    <?php if ($has_link && !empty($links_group)):
      echo '<div class="c-footer-cta__btn-group">';
      foreach ($links_group as $index => $cta):
    ?>
        <a class="c-link <?php echo esc_html($cta['color']) ?>" href="<?php echo esc_url($cta['link']['url']); ?>">
          <?php echo esc_html($cta['link']['title']); ?>
        </a>
      <?php endforeach; ?>
      <?php echo '</div>'; ?>
    <?php endif; ?>
  </div>
</section>