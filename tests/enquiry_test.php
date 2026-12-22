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
echo $clean['name'] === 'Asha Rao' ? "ok\n" : "FAIL name not tidied\n";
