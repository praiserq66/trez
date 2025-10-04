<?php
require_once __DIR__ . '/../config/bootstrap.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>About Us - TrezNetwork</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    .about-hero {
      background: url('../assets/images/company-profile.png') center/cover no-repeat;
      color: blue;
      padding: 100px 0;
      text-align: center;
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
<body>

<?php include __DIR__ . '/partials/header.php'; ?>

<!-- Hero Section -->
<section class="about-hero d-flex align-items-center justify-content-center">
  <div>
    <h1 class="fw-bold"></h1>
    <p class="lead"></p>
  </div>
</section>

<!-- Company Profile -->
<div class="container py-5">
  <div class="row align-items-center">
    <div class="col-lg-6">
      <img src="../assets/images/TREZ_NETWORK_02[1]_007.png" class="img-fluid rounded shadow" alt="TrezNetwork Office">
    </div>
    <div class="col-lg-6">

      <h2 class="fw-bold mb-3">Who We Are</h2>
      <p>
        <strong>TrezNetwork</strong> is a forward-thinking technology company committed to building secure, 
        scalable, and innovative digital solutions. Our mission is to bridge the gap between 
        businesses and technology by providing trusted platforms that empower growth, enhance 
        security, and deliver seamless user experiences.
      </p>
      <p>
        Since our inception, we have worked with Small, enterprises, and government organizations 
        to deploy high-performance systems in areas like <strong>Measurement and Metering System, OT cybersecurity, 
        Control system, and Developing cutting edge Safety applcation for Oil and Gas inductry</strong>.
      </p>
    </div>
  </div>
</div>

<!-- Mission, Vision, Values -->
<div class="container py-5">
  <div class="text-center mb-5">
    <h2 class="fw-bold">Our Philosophy</h2>
    <p class="text-muted">The foundation of everything we do at TrezNetwork</p>
  </div>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="icon-box shadow-sm">
        <i class="fas fa-bullseye fa-2x text-primary mb-3"></i>
        <h5 class="fw-bold">Our Mission</h5>
        <p>To empower businesses with cutting-edge digital solutions that enhance trust, scalability, and performance.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="icon-box shadow-sm">
        <i class="fas fa-eye fa-2x text-success mb-3"></i>
        <h5 class="fw-bold">Our Vision</h5>
        <p>To be a global leader in secure digital infrastructure, enabling a connected world where trust drives innovation.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="icon-box shadow-sm">
        <i class="fas fa-handshake fa-2x text-warning mb-3"></i>
        <h5 class="fw-bold">Our Values</h5>
        <p>Integrity, innovation, customer-centricity, and sustainable growth remain at the heart of our journey.</p>
      </div>
    </div>
  </div>
</div>

<!-- Why Choose Us -->
<div class="container py-5">
  <div class="row align-items-center">
    <div class="col-lg-6">
      <h2 class="fw-bold mb-3">Why Choose TrezNetwork?</h2>
      <ul class="list-unstyled">
        <li><i class="fas fa-check-circle text-success me-2"></i> Proven track record in Major projects</li>
        <li><i class="fas fa-check-circle text-success me-2"></i> Experienced team of Engineers & strategists</li>
        <li><i class="fas fa-check-circle text-success me-2"></i> Strong focus on cybersecurity & data protection</li>
		<li><i class="fas fa-check-circle text-success me-2"></i> Proven Track record on proving Safety Solution</li>
        <li><i class="fas fa-check-circle text-success me-2"></i> Tailored solutions for businesses of all sizes</li>
      </ul>
    </div>
    <div class="col-lg-6">
      <img src="../assets/images/TREZ_NETWORK_02[1]_012.png" class="img-fluid rounded shadow" alt="Why Choose TrezNetwork">
    </div>
  </div>
</div>

<!-- Call to Action -->
<section class="py-5 bg-dark text-white text-center">
  <h2 class="fw-bold">Let’s Build the Future Together</h2>
  <p class="lead">Partner with TrezNetwork to transform your digital journey.</p>
  <a href="../public/contact.php" class="btn btn-primary btn-lg">Contact Us</a>
</section>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
