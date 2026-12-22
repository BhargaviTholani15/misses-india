<?php
// Private page: read the messages sent through contact.php. Login is set in inc/config.php.
require __DIR__ . '/inc/site.php';
require __DIR__ . '/inc/enquiry.php';
start_session();
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer');

const PER_PAGE = 20;
$inside = !empty($_SESSION['admin']);
$problem = '';
$show = ($_GET['show'] ?? '') === 'new' ? 'new' : 'all';
$number = max(1, (int) ($_GET['page'] ?? 1));
$here = "admin.php?show=$show&page=$number";

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $do = $_POST['do'] ?? '';
        $id = (int) ($_POST['id'] ?? 0);
        if (!token_ok()) {
            $problem = 'The page was open for a long time. Please try again.';
        } elseif (!$inside) {
            $ip = $_SERVER['REMOTE_ADDR'];
            if (query('SELECT COUNT(*) FROM login_failures WHERE ip = ? AND failed_at > NOW() - INTERVAL 15 MINUTE', [$ip])->fetchColumn() >= 5) {
                $problem = 'Too many tries. Please wait 15 minutes.';
            } elseif (password_verify((string) ($_POST['password'] ?? ''), ADMIN_HASH) & hash_equals(ADMIN_USER, (string) ($_POST['user'] ?? ''))) {
                query('DELETE FROM login_failures WHERE ip = ? OR failed_at < NOW() - INTERVAL 1 DAY', [$ip]);
                session_regenerate_id(true);
                $_SESSION['admin'] = true;
                header('Location: admin.php', true, 303);
                exit;
            } else {
                query('INSERT INTO login_failures (ip) VALUES (?)', [$ip]);
                $problem = 'The user name or password is not right.';
            }
        } else {
            if ($do === 'logout') {
                $_SESSION = [];
                session_destroy();
                $here = 'admin.php';
            } elseif ($do === 'read' || $do === 'unread') {
                query('UPDATE enquiries SET is_read = ? WHERE id = ?', [(int) ($do === 'read'), $id]);
            } elseif ($do === 'delete') {
                query('DELETE FROM enquiries WHERE id = ?', [$id]);
            }
            header("Location: $here", true, 303);
            exit;
        }
    }
    if ($inside) {
        [$all, $new] = array_values(query('SELECT COUNT(*) AS n, COALESCE(SUM(is_read = 0), 0) AS fresh FROM enquiries')->fetch());
        $where = $show === 'new' ? 'WHERE is_read = 0' : '';
        $pages = max(1, (int) ceil(($show === 'new' ? $new : $all) / PER_PAGE));
        $number = min($number, $pages);
        $rows = query("SELECT * FROM enquiries $where ORDER BY id DESC LIMIT " . PER_PAGE . ' OFFSET ' . ($number - 1) * PER_PAGE)->fetchAll();
    }
} catch (PDOException $error) {
    error_log('Admin page: ' . $error->getMessage());
    http_response_code(503);
    $problem = 'The database cannot be reached. Check that MySQL is running and that inc/config.php is right.';
    $rows = [];
    [$all, $new, $pages] = [0, 0, 1];
}
$token = '<input type="hidden" name="token" value="' . e($_SESSION['token'] ?? '') . '">';
?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Messages | <?= SITE_NAME ?></title>
<link rel="icon" type="image/png" href="assets/img/favicon.png">
<link rel="stylesheet" href="<?= asset('admin.css') ?>">
</head>
<body>
<?php if (!$inside): ?>
<main class="login">
  <h1>Messages</h1>
  <p>Sign in to read what visitors have sent.</p>
<?php if ($problem): ?>
  <p class="problem" role="alert"><?= e($problem) ?></p>
<?php endif ?>
  <form method="post"><?= $token ?>

    <label for="user">User name</label><input id="user" name="user" required autocomplete="username">
    <label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password">
    <button>Sign in</button>
  </form>
</main>
<?php else: ?>
<header>
  <h1>Messages</h1>
  <nav aria-label="Filter">
    <a href="admin.php"<?= $show === 'all' ? ' aria-current="page"' : '' ?>>All (<?= $all ?>)</a>
    <a href="admin.php?show=new"<?= $show === 'new' ? ' aria-current="page"' : '' ?>>Unread (<?= $new ?>)</a>
  </nav>
  <a href="./">View website</a>
  <form method="post"><?= $token ?><button name="do" value="logout" class="plain">Sign out</button></form>
</header>
<main>
<?php if ($problem): ?>
  <p class="problem" role="alert"><?= e($problem) ?></p>
<?php elseif (!$rows): ?>
  <p class="empty"><?= $show === 'new' ? 'You have read every message.' : 'No messages yet. They will appear here when someone uses the contact form.' ?></p>
<?php endif ?>
<?php foreach ($rows as $row): ?>
  <article<?= $row['is_read'] ? '' : ' class="new"' ?>>
    <div class="who">
      <h2><?= e($row['name']) ?></h2>
      <p><a href="mailto:<?= e($row['email']) ?>"><?= e($row['email']) ?></a></p>
<?php if ($row['phone'] !== ''): ?>
      <p><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $row['phone'])) ?>"><?= e($row['phone']) ?></a></p>
<?php endif ?>
      <p><time datetime="<?= date('Y-m-d\TH:i', strtotime($row['created_at'])) ?>"><?= date('j M Y, g:i a', strtotime($row['created_at'])) ?></time></p>
    </div>
    <div>
      <h3><?= e($row['topic']) ?></h3>
      <p class="message"><?= nl2br(e($row['message'])) ?></p>
      <form method="post" action="<?= e($here) ?>"><?= $token ?><input type="hidden" name="id" value="<?= $row['id'] ?>">
        <button name="do" value="<?= $row['is_read'] ? 'unread' : 'read' ?>" class="plain">Mark as <?= $row['is_read'] ? 'unread' : 'read' ?></button>
        <button name="do" value="delete" class="plain" onclick="return confirm('Delete this message? This cannot be undone.')">Delete</button>
      </form>
    </div>
  </article>
<?php endforeach ?>
<?php if ($pages > 1): ?>
  <nav class="pages" aria-label="Pages">
<?php if ($number > 1): ?><a href="admin.php?show=<?= $show ?>&amp;page=<?= $number - 1 ?>">Newer</a><?php endif ?>
    <span>Page <?= $number ?> of <?= $pages ?></span>
<?php if ($number < $pages): ?><a href="admin.php?show=<?= $show ?>&amp;page=<?= $number + 1 ?>">Older</a><?php endif ?>
  </nav>
<?php endif ?>
</main>
<?php endif ?>
</body>
</html>
