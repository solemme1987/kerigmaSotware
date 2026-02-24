<?php

$preheading    = get_sub_field('preheading');
$title         = get_sub_field('title');
$service_text  = get_sub_field('service_text');
$cards         = get_sub_field('cards');

?>

<section class="c-services o-container">
  <div class="o-row">

    <?php  /* HEADINDGS */ ?>
    <div class="c-services__content">
      <span class="c-services__pre-heading"><?php echo $preheading; ?></span>
      <h2 class="c-services__heading"><?php echo $title; ?></h2>
      <p class="c-services__text"><?php echo $service_text; ?></p>
    </div>


    <?php  /* CARDS GROUP*/ ?>
    <div class="c-services__card-group">

      <?php
      foreach ($cards as $index => $card):
      ?>
        <article class="c-card c-card--service u-bg-background-light <?php echo $card['color']; ?>">

          <div class="c-card__background-circle" aria-hidden="true"></div>

          <div class="c-card__box-icon c-card__box-icon--lg">
            <span class="material-icons-round "><?php echo $card['icon']; ?></span>
          </div>

          <h2 class="c-card__title c-card__title--lg">
            <?php echo $card['card_title']; ?>
          </h2>

          <p class="c-card__text">
            <?php echo $card['card_text']; ?>
          </p>

          <ul class="c-card__list">
            <?php foreach ($card['service_list'] as $index => $list_item): ?>
              <li class="c-card__list-item u-color-text-secondary">
                <span class="material-icons-round c-card__list-icon <?php echo $card['color'] == 'is-orange' ? 'u-color-primary' : 'u-color-secondary'; ?>">check_circle</span>
                <?php echo $list_item['text__service_list']; ?>
              </li>
            <?php endforeach; ?>
          </ul>

          <a class="c-link c-link--no-bg" href="<?php echo esc_url($card['card_cta']['url']); ?>">
            <?php echo esc_html($card['card_cta']['title']); ?>
            <span class="material-icons-round ml-1 text-sm">arrow_forward</span>
          </a>

        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php


?>