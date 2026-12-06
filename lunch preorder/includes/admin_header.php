<?php
/*
   admin_header.php 

   The top part of every staff page. It is the same idea as header.php, with two differences.
   - the menu links are the staff links (Orders, Daily Menu, Messages, Logout)
   - every file path starts with "../" because the staff pages live inside the admin folder
     (the browser has to go UP one folder to find the assets folder)

   Each staff page sets $page_title before including this file.
*/
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title><?php echo $page_title; ?> - Box & Bite (STAFF)</title>

  <link href="../assets/img/Box & Bite Logo.png" rel="icon">
  <link href="../assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&family=Amatic+SC:wght@400;700&display=swap" rel="stylesheet">

  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="../assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="../assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <link href="../assets/css/main.css" rel="stylesheet">
  <link href="../assets/css/custom.css" rel="stylesheet">
</head>

<body>

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container position-relative d-flex align-items-center justify-content-between">

      <a href="dashboard.php" class="logo d-flex align-items-center me-auto me-xl-0">
        <h1 class="sitename">Box & Bite</h1>
        <span>.</span>
        <!-- A small red label so staff can tell this is the staff area -->
        <span class="badge bg-danger ms-2">Staff</span>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="dashboard.php">Orders</a></li>
          <li><a href="menu_manage.php">Daily Menu</a></li>
          <li><a href="messages.php">Messages</a></li>
          <!-- Logout is in the main folder, so it needs "../" -->
          <li><a href="../logout.php">Logout</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

    </div>
  </header>

  <main class="main">
