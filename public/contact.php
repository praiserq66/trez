<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../app/models/Contact.php';
require_once __DIR__ . '/../config/mailer.php';


$pdo = pdo_connect();
$contactModel = new Contact($pdo);


$alert = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$token = $_POST['csrf'] ?? '';
if (!csrf_check($token)) {
$alert = ['type'=>'danger','msg'=>'Invalid CSRF token'];
} else {
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');
if ($name==='' || $email==='' || $message==='') {
$alert = ['type'=>'danger','msg'=>'Please complete all fields'];
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
$alert = ['type'=>'danger','msg'=>'Please enter a valid email address'];
} else {
if ($contactModel->create($name,$email,$message)) {
// Send email notification
send_notification($name, $email, $message);
$alert = ['type'=>'success','msg'=>'Thanks — your message was received.'];
} else {
$alert = ['type'=>'danger','msg'=>'Failed to save message'];
}
}
}
}



?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Treznetwork Ltd — Engineering & Services</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">
<?php include __DIR__ . '/partials/header.php'; ?>

<main class="flex-grow-1">
  

  <section id="contact" class="py-5 bg-white">
<div class="container">
<h3>Get in touch</h3>

     	 <p class="text-muted">Tell us about your project and we'll respond within one business day.</p>

      <?php if ($alert): ?>
<div class="alert alert-<?= htmlspecialchars($alert['type']) ?>"><?= htmlspecialchars($alert['msg']) ?></div>
<?php endif; ?>

      <div class="row g-4">
        <div class="col-md-6">
          <form method="post" novalidate>
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">
            <div class="mb-3"><label class="form-label">Full name</label><input name="name" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Email</label><input name="email" type="email" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Message</label><textarea name="message" class="form-control" rows="6" required></textarea></div>
            <button class="btn btn-primary" type="submit">Send message</button>
          </form>
        </div>

        <div class="col-md-6">
          <div class="card p-3 mb-3"><strong>Headquarters</strong><div class="text-muted">Leeds/Bradford, United Kingdom <br> BD1 2RF <br> +447786936691</div></div>
          <div class="card p-3 mb-3"><strong>FrontDesk</strong><div class="text-muted">admin@treznetwork.ng</div></div>
          <div class="card p-3"><strong>Careers</strong><div class="text-muted">careers@treznetwork.ng</div></div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>