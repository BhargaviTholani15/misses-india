<?php
require __DIR__ . '/inc/site.php';
$page = 'about.php';
$title = 'Dr. Priya Darshini | Pediatrician & Neonatologist, Kurnool';
$description = 'Biography of Dr. Kambala Priya Darshini, MBBS, DCh, MRCPCH (UK): consultant pediatrician and neonatologist in Kurnool, model, mother and Mrs. India finalist.';
$schema = [['@type' => 'ProfilePage', 'url' => url($page), 'name' => $title, 'mainEntity' => ['@id' => url() . '#priya']]];
$path = [
    'MBBS' => 'Her medical degree, and the start of her life as a doctor.',
    'DCh' => 'Postgraduate training as a children’s specialist.',
    'MRCPCH (UK)' => 'Membership of the Royal College of Paediatrics and Child Health.',
    'Fellowship in Neonatology' => 'Two years in the United Kingdom, focused on the care of newborns.',
    'Consultant, Gowri Gopal Hospital' => 'Now consultant pediatrician and neonatologist in Kurnool.',
];
$work = require __DIR__ . '/inc/work.php';
require __DIR__ . '/inc/header.php';
?>
<section class="intro band">
  <div>
    <h1>About Dr. Priya Darshini</h1>
    <p class="lead">“I am Dr. Priya Darshini, a pediatrician by profession and a model by passion, selected as a Mrs. India finalist in Season 6 of Forever Star India.”</p>
  </div>
  <figure class="tilt" data-tilt><?= img('priya-darshini-pearl-earring-portrait', 'Portrait of Dr. Priya Darshini wearing a pearl drop earring', '(max-width: 760px) 90vw, 40vw', true) ?></figure>
</section>

<section class="band split">
  <h2>From Visakhapatnam</h2>
  <div class="prose">
    <p>Kambala Priya Darshini was born on 5 November in Visakhapatnam, Andhra Pradesh, into a family with a life in politics. She is the daughter of the late Kambala Raja Ratnam, who served as an MLA, and Kambala Swarna Aruna Kumari. She has two elder brothers: Kambala Raja Vardhan, who is active in politics, and Kambala Vamsa Vardhana.</p>
    <p>On 21 January 2017 she married Thoguru Vivek Jaya Sandeep, a pilot and businessman and the son of former MLA Thoguru Arthur. They have one son, and she lives in Kurnool.</p>
  </div>
</section>

<section class="path band">
  <h2>Training as a doctor</h2>
  <ol>
<?php foreach ($path as $what => $text): ?>
    <li><h3><?= $what ?></h3><p><?= $text ?></p></li>
<?php endforeach ?>
  </ol>
</section>

<section class="band work">
  <figure class="rise"><?= img('priya-darshini-airport-health-office-visakhapatnam', 'Dr. Priya Darshini at the Airport Health Organisation office in Visakhapatnam', '(max-width: 760px) 90vw, 36vw') ?></figure>
  <div>
    <h2>Beyond the hospital</h2>
    <dl>
<?php foreach ($work as $who => $text): ?>
      <div><dt><?= $who ?></dt><dd><?= $text ?></dd></div>
<?php endforeach ?>
    </dl>
  </div>
</section>

<section class="band split">
  <h2>What she cares about</h2>
  <div class="prose">
    <p>Child health and health education. Women’s leadership and empowerment. Public speaking, modelling and stage presence. Beauty, fashion and personal style, including cosmetics and outfit promotions. Helping other women build an identity of their own.</p>
    <p>Away from work she travels, reads, listens to music and keeps a spiritual practice.</p>
  </div>
</section>

<section class="trip">
  <figure><?= img('priya-darshini-taj-mahal', 'Dr. Priya Darshini in pink at the Taj Mahal, Agra', '(max-width: 760px) 100vw, 50vw') ?></figure>
  <figure><?= img('priya-darshini-paragliding', 'Dr. Priya Darshini paragliding above a pine valley', '(max-width: 760px) 100vw, 50vw') ?></figure>
</section>
<?php require __DIR__ . '/inc/footer.php';
