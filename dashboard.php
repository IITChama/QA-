<?php
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>QA Sample Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #eaebe4ff;
    }
    .navbar {
      background-color: rgba(4, 83, 85, 1);
    }
    .navbar-brand img {
      height: 40px;
    }
    .navbar-nav .nav-link {
      color: white !important;
      margin-right: 15px;
    }
    .navbar-nav .nav-link:hover {
      text-decoration: underline;
    }
    .content {
      padding: 40px;
      text-align: center;
    }
    .content h2 {
      font-weight: bold;
      margin-bottom: 20px;
    }
    .carousel-inner img {
      height: 300px;
      object-fit: contain;
    }
    .footer {
      background-color: #045355;
      color: white;
      padding: 10px;
      text-align: center;
      font-size: 14px;
      position: fixed;
      bottom: 0;
      width: 100%;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">
      <img src="https://www.primolk.com/wp-content/uploads/2023/07/Logo.png" alt="Primo Logo">
    </a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="add_sample.php">Add Sample</a></li>
        <li class="nav-item"><a class="nav-link" href="view_samples.php">View Sample</a></li>
        <li class="nav-item"><a class="nav-link" href="check_expiry.php">Check Expiry</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Main Content -->
<div class="content">
  <h2>Welcome to the Quality Assurance Department</h2>
  <p class="lead">
    At Primo (Pvt) Ltd, the Quality Assurance Department plays a vital role in upholding our commitment to excellence.
    We ensure that every meter of synthetic leather meets strict quality standards through rigorous testing and inspection processes.
    From raw material verification to final product evaluation, our QA team works diligently to maintain consistency, durability,
    and customer satisfaction across all industries we serve.
    By integrating advanced monitoring systems and continuous improvement practices, we help drive Primo’s reputation as a trusted leader
    in synthetic leather manufacturing.
  </p>

    <!-- Floating Carousel with All Images -->
<div id="sampleCarousel" class="carousel slide mt-4 mb-4 w-75 mx-auto" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="https://therealleathercompany.com/cdn/shop/articles/what-is-faux-leather.jpg?v=1712827955" class="d-block w-100" alt="Leather 1">
    </div>
    <div class="carousel-item">
      <img src="https://www.ubuy.com.lk/productimg/?image=aHR0cHM6Ly9tLm1lZGlhLWFtYXpvbi5jb20vaW1hZ2VzL0kvNzFFUE96U1pYT0wuX1NTNDAwXy5qcGc.jpg" class="d-block w-100" alt="Leather 2">
    </div>
    <div class="carousel-item">
      <img src="https://vonbaer.com/cdn/shop/articles/faux-leather-fabric_1024x1024.jpg?v=1679076320" class="d-block w-100" alt="Leather 4">
    </div>
    <div class="carousel-item">
      <img src="https://tse1.explicit.bing.net/th/id/OIP.8iylJNfdlzt1xmdTsMZsewAAAA?r=0&w=460&h=288&rs=1&pid=ImgDetMain&o=7&rm=3" class="d-block w-100" alt="Leather 5">
    </div>
    <div class="carousel-item">
      <img src="https://media.licdn.com/dms/image/D5612AQHPGl50YJ9sow/article-cover_image-shrink_720_1280/0/1723175915196?e=2147483647&v=beta&t=rS1x5AS8iMtU2s-KH-nhRJYqEP2aYmS7GQkf-GPdNss" class="d-block w-100" alt="Leather 6">
    </div>
    <div class="carousel-item">
      <img src="https://infotechcomms.net/assets/images/qa.jpg" class="d-block w-100" alt="Leather 7">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#sampleCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#sampleCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

  </div>
</div>

<!-- Footer -->
<div class="footer">
  Primo PVT Limited | info@primo.lk | +94775552323
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
