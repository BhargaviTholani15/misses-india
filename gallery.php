<?php
require __DIR__ . '/inc/site.php';
$page = 'gallery.php';
$title = 'Dr. Priya Darshini Photos | Mrs. India Finalist 2026 Gallery';
$description = 'Photos of Dr. Priya Darshini, Mrs. India 2026 finalist from Andhra Pradesh: portraits, modelling, travel and public life.';
$schema = [['@type' => 'ImageGallery', 'url' => url($page), 'name' => $title, 'about' => ['@id' => url() . '#priya']]];
$groups = require __DIR__ . '/inc/photos.php';
$eager = 4;
require __DIR__ . '/inc/header.php';
?>
<h1 class="gallery-title">Gallery</h1>
<?php foreach ($groups as $group => $photos): ?>
<section class="shots band">
  <h2><?= $group ?></h2>
  <ul>
<?php foreach ($photos as $name => $alt): [$w, $h] = getimagesize(__DIR__ . "/assets/img/$name.webp") ?>
    <li style="--ratio:<?= round($w / $h, 3) ?>"><a href="assets/img/<?= $name ?>.webp" data-caption="<?= e($alt) ?>"><?= img($name, "Dr. Priya Darshini: $alt", '(max-width: 760px) 50vw, 25vw', $eager-- > 0) ?></a></li>
<?php endforeach ?>
  </ul>
</section>
<?php endforeach ?>
<dialog class="viewer" aria-label="Photo">
  <img alt="">
  <p></p>
  <div>
    <button type="button" data-step="-1">Previous</button>
    <button type="button" data-step="1">Next</button>
    <button type="button" data-close>Close</button>
  </div>
</dialog>
<?php require __DIR__ . '/inc/footer.php';
