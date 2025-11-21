<?php
echo '
<header>
  <div class="navbar">

    <!-- Top Row: Logo + Profile Icon -->
    <div class="top-row">
      <div class="logo-section">
        
        <img src="/CollegeWebsite/assets/images/logo.png" alt="College Logo">

        <div class="college-info">
          <h1>SIWS</h1>
          <p><strong>
            N.R. SWAMY COLLEGE OF COMMERCE & ECONOMICS AND<br>
            SMT. THIRUMALAI COLLEGE OF SCIENCE (AUTONOMOUS)
          </strong></p>
          <span>NAAC Re-Accredited A Grade with 3.15 CGPA | College Code 311 | AISHE CODE.C-34030</span>
        </div>
      </div>
    </div>

    <!-- Bottom Row: Navigation -->
    <!-- Bottom Row: Navigation -->
<nav id="nav-menu">
  <ul>
    <li><a href="index.php" style="color: #2E3192;">Home</a></li>
    <li><a href="about.php" style="color: #2E3192;">About Us</a></li>
    <li><a href="academics.php" style="color: #2E3192;">Academics</a></li>
    <li><a href="admissions.php" style="color: #2E3192;">Admissions</a></li>
    <li><a href="contact.php" style="color: #2E3192;">Contact Us</a></li>
    <li><a href="amenities.php" style="color: #2E3192;">Amenities</a></li>
  </ul>


      <!-- Button to open modal -->
     <button
    type="button"
    class="btn btn-lg login-btn"
    style="float: right; margin-right: 20px; background-color: #2E3192; color: white; border: none; padding: 8px 20px; border-radius: 10px; font-weight: 500; transition: all 0.3s ease;"
    data-bs-toggle="modal"
    data-bs-target="#loginModal"
>
    <i class="fa-regular fa-user profile-icon" style="color: white;"></i> Login
</button>
    </nav>

  </div>
</header>
';
?>
