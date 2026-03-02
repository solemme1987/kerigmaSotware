<?php
$preheading                   =  get_sub_field('pre_heading');
$heading                      =  get_sub_field('heading');
$is_highlighted               =  get_sub_field('resaltar_texto');
$heding_before_highlighting   =  ($is_highlighted) ? get_sub_field('text_heading_before_highlighting') : '';
$text_highlighting            =  ($is_highlighted) ? get_sub_field('text_heading_highlighting') : '';
$heding_after_highlighting    =  ($is_highlighted) ? get_sub_field('text_heading_after_highlighting') : '';
$paragraph                    =  get_sub_field('paragraph');
$color                        =  get_sub_field('color') ? get_sub_field('color') : 'is-purple';
?>


<section class="o-container o-container--homeHero u-bg-background-light">
  <div class="o-row">
    <div class="c-title-g">
      <span class="c-title-g__pre-heading <?php echo esc_html($color); ?> "><?php echo esc_html($preheading); ?></span>
      <h2 class="c-title-g__heading c-title-g__heading--lg is-hero">
        <?php if ($is_highlighted): ?>
          <?php
          echo $heding_before_highlighting;
          echo "<span class='u-color-primary'> " . $text_highlighting . "</span> ";
          echo $heding_after_highlighting;
          ?>
        <?php else: ?>
          <?php echo $heading; ?>
        <?php endif; ?>
      </h2>
      <p class="c-title-g__text c-title-g__text--lg">
        Combinamos experiencia, innovación y un stack tecnológico robusto para construir soluciones digitales de alto impacto.
      </p>
    </div>
  </div>
</section>