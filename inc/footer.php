</main>
<footer class="foot">
  <div class="foot-top">
    <div>
      <p class="foot-call">Follow her journey</p>
      <p>From the hospital to the Mrs. India finale in Jaipur.</p>
    </div>
    <a class="button light" href="<?= SOCIAL['Instagram'] ?>" rel="me noopener" target="_blank">Instagram</a>
  </div>
  <div class="foot-links">
    <ul aria-label="Pages">
<?php foreach (NAV as $file => $label): ?>
      <li><a href="<?= $file ?>"><?= $label ?></a></li>
<?php endforeach ?>
    </ul>
    <ul aria-label="Social media">
<?php foreach (SOCIAL as $name => $href): ?>
      <li><a href="<?= $href ?>" rel="me noopener" target="_blank"><?= $name ?></a></li>
<?php endforeach ?>
    </ul>
  </div>
  <div class="foot-end">
    <p>© <?= date('Y') ?> Dr. Kambala Priya Darshini. Pediatrician, neonatologist and model. Kurnool, Andhra Pradesh.</p>
    <p lang="te" class="telugu">ప్రియదర్శిని</p>
  </div>
</footer>
</body>
</html>
