<?php
$heading = get_sub_field('heading');
$text    = get_sub_field('text');
$cards   = get_sub_field('cards');
$color   = get_sub_field('color');
?>

<section class="c-skills o-container u-bg-background-light">
  <div class="o-row">

    <div class="c-skills__content">
      <?php //<h2 class="c-skills__heading">Tecnologías que <span class="u-color-primary">manejamos</span></h2> 
      ?>
      <h2 class="c-skills__heading"><?php echo $heading; ?></h2>
      <p class="c-skills__text"><?php echo $text; ?></p>
    </div>

    <div class="c-skills__card-grid">
      <?php foreach ($cards as  $card): ?>
        <article class="c-card c-card--skill u-bg-surface-light">
          <h2 class="<?php echo $card['color']; ?>"><?php echo $card['skill_title']; ?></h2>
          <p> <?php echo $card['skill_text']; ?> </p>
        </article>
      <?php endforeach ?>
    </div>

  </div>
</section>