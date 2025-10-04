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
<style>
    .about-hero {
      background: url('../assets/images/trezback.png') center/cover no-repeat;
      color: white;
      padding: 100px 0;
      text-align: left;
    }
    .icon-box {
      padding: 20px;
      border-radius: 12px;
      background: #f8f9fa;
      text-align: center;
      transition: 0.3s;
    }
    .icon-box:hover {
      background: #e9ecef;
      transform: translateY(-5px);
    }
  </style>
</head>
<body class="d-flex flex-column min-vh-100">
<?php include __DIR__ . '/partials/header.php'; ?>

<main class="flex-grow-1">
  <section class="about-hero d-flex align-items-center justify-content-center">
    <div class="container">
      <h1 class="fw-bold" >Your Partner in Engineering, Installation & Training</h1>
      <p class="fw-bold">Treznetwork provides reliable engineering services, expert installation & commissioning, and hands-on training solutions.</p>
    </div>
  </section>

  <section id="services" class="py-5">
    <div class="container">
      <!-- services cards (same content as earlier) -->
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card h-100"><div class="card-body"><h5>Engineering Services</h5><p class="text-muted" >Design, consulting, and implementation.</p> <p class="text-muted" style="text-align: justify;"> We can assist at any stage of a project with a range of services including: <br>
<ul class="list-unstyled">
        <li><i class="fas fa-check-circle text-success me-2"></i> FEED studies and system specifications</li>
        <li><i class="fas fa-check-circle text-success me-2"></i> Migration philosophies</li>
        <li><i class="fas fa-check-circle text-success me-2"></i> Mismeasurement reporting</li>
        <li><i class="fas fa-check-circle text-success me-2"></i> Documentation</li>
		<li><i class="fas fa-check-circle text-success me-2"></i> Procurement of different Equipment such as flow computer, flow meters and control systems.</li>
        
      </ul>
 
</p>
<img src="../assets/images/3.webp" class="img-fluid rounded shadow" alt="TrezNetwork Office">
</div></div>
        </div>
        <div class="col-md-4">
          <div class="card h-100"><div class="card-body"><h5>Installation & Commissioning</h5><p class="text-muted">Expert setup and integration.</p> <p class="text-muted" style="text-align: justify;"> 
<ul class="list-unstyled">
        <li><i class="fas fa-check-circle text-success me-2"></i> Installation supervision of metering systems</li>
        <li><i class="fas fa-check-circle text-success me-2"></i> Pre-commissioning checks and tests</li>
        <li><i class="fas fa-check-circle text-success me-2"></i> Commissioning to approved SAT procedures</li>
        <li><i class="fas fa-check-circle text-success me-2"></i> Operational support on start-up</li>
		<li><i class="fas fa-check-circle text-success me-2"></i> Live flow condition configuration</li>
        <li><i class="fas fa-check-circle text-success me-2"></i> Calibration services including: Flow meter laboratory calibration, Flow meter proving</li>
        <li><i class="fas fa-check-circle text-success me-2"></i> Sampler water injection proving</li>
        <li><i class="fas fa-check-circle text-success me-2"></i> Gas analyzer calibration</li>
      </ul>

</p> 
<img src="../assets/images/2.jpg" class="img-fluid rounded shadow" alt="TrezNetwork Office">
</div></div>
        </div>
        <div class="col-md-4">
          <div class="card h-100"><div class="card-body"><h5>Training Services</h5><p class="text-muted">Tailored training programs.</p> <p class="text-muted" style="text-align: justify;"> Aimed at metering technicians, engineers and managers alike, we offer an array
of training courses to meet specific requirements. 
Our courses are run by experienced measurement consultants and engineers, who
bring ‘real world’ experience to all our training.
Courses include:
<ul class="list-unstyled">
        <li><i class="fas fa-check-circle text-success me-2"></i> General principles and practices</li>
        <li><i class="fas fa-check-circle text-success me-2"></i> Flow computers</li>
		<li><i class="fas fa-check-circle text-success me-2"></i> PLC and control systems</li>
        <li><i class="fas fa-check-circle text-success me-2"></i> Calculations and standards</li>
        <li><i class="fas fa-check-circle text-success me-2"></i> Uncertainty</li>
		<li><i class="fas fa-check-circle text-success me-2"></i> Communications protocols</li>
        
      </ul>
</p> 
 <img src="../assets/images/1.jpg" class="img-fluid rounded shadow" alt="TrezNetwork Office">

</div></div>
        </div>
      </div>
    </div>
  </section>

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