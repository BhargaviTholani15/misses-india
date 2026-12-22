<?php
// Each page sets: $page (file name, '' for home), $title, $description, and optionally $schema (extra JSON-LD nodes).
$graph = [person_schema(), ['@type' => 'WebSite', '@id' => url() . '#site', 'name' => SITE_NAME, 'url' => url(), 'about' => ['@id' => url() . '#priya']], ...($schema ?? [])];
if ($page !== '') {
    $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url()],
        ['@type' => 'ListItem', 'position' => 2, 'name' => NAV[$page], 'item' => url($page)],
    ]];
}
?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<link rel="canonical" href="<?= e(url($page)) ?>">
<meta name="robots" content="index, follow, max-image-preview:large">
<meta name="theme-color" content="#0c1429">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= SITE_NAME ?>">
<meta property="og:locale" content="en_IN">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<meta property="og:url" content="<?= e(url($page)) ?>">
<meta property="og:image" content="<?= e(url('assets/img/social-card.jpg')) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Dr. Priya Darshini in a lamp-lit heritage courtyard at night">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" type="image/png" href="assets/img/favicon.png">
<link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
<link rel="preload" href="assets/fonts/marcellus.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= asset('style.css') ?>">
<script src="<?= asset('site.js') ?>" defer></script>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header class="top">
  <a class="brand" href="./">Dr. Priya Darshini</a>
  <button class="menu" popovertarget="menu">Menu</button>
  <nav id="menu" popover aria-label="Main">
<?php foreach (NAV as $file => $label): ?>
    <a href="<?= $file ?>"<?= $file === $page ? ' aria-current="page"' : '' ?>><?= $label ?></a>
<?php endforeach ?>
    <button class="menu" popovertarget="menu" popovertargetaction="hide">Close</button>
  </nav>
</header>
<main id="main">
