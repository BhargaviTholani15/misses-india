<?php
require __DIR__ . '/inc/site.php';
start_session();
header('Cache-Control: no-store');

$values = ['name' => '', 'email' => '', 'phone' => '', 'topic' => '', 'message' => ''];
$errors = [];
$problem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$values, $errors] = check_enquiry($_POST);
    if (!token_ok()) {
        $problem = 'The page was open for a long time. Please press Send again.';
    } elseif (!$errors) {
        try {
            $ip = $_SERVER['REMOTE_ADDR'];
            if (($_POST['website'] ?? '') !== '') {
                // Only a bot fills the hidden field. It gets the normal thank-you and nothing is saved.
            } elseif (query('SELECT COUNT(*) FROM enquiries WHERE ip = ? AND created_at > NOW() - INTERVAL 1 HOUR', [$ip])->fetchColumn() >= 5) {
                $problem = 'You have sent several messages in the last hour. Please try again later.';
            } else {
                query('INSERT INTO enquiries (name, email, phone, topic, message, ip) VALUES (?, ?, ?, ?, ?, ?)', [...array_values($values), $ip]);
            }
            if ($problem === '') {
                $_SESSION['sent'] = true;
                header('Location: contact.php#form', true, 303);
                exit;
            }
        } catch (PDOException $error) {
            error_log('Enquiry not saved: ' . $error->getMessage());
            $problem = 'Your message could not be sent just now. It is still in the form below, so please try again in a few minutes.';
        }
    }
}
$sent = !empty($_SESSION['sent']);
unset($_SESSION['sent']);

/** Attributes that link a field to its error message. */
$state = fn(string $field) => isset($errors[$field]) ? " aria-invalid=\"true\" aria-describedby=\"$field-error\"" : '';
$error = fn(string $field) => isset($errors[$field]) ? "<small id=\"$field-error\">" . e($errors[$field]) . '</small>' : '';

$page = 'contact.php';
$title = 'Reach Out to Dr. Priya Darshini | Collaborations, Interviews';
$description = 'Reach out to Dr. Priya Darshini, pediatrician and Mrs. India 2026 finalist, about a collaboration, interview or event. Send a message with this short form.';
$schema = [['@type' => 'ContactPage', 'url' => url($page), 'name' => $title, 'about' => ['@id' => url() . '#priya']]];
require __DIR__ . '/inc/header.php';
?>
<section class="contact band">
  <div class="contact-text">
<?php $d = details() ?>
    <h1>Reach out</h1>
    <p class="lead">For a collaboration, an interview or an event with Dr. Priya Darshini, send a message here.</p>
<?php if ($d['location'] !== ''): ?>
    <p>She is based in <?= e($d['location']) ?>. Please include the date and place if you are planning an event.</p>
<?php endif ?>
    <p>This form is not for medical advice. In an emergency, please go to your nearest hospital.</p>
  </div>
  <div id="form">
<?php if ($sent): ?>
    <div class="thanks" role="status">
      <h2>Thank you</h2>
      <p>Your message has been received.</p>
      <a class="more" href="contact.php">Send another message</a>
    </div>
<?php else: ?>
    <form method="post" action="contact.php#form" novalidate>
<?php if ($problem || $errors): ?>
      <p class="problem" role="alert"><?= e($problem ?: 'Please check the marked fields.') ?></p>
<?php endif ?>
      <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
      <p class="trap" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></p>
      <p><label for="name">Your name</label><input id="name" name="name" required maxlength="100" autocomplete="name" value="<?= e($values['name']) ?>"<?= $state('name') ?>><?= $error('name') ?></p>
      <p><label for="email">Email</label><input id="email" name="email" type="email" required maxlength="190" autocomplete="email" value="<?= e($values['email']) ?>"<?= $state('email') ?>><?= $error('email') ?></p>
      <p><label for="phone">Phone (optional)</label><input id="phone" name="phone" type="tel" maxlength="20" autocomplete="tel" value="<?= e($values['phone']) ?>"<?= $state('phone') ?>><?= $error('phone') ?></p>
      <p><label for="topic">What is it about?</label><select id="topic" name="topic" required<?= $state('topic') ?>>
        <option value="">Choose one</option>
<?php foreach (TOPICS as $topic): ?>
        <option<?= $topic === $values['topic'] ? ' selected' : '' ?>><?= $topic ?></option>
<?php endforeach ?>
      </select><?= $error('topic') ?></p>
      <p class="wide"><label for="message">Message</label><textarea id="message" name="message" rows="6" required maxlength="4000"<?= $state('message') ?>><?= e($values['message']) ?></textarea><?= $error('message') ?></p>
      <p class="wide send"><button class="button">Send message</button><span>Your details are used only to reply to you.</span></p>
    </form>
<?php endif ?>
  </div>
<?php if (social() || contact_links()): ?>
  <div class="online">
    <h2>Find her online</h2>
    <ul>
<?php foreach (social() as $key => $href): ?>
      <li><a href="<?= e($href) ?>" rel="me noopener" target="_blank"><?= icon($key) ?><span><b><?= DETAILS[$key][0] ?></b><small><?= e(handle($href)) ?></small></span></a></li>
<?php endforeach ?>
<?php foreach (contact_links() as $key => [$href, $text]): ?>
      <li><a href="<?= e($href) ?>"><?= icon($key) ?><span><b><?= DETAILS[$key][0] ?></b><small><?= e($text) ?></small></span></a></li>
<?php endforeach ?>
    </ul>
  </div>
<?php endif ?>
</section>
<?php require __DIR__ . '/inc/footer.php';
