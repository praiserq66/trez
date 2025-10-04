<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/bootstrap.php';

$pdo = pdo_connect();

// Stats
$total_messages = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
$total_team     = $pdo->query("SELECT COUNT(*) FROM team_members")->fetchColumn();
$total_photos   = $pdo->query("SELECT COUNT(*) FROM gallery")->fetchColumn();

// Recent messages
$recent_messages = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Messages per month (last 6 months)
$stmt = $pdo->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count
    FROM contacts
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    GROUP BY month
    ORDER BY month ASC
");
$chart_data = $stmt->fetchAll();

// Prepare data for Chart.js
$months = [];
$counts = [];
foreach ($chart_data as $row) {
    $months[] = $row['month'];
    $counts[] = $row['count'];
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard — Treznetwork Ltd</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include __DIR__ . '/partials/admin_nav.php'; ?>

<div class="container py-5">
  <h1 class="mb-4">Dashboard</h1>

  <!-- Stats Overview -->
  <div class="row g-4 mb-5">
    <div class="col-md-4">
      <div class="card shadow-sm text-center p-4">
        <h5>Total Messages</h5>
        <p class="display-6"><?= $total_messages ?></p>
        <a href="messages.php" class="btn btn-sm btn-outline-primary">View</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm text-center p-4">
        <h5>Team Members</h5>
        <p class="display-6"><?= $total_team ?></p>
        <a href="team.php" class="btn btn-sm btn-outline-primary">Manage</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm text-center p-4">
        <h5>Gallery Photos</h5>
        <p class="display-6"><?= $total_photos ?></p>
        <a href="gallary.php" class="btn btn-sm btn-outline-primary">Manage</a>
      </div>
    </div>
  </div>

  <!-- Chart Section -->
  <div class="card shadow-sm mb-5">
    <div class="card-header">Messages per Month</div>
    <div class="card-body">
      <canvas id="messagesChart" height="50"></canvas>
    </div>
  </div>

  <!-- Recent Messages -->
  <div class="card shadow-sm">
    <div class="card-header">Recent Messages</div>
    <div class="card-body">
      <?php if ($recent_messages): ?>
        <ul class="list-group">
          <?php foreach ($recent_messages as $msg): ?>
            <li class="list-group-item">
              <strong><?= htmlspecialchars($msg['name']) ?></strong>
              <small class="text-muted">(<?= htmlspecialchars($msg['email']) ?>)</small><br>
              <?= nl2br(htmlspecialchars(substr($msg['message'], 0, 100))) ?>...
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p class="text-muted">No messages yet.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('messagesChart').getContext('2d');
  new Chart(ctx, {
    type: 'line',
    data: {
      labels: <?= json_encode($months) ?>,
      datasets: [{
        label: 'Messages',
        data: <?= json_encode($counts) ?>,
        borderColor: 'rgba(54, 162, 235, 1)',
        backgroundColor: 'rgba(54, 162, 235, 0.2)',
        tension: 0.3,
        fill: true
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: true },
      },
      scales: {
        y: {
          beginAtZero: true,
          precision: 0
        }
      }
    }
  });
</script>
</body>
</html>
