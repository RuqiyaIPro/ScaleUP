<?php
session_start();

$req_id = trim($_GET['id'] ?? '');
$requests_file = __DIR__ . '/requests.json';
$users_file    = __DIR__ . '/users.json';
$ideas_file    = __DIR__ . '/data/ideas.jsonl';

$matched_request = null;

if ($req_id !== '' && file_exists($requests_file)) {
    $decoded = json_decode(file_get_contents($requests_file), true);
    if (is_array($decoded)) {
        foreach ($decoded as $item) {
            if (is_array($item) && isset($item['id']) && (string)$item['id'] === $req_id) {
                $matched_request = $item;
                break;
            }
        }
    }
}

$users_list = [];
if (file_exists($users_file)) {
    $decoded_users = json_decode(file_get_contents($users_file), true);
    if (is_array($decoded_users)) {
        $users_list = $decoded_users;
    }
}

$find_email_by_name = function (string $name) use ($users_list): string {
    $target = strtolower(trim($name));
    if ($target === '') {
        return '';
    }
    foreach ($users_list as $u) {
        if (!is_array($u)) {
            continue;
        }
        $u_name  = strtolower(trim((string)($u['username'] ?? '')));
        $u_email = trim((string)($u['userEmail'] ?? $u['email'] ?? ''));
        if ($u_name !== '' && $u_name === $target && $u_email !== '') {
            return $u_email;
        }
    }
    return '';
};

$project_name   = '';
$owner_name     = '';
$owner_email    = '';
$investor_name  = '';
$investor_email = '';
$amount_display = '';
$req_date       = '';
$status_text    = '';
$counterparty_role  = 'Other Party';
$counterparty_name  = 'N/A';
$counterparty_email = 'Not provided';

if ($matched_request !== null) {
    $project_name = (string)($matched_request['project'] ?? $matched_request['project_name'] ?? $matched_request['idea_title'] ?? 'Untitled');

    $investor_name  = (string)($matched_request['investor'] ?? $matched_request['requester'] ?? $matched_request['user'] ?? 'N/A');
    $investor_email = (string)($matched_request['requester_email'] ?? $matched_request['investor_email'] ?? '');
    if ($investor_email === '') {
        $investor_email = $find_email_by_name($investor_name);
    }

    $owner_name  = (string)($matched_request['owner'] ?? $matched_request['idea_owner'] ?? '');
    $owner_email = (string)($matched_request['owner_email'] ?? '');

    if (($owner_name === '' || $owner_email === '') && file_exists($ideas_file)) {
        $lines = file($ideas_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $idea = json_decode($line, true);
            if (!is_array($idea)) {
                continue;
            }
            $idea_title = strtolower(trim((string)($idea['idea_title'] ?? '')));
            if ($idea_title !== '' && $idea_title === strtolower(trim($project_name))) {
                if ($owner_name === '') {
                    $owner_name = (string)($idea['user'] ?? '');
                }
                if ($owner_email === '') {
                    $owner_email = (string)($idea['userEmail'] ?? $idea['email'] ?? '');
                }
                break;
            }
        }
    }

    if ($owner_email === '' && $owner_name !== '') {
        $owner_email = $find_email_by_name($owner_name);
    }

    $current_user  = strtolower(trim((string)($_SESSION['username'] ?? '')));
    $current_email = strtolower(trim((string)($_SESSION['userEmail'] ?? $_SESSION['email'] ?? '')));

    $is_current_investor = (
        ($current_email !== '' && $investor_email !== '' && $current_email === strtolower(trim($investor_email))) ||
        ($current_user !== '' && $investor_name !== '' && $current_user === strtolower(trim($investor_name)))
    );

    $is_current_owner = (
        ($current_email !== '' && $owner_email !== '' && $current_email === strtolower(trim($owner_email))) ||
        ($current_user !== '' && $owner_name !== '' && $current_user === strtolower(trim($owner_name)))
    );

    if ($is_current_owner && !$is_current_investor) {
        $counterparty_role  = 'Investor';
        $counterparty_name  = $investor_name !== '' ? $investor_name : 'N/A';
        $counterparty_email = $investor_email !== '' ? $investor_email : 'Not provided';
    } elseif ($is_current_investor) {
        $counterparty_role  = 'Idea Owner';
        $counterparty_name  = $owner_name !== '' ? $owner_name : 'N/A';
        $counterparty_email = $owner_email !== '' ? $owner_email : 'Not provided';
    } else {
        // عرض افتراضي يوضح المستثمر وصاحب الفكرة إذا كان المستخدم أدمن أو زائراً
        $counterparty_role  = 'Investor';
        $counterparty_name  = $investor_name !== '' ? $investor_name : 'N/A';
        $counterparty_email = $investor_email !== '' ? $investor_email : 'Not provided';
    }

    $raw_amount = (string)($matched_request['amount'] ?? '0');
    $amount_display = (str_starts_with(trim($raw_amount), '$') || stripos($raw_amount, 'capacity') !== false)
        ? $raw_amount
        : '$' . $raw_amount;

    $req_date    = (string)($matched_request['date'] ?? 'N/A');
    $status_text = (string)($matched_request['status'] ?? 'Approved');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Details - ScaleUp</title>
    <link rel="stylesheet" href="details.css">
</head>
<body>

<div class="details-container">
    <h2>Request Details</h2>
    <hr><br>

    <?php if ($matched_request !== null): ?>
        <p><strong>Request ID:</strong> <?php echo htmlspecialchars((string)($matched_request['id'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Project Name:</strong> <?php echo htmlspecialchars($project_name, ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong><?php echo htmlspecialchars($counterparty_role, ENT_QUOTES, 'UTF-8'); ?> Name:</strong> <?php echo htmlspecialchars($counterparty_name, ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong><?php echo htmlspecialchars($counterparty_role, ENT_QUOTES, 'UTF-8'); ?> Email:</strong> <?php echo htmlspecialchars($counterparty_email, ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Investment Amount:</strong> <?php echo htmlspecialchars($amount_display, ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Date:</strong> <?php echo htmlspecialchars($req_date, ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Status:</strong> <span style="color: #447051; font-weight: bold;"><?php echo htmlspecialchars($status_text, ENT_QUOTES, 'UTF-8'); ?></span></p>
    <?php else: ?>
        <p>Request not found.</p>
    <?php endif; ?>

    <br>
    <a href="profile.php?tab=approved" class="back-btn">← Back to Profile</a>
</div>

<script src="details.js"></script>
</body>
</html>