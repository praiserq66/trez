<?php
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/bootstrap.php';

$pdo = pdo_connect();
$alert = null;

// --- ADD MEMBER ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_member'])) {
    $name  = trim($_POST['name']);
    $role  = trim($_POST['role']);
    $bio   = trim($_POST['bio']);
    $photo = null;

    if (!empty($_FILES['photo']['tmp_name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photo = uniqid('team_', true) . '.' . $ext;

        $target = dirname(__DIR__) . '/../assets/images/team/' . $photo;
        if (!is_dir(dirname($target))) mkdir(dirname($target), 0777, true);

        move_uploaded_file($_FILES['photo']['tmp_name'], $target);
    }

    $stmt = $pdo->prepare("INSERT INTO team_members (name, role, bio, photo) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $role, $bio, $photo]);

    $alert = ['type' => 'success', 'msg' => 'Team member added successfully'];
}

// --- DELETE MEMBER ---
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("SELECT photo FROM team_members WHERE id=?");
    $stmt->execute([$id]);
    $photo = $stmt->fetchColumn();

    if ($photo) {
        $path = dirname(__DIR__) . '/../assets/images/team/' . $photo;
        if (file_exists($path)) unlink($path);
    }

    $pdo->prepare("DELETE FROM team_members WHERE id=?")->execute([$id]);
    $alert = ['type' => 'success', 'msg' => 'Team member deleted'];
}

// --- EDIT MEMBER (fetch data) ---
$edit_member = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM team_members WHERE id=?");
    $stmt->execute([$id]);
    $edit_member = $stmt->fetch();
}

// --- UPDATE MEMBER ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_member'])) {
    $id   = (int) $_POST['id'];
    $name = trim($_POST['name']);
    $role = trim($_POST['role']);
    $bio  = trim($_POST['bio']);

    // Get old photo
    $stmt = $pdo->prepare("SELECT photo FROM team_members WHERE id=?");
    $stmt->execute([$id]);
    $old_photo = $stmt->fetchColumn();

    $photo = $old_photo;

    // Replace photo if new one uploaded
    if (!empty($_FILES['photo']['tmp_name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        // Delete old photo
        if ($old_photo) {
            $path = dirname(__DIR__) . '/../assets/images/team/' . $old_photo;
            if (file_exists($path)) unlink($path);
        }

        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photo = uniqid('team_', true) . '.' . $ext;

        $target = dirname(__DIR__) . '/../assets/images/team/' . $photo;
        move_uploaded_file($_FILES['photo']['tmp_name'], $target);
    }

    $stmt = $pdo->prepare("UPDATE team_members SET name=?, role=?, bio=?, photo=? WHERE id=?");
    $stmt->execute([$name, $role, $bio, $photo, $id]);

    $alert = ['type' => 'success', 'msg' => 'Team member updated successfully'];
}

// Fetch all members
$team = $pdo->query("SELECT * FROM team_members ORDER BY id DESC")->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin — Manage Team</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include __DIR__ . '/partials/admin_nav.php'; ?>

<div class="container py-5">
  <h1 class="mb-4">Manage Team</h1>

  <?php if ($alert): ?>
    <div class="alert alert-<?= $alert['type'] ?>"><?= htmlspecialchars($alert['msg']) ?></div>
  <?php endif; ?>

  <!-- Add or Edit Form -->
  <div class="card shadow-sm mb-4">
    <div class="card-header"><?= $edit_member ? "Edit Team Member" : "Add New Team Member" ?></div>
    <div class="card-body">
      <form method="post" enctype="multipart/form-data">
        <?php if ($edit_member): ?>
          <input type="hidden" name="update_member" value="1">
          <input type="hidden" name="id" value="<?= $edit_member['id'] ?>">
        <?php else: ?>
          <input type="hidden" name="add_member" value="1">
        <?php endif; ?>

        <div class="mb-3">
          <label class="form-label">Name</label>
          <input type="text" name="name" class="form-control" value="<?= $edit_member['name'] ?? '' ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Role</label>
          <input type="text" name="role" class="form-control" value="<?= $edit_member['role'] ?? '' ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Bio</label>
          <textarea name="bio" class="form-control" rows="3"><?= $edit_member['bio'] ?? '' ?></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Photo</label>
          <input type="file" name="photo" class="form-control" accept="image/*" <?= $edit_member ? '' : 'required' ?>>
          <?php if ($edit_member && $edit_member['photo']): ?>
            <img src="/../assets/images/team/<?= htmlspecialchars($edit_member['photo']) ?>" 
                 class="mt-2" style="height:80px; border-radius:5px;">
          <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-<?= $edit_member ? 'warning' : 'primary' ?>">
          <?= $edit_member ? "Update Member" : "Add Member" ?>
        </button>
        <?php if ($edit_member): ?>
          <a href="team.php" class="btn btn-secondary">Cancel</a>
        <?php endif; ?>
      </form>
    </div>
  </div>

  <!-- Team List -->
  <h3 class="mb-3">Current Team</h3>
  <div class="row g-3">
    <?php foreach ($team as $member): ?>
      <div class="col-md-4 col-sm-6">
        <div class="card shadow-sm h-100">
          <img src="/../assets/images/team/<?= htmlspecialchars($member['photo']) ?>"
               class="card-img-top" style="height:220px; object-fit:cover;">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($member['name']) ?></h5>
            <h6 class="text-muted"><?= htmlspecialchars($member['role']) ?></h6>
            <p class="card-text"><?= nl2br(htmlspecialchars($member['bio'])) ?></p>
          </div>
          <div class="card-footer d-flex justify-content-between">
            <a href="?edit=<?= $member['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
            <a href="?delete=<?= $member['id'] ?>" class="btn btn-sm btn-danger"
               onclick="return confirm('Delete this team member?')">Delete</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
