<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SIWS College - Admissions</title>
  <link rel="stylesheet" href="/CollegeWebsite/assets/css/style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f9f9f9;
      font-family: 'Segoe UI', sans-serif;
      color: #333;
    }

    /* Page Header */
    .page-header {
      background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                  url('/COLLEGEWEBSITE/assets/images/admission-banner.jpg') center/cover no-repeat;
      color: #fff;
      padding: 90px 20px;
      text-align: center;
      border-radius: 0 0 25px 25px;
    }
    .page-header h2 {
      font-size: 2.8rem;
      font-weight: 700;
    }
    .page-header p {
      font-size: 1.2rem;
      opacity: 0.9;
    }

    /* Card Styling */
    .info-card {
      background: #fff;
      border-radius: 15px;
      padding: 25px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
      height: 100%;
    }
    .info-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }
    .info-card h5 {
      color: #2c3e50;
      font-weight: 600;
      margin-bottom: 15px;
    }

    /* Admission Form */
    .admission-form {
      background: #fff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .admission-form h4 {
      margin-bottom: 20px;
      font-weight: 600;
      color: #2c3e50;
    }
    .btn-apply {
      background: #007bff;
      color: #fff;
      font-weight: 600;
      border-radius: 8px;
      padding: 10px 20px;
      transition: 0.3s;
    }
    .btn-apply:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>

  <!-- Header -->
  <?php include 'loginpage.php'; ?>
  <?php include 'partials/_header.php'; ?>

  <!-- Page Header -->
  <div class="page-header">
    <h2>Admissions</h2>
    <p>Join SIWS College and take the next step towards a bright future</p>
  </div>

  <!-- Admission Info -->
  <div class="container my-5">
    <div class="row g-4">

      <div class="col-md-6 col-lg-4">
        <div class="info-card">
          <h5><i class="fa-solid fa-clipboard-check me-2"></i>Eligibility</h5>
          <p>Applicants must have successfully completed 10+2 or equivalent examination with required subjects and minimum percentage as per program requirements.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="info-card">
          <h5><i class="fa-solid fa-file-alt me-2"></i>Documents Required</h5>
          <ul class="mb-0">
            <li>10th & 12th Marksheet</li>
            <li>Transfer / Leaving Certificate</li>
            <li>Aadhar Card</li>
            <li>Passport size photographs</li>
          </ul>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="info-card">
          <h5><i class="fa-solid fa-tasks me-2"></i>Admission Process</h5>
          <ol class="mb-0">
            <li>Fill the Online Application Form</li>
            <li>Submit Documents</li>
            <li>Pay Application Fees</li>
            <li>Merit List & Confirmation</li>
          </ol>
        </div>
      </div>

    </div>
  </div>

  <!-- Admission Form -->
  <div class="container my-5">
    <div class="admission-form">
      <h4><i class="fa-solid fa-pen-to-square me-2"></i>Apply Now</h4>
      <form>
        <div class="row g-3">
          <div class="col-md-6">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" class="form-control" id="name" placeholder="Enter your full name" required>
          </div>
          <div class="col-md-6">
            <label for="dob" class="form-label">Date of Birth</label>
            <input type="date" class="form-control" id="dob" required>
          </div>
          <div class="col-md-6">
            <label for="program" class="form-label">Program Applying For</label>
            <select id="program" class="form-select" required>
              <option selected disabled>Select Program</option>
              <option>B.Com</option>
              <option>B.Sc</option>
              <option>BA</option>
              <option>BMS</option>
              <option>BCA</option>
            </select>
          </div>
          <div class="col-md-6">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" class="form-control" id="email" placeholder="name@example.com" required>
          </div>
          <div class="col-md-6">
            <label for="phone" class="form-label">Phone Number</label>
            <input type="tel" class="form-control" id="phone" placeholder="9876543210" required>
          </div>
          <div class="col-md-6">
            <label for="marks" class="form-label">Last Exam Percentage</label>
            <input type="number" class="form-control" id="marks" placeholder="e.g., 78%" required>
          </div>
        </div>
        <div class="mt-4">
          <button type="submit" class="btn btn-apply"><i class="fa-solid fa-paper-plane me-2"></i>Submit Application</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Footer -->
  <?php include 'partials/_footer.php'; ?>

</body>
</html>
