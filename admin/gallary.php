<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/bootstrap.php';

$pdo = pdo_connect();
$alert = null;

// Fetch categories
$categories = $pdo->query("SELECT * FROM gallery_categories ORDER BY name ASC")->fetchAll();

// Add category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_category'])) {
    $name = trim($_POST['new_category']);
    if ($name !== '') {
        $stmt = $pdo->prepare("INSERT INTO gallery_categories (name) VALUES (?)");
        $stmt->execute([$name]);
        $alert = ['type' => 'success', 'msg' => 'New category added'];
    }
}

// Upload photos
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['photos'])) {
    $category_id = $_POST['category_id'] ?? null;
    foreach ($_FILES['photos']['tmp_name'] as $key => $tmp_name) {
        if ($_FILES['photos']['error'][$key] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['photos']['name'][$key], PATHINFO_EXTENSION);
            $filename = uniqid('gallery_', true) . '.' . $ext;
            $target = __DIR__ . '/../assets/images/gallary/' . $filename;
            if (move_uploaded_file($tmp_name, $target)) {
                $stmt = $pdo->prepare("INSERT INTO gallery (filename, category_id) VALUES (?, ?)");
                $stmt->execute([$filename, $category_id ?: null]);
            }
        }
    }
    $alert = ['type' => 'success', 'msg' => 'Photos uploaded successfully'];
}

// Delete photo
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("SELECT filename FROM gallery WHERE id=?");
    $stmt->execute([$id]);
    $file = $stmt->fetchColumn();
    if ($file) {
        $path = __DIR__ . '/../assets/images/gallary/' . $file;
        if (file_exists($path)) unlink($path);
        $stmt = $pdo->prepare("DELETE FROM gallery WHERE id=?");
        $stmt->execute([$id]);
        $alert = ['type' => 'success', 'msg' => 'Photo deleted'];
    }
}

// Delete category (optional, cascade or set null)
if (isset($_GET['delete_category'])) {
    $id = (int) $_GET['delete_category'];
    $pdo->prepare("DELETE FROM gallery_categories WHERE id=?")->execute([$id]);
    $alert = ['type' => 'success', 'msg' => 'Category deleted (photos set to Uncategorized)'];
}

// Fetch all photos with categories
$stmt = $pdo->query("SELECT g.*, c.name as category_name 
                     FROM gallery g 
                     LEFT JOIN gallery_categories c ON g.category_id = c.id 
                     ORDER BY uploaded_at DESC");
$photos = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin — Manage Gallery</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include __DIR__ . '/partials/admin_nav.php'; ?>

<div class="container py-5">
  <h1 class="mb-4">Manage Gallery</h1>

  <?php if ($alert): ?>
    <div class="alert alert-<?= $alert['type'] ?>"><?= htmlspecialchars($alert['msg']) ?></div>
  <?php endif; ?>

  <!-- Category Management -->
  <div class="row mb-4">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-header">Add Category</div>
        <div class="card-body">
          <form method="post">
            <div class="input-group">
              <input type="text" name="new_category" class="form-control" placeholder="Category name" required>
              <button type="submit" class="btn btn-secondary">Add</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-header">Existing Categories</div>
        <ul class="list-group list-group-flush">
          <?php foreach ($categories as $cat): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <?= htmlspecialchars($cat['name']) ?>
              <a href="?delete_category=<?= $cat['id'] ?>" class="btn btn-sm btn-danger"
                 onclick="return confirm('Delete this category? Photos will be uncategorized.')">Delete</a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>

  <!-- Upload Form -->
  <div class="card mb-4 shadow-sm">
    <div class="card-header">Upload New Photos</div>
    <div class="card-body">
      <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label">Category</label>
          <select name="category_id" class="form-select">
            <option value="">Uncategorized</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <input type="file" name="photos[]" class="form-control" multiple required>
        </div>
        <button type="submit" class="btn btn-primary">Upload</button>
      </form>
    </div>
  </div>

  <!-- Gallery Photos -->
  <h3 class="mb-3">Gallery Photos</h3>
  <div class="row g-3">
    <?php foreach ($photos as $photo): ?>
      <div class="col-md-3 col-sm-6">
        <div class="card shadow-sm">
          <img src="/../assets/images/gallary/<?= htmlspecialchars($photo['filename']) ?>"
               class="card-img-top" style="height:200px; object-fit:cover;">
          <div class="card-body text-center">
            <span class="badge bg-info mb-2"><?= htmlspecialchars($photo['category_name'] ?: 'Uncategorized') ?></span>
            <a href="?delete=<?= $photo['id'] ?>" class="btn btn-sm btn-danger"
               onclick="return confirm('Delete this photo?')">Delete</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
