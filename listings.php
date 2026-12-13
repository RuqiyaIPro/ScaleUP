<?php
session_start();

$requests_file = __DIR__ . '/requests.json';
$status_msg = '';
$status_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['approve_listing'])) {
    if (empty($_SESSION['username']) && empty($_SESSION['userEmail'])) {
        header("Location: login.php");
        exit();
    }

    $requester_name  = $_SESSION['username'] ?? $_SESSION['userEmail'];
    $requester_email = $_SESSION['userEmail'] ?? '';
    $item_type       = trim($_POST['item_type'] ?? '');
    $item_title      = trim($_POST['item_title'] ?? '');
    $item_owner      = trim($_POST['item_owner'] ?? '');
    $amount_val      = trim($_POST['amount'] ?? '0');

    if ($item_title !== '') {
        $requests = [];
        if (file_exists($requests_file)) {
            $decoded = json_decode(file_get_contents($requests_file), true);
            if (is_array($decoded)) {
                $requests = $decoded;
            }
        }

        $requests[] = [
            'id'             => 'REQ-' . strtoupper(uniqid()),
            'type'           => $item_type,
            'project_name'   => $item_title,
            'owner'          => $item_owner,
            'requester'      => $requester_name,
            'requester_email'=> $requester_email,
            'amount'         => $amount_val,
            'status'         => 'Approved',
            'date'           => date('Y-m-d H:i:s'),
        ];

        if (file_put_contents($requests_file, json_encode($requests, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX)) {
            $status_type = 'success';
            $status_msg = 'Added "' . $item_title . '" to Approved Requests.';
        } else {
            $status_type = 'error';
            $status_msg = 'Could not save request to requests.json.';
        }
    }
}

$ideas_list = [];
$ideas_path = __DIR__ . '/data/ideas.jsonl';
if (file_exists($ideas_path)) {
    $lines = file($ideas_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $item = json_decode($line, true);
        if (is_array($item)) {
            $ideas_list[] = $item;
        }
    }
}

$factories_list = [];
$factories_path = __DIR__ . '/data/manufacturers.jsonl';
if (file_exists($factories_path)) {
    $lines = file($factories_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $item = json_decode($line, true);
        if (is_array($item)) {
            $factories_list[] = $item;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ScaleUp | Ideas &amp; Manufacturers</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <a class="brand" href="index.php">Scale<span>Up</span></a>
    <nav class="main-nav" aria-label="Main navigation">
      <a href="index.php#about">About</a>
      <a href="index.php#opportunities">Opportunities</a>
      <a href="listings.php">Listings</a>
      <a href="index.php#contact">Contact</a>
      <a class="nav-button" href="profile.php">My Dashboard</a>
    </nav>
  </header>

  <main class="dashboard-page">
    <div class="dashboard-welcome">
      <div>
        <p class="eyebrow">MARKETPLACE</p>
        <h1>Ideas &amp; Manufacturers</h1>
        <p>Browse submitted ideas and factories, or filter ideas by investment amount.</p>
      </div>
    </div>

    <?php if ($status_msg !== ''): ?>
      <p class="form-message <?php echo htmlspecialchars($status_type, ENT_QUOTES, 'UTF-8'); ?>" role="status">
        <?php echo htmlspecialchars($status_msg, ENT_QUOTES, 'UTF-8'); ?>
      </p>
    <?php endif; ?>

    <section class="dashboard-section">
      <div class="filter-row">
        <select id="investor-type-filter" aria-label="Filter listings by type">
          <option value="all">All Listings</option>
          <option value="idea">Ideas Only</option>
          <option value="factory">Factories Only</option>
        </select>

        <input
          type="number"
          id="investor-amount-filter"
          min="0"
          step="any"
          placeholder="Max investment amount ($) for investor"
          aria-label="Filter ideas by maximum investment amount"
        >

        <button type="button" class="small-button" id="investor-reset-filter">Reset</button>
      </div>

      <?php if (empty($ideas_list) && empty($factories_list)): ?>
        <div class="table-wrap">
          <p class="empty-state">No ideas or manufacturers posted yet.</p>
        </div>
      <?php else: ?>
        <div class="ideas-grid" id="investor-listings-grid">
          <?php foreach ($ideas_list as $idea): ?>
            <?php
              $idea_title = $idea['idea_title'] ?? 'Untitled Idea';
              $idea_owner = $idea['user'] ?? 'User';
              $inv_raw    = $idea['expected_investment'] ?? '0';
              $amount_raw = preg_replace('/[^0-9.]/', '', (string)$inv_raw);
              $amount_val = ($amount_raw !== '') ? (float)$amount_raw : 0;
            ?>
            <article class="idea-card" data-type="idea" data-amount="<?php echo htmlspecialchars((string)$amount_val, ENT_QUOTES, 'UTF-8'); ?>">
              <span class="tag">Idea</span>
              <h3><?php echo htmlspecialchars($idea_title, ENT_QUOTES, 'UTF-8'); ?></h3>
              <p><?php echo htmlspecialchars($idea['short_summary'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
              <div class="idea-meta">
                Owner: <?php echo htmlspecialchars($idea_owner, ENT_QUOTES, 'UTF-8'); ?>
                • Amount: $<?php echo htmlspecialchars((string)$inv_raw, ENT_QUOTES, 'UTF-8'); ?>
              </div>
              <?php if (!empty($idea['partner'])): ?>
                <p style="margin-top: 6px;"><strong>Partner:</strong> <?php echo htmlspecialchars($idea['partner'], ENT_QUOTES, 'UTF-8'); ?></p>
              <?php endif; ?>

              <form method="post" action="listings.php">
                <input type="hidden" name="item_type" value="Idea">
                <input type="hidden" name="item_title" value="<?php echo htmlspecialchars($idea_title, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="item_owner" value="<?php echo htmlspecialchars($idea_owner, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="amount" value="<?php echo htmlspecialchars((string)$amount_val, ENT_QUOTES, 'UTF-8'); ?>">
                <button type="submit" name="approve_listing" class="small-button">Approve Request</button>
              </form>
            </article>
          <?php endforeach; ?>

          <?php foreach ($factories_list as $factory): ?>
            <?php
              $materials = [];
              if (($factory['wood'] ?? '') === 'Yes') {
                  $materials[] = 'Wood';
              }
              if (($factory['metals'] ?? '') === 'Yes') {
                  $materials[] = 'Metals';
              }
              $materials_text = !empty($materials) ? implode(', ', $materials) : 'General';
              $factory_owner  = $factory['user'] ?? 'Factory';
              $factory_title  = $factory_owner . ' (' . $materials_text . ')';
            ?>
            <article class="idea-card" data-type="factory" data-amount="">
              <span class="tag">Factory</span>
              <h3><?php echo htmlspecialchars($factory_title, ENT_QUOTES, 'UTF-8'); ?></h3>
              <p>Production period: <?php echo htmlspecialchars($factory['production_period'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
              <div class="idea-meta">
                Capacity: <?php echo htmlspecialchars(($factory['min_capacity'] ?? '') . ' - ' . ($factory['max_capacity'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
              </div>

              <form method="post" action="listings.php">
                <input type="hidden" name="item_type" value="Factory">
                <input type="hidden" name="item_title" value="<?php echo htmlspecialchars($factory_title, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="item_owner" value="<?php echo htmlspecialchars($factory_owner, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="amount" value="0">
                <button type="submit" name="approve_listing" class="small-button">Approve Request</button>
              </form>
            </article>
          <?php endforeach; ?>
        </div>
        <p class="empty-state" id="investor-no-results" style="display: none;">No matching ideas or factories found.</p>
      <?php endif; ?>
    </section>
  </main>

  <footer class="site-footer">
    <a class="brand brand-footer" href="index.php">Scale<span>Up</span></a>
    <p>Connecting ideas, investment, and manufacturing.</p>
    <span>© 2026 ScaleUp</span>
  </footer>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const typeFilter = document.getElementById("investor-type-filter");
      const amountFilter = document.getElementById("investor-amount-filter");
      const resetBtn = document.getElementById("investor-reset-filter");
      const cards = document.querySelectorAll("#investor-listings-grid .idea-card");
      const emptyMsg = document.getElementById("investor-no-results");

      function runInvestorFilter() {
        const selectedType = typeFilter ? typeFilter.value : "all";
        const maxAmount = (amountFilter && amountFilter.value.trim() !== "")
          ? parseFloat(amountFilter.value)
          : null;

        let shown = 0;

        cards.forEach(function (card) {
          const cardType = card.getAttribute("data-type");
          const rawAmount = card.getAttribute("data-amount");
          const cardAmount = (rawAmount !== "") ? parseFloat(rawAmount) : null;

          let visible = true;

          if (selectedType !== "all" && cardType !== selectedType) {
            visible = false;
          }

          if (visible && maxAmount !== null && !Number.isNaN(maxAmount)) {
            if (cardType !== "idea" || cardAmount === null || Number.isNaN(cardAmount) || cardAmount > maxAmount) {
              visible = false;
            }
          }

          card.style.display = visible ? "" : "none";
          if (visible) shown++;
        });

        if (emptyMsg) {
          emptyMsg.style.display = (cards.length > 0 && shown === 0) ? "" : "none";
        }
      }

      if (typeFilter) typeFilter.addEventListener("change", runInvestorFilter);
      if (amountFilter) amountFilter.addEventListener("input", runInvestorFilter);
      if (resetBtn) {
        resetBtn.addEventListener("click", function () {
          if (typeFilter) typeFilter.value = "all";
          if (amountFilter) amountFilter.value = "";
          runInvestorFilter();
        });
      }
    });
  </script>
</body>
</html>