<?php
// Detect current page
$current_page = basename($_SERVER['SCRIPT_NAME']);
?>

<link rel="stylesheet" href="/assets/css/style.css">

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <!-- Company Logo -->
    <a class="navbar-brand d-flex align-items-center" href="../public/index.php">
      <img src="../assets/images/TREZ LOGO-01.png" alt="TrezNetwork Logo" 
           style="height: 85px; width:auto; margin-right:10px;">
      
    </a>

    <!-- Mobile Menu Toggle -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Nav Links -->
    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link <?= $current_page === 'index.php' ? 'active fw-bold text-primary' : '' ?>" href="../public/index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $current_page === 'about.php' ? 'active fw-bold text-primary' : '' ?>" href="../public/about.php">About</a>
        </li>
		<li class="nav-item">
          <a class="nav-link <?= $current_page === 'service.php' ? 'active fw-bold text-primary' : '' ?>" href="../public/service.php">Service</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $current_page === 'expert_team.php' ? 'active fw-bold text-primary' : '' ?>" href="../public/expert_team.php">Exper-Team</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $current_page === 'gallery.php' ? 'active fw-bold text-primary' : '' ?>" href="../public/gallary.php">Gallery</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $current_page === 'contact.php' ? 'active fw-bold text-primary' : '' ?>" href="../public/contact.php">Contact</a>
        </li>
		<li class="nav-item">
          <a class="nav-link <?= $current_page === 'login.php' ? 'active fw-bold text-primary' : '' ?>" href="../admin/login.php"><P class="btn btn-primary ms-3"> Admin</p></a>
        </li>
      </ul>
    </div>
  </div>
</nav>


     