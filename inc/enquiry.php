<?php
// Shared by contact.php and admin.php: database, session and the rules for an enquiry.
require __DIR__ . '/config.php';

const TOPICS = ['Event or appearance', 'Modelling or brand collaboration', 'Health talk or awareness programme', 'Press or interview', 'Something else'];

function db(): PDO
{
    static $db;
    return $db ??= new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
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
