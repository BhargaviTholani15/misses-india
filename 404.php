<?php
require __DIR__ . '/inc/site.php';
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Page not found | <?= SITE_NAME ?></title>
<style>body{margin:0;min-height:100vh;display:grid;place-content:center;padding:24px;background:#0c1429;color:#fbf7f4;font:18px/1.6 system-ui,sans-serif}h1{font:400 44px/1.1 Georgia,serif;margin:0 0 12px}a{color:#e8bda8}</style>
</head>
<body><h1>This page isn’t here</h1><p>The address may have changed. <a href="<?= e(url()) ?>">Go to the home page</a>.</p></body>
</html>
