<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../app/models/Contact.php';
require_once __DIR__ . '/../config/mailer.php';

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
  <section class="py-5 bg-light">
    <div class="container">
      <h1 class="fw-bold" >Your Partner in Engineering, Installation & Training</h1>
      <p class="lead text-muted">Treznetwork provides reliable engineering services, expert installation & commissioning, and hands-on training solutions.</p>
    </div>
  </section>

  <section id="services" class="py-5">
    <div class="container">
      <!-- services cards (same content as earlier) -->
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card h-100"><div class="card-body"><h5>Engineering Services</h5><p class="text-muted" >Design, consulting, and implementation.</p> <p class="text-muted" style="text-align: justify;"> We can assist at any stage of a project with a range of services including: <br>
⁃ FEED studies and metering system specifications
⁃ Migration philosophies
⁃ Measurement uncertainty evaluation
⁃ Mismeasurement reporting
⁃ Documentation
⁃ Procurement of different metering Equipment such as flow computer, flow meters and metering control systems.
</p></div></div>
        </div>
        <div class="col-md-4">
          <div class="card h-100"><div class="card-body"><h5>Installation & Commissioning</h5><p class="text-muted">Expert setup and integration.</p> <p class="text-muted" style="text-align: justify;"> + Installation supervision
of metering systems
+ Pre-commissioning checks
and tests
+ Commissioning to approved
SAT procedures
+ Operational support on start-up
+ Live flow condition configuration
+ Calibration services including:
– Flow meter laboratory calibration
– Flow meter proving
+ Sampler water injection proving
+ Gas analyzer calibration
</p> </div></div>
        </div>
        <div class="col-md-4">
          <div class="card h-100"><div class="card-body"><h5>Training Services</h5><p class="text-muted">Tailored training programs.</p> <p class="text-muted" style="text-align: justify;"> Aimed at metering technicians, engineers and managers alike, we offer an array
of training courses to meet specific requirements. 
Our courses are run by experienced measurement consultants and engineers, who
bring ‘real world’ experience to all our training.
Courses include: <br>
⁃ General metering principles and practices
⁃ Flow computers
⁃ Calculations and standards
⁃ Uncertainty
⁃ Communications protocols
</p> </div></div>
        </div>
		
		 <div class="col-md-4">
          <div class="card h-100"><div class="card-body"><h5>Training Services</h5><p class="text-muted">Tailored training programs.</p> <p class="text-muted" style="text-align: justify;"> Aimed at metering technicians, engineers and managers alike, we offer an array
of training courses to meet specific requirements. 
Our courses are run by experienced measurement consultants and engineers, who
bring ‘real world’ experience to all our training.
Courses include: <br>
⁃ General metering principles and practices
⁃ Flow computers
⁃ Calculations and standards
⁃ Uncertainty
⁃ Communications protocols
</p> </div></div>
        </div>
		
		 <div class="col-md-4">
          <div class="card h-100"><div class="card-body"><h5>Training Services</h5><p class="text-muted">Tailored training programs.</p> <p class="text-muted" style="text-align: justify;"> Aimed at metering technicians, engineers and managers alike, we offer an array
of training courses to meet specific requirements. 
Our courses are run by experienced measurement consultants and engineers, who
bring ‘real world’ experience to all our training.
Courses include: <br>
⁃ General metering principles and practices
⁃ Flow computers
⁃ Calculations and standards
⁃ Uncertainty
⁃ Communications protocols
</p> </div></div>
        </div>
		
		 <div class="col-md-4">
          <div class="card h-100"><div class="card-body"><h5>Training Services</h5><p class="text-muted">Tailored training programs.</p> <p class="text-muted" style="text-align: justify;"> Aimed at metering technicians, engineers and managers alike, we offer an array
of training courses to meet specific requirements. 
Our courses are run by experienced measurement consultants and engineers, who
bring ‘real world’ experience to all our training.
Courses include: <br>
⁃ General metering principles and practices
⁃ Flow computers
⁃ Calculations and standards
⁃ Uncertainty
⁃ Communications protocols
</p> </div></div>
        </div>
		
      </div>
    </div>
  </section>

</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>