<?php
require_once __DIR__ . '/../config/bootstrap.php';
$pdo = pdo_connect();

// Fetch categories
$categories = $pdo->query("SELECT * FROM gallery_categories ORDER BY name ASC")->fetchAll();

// Handle filter
$category_id = $_GET['category'] ?? null;
if ($category_id) {
    $stmt = $pdo->prepare("SELECT * FROM gallery WHERE category_id = ? ORDER BY uploaded_at DESC");
    $stmt->execute([$category_id]);
    $photos = $stmt->fetchAll();
} else {
    $stmt = $pdo->query("SELECT * FROM gallery ORDER BY uploaded_at DESC");
    $photos = $stmt->fetchAll();
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Treznetwork Ltd — Gallery</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/partials/header.php'; ?>

<main class="container py-5">
  <h1 class="mb-4 text-center">Photo Gallery</h1>

  <!-- Category filter -->
  <div class="mb-4 text-center">
    <a href="gallary.php" class="btn btn-outline-primary btn-sm <?= !$category_id ? 'active' : '' ?>">All</a>
    <?php foreach ($categories as $cat): ?>
      <a href="gallary.php?category=<?= $cat['id'] ?>" class="btn btn-outline-primary btn-sm <?= $category_id == $cat['id'] ? 'active' : '' ?>">
        <?= htmlspecialchars($cat['name']) ?>
      </a>
    <?php endforeach; ?>
  </div>

  <!-- Photos -->
  <div class="row g-4">
    <?php foreach ($photos as $photo): ?>
      <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm">
          <img src="/../assets/images/gallary/<?= htmlspecialchars($photo['filename']) ?>" 
               class="card-img-top" 
               style="object-fit: cover; height: 200px;" 
               alt="Gallery image">
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
