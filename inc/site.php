<?php
// Set to the live address at launch, e.g. 'https://example.com' (no trailing slash).
// While empty, the address is taken from the request, which is fine for local work.
const SITE_URL = '';

const SITE_NAME = 'Dr. Priya Darshini';
const FINALE_OPENS = '2027-01-08T00:00:00+05:30';
const SOCIAL = [
    'Instagram' => 'https://www.instagram.com/priya_darshini_kambala',
    'YouTube'   => 'https://youtube.com/@priya_darshini_kambala',
    'Facebook'  => 'https://www.facebook.com/share/1CXtzR1mDF/',
    'Threads'   => 'https://www.threads.com/@priya_darshini_kambala',
];
// The contact form is hidden for now: no Contact link anywhere, and contact.php goes to the home page. true brings it back.
const ENQUIRIES = false;
const NAV = ['about.php' => 'About', 'mrs-india.php' => 'Mrs. India', 'gallery.php' => 'Gallery'] + (ENQUIRIES ? ['contact.php' => 'Contact'] : []);

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES);
}

/** Absolute URL of a page or asset; the home page is ''. */
function url(string $path = ''): string
{
    if (SITE_URL !== '') {
        return SITE_URL . '/' . $path;
    }
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    if (!preg_match('/^[a-z0-9.\-]+(:\d+)?$/i', $host)) {
        $host = 'localhost';
    }
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    return (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off' ? 'http://' : 'https://') . $host . $dir . '/' . $path;
}

/** Asset path that changes when the file does, so browsers can cache it for a year. */
function asset(string $path): string
{
    return "assets/$path?v=" . filemtime(__DIR__ . "/../assets/$path");
}

/** Responsive <img>. $name is the file name in assets/img without extension. */
function img(string $name, string $alt, string $sizes = '100vw', bool $eager = false): string
{
    [$w, $h] = getimagesize(__DIR__ . "/../assets/img/$name.webp");
    return sprintf(
        '<img src="assets/img/%1$s.webp" srcset="assets/img/%1$s-560.webp 560w, assets/img/%1$s.webp %2$dw" sizes="%3$s" width="%2$d" height="%4$d" alt="%5$s"%6$s>',
        $name, $w, $sizes, $h, e($alt),
        $eager ? ' fetchpriority="high"' : ' loading="lazy" decoding="async"'
    );
}

/** Finale is 8-10 January 2027 in Jaipur. Returns [large text, small text] for that day. */
function finale_status(DateTimeImmutable $now): array
{
    $today = $now->setTimezone(new DateTimeZone('Asia/Kolkata'))->format('Y-m-d');
    $days = (int) (new DateTimeImmutable($today))->diff(new DateTimeImmutable('2027-01-08'))->format('%r%a');
    return match (true) {
        $days > 1   => ["$days days", 'to the grand finale in Jaipur'],
        $days === 1 => ['Tomorrow', 'the grand finale opens in Jaipur'],
        $days > -3  => ['Day ' . (1 - $days) . ' of 3', 'the grand finale is on in Jaipur'],
        default     => ['January 2027', 'the grand finale was held in Jaipur'],
    };
}

function person_schema(): array
{
    return [
        '@type' => 'Person',
        '@id' => url() . '#priya',
        'name' => 'Kambala Priya Darshini',
        'alternateName' => ['Dr. Priya Darshini', 'Dr. K. Priya Darshini', 'ప్రియదర్శిని'],
        'honorificPrefix' => 'Dr.',
        'honorificSuffix' => 'MBBS, DCh, MRCPCH (UK)',
        'url' => url(),
        'image' => url('assets/img/priya-darshini-pink-gown-portrait.webp'),
        'jobTitle' => ['Consultant Pediatrician and Neonatologist', 'Model'],
        'description' => 'Pediatrician, neonatologist and model from Andhra Pradesh. Forever Mrs. India finalist, Season 6, 2026.',
        'worksFor' => ['@type' => 'Hospital', 'name' => 'Gowri Gopal Hospital', 'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Kurnool', 'addressRegion' => 'Andhra Pradesh', 'addressCountry' => 'IN']],
        'birthPlace' => ['@type' => 'Place', 'name' => 'Visakhapatnam, Andhra Pradesh, India'],
        'homeLocation' => ['@type' => 'Place', 'name' => 'Kurnool, Andhra Pradesh, India'],
        'knowsAbout' => ['Pediatrics', 'Neonatology', 'Child health and nutrition', 'Women empowerment', 'Modelling'],
        'sameAs' => array_values(SOCIAL),
    ];
}
