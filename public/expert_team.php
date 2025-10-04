<?php
// expert_team.php — Dynamic page showing technical expert team profiles from MySQL
require_once __DIR__ . '/../config/bootstrap.php';

$pdo = pdo_connect();
// Fetch all team members
$stmt = $pdo->query('SELECT * FROM team_members ORDER BY id ASC');
$team_members = $stmt->fetchAll();
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Treznetwork Ltd — Technical Expert Team</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">

<?php include __DIR__ . '/partials/header.php'; ?>

<main class="flex-grow-1 py-5">
  <div class="container">
    <h1 class="mb-4 text-center">Our Technical Expert Team</h1>
    <p class="text-muted text-center mb-5">Meet the skilled professionals driving engineering, installation, and training excellence at Treznetwork Ltd.</p>

    <div class="row g-4">
      <?php foreach ($team_members as $member): ?>
        <div class="col-md-4">
          <div class="card h-100 text-center">
            <img src="/assets/images/team/<?= htmlspecialchars($member['photo']) ?>" class="card-img-top rounded-circle mx-auto mt-3" style="width:150px; height:150px; object-fit:cover;" alt="<?= htmlspecialchars($member['name']) ?>">
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($member['name']) ?></h5>
              <p class="card-text text-muted"><?= htmlspecialchars($member['role']) ?></p>
              <p class="card-text"><?= htmlspecialchars($member['bio']) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
