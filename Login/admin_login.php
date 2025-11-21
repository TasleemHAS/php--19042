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
    $admin_id = $_POST["admin_id"];
    $password = $_POST["password"];

    if (empty($admin_id) || empty($password)) {
        $error = "Please enter both Admin ID and Password.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE admin_id = :admin_id LIMIT 1");
        $stmt->bindParam(':admin_id', $admin_id);
        $stmt->execute();

        if ($stmt->rowCount() === 1) {
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Plain text password comparison
            if ($password === $admin['password']) {
                $_SESSION['admin_id'] = $admin['admin_id'];
                $_SESSION['admin_name'] = $admin['full_name']; // Assuming you have a name field
                header("Location: admin_dashboard.php");
                exit;
            } else {
                $error = "Incorrect password.";
                // Debug output (remove in production)
                echo "Entered: $password | Stored: {$admin['password']}";
            }
        } else {
            $error = "Admin ID not found.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
/* Your existing CSS styles */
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

<!-- Admin Login Modal -->
<div class="modal fade login-modal" id="adminLoginModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body">
        <div class="login-container">
            <img src="/COLLEGEWEBSITE/assets/images/logo.png" alt="College Logo">
            <h3>SIWS COLLEGE</h3>
            <p>Admin Portal Login</p>

            <?php if (!empty($error)) : ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-user"></i></span>
                    <input type="text" class="form-control" name="admin_id" placeholder="Enter Admin ID" required>
                </div>

                <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-lock"></i></span>
                    <input type="password" class="form-control" name="password" placeholder="Enter Password" required>
                </div>

                <button type="submit" class="btn btn-primary-custom w-100">
                    <i class="fa fa-sign-in-alt"></i> Login
                </button>
            </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Automatically show the login modal when page loads
document.addEventListener('DOMContentLoaded', function() {
    var modal = new bootstrap.Modal(document.getElementById('adminLoginModal'));
    modal.show();
    
    // Keep modal open if there's an error
    <?php if (!empty($error)): ?>
        modal.show();
    <?php endif; ?>
});
</script>
</body>
</html>