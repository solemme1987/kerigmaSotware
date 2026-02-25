<?php
$scp_preheading      = get_sub_field('pre_heading');
$scp_heading         = get_sub_field('heading');
$scp_text            = get_sub_field('sc_text');
$scp_cards           = get_sub_field('cards');
$scp_img             = get_sub_field('img');
$scp_card_over_img   = get_sub_field('card_over_img')  ? get_sub_field('card_over_img') : '';
?>

<section class="o-container o-container--split-content-plus u-bg-primary">
  <div class="c-split-content-plus o-row ">

    <div class="c-split-content-plus__content">

      <span class="c-split-content-plus__title"> <?php echo $scp_preheading; ?> </span>

      <h2 class="c-split-content-plus__heading">
        <?php echo $scp_heading; ?>
      </h2>

      <p class="c-split-content-plus__text">
        <?php echo $scp_text; ?>
      </p>

      <div class="c-split-content-plus__card-group">
        <?php foreach ($scp_cards as  $card): ?>
          <article class="c-split-content-plus__card">
            <span class="material-icons-round u-color-secondary c-split-content-plus__icon">
              <?php echo $card['icon']; ?>
            </span>
            <h2 class="c-split-content-plus__card-title">
              <?php echo $card['card_title']; ?>
            </h2>
            <p class="c-split-content-plus__card-text">
              <?php echo $card['card_text']; ?>
            </p>
          </article>
        <?php endforeach ?>
      </div>

    </div>

    <div class="c-split-content-plus__img-container">

      <img src="<?php echo esc_url($scp_img['url']); ?>" alt="<?php echo $scp_img['title']; ?>">

      <?php
      if (!empty($scp_card_over_img)):
        foreach ($scp_card_over_img as  $card):
      ?>
          <article class="c-split-content-plus__card c-split-content-plus__card--img ">
            <span class="c-split-content-plus__card-counter u-color-primary">
              <?php echo $card['pre_heading']; ?>
            </span>
            <h2 class="c-split-content-plus__card-title">
              <?php echo $card['title']; ?>
            </h2>
            <p class="c-split-content-plus__card-text">
              <?php echo $card['text']; ?>
            </p>
          </article>
        <?php endforeach ?>
      <?php endif ?>

    </div>

  </div>
</section>