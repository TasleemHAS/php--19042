<?php
session_start();
include '../includes/db_connect.php';


// Example: Logged-in student ID from session
$student_id = $_SESSION['student_id'] ?? 19001;

// Fetch student data
$sql = "SELECT * FROM students WHERE student_id = '$student_id'";
$result = $conn->query($sql);
$student = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Dashboard | S.I.W.S College</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root {
    --primary-blue: #2E3192;
    --light-blue: #D6E6F2;
    --accent-blue: #8ECAE6;
    --white: #FFFFFF;
    --light-gray: #F1F1F1;
    --dark-gray: #333333;
    --medium-gray: #555555;
}

body {
    margin: 0;
    padding: 0;
    font-family: 'Poppins', Arial, sans-serif;
    background-color: var(--light-gray);
}

/* Header Styles */
header {
    background: var(--white);
    border-bottom: 1px solid #ddd;
}

.navbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 30px;
    flex-wrap: wrap;
}

.logo-section {
    display: flex;
    align-items: center;
    flex: 1;
    min-width: 250px;
}

.logo-section img {
    height: 80px;
    margin-right: 15px;
}

.college-info h1 {
    margin: 0;
    color: var(--primary-blue);
    font-size: 1.5rem;
}

.college-info p {
    margin: 3px 0;
    font-size: 14px;
    font-weight: bold;
}

.college-info span {
    font-size: 12px;
    color: var(--medium-gray);
}

* Topbar */
.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding: 1rem 1.5rem;
    background-color: var(--card-bg);
    border-radius: 12px;
    box-shadow: var(--shadow);
}

.topbar-title h1 {
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0;
    color: var(--text);
}

.topbar-title p {
    font-size: 0.9rem;
    color: var(--text-light);
    margin: 0.25rem 0 0;
}

.topbar-actions {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.year-selector {
    background: var(--light-bg);
    border: none;
    border-radius: 8px;
    padding: 0.5rem 1rem;
    font-family: "Poppins", sans-serif;
    color: var(--text);
}

/*Logout Button */

.logout-btn-container {
    float: right;
    margin-right: 20px;
}

.logout-btn {
    background-color: var(--primary-blue);
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.logout-btn:hover {
    background-color: #1a1d6e;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

/* Navigation */
nav {
    width: 100%;
    background: var(--light-blue);
    color: var(--primary-blue);
    border-top: 1px solid #ddd;
    padding: 10px 30px;
}

nav ul {
    display: flex;
    list-style: none;
    padding: 0;
    margin: 0;
    gap: 10px;
}

nav ul li {
    position: relative;
    cursor: pointer;
    font-size: 15px;
    font-weight: 700;
    padding: 8px 14px;
    letter-spacing: 0.3px;
    color: var(--dark-gray);
    border-radius: 6px;
    transition: all 0.3s ease;
}

nav ul li a {
    text-decoration: none;
    color: inherit;
}

nav ul li:hover {
    background-color: rgba(46, 49, 146, 0.1);
    color: var(--primary-blue);
    box-shadow: 0 2px 6px rgba(195, 18, 18, 0.08);
    transform: translateY(-2px);
}

nav ul li::after {
    content: '';
    position: absolute;
    left: 14px;
    bottom: 4px;
    width: 0;
    height: 2px;
    background-color: var(--primary-blue);
    transition: width 0.3s ease;
}

nav ul li:hover::after {
    width: calc(100% - 28px);
}

/* Main Content */
.main-container {
    display: flex;
    min-height: calc(100vh - 180px);
}

.sidebar {
    width: 250px;
    background: var(--white);
    padding: 20px;
    box-shadow: 2px 0 5px rgba(0,0,0,0.1);
}

.sidebar-menu {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar-menu li {
    margin-bottom: 10px;
}

.sidebar-menu a {
    display: block;
    padding: 12px 15px;
    color: var(--dark-gray);
    text-decoration: none;
    border-radius: 6px;
    transition: all 0.3s ease;
}

.sidebar-menu a:hover, .sidebar-menu a.active {
    background-color: var(--light-blue);
    color: var(--primary-blue);
}

.sidebar-menu i {
    margin-right: 10px;
    width: 20px;
    text-align: center;
}

.content-area {
    flex: 1;
    padding: 30px;
}

/* Dashboard Cards */
.dashboard-card {
    background: var(--white);
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.dashboard-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.card-header {
    border-bottom: 1px solid #eee;
    padding-bottom: 15px;
    margin-bottom: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-header h3 {
    margin: 0;
    color: var(--primary-blue);
    font-size: 1.2rem;
}

/* Profile Section */
.profile-section {
    display: flex;
    align-items: center;
    margin-bottom: 30px;
}

.profile-pic {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid var(--white);
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    margin-right: 30px;
}

.profile-info h2 {
    margin: 0 0 5px 0;
    color: var(--primary-blue);
}

.profile-info p {
    margin: 0;
    color: var(--medium-gray);
}

/* Responsive Styles */
@media (max-width: 992px) {
    .main-container {
        flex-direction: column;
    }
    
    .sidebar {
        width: 100%;
        order: 2;
    }
    
    .content-area {
        order: 1;
    }
    
    nav ul {
        flex-wrap: wrap;
    }
}

@media (max-width: 768px) {
    .navbar {
        padding: 10px 15px;
    }
    
    .logo-section img {
        height: 60px;
    }
    
    .college-info h1 {
        font-size: 1.2rem;
    }
    
    nav {
        padding: 10px 15px;
    }
    
    .profile-section {
        flex-direction: column;
        text-align: center;
    }
    
    .profile-pic {
        margin-right: 0;
        margin-bottom: 20px;
    }
}

@media (max-width: 576px) {
    .college-info h1 {
        font-size: 1rem;
    }
    
    .college-info p {
        font-size: 12px;
    }
    
    nav ul li {
        font-size: 13px;
        padding: 6px 10px;
    }
    
    .content-area {
        padding: 15px;
    }
}
</style>
</head>
<body>

<!-- Header -->
<header>
    <div class="navbar">
        <div class="logo-section">
            <img src="/COLLEGEWEBSITE/assets/images/logo.png" alt="College Logo">
            <div class="college-info">
                <h1>S.I.W.S N.R. SWAMY COLLEGE</h1>
                <p>OF COMMERCE & ECONOMICS</p>
                <span>AND SMT. THIRUMALAI COLLEGE OF SCIENCE (AUTONOMOUS)</span>
            </div>
        </div>
       
         <div class="topbar-actions">
            <select class="year-selector">
                <option>Academic Year :  2025-26</option>
                <option>Academic Year :  2024-25</option>
            </select>

        <div class="logout-btn-container">
            <a href="logout.php" class="logout-btn">
            <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>

            
           
    </div>
    
    
</header>

<!-- Main Content -->
<div class="main-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <ul class="sidebar-menu">
            <li><a href="/COLLEGEWEBSITE/Login/student_dashboard.php"><i class="bi bi-person-vcard"></i> Profile</a></li>
            <li><a href="/COLLEGEWEBSITE/index.php"><i class="bi bi-journal-text"></i> Courses</a></li>
            <li><a href="#"><i class="bi bi-calendar-week"></i> Timetable</a></li>
            <li><a href="#"><i class="bi bi-clipboard-data"></i> Results</a></li>
            <li><a href="#"><i class="bi bi-chat-left-text"></i> Messages</a></li>
            <li><a href="#"><i class="bi bi-question-circle"></i> Help Desk</a></li>
        </ul>
    </div>
    
    <!-- Content Area -->
    <div class="content-area">
        <!-- Profile Section -->
        <div class="profile-section">
            <img src="/COLLEGEWEBSITE/assets/images/Profile.jpg" alt="Profile Picture" class="profile-pic">
            <div class="profile-info">
                <h2><?php echo htmlspecialchars($student['full_name']); ?></h2>
                <p><?php echo htmlspecialchars($student['course']); ?> Student</p>
                <p>Student Id : <?php echo htmlspecialchars($student['student_id']); ?></p>
            </div>
        </div>
        
        <!-- Dashboard Cards -->
        <div class="dashboard-card">
            <div class="card-header">
                <h3><i class="bi bi-person-lines-fill"></i> Personal Information</h3>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($student['email']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($student['phone']); ?></p>
                    <p><strong>Gender:</strong> <?php echo htmlspecialchars($student['gender']); ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Roll No:</strong> <?php echo htmlspecialchars($student['roll_no'] ?? 'Not specified'); ?></p>
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($student['address'] ?? 'Not specified'); ?></p>
                    <p><strong>Date of Birth:</strong> <?php echo htmlspecialchars($student['dob'] ?? 'Not specified'); ?></p>
                </div>
            </div>
        </div>
        
        <div class="dashboard-card">
            <div class="card-header">
                <h3><i class="bi bi-book"></i> Current Courses</h3>
            </div>
            <p>Your current semester courses will be displayed here.</p>
        </div>
        
        <div class="dashboard-card">
            <div class="card-header">
                <h3><i class="bi bi-calendar-event"></i> Upcoming Events</h3>
            </div>
            <p>College events and important dates will be shown here.</p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Simple script for responsive menu toggle
document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('nav');
    
    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            nav.classList.toggle('active');
        });
    }
});
</script>
</body>
</html>