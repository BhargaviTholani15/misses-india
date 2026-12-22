<?php
// Finale banner. Set $cta (the button's HTML) before including.
$now = new DateTimeImmutable();
[$big, $small] = finale_status($now);
?>
<section class="finale" id="finale">
  <figure><?= img('priya-darshini-black-rose-sleeve', 'Dr. Priya Darshini in sheer black with a fabric rose at the shoulder', '(max-width: 760px) 100vw, 45vw') ?></figure>
  <div class="finale-text">
<?php if ($now < new DateTimeImmutable(FINALE_OPENS)): ?>
    <div class="clock" data-until="<?= FINALE_OPENS ?>" aria-hidden="true" hidden></div>
<?php endif ?>
    <h2><b><?= e($big) ?></b> <?= e($small) ?></h2>
    <p>Forever Star India, Season 6<br><time datetime="2027-01-08">8</time>, 9 and <time datetime="2027-01-10">10 January 2027</time></p>
    <?= $cta ?>

  </div>
</section>
