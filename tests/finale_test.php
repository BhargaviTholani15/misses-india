<?php
// Run: php tests/finale_test.php
require __DIR__ . '/../inc/site.php';
$cases = [
    '2026-12-21 12:00' => '18 days',
    '2027-01-07 23:59' => 'Tomorrow',
    '2027-01-08 00:01' => 'Day 1 of 3',
    '2027-01-10 23:59' => 'Day 3 of 3',
    '2027-01-11 00:01' => 'January 2027',
];
foreach ($cases as $when => $want) {
    $got = finale_status(new DateTimeImmutable($when, new DateTimeZone('Asia/Kolkata')))[0];
    if ($got !== $want) {
        echo "FAIL $when: wanted '$want', got '$got'\n";
        exit(1);
    }
}
echo "ok\n";
