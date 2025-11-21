<?php
session_start();

// ====== DB CONNECTION SETTINGS ======
$host = "localhost";
$dbname = "college_website";      // 🔁 Replace with your DB name
$db_user = "root";     // 🔁 Replace with your DB username
$db_pass = ""; // 🔁 Replace with your DB password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// ====== HANDLE FORM SUBMISSION ======
$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST["student_id"];
    $password = $_POST["password"];

    if (empty($student_id) || empty($password)) {
        $error = "Please enter both Student ID and Password.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = :student_id LIMIT 1");
        $stmt->bindParam(':student_id', $student_id);
        $stmt->execute();

        if ($stmt->rowCount() === 1) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($password === $user['password']) {

                $_SESSION['student_id'] = $user['student_id'];
                header("Location: student_dashboard.php"); // 🔁 Redirect to your dashboard
                exit;
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "Student ID not found.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Student Login</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
/* All your original CSS preserved exactly */
body {
    font-family: "Poppins", sans-serif;
    background-color: #f8f9fa;
}

.login-modal .modal-content {
    background: #fff;
    border-radius: 15px;
    padding: 40px;
    max-width: 380px;
    width: 100%;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    text-align: center;
    animation: fadeIn 0.7s ease;
    margin: auto;
    border: none;
}

.login-modal .modal-content img {
    width: 80px;
    margin-bottom: 10px;
    display: block;
    margin-left: auto;
    margin-right: auto;
}

.login-modal .modal-content h3 {
    font-weight: 700;
    color: #333;
    margin-top: 15px;
}

.login-modal .modal-content p {
    color: #666;
    margin-bottom: 25px;
}

.login-modal .input-group {
    margin-bottom: 15px;
}

.login-modal .input-group .input-group-text {
    background: #f1f1f1;
    border: none;
    color: #4e52b9ff;
}

.login-modal .input-group .form-control {
    border: none;
    background: #f1f1f1;
    border-radius: 0 8px 8px 0;
}

.login-modal .input-group .form-control:focus {
    box-shadow: none;
    background: #eaf0ff;
}

.login-modal .btn-primary-custom {
    background-color: #4e52b9ff;
    color: white;
    border: none;
    transition: all 0.3s ease;
}

.login-modal .btn-primary-custom:hover {
    background-color: #2E3192;
    transform: translateY(-1px);
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.login-modal .forgot-link {
    display: block;
    margin: 15px 0;
    font-size: 0.9rem;
    color: #2575fc;
    text-decoration: none;
}

.login-modal .forgot-link:hover {
    text-decoration: underline;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}

.modal-backdrop {
    background-color: rgba(0,0,0,0.5);
}
</style>
</head>
<body>

<!-- Student Login Modal -->
<div class="modal fade login-modal" id="studentLoginModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body">
        <div class="login-container">
            <img src="/COLLEGEWEBSITE/assets/images/logo.png" alt="College Logo">
            <h3>SIWS COLLEGE</h3>
            <p>Student Portal Login</p>

            <?php if (!empty($error)) : ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-user"></i></span>
                    <input type="text" class="form-control" name="student_id" placeholder="Enter Student ID" required>
                </div>

                <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-lock"></i></span>
                    <input type="password" class="form-control" name="password" placeholder="Enter Password" required>
                </div>

                <a href="#" class="forgot-link" data-bs-toggle="modal" data-bs-target="#myModal">Forgot Password?</a>

                <button type="submit" class="btn btn-primary-custom w-100">
                    <i class="fa fa-sign-in-alt"></i> Login
                </button>
            </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Forgot Password Modal (unchanged) -->
<div class="modal fade" id="myModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Set New Password</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="text" class="form-control mb-2" id="user_loginId" placeholder="Enter Username">
        <input type="text" class="form-control mb-2" id="user_otp" placeholder="Enter OTP" disabled>
        <input type="password" class="form-control mb-2" id="new_password" placeholder="Enter New Password" disabled>
        <input type="password" class="form-control mb-2" id="confirm_password" placeholder="Confirm Password" disabled>
      </div>
      <div class="modal-footer">
        <button class="btn btn-danger">SEND OTP</button>
        <button class="btn btn-success" disabled>CONFIRM OTP</button>
        <button class="btn btn-primary" disabled>SUBMIT</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Automatically show the login modal when page loads
document.addEventListener('DOMContentLoaded', function() {
    var modal = new bootstrap.Modal(document.getElementById('studentLoginModal'));
    modal.show();
    
    // Keep modal open if there's an error
    <?php if (!empty($error)): ?>
        modal.show();
    <?php endif; ?>
});
</script>
</body>
</html>