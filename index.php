<?php
require __DIR__ . '/inc/site.php';
$page = '';
$title = 'Dr. Priya Darshini | Mrs. India Finalist 2026, Andhra Pradesh';
$description = 'Dr. Kambala Priya Darshini is a pediatrician, neonatologist and model from Visakhapatnam, representing Andhra Pradesh as a Forever Mrs. India 2026 finalist.';
$groups = require __DIR__ . '/inc/photos.php';
// The walk, step by step: two portraits (file name => which part to keep when cropped, 0 left/top to 1), a title, a line.
$walk = [
    [['garden-pink-gown' => .1, 'yellow-dress' => .3], 'Born in Visakhapatnam', 'In Andhra Pradesh, the state she now represents.'],
    [['smiling-close-up' => .72, 'airport-health-office-visakhapatnam' => .5], 'Doctor for children', 'MBBS, DCh and MRCPCH (UK).'],
    [['blue-dress-portrait' => .4, 'black-and-white-portrait' => .5], 'Two years in the UK', 'A fellowship in the care of newborns.'],
    [['magenta-dupatta' => .15, 'maroon-portrait' => .1], 'Consultant in Kurnool', 'Pediatrician and neonatologist at Gowri Gopal Hospital.'],
    [['sequin-evening-look' => .5, 'black-rose-sleeve' => 0], 'Wife, mother, model', 'She came back to a childhood dream.'],
    [['courtyard-black-dress' => .5, 'backlit-portrait' => .1], 'Mrs. India finalist 2026', 'Season 6 of Forever Star India.'],
];
$portraits = [];
foreach ($walk as [$pair]) {
    foreach ($pair as $name => $keep) {
        $src = "assets/img/priya-darshini-$name.webp";
        [$w, $h] = getimagesize(__DIR__ . "/$src");
        $portraits[] = [$src, round($w / $h, 3), $keep];
    }
}
$work = array_slice(require __DIR__ . '/inc/work.php', 0, 4);
$report = require __DIR__ . '/inc/report.php';
// Photo wall: five columns of four, with a travel or everyday photo in each.
$wall = array_map(null, array_chunk($groups['Portraits'], 2, true), array_chunk($groups['Travel'], 1, true), array_chunk($groups['Off the runway'], 1, true));
$wall = array_map(fn($c) => array_slice($c[0], 0, 1) + $c[1] + array_slice($c[0], 1) + $c[2], array_slice($wall, 0, 5));
require __DIR__ . '/inc/header.php';
?>
<section class="hero">
  <div class="hero-photo" data-depth="assets/img/heritage-courtyard-depth.webp"><?= img('priya-darshini-heritage-courtyard-night', 'Dr. Priya Darshini in a lamp-lit heritage courtyard at night', '(max-width: 760px) 110vh, 80vw', true) ?><canvas aria-hidden="true"></canvas></div>
  <div class="hero-text">
    <h1><span>Dr. Priya</span> <span>Darshini</span></h1>
    <p class="hero-role">Mrs. India finalist 2026, representing Andhra Pradesh</p>
    <p class="hero-sub">A pediatrician by profession, a model by passion.</p>
    <p class="hero-links"><a class="button light" href="mrs-india.php">Her Mrs. India journey</a> <a class="more" href="contact.php">Invite her</a></p>
  </div>
</section>

<section class="ramp" aria-label="Her walk to the Mrs. India finale" data-scene="<?= asset('ramp.js') ?>" data-figure="assets/img/priya-darshini-pink-gown-portrait.webp" data-mask="assets/img/pink-gown-mask.webp" data-portraits="<?= e(json_encode($portraits, JSON_UNESCAPED_SLASHES)) ?>">
  <div class="ramp-pin">
    <canvas aria-hidden="true"></canvas>
    <div class="ramp-text">
      <h2>Her walk to the Mrs. India finale</h2>
      <ol>
<?php foreach ($walk as [, $what, $text]): ?>
        <li><h3><?= $what ?></h3><p><?= $text ?></p></li>
<?php endforeach ?>
      </ol>
      <blockquote>
        <p class="line-o">“My inspiration to enter the beauty pageant is rooted in a childhood dream:</p>
        <p class="line-a">not merely to wear a crown,</p>
        <p class="line-b">but to create an identity of my own.”</p>
      </blockquote>
    </div>
  </div>
</section>

<section class="two band">
  <figure class="two-a rise"><?= img('priya-darshini-blue-shirt-portrait', 'Dr. Priya Darshini in a blue embroidered shirt', '(max-width: 760px) 70vw, 34vw') ?></figure>
  <div class="two-text">
    <h2>She looks after newborns. She also walks the ramp.</h2>
    <p>Dr. Kambala Priya Darshini is a consultant pediatrician and neonatologist at Gowri Gopal Hospital in Kurnool. She was born in Visakhapatnam, trained as a children’s specialist, and spent two years in the United Kingdom completing her fellowship in the care of newborns.</p>
    <p>The pageant is the other half of the story: a childhood dream she came back to as a doctor, a wife and a mother.</p>
    <a class="more" href="about.php">Read her biography</a>
  </div>
  <figure class="two-b rise"><?= img('priya-darshini-pearl-earring-portrait', 'Dr. Priya Darshini looking over her shoulder, wearing a pearl drop earring', '(max-width: 760px) 55vw, 26vw') ?></figure>
</section>

<section class="service">
  <figure><?= img('priya-darshini-by-the-window', 'Dr. Priya Darshini seated by a window full of leaves', '(max-width: 760px) 100vw, 42vw') ?></figure>
  <div>
    <h2>Service beyond the hospital</h2>
    <dl>
<?php foreach ($work as $who => $text): ?>
      <div><dt><?= $who ?></dt><dd><?= $text ?></dd></div>
<?php endforeach ?>
    </dl>
    <a class="more" href="about.php">More about her work</a>
  </div>
</section>

<?php $cta = '<a class="button light" href="mrs-india.php#finale">About the finale</a>'; require __DIR__ . '/inc/finale.php' ?>

<section class="judged band">
  <div class="judged-head">
    <h2>What her audition report said</h2>
    <a class="more" href="mrs-india.php">Read the full report</a>
  </div>
  <dl>
<?php foreach ($report as $round => $remark): ?>
    <div><dt><?= e($round) ?></dt><dd>“<?= $remark ?>”</dd></div>
<?php endforeach ?>
  </dl>
</section>

<section class="wall">
  <div class="wall-tilt">
<?php foreach ($wall as $column): ?>
    <div>
<?php foreach ($column as $name => $alt): ?>
      <?= img($name, "Dr. Priya Darshini: $alt", '(max-width: 760px) 40vw, 24vw') ?>

<?php endforeach ?>
    </div>
<?php endforeach ?>
  </div>
  <div class="wall-text">
    <h2>From the studio to the sky</h2>
    <p>Portraits, travel, and a paraglider over a pine valley.</p>
    <a class="button" href="gallery.php">See the full gallery</a>
  </div>
</section>

<section class="letter">
  <div class="letter-text">
    <h2>Dear women,</h2>
    <p class="calls"><span>Dream without fear.</span> <span>Lead without hesitation.</span> <span>Speak without apology.</span> <span>Live without seeking validation.</span></p>
    <p>Never reduce your ambitions to make others comfortable. Be confident enough to create your own identity, and compassionate enough to empower another woman.</p>
    <p>Be the woman who breaks barriers, not the woman who waits for them to disappear.</p>
    <p class="sign">Dr. Priya Darshini</p>
  </div>
  <figure><?= img('priya-darshini-garden-pink-gown', 'Dr. Priya Darshini in a pink sequined gown beside a garden', '(max-width: 760px) 100vw, 46vw') ?></figure>
</section>
<?php require __DIR__ . '/inc/footer.php';
