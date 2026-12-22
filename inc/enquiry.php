<?php
// Loaded by inc/site.php on every page: database, session, the rules for a message, and the details the admin can edit.
require __DIR__ . '/config.php';

const TOPICS = ['Collaboration', 'Interview or press', 'Event invitation', 'Something else'];

// Social links and contact details, editable in admin.php: key => [label, value until the admin saves one]. Empty hides it.
const DETAILS = [
    'instagram' => ['Instagram', 'https://www.instagram.com/priya_darshini_kambala'],
    'youtube'   => ['YouTube', 'https://youtube.com/@priya_darshini_kambala'],
    'facebook'  => ['Facebook', 'https://www.facebook.com/share/1CXtzR1mDF/'],
    'threads'   => ['Threads', 'https://www.threads.com/@priya_darshini_kambala'],
    'email'     => ['Email', ''],
    'phone'     => ['Phone', ''],
    'location'  => ['Location', 'Kurnool, Andhra Pradesh'],
];
const SOCIAL = ['instagram', 'youtube', 'facebook', 'threads'];

function db(): PDO
{
    static $db;
    return $db ??= new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 3,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET time_zone = '+05:30'",
    ]);
}

function query(string $sql, array $values = []): PDOStatement
{
    $statement = db()->prepare($sql);
    $statement->execute($values);
    return $statement;
}

function start_session(): void
{
    session_name('priya');
    session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'use_strict_mode' => true]);
    $_SESSION['token'] ??= bin2hex(random_bytes(32));
}

function token_ok(): bool
{
    return is_string($_POST['token'] ?? null) && hash_equals($_SESSION['token'], $_POST['token']);
}

/** Returns [cleaned values, errors by field]. */
function check_enquiry(array $post): array
{
    $text = fn(string $key) => is_string($post[$key] ?? null) && mb_check_encoding($post[$key], 'UTF-8') ? trim($post[$key]) : '';
    $line = fn(string $key) => preg_replace('/\s+/u', ' ', $text($key));
    $clean = ['name' => $line('name'), 'email' => $line('email'), 'phone' => $line('phone'), 'topic' => $line('topic'), 'message' => str_replace("\r\n", "\n", $text('message'))];
    $errors = [];
    if (mb_strlen($clean['name']) < 2 || mb_strlen($clean['name']) > 100) {
        $errors['name'] = 'Please enter your name.';
    }
    if (strlen($clean['email']) > 190 || !filter_var($clean['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter an email address like name@example.com.';
    }
    if ($clean['phone'] !== '' && !preg_match('/^\+?[0-9 ()\-]{7,20}$/', $clean['phone'])) {
        $errors['phone'] = 'Please check the phone number, or leave it empty.';
    }
    if (!in_array($clean['topic'], TOPICS, true)) {
        $errors['topic'] = 'Please choose what it is about.';
    }
    if (mb_strlen($clean['message']) < 10 || mb_strlen($clean['message']) > 4000) {
        $errors['message'] = 'Please write between 10 and 4,000 characters.';
    }
    return [$clean, $errors];
}

/** The details as saved by the admin, over the defaults. If the database cannot be read, the defaults. */
function details(): array
{
    static $details;
    if ($details === null) {
        $details = array_map(fn($d) => $d[1], DETAILS);
        try {
            $saved = query('SELECT name, value FROM settings')->fetchAll(PDO::FETCH_KEY_PAIR);
            $details = array_merge($details, array_intersect_key($saved, $details));
        } catch (PDOException $error) {
            error_log('Site details not read: ' . $error->getMessage());
        }
    }
    return $details;
}

/** Social links that are filled in: key => link. The label is DETAILS[key][0]. */
function social(): array
{
    return array_filter(array_intersect_key(details(), array_flip(SOCIAL)), fn($link) => $link !== '');
}

/** Email and phone that are filled in: key => [link, text]. */
function contact_links(): array
{
    $links = [];
    if (details()['email'] !== '') {
        $links['email'] = ['mailto:' . details()['email'], details()['email']];
    }
    if (details()['phone'] !== '') {
        $links['phone'] = ['tel:' . preg_replace('/[^0-9+]/', '', details()['phone']), details()['phone']];
    }
    return $links;
}

/** Returns [cleaned details, errors by field] for the admin's form. */
function check_details(array $post): array
{
    $clean = $errors = [];
    foreach (DETAILS as $key => $_) {
        $value = is_string($post[$key] ?? null) && mb_check_encoding($post[$key], 'UTF-8') ? trim(preg_replace('/\s+/u', ' ', $post[$key])) : '';
        $clean[$key] = $value;
        if ($value === '') {
            continue;
        }
        $error = match (true) {
            in_array($key, SOCIAL, true) => strlen($value) <= 300 && filter_var($value, FILTER_VALIDATE_URL) && preg_match('#^https?://#i', $value) ? '' : 'Please paste the full link, starting with https://',
            $key === 'email' => strlen($value) <= 190 && filter_var($value, FILTER_VALIDATE_EMAIL) ? '' : 'Please enter an email address like name@example.com.',
            $key === 'phone' => preg_match('/^\+?[0-9 ()\-]{7,20}$/', $value) ? '' : 'Please check the phone number.',
            default => mb_strlen($value) <= 100 ? '' : 'Please keep it under 100 characters.',
        };
        if ($error !== '') {
            $errors[$key] = $error;
        }
    }
    return [$clean, $errors];
}
