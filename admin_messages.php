<?php
session_start();

$current_email = strtolower(trim($_SESSION['userEmail'] ?? $_SESSION['email'] ?? ''));
$current_name  = trim($_SESSION['username'] ?? '');

$is_admin = (
    $current_email === 'admin1@gmail.com' ||
    strtolower($current_name) === 'admin'
);

if (!$is_admin) {
    header("Location: index.php");
    exit();
}

$messages = [];
$messages_file = __DIR__ . '/messages.json';
if (file_exists($messages_file)) {
    $decoded = json_decode(file_get_contents($messages_file), true);
    if (is_array($decoded)) {
        $messages = $decoded;
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ScaleUp | User Messages</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <a class="brand" href="index.php">Scale<span>Up</span></a>
    <nav class="main-nav" aria-label="Main navigation">
      <a href="index.php">Home</a>
      <a class="nav-button" href="profile.php">My Dashboard</a>
    </nav>
  </header>

  <main class="dashboard-page">
    <div class="dashboard-welcome">
      <div>
        <p class="eyebrow">ADMINISTRATION</p>
        <h1>User Messages</h1>
        <p>Messages submitted by platform users.</p>
      </div>
    </div>

    <section class="dashboard-section">
      <?php if (empty($messages)): ?>
        <div class="table-wrap">
          <p class="empty-state">No messages received yet.</p>
        </div>
      <?php else: ?>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($messages as $msg): ?>
                <tr>
                  <td><strong><?php echo htmlspecialchars($msg['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></strong></td>
                  <td><?php echo htmlspecialchars($msg['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars($msg['message'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                  <td><?php echo htmlspecialchars($msg['date'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
  </main>

  <footer class="site-footer">
    <a class="brand brand-footer" href="index.php">Scale<span>Up</span></a>
    <p>Connecting ideas, investment, and manufacturing.</p>
    <span>© 2026 ScaleUp</span>
  </footer>
</body>
</html>