<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SIWS College - Amenities</title>
  <link rel="stylesheet" href="/CollegeWebsite/assets/css/style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root {
      --primary-color: #2c3e50;
      --secondary-color: #3498db;
      --accent-color: #e74c3c;
      --light-color: #f9f9f9;
      --dark-color: #2c3e50;
      --transition: all 0.3s ease;
    }
    
    body {
      background-color: var(--light-color);
      font-family: 'Segoe UI', sans-serif;
      color: #444;
    }
    
    .page-header {
      background: linear-gradient(135deg, rgba(44, 62, 80, 0.85) 0%, rgba(52, 152, 219, 0.85) 100%), url('/COLLEGEWEBSITE/assets/images/campus.jpg') center/cover no-repeat;
      color: white;
      padding: 100px 20px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    
    .page-header::before {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 10px;
      background: linear-gradient(90deg, var(--secondary-color), var(--accent-color));
    }
    
    .page-header h2 {
      font-size: 3rem;
      font-weight: 800;
      margin-bottom: 15px;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }
    
    .page-header p {
      font-size: 1.3rem;
      max-width: 700px;
      margin: 0 auto;
      opacity: 0.95;
    }
    
    .amenities-intro {
      text-align: center;
      padding: 40px 20px;
      max-width: 900px;
      margin: 0 auto;
    }
    
    .amenities-intro p {
      font-size: 1.1rem;
      line-height: 1.7;
      color: #555;
    }
    
    .amenity-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.08);
      transition: var(--transition);
      overflow: hidden;
      height: 100%;
      position: relative;
    }
    
    .amenity-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    }
    
    .amenity-img-container {
      position: relative;
      overflow: hidden;
      height: 280px;
    }
    
    .amenity-card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: var(--transition);
    }
    
    .amenity-card:hover img {
      transform: scale(1.05);
    }
    
    .amenity-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 100%);
      opacity: 0;
      transition: var(--transition);
    }
    
    .amenity-card:hover .amenity-overlay {
      opacity: 1;
    }
    
    .amenity-text {
      padding: 25px;
      text-align: center;
      position: relative;
    }
    
    .amenity-text h5 {
      font-weight: 700;
      margin-bottom: 12px;
      color: var(--primary-color);
      font-size: 1.3rem;
    }
    
    .amenity-icon {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 50px;
      height: 50px;
      background: var(--secondary-color);
      color: white;
      border-radius: 50%;
      margin-bottom: 15px;
      transition: var(--transition);
    }
    
    .amenity-card:hover .amenity-icon {
      background: var(--accent-color);
      transform: scale(1.1);
    }
    
    .amenity-text p {
      color: #666;
      font-size: 0.95rem;
      line-height: 1.6;
    }
    
    .amenities-section {
      position: relative;
      padding: 50px 0;
    }
    
    .section-title {
      text-align: center;
      margin-bottom: 50px;
      position: relative;
    }
    
    .section-title h3 {
      font-weight: 700;
      color: var(--primary-color);
      margin-bottom: 15px;
    }
    
    .section-title::after {
      content: '';
      display: block;
      width: 80px;
      height: 4px;
      background: var(--secondary-color);
      margin: 15px auto;
      border-radius: 2px;
    }
    
    @media (max-width: 768px) {
      .page-header {
        padding: 70px 20px;
      }
      
      .page-header h2 {
        font-size: 2.2rem;
      }
      
      .page-header p {
        font-size: 1.1rem;
      }
      
      .amenity-img-container {
        height: 220px;
      }
    }
  </style>
</head>
<body>
  <?php include 'loginpage.php'; ?>
  <?php include 'partials/_header.php'; ?>

  <!-- Page Header -->
  <div class="page-header">
    <h2>Our College Amenities</h2>
    <p>State-of-the-art facilities designed to nurture learning, creativity, and personal growth</p>
  </div>

  <!-- Intro Section -->
  <div class="amenities-intro">
    <p>At SIWS College, we believe that exceptional facilities create an environment conducive to learning and development. Our campus offers a wide range of amenities that support academic excellence, physical well-being, and social interaction, ensuring our students have everything they need to thrive.</p>
  </div>

  <!-- Amenities Section -->
  <div class="container amenities-section">
    <div class="section-title">
      <h3>Explore Our Facilities</h3>
    </div>
    
    <div class="row g-4">
      
      <div class="col-md-6 col-lg-4">
        <div class="amenity-card">
          <div class="amenity-img-container">
            <img src="/COLLEGEWEBSITE/assets/images/Library.jpg" alt="Library">
            <div class="amenity-overlay"></div>
          </div>
          <div class="amenity-text">
            <div class="amenity-icon">
              <i class="fa-solid fa-book-open"></i>
            </div>
            <h5>Library</h5>
            <p>A rich collection of books, journals, and digital resources to support learning and research.</p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="amenity-card">
          <div class="amenity-img-container">
            <img src="/COLLEGEWEBSITE/assets/images/Computer-Lab-1.jpg" alt="Computer Lab">
            <div class="amenity-overlay"></div>
          </div>
          <div class="amenity-text">
            <div class="amenity-icon">
              <i class="fa-solid fa-computer"></i>
            </div>
            <h5>Computer Lab</h5>
            <p>Modern labs with high-speed internet and the latest tools for hands-on learning.</p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="amenity-card">
          <div class="amenity-img-container">
            <img src="/COLLEGEWEBSITE/assets/images/Turf.jpg" alt="Sports Facilities">
            <div class="amenity-overlay"></div>
          </div>
          <div class="amenity-text">
            <div class="amenity-icon">
              <i class="fa-solid fa-basketball"></i>
            </div>
            <h5>Turf</h5>
            <p>Well-maintained indoor and outdoor facilities encouraging fitness, discipline, and teamwork.</p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="amenity-card">
          <div class="amenity-img-container">
            <img src="/COLLEGEWEBSITE/assets/images/Gymkhana-1.jpg" alt="Auditorium">
            <div class="amenity-overlay"></div>
          </div>
          <div class="amenity-text">
            <div class="amenity-icon">
              <i class="fa-solid fa-building-columns"></i>
            </div>
            <h5>Gymkhana</h5>
            <p>The S.I.W.S gymkhana can boast of several indoor games such Carom, Chess, Table Tennis.</p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="amenity-card">
          <div class="amenity-img-container">
            <img src="/COLLEGEWEBSITE/assets/images/Canteen.jpg" alt="Cafeteria">
            <div class="amenity-overlay"></div>
          </div>
          <div class="amenity-text">
            <div class="amenity-icon">
              <i class="fa-solid fa-utensils"></i>
            </div>
            <h5>Cafeteria</h5>
            <p>A hygienic and vibrant space serving nutritious meals and refreshments.</p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="amenity-card">
          <div class="amenity-img-container">
            <img src="/COLLEGEWEBSITE/assets/images/HealthCenter.jpg" alt="Health Center">
            <div class="amenity-overlay"></div>
          </div>
          <div class="amenity-text">
            <div class="amenity-icon">
              <i class="fa-solid fa-stethoscope"></i>
            </div>
            <h5>Health Center</h5>
            <p>The College has a Medical centre where a Doctor comes twice a week and provides free health check up for staff and students.</p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="amenity-card">
          <div class="amenity-img-container">
            <img src="/COLLEGEWEBSITE/assets/images/Laboratory.jpg" alt="Science Lab">
            <div class="amenity-overlay"></div>
          </div>
          <div class="amenity-text">
            <div class="amenity-icon">
              <i class="fa-solid fa-flask"></i>
            </div>
            <h5>Science Lab</h5>
            <p>There are laboratories for each subject – Physics, Chemistry and Microbiology.</p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="amenity-card">
          <div class="amenity-img-container">
            <img src="/COLLEGEWEBSITE/assets/images/StudentCouncil.jpg" alt="Student Council">
            <div class="amenity-overlay"></div>
          </div>
          <div class="amenity-text">
            <div class="amenity-icon">
              <i class="fa-solid fa-user"></i>
            </div>
            <h5>Student Council</h5>
            <p>Students' Council is a body of representative students from various programs who work with the sole ideal – 'by the student and for the student'.</p>
          </div>
        </div>
      </div>

    </div>
  </div>

  <?php include 'partials/_footer.php'; ?>

</body>
</html>