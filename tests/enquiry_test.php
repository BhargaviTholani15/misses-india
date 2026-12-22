<?php
// Run: php tests/enquiry_test.php
require __DIR__ . '/../inc/enquiry.php';
$good = ['name' => " Asha  Rao ", 'email' => 'asha@example.com', 'phone' => '+91 90000 00000', 'topic' => TOPICS[0], 'message' => 'Please join our event in May.'];
$cases = [
    [[], []],
    [['phone' => ''], []],
    [['name' => 'A'], ['name']],
    [['name' => ['x']], ['name']],
    [['email' => "a@example.com\nBcc: b@example.com"], ['email']],
    [['phone' => '12ab'], ['phone']],
    [['topic' => 'Other'], ['topic']],
    [['message' => 'Hi'], ['message']],
    [['message' => str_repeat('x', 4001)], ['message']],
    [['name' => "\xff\xfe"], ['name']],
];
foreach ($cases as $i => [$change, $want]) {
    [$clean, $errors] = check_enquiry(array_merge($good, $change));
    if (array_keys($errors) !== $want) {
        echo "FAIL case $i: ", json_encode($errors), "\n";
        exit(1);
    }
}
[$clean] = check_enquiry($good);
if ($clean['name'] !== 'Asha Rao') {
    echo "FAIL name not tidied\n";
    exit(1);
}

// Admin's social links and contact details
$details = array_map(fn($d) => $d[1], DETAILS);
$cases = [
    [[], []],
    [['instagram' => '', 'email' => '', 'phone' => '', 'location' => ''], []],
    [['email' => 'team@example.com', 'phone' => '+91 90000 00000'], []],
    [['instagram' => 'javascript://alert(1)'], ['instagram']],
    [['youtube' => 'youtube.com/@x'], ['youtube']],
    [['facebook' => 'https://example.com/' . str_repeat('x', 300)], ['facebook']],
    [['email' => 'not an email'], ['email']],
    [['phone' => 'call me'], ['phone']],
    [['location' => str_repeat('x', 101)], ['location']],
    [['threads' => ['x']], []],
];
foreach ($cases as $i => [$change, $want]) {
    [$clean, $errors] = check_details(array_merge($details, $change));
    if (array_keys($errors) !== $want) {
        echo "FAIL details case $i: ", json_encode($errors), "\n";
        exit(1);
    }
}
[$clean] = check_details(['location' => "  Kurnool,\n Andhra Pradesh "]);
echo $clean['location'] === 'Kurnool, Andhra Pradesh' && $clean['email'] === '' ? "ok\n" : "FAIL details not tidied\n";
