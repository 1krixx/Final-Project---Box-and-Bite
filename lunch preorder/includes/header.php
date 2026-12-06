<?php
/*
   Customer Header

   This file holds the top part of every customer page.
   
   Every page will include this file instead of copying
   the same code again and again. 
   */
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <!-- Prints the page title -->
  <title><?php echo $page_title; ?> - Box & Bite</title>

  <!-- Favicons (the small icon in the browser tab) -->
  <link href="assets/img/Box & Bite Logo.png" rel="icon">
  <!--idk what this is-->
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts from Google Fonts (used by the bootstrap) -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&family=Amatic+SC:wght@400;700&display=swap" rel="stylesheet">

  <!-- Vendor CSS files (Bootstrap and the other template libraries) -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- The template's own CSS file -->
  <link href="assets/css/main.css" rel="stylesheet">

  <!-- My css -->
  <link href="assets/css/custom.css" rel="stylesheet">
</head>

<body>

  <!--  HEADER / MENU BAR  -->
  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container position-relative d-flex align-items-center justify-content-between">

      <!-- Business name ( will also act as a link back to the home page) -->
      <a href="home.php" class="logo d-flex align-items-center me-auto me-xl-0">
        <h1 class="sitename">Box & Bite</h1>
        <span>.</span>
      </a>
       <?php
      /* Some pages (login and sign up) set $hide_nav = true before including this file.
         empty($hide_nav) is true when $hide_nav was never set or is false,
         so the menu links and the Order button only show when we arent hiding them. */
      if (empty($hide_nav)) {
      ?>

      <!--  menu links -->
      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="home.php">Home</a></li>
          <li><a href="menu.php">Menu</a></li>
          <li><a href="order.php">Order</a></li>
          <li><a href="contact.php">Contact</a></li>
          <li><a href="logout.php">Logout</a></li>
        </ul>
        <!-- The button that opens the menu on phones -->
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <!-- The green button on the right (previously the "Book a Table" button in the template) -->
      <a class="btn-getstarted" href="order.php">Order for Pickup</a>
        <?php } else { ?>
        <!-- main.js looks for an element with this class and crashes if it is missing,
             so on pages with the menu hidden we keep an invisible one (d-none = hidden). -->
        <i class="mobile-nav-toggle d-none"></i>
      <?php } ?>

    </div>
  </header>

  
  <main class="main">
