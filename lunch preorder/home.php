<?php

// Only logged-in customers may see this page
include "includes/auth_check.php";

// 1) Page title (header.php prints this in the browser tab)
$page_title = "Home";

// 2) Shared header
include "includes/header.php";
?>

    
    <!-- The big welcome area at the top. Bootstrap splits it into 2 columns:
         text on the left, picture on the right.
         "col-lg-5" = this column is 5 out of 12 parts wide on large screens.
         On phones the columns stack: the picture first, then the text.
         "data-aos" makes things fade in as the page loads (template animation). -->
    <section id="hero" class="hero section light-background">

      <div class="container">
        <div class="row gy-4 justify-content-center justify-content-lg-between">

          <!-- Left column: text and buttons -->
          <div class="col-lg-5 order-2 order-lg-1 d-flex flex-column justify-content-center">
            <!-- Greets the logged-in customer. $_SESSION["full_name"] was saved when they logged in. -->
            <p data-aos="fade-up">Welcome back, <?php echo htmlspecialchars($_SESSION["full_name"]); ?>!</p>
            <h1 data-aos="fade-up">Lunch made with Love,<br>Ready When You Are</h1>
            <p data-aos="fade-up" data-aos-delay="100">Pre-order your lunch and pick it up at the time you choose. Pickup only, no delivery.</p>
            <div class="d-flex" data-aos="fade-up" data-aos-delay="200">
              <!-- Button 1: goes to the order page -->
              <a href="order.php" class="btn-get-started">Place Your Order</a>
              <!-- Button 2: goes to the menu page -->
              <a href="menu.php" class="btn-watch-video d-flex align-items-center"><i class="bi bi-book"></i><span>View Menu</span></a>
            </div>
          </div>

          <!-- Right column: picture of the business logo -->
          <div class="col-lg-5 order-1 order-lg-2 hero-img" data-aos="zoom-out">
            <img src="assets/img/Box & Bite Logo.png" class="img-fluid animated" alt="Box & Bite Logo">
          </div>

        </div>
      </div>

    </section>
    


    <!--  how to order -->
    <!-- This reuses the template's "why-us" styling, so the class names stay the same.
         It shows three boxes, one for each step. -->
    <section id="how-it-works" class="why-us section light-background">

      <!-- Section heading (template style) -->
      <div class="container section-title" data-aos="fade-up">
        <h2>How It Works</h2>
        <p><span>Three Easy Steps to</span> <span class="description-title"> Getting Your Lunch</span></p>
      </div>

      <div class="container">
        <div class="row gy-4">

          <!-- Step 1 -->
          <!-- "col-lg-4" = each box is 4 out of 12 parts wide, so 3 boxes fit in one row -->
          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
              <i class="bi bi-card-checklist"></i>
              <h4>1. Choose Your Meals</h4>
              <p>Look at the menu and pick what you would like for lunch.</p>
            </div>
          </div>

          <!-- Step 2 -->
          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
              <i class="bi bi-clock"></i>
              <h4>2. Pick Your Time</h4>
              <p>Tell us what time you will come to collect your food.</p>
            </div>
          </div>

          <!-- Step 3 -->
          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
              <i class="bi bi-bag-check"></i>
              <h4>3. Collect Your Lunch</h4>
              <p>Come at your chosen time and pick it up. No delivery services.</p>
            </div>
          </div>

        </div>
      </div>

    </section>
    <!-- end of how to order section-->


    <!-- lunch hours and pickup -->
    <section id="pickup-info" class="section">

      <div class="container section-title" data-aos="fade-up">
        <h2>Visit Us</h2>
        <p><span>Lunch Hours and</span> <span class="description-title">Pickup Location</span></p>
      </div>

      <div class="container" data-aos="fade-up">
        <div class="row gy-4 text-center">

          <!-- ordering and collecting hours -->
          <div class="col-md-6">
            <h3>Lunch Hours</h3>
            <p>Monday to Friday: 11:30 AM - 2:00 PM</p>
            <p>Saturday and Sunday: Closed</p>
          </div>

          <!--  pickup location -->
          <div class="col-md-6">
            <h3>Pickup Location</h3>
            <p>Grenville Street</p>
            <p>St. George</p>
          </div>

        </div>
      </div>

    </section>
    

<?php
// 4) Shared footer
include "includes/footer.php";
?>