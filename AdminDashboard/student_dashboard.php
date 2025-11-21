<?php
session_start();

// Redirect if not logged in as admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Database connection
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

// Handle form submissions
$message = '';
$message_type = 'success'; 
$edit_student = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Add Student
    if (isset($_POST['add_student'])) {
        $student_id = $_POST['student_id'];
        $roll_no = $_POST['roll_no'];
        $full_name = $_POST['full_name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $gender = $_POST['gender'];
        $address = $_POST['address'];
        $dob = $_POST['dob'];
        $course = $_POST['course'];
        
        try {
            $check_stmt = $pdo->prepare("SELECT student_id FROM students WHERE student_id = ?");
            $check_stmt->execute([$student_id]);
            
            if ($check_stmt->rowCount() > 0) {
                $message = "Error: Student with ID $student_id already exists!";
                $message_type = 'danger';
            } else {
                $stmt = $pdo->prepare("INSERT INTO students (student_id, roll_no, full_name, email, phone, gender, address, dob, course) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                if ($stmt->execute([$student_id, $roll_no, $full_name, $email, $phone, $gender, $address, $dob, $course])) {
                    $message = "Student added successfully!";
                    $message_type = 'success';
                }
            }
        } catch (PDOException $e) {
            $message = "Database error: " . $e->getMessage();
            $message_type = 'danger';
        }
    }
    
    // Update Student
    if (isset($_POST['update_student'])) {
        $original_id = $_POST['original_id'];
        $student_id = $_POST['student_id'];
        $roll_no = $_POST['roll_no'];
        $full_name = $_POST['full_name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $gender = $_POST['gender'];
        $address = $_POST['address'];
        $dob = $_POST['dob'];
        $course = $_POST['course'];
        
        try {
            if ($original_id != $student_id) {
                $check_stmt = $pdo->prepare("SELECT student_id FROM students WHERE student_id = ?");
                $check_stmt->execute([$student_id]);
                
                if ($check_stmt->rowCount() > 0) {
                    $message = "Error: Student with ID $student_id already exists!";
                    $message_type = 'danger';
                    goto skip_update;
                }
            }
            
            $stmt = $pdo->prepare("UPDATE students SET student_id=?, roll_no=?, full_name=?, email=?, phone=?, gender=?, address=?, dob=?, course=? WHERE student_id=?");
            if ($stmt->execute([$student_id, $roll_no, $full_name, $email, $phone, $gender, $address, $dob, $course, $original_id])) {
                $message = "Student updated successfully!";
                $message_type = 'success';
            }
        } catch (PDOException $e) {
            $message = "Database error: " . $e->getMessage();
            $message_type = 'danger';
        }
        skip_update:
    }
    
    // Remove Student
    if (isset($_POST['delete_student'])) {
        $student_id = $_POST['student_id'];
        
        try {
            $stmt = $pdo->prepare("DELETE FROM students WHERE student_id = ?");
            if ($stmt->execute([$student_id])) {
                $message = "Student removed successfully!";
                $message_type = 'success';
            }
        } catch (PDOException $e) {
            $message = "Error removing student: " . $e->getMessage();
            $message_type = 'danger';
        }
    }
}

// Check if edit button was clicked
if (isset($_GET['edit'])) {
    $student_id = $_GET['edit'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = ?");
        $stmt->execute([$student_id]);
        $edit_student = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $message = "Error fetching student data: " . $e->getMessage();
        $message_type = 'danger';
    }
}

$students = $pdo->query("SELECT * FROM students")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | S.I.W.S College</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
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
    width: 100%;   /* change this value as you like */
    margin: 0 auto; /* keeps it centered */
}

 th.dob, td.dob {
        width: 120px;
    }
    th.course, td.course {
        width: 100px;
    }

.student-table th, .student-table td {
    text-align: center;
    vertical-align: middle;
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
</style>
</head>
<body>

<div class="main-content">
    <div class="container text-center">
        <?php if ($message): ?>
            <div class="alert alert-<?= $message_type ?> alert-dismissible fade show">
                <?= $message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <h2 class="fw-bold text-primary mb-4">Student Management</h2>

        <div class="admin-card">
            <div class="table-responsive">
                <table class="table student-table table-bordered">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Roll No</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Gender</th>
                            <th>Address</th>
                            <th class="dob">DOB</th>
                            <th class="course">Course</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?= htmlspecialchars($student['student_id']) ?></td>
                            <td><?= htmlspecialchars($student['roll_no']) ?></td>
                            <td><?= htmlspecialchars($student['full_name']) ?></td>
                            <td><?= htmlspecialchars($student['email']) ?></td>
                            <td><?= htmlspecialchars($student['phone']) ?></td>
                            <td><?= htmlspecialchars($student['gender']) ?></td>
                            <td><?= htmlspecialchars($student['address']) ?></td>
                            <td class="dob"><?= htmlspecialchars($student['dob']) ?></td>
                            <td class="course"><?= htmlspecialchars($student['course']) ?></td>

                              
                            <td>
    <div class="d-flex justify-content-center gap-2">
        <a href="?edit=<?= $student['student_id'] ?>" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <form method="POST" class="d-inline">
            <input type="hidden" name="student_id" value="<?= $student['student_id'] ?>">
            <button type="submit" name="delete_student" class="btn btn-sm btn-outline-danger"
                    onclick="return confirm('Are you sure you want to delete this student?')">
                <i class="bi bi-trash"></i> Delete
            </button>
        </form>
    </div>
</td>

                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <button class="btn btn-admin mt-3" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                <i class="bi bi-plus-lg me-2"></i>Add Student
            </button>

           

            <button  class="btn btn-admin mt-3" onclick="window.location.href='../Login/admin_dashboard.php'">Go to Admin Dashboard</button>

        </div>
    </div>
</div>

<!-- Add Student Modal -->
<div class="modal fade" id="addStudentModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content text-center">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Add New Student</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST" id="studentForm">
                    <div class="row g-3 justify-content-center">
                        <div class="col-md-6">
                            <input type="text" class="form-control text-center" name="student_id" placeholder="Student ID" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control text-center" name="roll_no" placeholder="Roll No" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control text-center" name="full_name" placeholder="Full Name" required>
                        </div>
                        <div class="col-md-6">
                            <input type="email" class="form-control text-center" name="email" placeholder="Email" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control text-center" name="phone" placeholder="Phone" required>
                        </div>
                        <div class="col-md-6">
                            <select class="form-control text-center" name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <textarea class="form-control text-center" name="address" placeholder="Address" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <input type="date" class="form-control text-center" name="dob" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control text-center" name="course" placeholder="Course" required>
                        </div>
                    </div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="submit" form="studentForm" name="add_student" class="btn btn-admin">
                    <i class="bi bi-save me-2"></i>Save Student
                </button>
            </div>
                </form>
        </div>
    </div>
</div>

<!-- Edit Student Modal -->
<?php if ($edit_student): ?>
<div class="modal fade" id="editStudentModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content text-center">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Edit Student</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST" id="editStudentForm">
                    <input type="hidden" name="original_id" value="<?= $edit_student['student_id'] ?>">
                    <div class="row g-3 justify-content-center">
                        <div class="col-md-6">
                            <input type="text" class="form-control text-center" name="student_id" placeholder="Student ID" value="<?= htmlspecialchars($edit_student['student_id']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control text-center" name="roll_no"  placeholder="Roll No" value="<?= htmlspecialchars($edit_student['roll_no']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control text-center" name="full_name" placeholder="Full Name" value="<?= htmlspecialchars($edit_student['full_name']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <input type="email" class="form-control text-center" name="email" placeholder="Email" value="<?= htmlspecialchars($edit_student['email']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control text-center" name="phone"  placeholder="Phone" value="<?= htmlspecialchars($edit_student['phone']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <select class="form-control text-center" name="gender" required>
                                <option value="Male" <?= $edit_student['gender']=="Male"?"selected":"" ?>>Male</option>
                                <option value="Female" <?= $edit_student['gender']=="Female"?"selected":"" ?>>Female</option>
                                <option value="Other" <?= $edit_student['gender']=="Other"?"selected":"" ?>>Other</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <textarea class="form-control text-center" name="address" placeholder="Address" required><?= htmlspecialchars($edit_student['address']) ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <input type="date" class="form-control text-center" name="dob" placeholder="DOB" value="<?= htmlspecialchars($edit_student['dob']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control text-center" name="course" placeholder="Course" value="<?= htmlspecialchars($edit_student['course']) ?>" required>
                        </div>
                    </div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="submit" form="editStudentForm" name="update_student" class="btn btn-admin">
                    <i class="bi bi-save me-2"></i>Update Student
                </button>
            </div>
                </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(alert => {
        new bootstrap.Alert(alert).close();
    });
}, 5000);

document.addEventListener('DOMContentLoaded', function() {
    <?php if ($edit_student): ?>
    var editModal = new bootstrap.Modal(document.getElementById('editStudentModal'));
    editModal.show();
    <?php endif; ?>
});
</script>
</body>
</html>
