<?php
session_start();

// ====== DB CONNECTION SETTINGS ======
$host = "localhost";
$dbname = "college_website";      
$db_user = "root";     
$db_pass = ""; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// ====== HANDLE FORM SUBMISSION ======
$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Safely fetch POST values
    $staff_id = isset($_POST["staff_id"]) ? trim($_POST["staff_id"]) : '';
    $password = isset($_POST["password"]) ? $_POST["password"] : '';

    if (empty($staff_id) || empty($password)) {
        $error = "Please enter both Staff ID and Password.";
    } else {
        // Use correct table name 'staff'
        $stmt = $pdo->prepare("SELECT * FROM staff WHERE staff_id = :staff_id LIMIT 1");
        $stmt->bindParam(':staff_id', $staff_id);
        $stmt->execute();

        if ($stmt->rowCount() === 1) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // NOTE: For production, use password_hash() and password_verify() for security
            if ($password === $user['password']) {
                $_SESSION['staff_id'] = $user['staff_id'];
                header("Location: staff_dashboard.php");
                exit;
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "Staff ID not found.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Staff Login</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    font-family: "Poppins", sans-serif;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #f8f9fa;
}

/* Modal styling - preserving all your original styles */
.login-modal .modal-content {
    background: #fff;
    border-radius: 15px;
    padding: 40px;
    max-width: 380px;
    width: 100%;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    text-align: center;
    animation: fadeIn 0.7s ease;
    margin: 0 auto;
    border: none;
}

.login-modal .modal-content img {
    width: 80px;
    margin-bottom: 10px;
}

.login-modal .modal-content h3 {
    font-weight: 700;
    color: #333;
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
    color:   #4e52b9ff;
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
  background-color:  #4e52b9ff;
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

.login-modal .modal-content {
    border-radius: 10px;
}

.login-modal .modal-header {
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    color: #fff;
    display: none; /* We'll use our own header */
}

.login-modal .modal-footer button {
    border-radius: 6px;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Forgot Password Modal - keeping your original styling */
.forgot-modal .modal-content {
    border-radius: 10px;
}

.forgot-modal .modal-header {
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    color: #fff;
}

.forgot-modal .modal-footer button {
    border-radius: 6px;
}

.forgot-modal .modal-body input {
    margin-bottom: 10px;
}
</style>
</head>
<body>

<!-- Button to trigger modal (hidden by default) -->
<button id="showLoginModal" style="display:none;" data-bs-toggle="modal" data-bs-target="#staffLoginModal"></button>

<!-- Staff Login Modal -->
<div class="modal fade login-modal" id="staffLoginModal" tabindex="-1" aria-labelledby="staffLoginModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body">
        <img src="../assets/images/logo.png" alt="College Logo">
        <h3>SIWS COLLEGE</h3>
        <p>Staff Portal Login</p>

        <!-- Display error if any -->
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="input-group">
                <span class="input-group-text"><i class="fa fa-user"></i></span>
                <input type="text" class="form-control" id="login_username" name="staff_id" placeholder="Enter Staff ID" required>
            </div>

            <div class="input-group">
                <span class="input-group-text"><i class="fa fa-lock"></i></span>
                <input type="password" class="form-control" id="login_password" name="password" placeholder="Enter Password" required>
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

<!-- Forgot Password Modal (unchanged) -->
<div class="modal fade forgot-modal" id="myModal" tabindex="-1">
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
    document.getElementById('showLoginModal').click();
    
    // If there's an error, make sure the modal stays open
    <?php if (!empty($error)): ?>
        var staffLoginModal = new bootstrap.Modal(document.getElementById('staffLoginModal'));
        staffLoginModal.show();
    <?php endif; ?>
});
</script>
</body>
</html>