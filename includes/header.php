<?php
/*
 * includes/header.php
 * Top part shared by all PHP pages: <head>, Bootstrap CSS and the navbar.
 * Before including it, a page can set  $pageTitle = 'My title';
 */
if (!isset($pageTitle)) {$pageTitle = "SAN'AH"; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | SAN'AH </title>

  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

  <!-- Responsive Bootstrap navigation bar -->
   <nav class="navbar navbar-expand-lg navbar-light bg-success-subtle sticky-top shadow-sm">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center text-success-emphasis" href="index.html">
        <img src="logo.png" alt="SAN'AH logo" width="55" height="55" class="me-2">
        <span class="fw-bold fs-4">SAN'AH</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
              data-bs-target="#mainNavbar" aria-controls="mainNavbar"
              aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNavbar">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="login_and_register.html">Login &amp; Register</a></li>
          <li class="nav-item"><a class="nav-link" href="product.html">Products</a></li>
          <li class="nav-item"><a class="nav-link" href="search.php">Search</a></li>
          <li class="nav-item"><a class="nav-link" href="sellers_list.php">Our Sellers</a></li>
          <li class="nav-item"><a class="nav-link" href="creators.html">Sellers &amp; Creators</a></li>
          <li class="nav-item"><a class="nav-link" href="cart_and_order.html">Cart &amp; Order</a></li>
          <li class="nav-item"><a class="nav-link" href="share_your_experience.html">Share Your Experience</a></li>
          <li class="nav-item"><a class="nav-link" href="about_us.html">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.html">Contact Us</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Explore</a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="questionnaire.html">Questionnaire</a></li>
              <li><a class="dropdown-item" href="calculate.html">Shopping Calculator</a></li>
              <li><a class="dropdown-item" href="funpage.html">Fun Page</a></li>

            </ul> 
          </li>
      </ul>
      </div>
    </div>
   </nav>

   <main>
