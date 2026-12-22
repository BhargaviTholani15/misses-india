</main>
<footer class="foot">
<?php if ($page !== 'contact.php'): ?>
  <div class="foot-top">
    <div>
      <p class="foot-call">Follow her journey</p>
      <p>For a collaboration or an interview, send her a message.</p>
    </div>
    <a class="button light" href="contact.php">Reach out</a>
  </div>
<?php endif ?>
  <div class="foot-links">
    <ul aria-label="Pages">
<?php foreach (NAV as $file => $label): ?>
      <li><a href="<?= $file ?>"><?= $label ?></a></li>
<?php endforeach ?>
    </ul>
    <ul class="socials" aria-label="Social media">
<?php foreach (social() as $key => $href): ?>
      <li><a href="<?= e($href) ?>" rel="me noopener" target="_blank"><?= icon($key) ?><?= DETAILS[$key][0] ?></a></li>
<?php endforeach ?>
<?php foreach (contact_links() as $key => [$href, $text]): ?>
      <li><a href="<?= e($href) ?>"><?= icon($key) ?><?= e($text) ?></a></li>
<?php endforeach ?>
    </ul>
  </div>
  <div class="foot-end">
    <p>© <?= date('Y') ?> Dr. Kambala Priya Darshini. Pediatrician, neonatologist and model.<?= details()['location'] !== '' ? ' ' . e(details()['location']) . '.' : '' ?></p>
    <p lang="te" class="telugu">ప్రియదర్శిని</p>
  </div>
  <p class="credit">Developed by <a href="https://pengwinsolutions.in" target="_blank" rel="noopener">Pengwin Solutions</a></p>
</footer>
<?php if (social()): ?>
<nav class="rail" aria-label="Follow Dr. Priya Darshini">
<?php foreach (social() as $key => $href): ?>
  <a href="<?= e($href) ?>" rel="me noopener" target="_blank" title="<?= DETAILS[$key][0] ?>"><?= icon($key) ?><span class="sr"><?= DETAILS[$key][0] ?></span></a>
<?php endforeach ?>
</nav>
<?php endif ?>
</body>
</html>
