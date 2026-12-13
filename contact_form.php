<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
        header("Location: index.php?error=1#contact");
        exit();
    }

    $messages_file = __DIR__ . '/messages.json';
    $messages = [];

    if (file_exists($messages_file)) {
        $decoded = json_decode(file_get_contents($messages_file), true);
        if (is_array($decoded)) {
            $messages = $decoded;
        }
    }

    $messages[] = [
        'name'    => $name,
        'email'   => $email,
        'message' => $message,
        'date'    => date('Y-m-d H:i:s'),
    ];

    file_put_contents(
        $messages_file,
        json_encode($messages, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        LOCK_EX
    );

    header("Location: index.php?sent=1#contact");
    exit();
}

header("Location: index.php#contact");
exit();