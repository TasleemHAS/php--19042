<?php
// notices.php (Admin Noticeboard)

// Database Connection (PDO)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "college_website"; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Add Notice
if (isset($_POST['add_notice'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $target = $_POST['target'];
    $expiry_date = $_POST['expiry_date'];
    
    $stmt = $pdo->prepare("INSERT INTO notices (title, content, target, expiry_date) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $content, $target, $expiry_date]);
}

// Delete Notice
if (isset($_POST['delete_notice'])) {
    $notice_id = $_POST['notice_id'];
    $stmt = $pdo->prepare("DELETE FROM notices WHERE id = ?");
    $stmt->execute([$notice_id]);
}

// Fetch Notices
$notices = $pdo->query("SELECT * FROM notices ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Noticeboard | Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f5f7fa;
        overflow-x: hidden;
    }
    .main-content {
        padding: 20px;
        min-height: 100vh;
    }
    .admin-card {
        background: #fff;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border: none;
        width: 100%;
        margin: 0 auto;
    }
    .admin-card h3 {
        color: #2E3192;
        font-weight: 600;
        margin-bottom: 20px;
        border-bottom: 2px solid #D6E6F2;
        padding-bottom: 10px;
    }
    .btn-admin {
        background-color: #2E3192;
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s;
    }
    .btn-admin:hover {
        background-color: #1a1d6e;
    }
    .notice-card {
        background-color: #f8f9fa;
        border-left: 4px solid #2E3192;
        margin-bottom: 15px;
        padding: 15px;
        border-radius: 8px;
    }
    .notice-card h5 {
        color: #2E3192;
        font-weight: 600;
    }
    textarea.form-control {
        min-height: 100px;
    }
  </style>
</head>
<body>

<div class="container main-content">
  <div class="admin-card">
    <h3><i class="bi bi-megaphone"></i> Noticeboard & Announcements </h3> 
    

    <!-- Add Notice Form -->
    <form method="POST" class="mb-4">
        <h5 class="mb-3">Post New Notice</h5>
        <div class="mb-3">
            <input type="text" class="form-control" name="title" placeholder="Notice Title" required>
        </div>
        <div class="mb-3">
            <textarea class="form-control" name="content" placeholder="Notice Content" required></textarea>
        </div>
        <div class="row g-2">
            <div class="col-md-6">
                <select class="form-select" name="target" required>
                    <option value="">Select Target</option>
                    <option value="all">All (Students & Staff)</option>
                    <option value="students">Students Only</option>
                    <option value="staff">Staff Only</option>
                    <option value="faculty">Teaching Faculty</option>
                </select>
            </div>
            <div class="col-md-6">
                <input type="date" class="form-control" name="expiry_date" required>
            </div>
        </div>
        <button type="submit" name="add_notice" class="btn btn-admin w-100 mt-3">
            <i class="bi bi-send"></i> Post Notice
        </button>
        
    </form>

    <!-- Current Notices -->
    <h5 class="mb-3">Active Notices</h5>
    <?php if (empty($notices)): ?>
        <div class="alert alert-info">No active notices found.</div>
    <?php else: ?>
        <?php foreach ($notices as $notice): ?>
            <div class="notice-card">
                <div class="d-flex justify-content-between">
                    <h5><?= htmlspecialchars($notice['title']) ?></h5>
                    <small class="text-muted">Expires: <?= date('d M Y', strtotime($notice['expiry_date'])) ?></small>
                </div>
                <p><?= nl2br(htmlspecialchars($notice['content'])) ?></p>
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">Target: <?= ucfirst($notice['target']) ?></small>
                    <form method="POST" class="m-0">
                        <input type="hidden" name="notice_id" value="<?= $notice['id'] ?>">
                        <button type="submit" name="delete_notice" class="btn btn-sm btn-danger"
                            onclick="return confirm('Are you sure you want to delete this notice?')">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
