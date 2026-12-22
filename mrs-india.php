<?php
require __DIR__ . '/inc/site.php';
$page = 'mrs-india.php';
$title = 'Mrs. India Finalist 2026: Dr. Priya Darshini, Andhra Pradesh';
$description = 'Dr. Priya Darshini is a Forever Mrs. India 2026 finalist from Andhra Pradesh. Her audition report, her goals, and the grand finale in Jaipur, 8–10 January 2027.';
$schema = [[
    '@type' => 'Event',
    'name' => 'Forever Star India Season 6 Grand Finale (Forever Mrs. India 2026)',
    'description' => 'Grand finale of Forever Star India Season 6, with Dr. Priya Darshini as a Mrs. India finalist from Andhra Pradesh.',
    'startDate' => '2027-01-08',
    'endDate' => '2027-01-10',
    'eventStatus' => 'https://schema.org/EventScheduled',
    'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
    'location' => ['@type' => 'Place', 'name' => 'Jaipur', 'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Jaipur', 'addressRegion' => 'Rajasthan', 'addressCountry' => 'IN']],
    'image' => url('assets/img/social-card.jpg'),
    'performer' => ['@id' => url() . '#priya'],
    'organizer' => ['@type' => 'Organization', 'name' => 'Forever Star India', 'url' => 'https://www.fsia.in/'],
]];
$report = require __DIR__ . '/inc/report.php';
$goals = [
    'Professional excellence' => 'Keep growing in pediatric healthcare, and contribute to accessible care and child well-being.',
    'International representation' => 'Carry her individuality, talent and values to national and international platforms.',
    'Women’s empowerment' => 'Encourage women to build confidence, independence, leadership and an identity of their own.',
    'Social responsibility' => 'Support education for girls, women’s health awareness and community welfare.',
    'Personal legacy' => 'Build an identity that combines knowledge, elegance, compassion, leadership and purpose.',
];
$faq = [
    'What is Mrs. India, and how is it different from Miss India?' => 'Miss India titles are traditionally for unmarried women. Mrs. India titles are for married women. Several organisations run a Mrs. India pageant. Dr. Priya Darshini is a finalist in the one held by Forever Star India, called Forever Mrs. India.',
    'Who is Dr. Priya Darshini?' => 'Dr. Kambala Priya Darshini is a consultant pediatrician and neonatologist at Gowri Gopal Hospital, Kurnool, and a model. She was born in Visakhapatnam and is a Forever Mrs. India 2026 finalist.',
    'Which state does she represent?' => 'Andhra Pradesh. Her audition report card lists her as representing Visakhapatnam, Andhra Pradesh.',
    'When and where is the Season 6 grand finale?' => 'On 8, 9 and 10 January 2027 in Jaipur, Rajasthan. It closes the 2026 season.',
];
require __DIR__ . '/inc/header.php';
?>
<section class="night">
  <div class="night-photo"><?= img('priya-darshini-heritage-courtyard-night', 'Dr. Priya Darshini in a lamp-lit heritage courtyard at night', '(max-width: 760px) 100vw, 45vw', true) ?></div>
  <div class="night-text">
    <h1>Mrs. India finalist 2026</h1>
    <p class="lead">Dr. Priya Darshini represents Andhra Pradesh in Season 6 of Forever Star India, in the Mrs. category for married women.</p>
  </div>
</section>

<section class="band split">
  <h2>Why she entered</h2>
  <div class="prose">
    <p>“My inspiration to enter the beauty pageant is rooted in a childhood dream: not merely to wear a crown, but to create an identity of my own.</p>
    <p>I believe a woman’s identity should never be defined by society’s expectations, stereotypes or limitations. She has the power to define herself, rewrite her story and stand confidently in her individuality.</p>
    <p>As a doctor, I understand the value of compassion and service. As a woman, I believe in empowerment and equal opportunities.”</p>
  </div>
</section>

<section class="report band">
  <div class="report-head">
    <h2>Selected for the grand finale</h2>
    <p>What the pageant’s audition report card said, round by round.</p>
  </div>
  <dl class="report-card" data-tilt>
<?php foreach ($report as $round => $remark): ?>
    <div><dt><?= e($round) ?></dt><dd><?= $remark ?></dd></div>
<?php endforeach ?>
    <div><dt>Feedback</dt><dd>A promising young contestant with a pleasing personality and strong potential to grow in the pageant industry</dd></div>
  </dl>
</section>

<section class="behind">
  <figure><?= img('priya-darshini-garden-pink-gown', 'Dr. Priya Darshini in a pink sequined gown beside a garden', '(max-width: 760px) 100vw, 42vw') ?></figure>
  <div>
    <h2>Behind the glamour</h2>
    <p>“People may see the glamour, the gowns, the make-up and the ramp walk. But behind every beautiful moment lies discipline, sacrifice, preparation and countless lessons.</p>
    <p>My pageant journey has taught me that confidence is not about being perfect. It is about having the courage to be yourself.</p>
    <p>I entered with a dream, I grew through experience, and I continue with a purpose. The pageant is not changing who I am. It is revealing who I am capable of becoming.”</p>
  </div>
</section>

<section class="goals band">
  <h2>What she is working towards</h2>
  <ul>
<?php foreach ($goals as $goal => $text): ?>
    <li><h3><?= $goal ?></h3><p><?= $text ?></p></li>
<?php endforeach ?>
  </ul>
</section>

<?php $cta = '<a class="button light" href="https://www.fsia.in/" target="_blank" rel="noopener">Visit Forever Star India</a>'; require __DIR__ . '/inc/finale.php' ?>

<section class="band split faq">
  <h2>Questions people ask</h2>
  <div>
<?php foreach ($faq as $q => $a): ?>
    <details><summary><?= $q ?></summary><p><?= $a ?></p></details>
<?php endforeach ?>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php';
