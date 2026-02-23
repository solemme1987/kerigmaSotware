<?php
$hh_pre_heading = get_sub_field('pre_heading');
$hh_heading     = get_sub_field('heading');
$hh_text        = get_sub_field('text');
$hh_img         = get_sub_field('img');
$hh_cta_group   = get_sub_field('cta_group');
$hh_cards       = get_sub_field('cards');
?>


<section class="c-homeHero o-container o-container--homeHero">
  <div class="c-homeHero__container o-row">

    <div class="c-homeHero__text-container">

      <span class="c-pill u-bg-accent-purple-light u-color-primary"><?php echo $hh_pre_heading; ?></span>

      <h1 class="c-homeHero__title">
        <?php echo $hh_heading; ?>
      </h1>

      <p class="c-homeHero__description">
        <?php echo $hh_text; ?>
      </p>

      <div class="c-homeHero__btnGroup">
        <?php
        foreach ($hh_cta_group as $index => $item):
          $cta = $item['cta'];
          $title = $cta['title'];
          $url = $cta['url'];
        ?>
          <a href="<?php echo esc_url($url); ?>" class="c-btn <?php echo $index === 0 ? 'c-btn--primary ' : 'c-btn--light'; ?>">
            <?php echo esc_html($title); ?>
            <?php echo $index == 0 ? '<span class="material-icons-round c-btn__icon"> arrow_downward</span>' : '' ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>


    <div class="c-homeHero__img-container ">

      <img src="<?php echo $hh_img['url'] ?>" alt="<?php echo $hh_img['alt']; ?>">

      <?php if (!empty($hh_cards)):
        foreach ($hh_cards as $index => $card):
      ?>
          <div class="c-card c-card--sm-icon c-homeHero__card <?php echo $index > 0 ? 'c-homeHero__card--bottom' : ''; ?>">
            <div class="c-card__box-icon c-card__box-icon--sm <?php echo $index === 0 ? 'u-bg-accent-purple-light u-color-primary' : 'u-bg-green-light u-color-green-dark'; ?>">
              <span class="material-icons-round "><?php echo $index > 0 ? 'code' : 'groups'; ?></span>
            </div>
            <div class="c-card__body">
              <p class="c-card__text c-card__text--sm"><?php echo $card['title_card'] ?></p>
              <h2 class="c-card__title"><?php echo $card['text'] ?></h2>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>