<?php
require __DIR__ . '/inc/site.php';
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach (['', ...array_keys(NAV)] as $path): ?>
  <url><loc><?= e(url($path)) ?></loc><lastmod><?= date('Y-m-d', filemtime(__DIR__ . '/' . ($path ?: 'index.php'))) ?></lastmod></url>
<?php endforeach ?>
</urlset>
