<?php
session_start();

$current_email = strtolower(trim($_SESSION['userEmail'] ?? $_SESSION['email'] ?? ''));

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$current_user = $_SESSION['username'] ?? '';
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'ideas';

$requests_file = "requests.json";
$all_requests = [];

if (file_exists($requests_file)) {
    $json_data = file_get_contents($requests_file);
    $decoded = json_decode($json_data, true);
    if (is_array($decoded)) {
        $all_requests = $decoded;
    }
}

$my_owned_projects = [];
$user_posts = [];

$ideas_file = __DIR__ . '/data/ideas.jsonl';
if (file_exists($ideas_file)) {
    $lines = file($ideas_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $idea = json_decode($line, true);
        if (is_array($idea)) {
            $idea_owner = trim($idea['user'] ?? '');
            $idea_email = strtolower(trim($idea['userEmail'] ?? $idea['email'] ?? ''));
            $is_owner = ($current_email !== '' && $idea_email !== '')
                ? ($idea_email === $current_email)
                : ($idea_owner !== '' && strtolower($idea_owner) === strtolower(trim($current_user)));

            if ($is_owner) {
                $idea['post_type'] = 'Idea';
                $user_posts[] = $idea;
                if (!empty($idea['idea_title'])) {
                    $my_owned_projects[] = strtolower(trim((string)$idea['idea_title']));
                }
            }
        }
    }
}

$factories_file = __DIR__ . '/data/manufacturers.jsonl';
if (file_exists($factories_file)) {
    $lines = file($factories_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $factory = json_decode($line, true);
        if (is_array($factory)) {
            $f_owner = trim($factory['user'] ?? '');
            $f_email = strtolower(trim($factory['userEmail'] ?? $factory['email'] ?? ''));
            $is_owner = ($current_email !== '' && $f_email !== '')
                ? ($f_email === $current_email)
                : ($f_owner !== '' && strtolower($f_owner) === strtolower(trim($current_user)));

            $materials = [];
            if (($factory['wood'] ?? '') === 'Yes') {
                $materials[] = 'Wood';
            }
            if (($factory['metals'] ?? '') === 'Yes') {
                $materials[] = 'Metals';
            }
            $materials_text = !empty($materials) ? implode(', ', $materials) : 'General';
            $f_title = ($factory['user'] ?? 'Factory') . ' (' . $materials_text . ')';

            if ($is_owner) {
                $my_owned_projects[] = strtolower(trim($f_title));
                $user_posts[] = [
                    'post_type'           => 'Factory',
                    'idea_title'          => $f_title,
                    'short_summary'       => 'Period: ' . ($factory['production_period'] ?? ''),
                    'expected_investment' => 'Capacity: ' . ($factory['min_capacity'] ?? '') . ' - ' . ($factory['max_capacity'] ?? ''),
                    'partner'             => $materials_text,
                    'product_image'       => $factory['product_image'] ?? '',
                    'date'                => $factory['date'] ?? ''
                ];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ScaleUp - Profile</title>
    <link rel="stylesheet" href="profile.css">
</head>
<body>
    <div class="profile-layout">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <nav class="nav-menu">
                <a href="index.php" class="nav-link">🏠 Home</a>
                <a href="profile.php?tab=ideas" class="nav-link <?php echo ($tab == 'ideas') ? 'active' : ''; ?>">💡 Ideas</a>
                <a href="profile.php?tab=approved" class="nav-link <?php echo ($tab == 'approved') ? 'active' : ''; ?>">✅ Approved Requests</a>
                <a href="profile.php?tab=pending" class="nav-link <?php echo ($tab == 'pending') ? 'active' : ''; ?>">⏳ Pending Approval</a>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <main class="main-content">
            <div class="profile-card">
                <img src="empty_profile.jpg" alt="Profile Picture" width="64" height="64" style="border-radius: 50%; object-fit: cover;" />
                <div>
                    <h3 class="user-name"><?php echo htmlspecialchars($current_user, ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p class="user-status">Active User</p>
                </div>
            </div>

            <hr class="divider">

            <div class="content-area">
                <?php if ($tab == 'ideas'): ?>
                    <div class="tab-panel active">
                        <div class="section-header">
                            <h2>Your Ideas &amp; Factories</h2>
                            <a href="page1.php" class="btn-add">+ Add Idea</a>
                        </div>

                        <?php if (!empty($user_posts)): ?>
                            <?php foreach ($user_posts as $post): ?>
                                <div class="empty-card" style="text-align: left; margin-bottom: 14px;">
                                    <?php if (!empty($post['product_image'])): ?>
                                        <img src="uploads/<?php echo htmlspecialchars($post['product_image'], ENT_QUOTES, 'UTF-8'); ?>" alt="Post Image" width="150" style="border-radius: 6px; margin-bottom: 10px;">
                                    <?php endif; ?>
                                    <h3><?php echo htmlspecialchars($post['idea_title'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h3>
                                    <p><strong>Type:</strong> <?php echo htmlspecialchars($post['post_type'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                                    <p><?php echo htmlspecialchars($post['short_summary'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                                    <?php if (($post['post_type'] ?? '') === 'Idea'): ?>
                                        <p><strong>Investment:</strong> $<?php echo htmlspecialchars($post['expected_investment'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                                        <p><strong>Partner:</strong> <?php echo htmlspecialchars($post['partner'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
                                    <?php else: ?>
                                        <p><strong><?php echo htmlspecialchars($post['expected_investment'] ?? '', ENT_QUOTES, 'UTF-8'); ?></strong></p>
                                    <?php endif; ?>
                                    <?php if (!empty($post['date'])): ?>
                                        <p><strong>Date:</strong> <?php echo htmlspecialchars($post['date'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-card">
                                <p>You haven't submitted any ideas or factories yet. Click "+ Add Idea" above to start!</p>
                            </div>
                        <?php endif; ?>
                    </div>

                <?php elseif ($tab == 'approved'): ?>
                    <div class="tab-panel active">
                        <div class="section-header">
                            <h2>Accepted Requests</h2>
                            <p class="section-desc">Review approved investment requests.</p>
                        </div>

                        <div class="table-wrapper">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Request ID</th>
                                        <th>Project Name</th>
                                        <th>Investor</th>
                                        <th>Amount</th>
                                        <th>Approval Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $has_approved = false;
                                    $session_user_lower = strtolower(trim((string)$current_user));

                                    foreach ($all_requests as $req) {
                                        if (!is_array($req)) {
                                            continue;
                                        }
                                        if (!isset($req['status']) || $req['status'] !== 'Approved') {
                                            continue;
                                        }

                                        $req_id       = (string)($req['id'] ?? '');
                                        $project_name = (string)($req['project'] ?? $req['project_name'] ?? $req['idea_title'] ?? 'Untitled');
                                        $investor     = (string)($req['investor'] ?? $req['requester'] ?? $req['user'] ?? '');
                                        $owner        = (string)($req['owner'] ?? $req['idea_owner'] ?? '');
                                        $req_email    = strtolower(trim((string)($req['requester_email'] ?? $req['investor_email'] ?? $req['email'] ?? '')));

                                        $is_requester = (
                                            ($session_user_lower !== '' && strtolower(trim($investor)) === $session_user_lower) ||
                                            ($current_email !== '' && $req_email !== '' && $req_email === $current_email)
                                        );

                                        $is_project_owner = (
                                            ($session_user_lower !== '' && strtolower(trim($owner)) === $session_user_lower) ||
                                            in_array(strtolower(trim($project_name)), $my_owned_projects, true)
                                        );

                                        if (!$is_requester && !$is_project_owner) {
                                            continue;
                                        }

                                        $has_approved = true;
                                        $amount       = (string)($req['amount'] ?? '0');
                                        $req_date     = (string)($req['date'] ?? '');
                                        $status_text  = (string)($req['status'] ?? 'Approved');

                                        echo "<tr>";
                                        echo "<td><strong>" . htmlspecialchars($req_id, ENT_QUOTES, 'UTF-8') . "</strong></td>";
                                        echo "<td><strong>" . htmlspecialchars($project_name, ENT_QUOTES, 'UTF-8') . "</strong></td>";
                                        echo "<td>" . htmlspecialchars($investor !== '' ? $investor : 'N/A', ENT_QUOTES, 'UTF-8') . "</td>";
                                        echo "<td>" . htmlspecialchars($amount, ENT_QUOTES, 'UTF-8') . "</td>";
                                        echo "<td>" . htmlspecialchars($req_date, ENT_QUOTES, 'UTF-8') . "</td>";
                                        echo "<td><span class='status-approved'>" . htmlspecialchars($status_text, ENT_QUOTES, 'UTF-8') . "</span></td>";
                                        echo "<td><a class='view-link' href='details.php?id=" . urlencode($req_id) . "'>View Details</a></td>";
                                        echo "</tr>";
                                    }

                                    if (!$has_approved) {
                                        echo "<tr><td colspan='7' class='table-empty-msg'>No approved requests found.</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                <?php elseif ($tab == 'pending'): ?>
                    <div class="tab-panel active">
                        <div class="section-header">
                            <h2>Pending Approval</h2>
                            <p class="section-desc">Your posted ideas and factories that haven't been approved yet.</p>
                        </div>

                        <?php
                        $approved_projects = [];
                        foreach ($all_requests as $req) {
                            if (!is_array($req)) {
                                continue;
                            }
                            $approved_title = $req['project'] ?? $req['project_name'] ?? '';
                            if (isset($req['status']) && $req['status'] === 'Approved' && $approved_title !== '') {
                                $approved_projects[] = strtolower(trim((string)$approved_title));
                            }
                        }

                        $pending_items = [];

                        $ideas_path = __DIR__ . '/data/ideas.jsonl';
                        if (file_exists($ideas_path)) {
                            $lines = file($ideas_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                            $idx = 1;
                            foreach ($lines as $line) {
                                $idea = json_decode($line, true);
                                if (is_array($idea)) {
                                    $idea_owner = trim($idea['user'] ?? '');
                                    $idea_email = strtolower(trim($idea['userEmail'] ?? $idea['email'] ?? ''));

                                    $is_my_idea = ($current_email !== '' && $idea_email !== '')
                                        ? ($idea_email === $current_email)
                                        : ($idea_owner !== '' && strtolower($idea_owner) === strtolower(trim($current_user)));

                                    $title = trim($idea['idea_title'] ?? 'Idea');
                                    $is_not_approved = !in_array(strtolower($title), $approved_projects, true);

                                    if ($is_my_idea && $is_not_approved) {
                                        $pending_items[] = [
                                            'id'      => 'IDEA-' . $idx,
                                            'type'    => 'Idea',
                                            'project' => $title,
                                            'amount'  => '$' . ($idea['expected_investment'] ?? '0'),
                                            'date'    => $idea['date'] ?? date('Y-m-d')
                                        ];
                                    }
                                    $idx++;
                                }
                            }
                        }

                        $factories_path = __DIR__ . '/data/manufacturers.jsonl';
                        if (file_exists($factories_path)) {
                            $lines = file($factories_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                            $f_idx = 1;
                            foreach ($lines as $line) {
                                $factory = json_decode($line, true);
                                if (is_array($factory)) {
                                    $f_owner = trim($factory['user'] ?? '');
                                    $f_email = strtolower(trim($factory['userEmail'] ?? $factory['email'] ?? ''));

                                    $is_my_factory = ($current_email !== '' && $f_email !== '')
                                        ? ($f_email === $current_email)
                                        : ($f_owner !== '' && strtolower($f_owner) === strtolower(trim($current_user)));

                                    $materials = [];
                                    if (($factory['wood'] ?? '') === 'Yes') {
                                        $materials[] = 'Wood';
                                    }
                                    if (($factory['metals'] ?? '') === 'Yes') {
                                        $materials[] = 'Metals';
                                    }
                                    $materials_text = !empty($materials) ? implode(', ', $materials) : 'General';
                                    $f_title = ($f_owner !== '' ? $f_owner : 'Factory') . ' (' . $materials_text . ')';
                                    $is_not_approved = !in_array(strtolower($f_title), $approved_projects, true);

                                    if ($is_my_factory && $is_not_approved) {
                                        $pending_items[] = [
                                            'id'      => 'FAC-' . $f_idx,
                                            'type'    => 'Factory',
                                            'project' => $f_title,
                                            'amount'  => ($factory['min_capacity'] ?? '') . ' - ' . ($factory['max_capacity'] ?? ''),
                                            'date'    => $factory['date'] ?? date('Y-m-d')
                                        ];
                                    }
                                    $f_idx++;
                                }
                            }
                        }
                        ?>

                        <div class="table-wrapper">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Type</th>
                                        <th>Project / Factory</th>
                                        <th>Amount / Capacity</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($pending_items)): ?>
                                        <?php foreach ($pending_items as $item): ?>
                                            <tr>
                                                <td><strong><?php echo htmlspecialchars($item['id'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                                <td><?php echo htmlspecialchars($item['type'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td><strong><?php echo htmlspecialchars($item['project'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                                <td><?php echo htmlspecialchars($item['amount'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td><?php echo htmlspecialchars($item['date'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td><span style='color:#b78103; font-weight:bold;'>⏳ Pending Approval</span></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="6" class="table-empty-msg">No unapproved ideas or factories found for your account.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>