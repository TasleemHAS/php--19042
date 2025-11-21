<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About SIWS</title>
<link rel="stylesheet" href="/CollegeWebsite/assets/css/style.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  .about-image img { width: 100%; max-height: 450px; object-fit: cover; border-radius: 12px; }
  .section-heading { font-weight: 700; color: #1e2a78; margin-bottom: 1rem; }
  .message-box { background: #f8f9fa; border-left: 5px solid #1e2a78; padding: 20px; border-radius: 8px; }
  .values-card { transition: transform .2s ease-in-out; }
  .values-card:hover { transform: translateY(-5px); }
  .gallery img { border-radius: 12px; transition: transform .3s; }
  .gallery img:hover { transform: scale(1.05); }
</style>
</head>
<body>

<?php include 'loginpage.php'; ?>
<?php include 'partials/_header.php'; ?>

<!-- Hero / About -->
<section class="container my-5">
  <div class="row align-items-center">
    <div class="col-md-6 about-image mb-4 mb-md-0">
      <img src="/CollegeWebsite/assets/images/siws.jpg" alt="SIWS College Campus" class="shadow-lg">
    </div>
    <div class="col-md-6">
      <h2 class="section-heading">About SIWS College</h2>
      <p>South Indian Welfare Society (SIWS) College has been a beacon of learning, discipline, 
      and academic excellence since its establishment. Our mission is to provide a 
      well-rounded education that empowers students to achieve their full potential.</p>
      <p>The college offers a wide range of undergraduate and postgraduate programs across 
      Arts, Science, and Commerce streams, fostering not only academic growth but also 
      co-curricular and extra-curricular excellence.</p>
      <ul class="list-unstyled mt-3">
        <li><i class="fas fa-check-circle text-success me-2"></i> NAAC Accredited Institution</li>
        <li><i class="fas fa-check-circle text-success me-2"></i> Experienced and Dedicated Faculty</li>
        <li><i class="fas fa-check-circle text-success me-2"></i> State-of-the-art Laboratories & Library</li>
        <li><i class="fas fa-check-circle text-success me-2"></i> Focus on Holistic Development</li>
      </ul>
    </div>
  </div>
</section>

<!-- History / Legacy -->
<section class="bg-light py-5">
  <div class="container">
    <h2 class="section-heading text-center">Our Legacy</h2>
    <p class="text-center w-75 mx-auto">
      Established with the vision to serve society through quality education, SIWS has grown into a 
      respected institution shaping thousands of young minds. With over five decades of academic 
      excellence, the college has created a legacy of discipline, knowledge, and leadership.
    </p>
  </div>
</section>

<!-- Principal's Message -->
<section class="py-5">
  <div class="container">
    <h2 class="section-heading text-center">Principal’s Message</h2>
    <div class="row align-items-center">
      <div class="col-md-4 text-center mb-4 mb-md-0">
        <img src="/CollegeWebsite/assets/images/principal.jpg" alt="Principal" class="img-fluid rounded-circle shadow" style="max-width: 220px;">
      </div>
      <div class="col-md-8">
        <div class="message-box">
          <p>Welcome to SIWS College – a place where knowledge meets values, and education is 
          not only about academics but also about building character. We believe in nurturing 
          our students into responsible global citizens who contribute positively to society.</p>
          <p>At SIWS, we emphasize discipline, innovation, and holistic learning that prepares 
          our students for professional success and personal growth.</p>
          <p class="fw-bold text-primary mb-0">- Principal, SIWS College</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Vision & Mission -->
<section class="bg-light py-5">
  <div class="container text-center">
    <h2 class="section-heading mb-4">Our Vision & Mission</h2>
    <div class="row">
      <div class="col-md-6 mb-4">
        <div class="p-4 shadow-sm rounded bg-white h-100">
          <i class="fas fa-eye fa-2x text-primary mb-3"></i>
          <h4 class="fw-bold">Vision</h4>
          <p>To be recognized as a premier institution providing quality education 
          and shaping individuals into responsible citizens and leaders of tomorrow.</p>
        </div>
      </div>
      <div class="col-md-6 mb-4">
        <div class="p-4 shadow-sm rounded bg-white h-100">
          <i class="fas fa-bullseye fa-2x text-success mb-3"></i>
          <h4 class="fw-bold">Mission</h4>
          <p>To impart value-based education, nurture creativity, promote research, 
          and encourage active participation in societal development while 
          upholding ethical and moral values.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Gallery -->
<section class="container my-5">
  <h2 class="section-heading text-center mb-4">Campus Life at SIWS</h2>
  <div class="row gallery">
    <div class="col-md-4 mb-4"><img src="/CollegeWebsite/assets/images/library.jpg" class="img-fluid shadow"></div>
    <div class="col-md-4 mb-4"><img src="/CollegeWebsite/assets/images/laboratory.jpg" class="img-fluid shadow"></div>
    <div class="col-md-4 mb-4"><img src="/CollegeWebsite/assets/images/Computer-Lab-1.jpg" class="img-fluid shadow"></div>
  </div>
</section>

<!-- Accreditations -->
<section class="bg-light py-5">
  <div class="container text-center">
    <h2 class="section-heading mb-4">Accreditations & Affiliations</h2>
    <p>SIWS College is affiliated with the University of Mumbai and accredited by NAAC. 
    It is also recognized by the Government of Maharashtra and holds approvals from 
    statutory bodies, ensuring high academic standards.</p>
  </div>
</section>

<!-- Milestones -->
<section class="container my-5">
  <div class="row text-center">
    <div class="col-md-3 col-6 mb-4">
      <h3 class="fw-bold text-primary">50+</h3>
      <p>Years of Excellence</p>
    </div>
    <div class="col-md-3 col-6 mb-4">
      <h3 class="fw-bold text-primary">3000+</h3>
      <p>Students Enrolled</p>
    </div>
    <div class="col-md-3 col-6 mb-4">
      <h3 class="fw-bold text-primary">100+</h3>
      <p>Qualified Faculty</p>
    </div>
    <div class="col-md-3 col-6 mb-4">
      <h3 class="fw-bold text-primary">20+</h3>
      <p>Courses Offered</p>
    </div>
  </div>
</section>

<!-- Call to Action -->
<section class="py-5 text-center bg-primary text-white">
  <div class="container">
    <h2 class="fw-bold">Be a Part of SIWS Journey</h2>
    <p>Explore our programs, admissions, and vibrant student life today.</p>
    <a href="/CollegeWebsite/admissions.php" class="btn btn-light btn-lg mt-2">Apply Now</a>
  </div>
</section>

<?php include 'partials/_footer.php'; ?>
</body>
</html>
