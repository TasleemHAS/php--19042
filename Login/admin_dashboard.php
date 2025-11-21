<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>S.I.W.S College Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css">
<style>
:root {
    --secondary-color: #3498db;
}
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f5f7fa;
    margin: 0;
    padding-top: 80px; /* space for header */
}

/* Header */
header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1000;
    background-color: #fff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}
header .container {
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
header h2 {
    margin: 0;
    font-size: 20px;
}
header h4 {
    margin: 0;
    font-size: 14px;
    color: #777;
}

/* Main Content */
.main-content {
    padding: 20px;
    max-width: 1200px;
    margin: auto;
}

/* Welcome Section */
.dashboard-welcome {
    text-align: center;
    margin-bottom: 40px;
}
.dashboard-welcome img {
    max-width: 300px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    margin-bottom: 20px;
}
.dashboard-welcome h1 {
    margin-bottom: 10px;
    font-size: 28px;
}
.dashboard-welcome p {
    color: #555;
    font-size: 1.1rem;
}

/* Dashboard Cards */
.dashboard-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px,1fr));
    gap: 20px;
}
.card {
    border: none;
    border-radius: 12px;
    padding: 30px 20px;
    background: #fff;
    text-align: center;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: transform 0.3s, box-shadow 0.3s;
    cursor: pointer;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.15);
}
.card i {
    font-size: 36px;
    color: var(--secondary-color);
    margin-bottom: 15px;
}
.card h5 {
    margin-bottom: 10px;
}
.card p {
    color: #777;
    font-size: 0.95rem;
}
</style>
</head>
<body>

<!-- Header -->
<header>
    <div class="container">
        <div>
            <h2>S.I.W.S College</h2>
            <h4>Administrator Dashboard</h4>
        </div>
        <a href="logout.php" class="btn btn-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
</header>

<!-- Main Content -->
<main class="main-content">
    <div class="dashboard-welcome">
        <img src="/COLLEGEWEBSITE/assets/images/s1.jpg" alt="College Campus">
        <h1>Welcome to S.I.W.S College Admin Dashboard</h1>
        <p>Manage Students, Faculty, Courses, Announcements, and Support easily from this central panel.</p>
    </div>

    <div class="dashboard-cards">
        <div class="card" onclick="location.href='/COLLEGEWEBSITE/AdminDashboard/student_dashboard.php'">
            <i class="bi bi-mortarboard"></i>
            <h5>Students</h5>
            <p>View and manage student records</p>
        </div>
        <div class="card" onclick="location.href='/COLLEGEWEBSITE/AdminDashboard/faculty_dashboard.php'">
            <i class="bi bi-person-badge"></i>
            <h5>Faculty Staff</h5>
            <p>Manage faculty and staff details</p>
        </div>
        <div class="card" onclick="location.href='/COLLEGEWEBSITE/AdminDashboard/programs.php'">
            <i class="bi bi-journal-bookmark"></i>
            <h5>Courses</h5>
            <p>Add or update programs and courses</p>
        </div>
        <div class="card" onclick="location.href='/COLLEGEWEBSITE/AdminDashboard/anouncement_notices.php'">
            <i class="bi bi-megaphone"></i>
            <h5>Announcements</h5>
            <p>Post news, alerts, and notices</p>
        </div>
        <div class="card" onclick="location.href='/COLLEGEWEBSITE/AdminDashboard/helpdesk.php'">
            <i class="bi bi-question-circle"></i>
            <h5>Support & Helpdesk</h5>
            <p>Handle queries and support tickets</p>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
