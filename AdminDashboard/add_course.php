<?php
include '../includes/db_connect.php';

if (!isset($_GET['program_id'])) {
    die("Program ID missing.");
}
$program_id = intval($_GET['program_id']);

// Fetch program type
$stmt = $conn->prepare("SELECT program_type FROM programs WHERE program_id = ?");
$stmt->bind_param("i", $program_id);
$stmt->execute();
$result = $stmt->get_result();
$program = $result->fetch_assoc();
$program_type = $program['program_type'] ?? 'UG'; // default UG

// Insert course into database
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_course'])) {
    $sr_no = $_POST['sr_no'];
    $course_name = $_POST['course_name'];
    $title = $_POST['title'];
    $credits = $_POST['credits'];
    $semester = $_POST['semester'];

    $stmt = $conn->prepare("INSERT INTO courses (program_id, sr_no, course_name, title, credits, semester) 
                            VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissii", $program_id, $sr_no, $course_name, $title, $credits, $semester);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Course added successfully!'); window.location.href=window.location.href;</script>";
    } else {
        echo "<script>alert('❌ Error: " . $stmt->error . "');</script>";
    }
}

// Delete course
if (isset($_POST['delete_course'])) {
    $course_id = $_POST['course_id'];

    $stmt = $conn->prepare("DELETE FROM courses WHERE course_id = ?");
    $stmt->bind_param("i", $course_id);

    if ($stmt->execute()) {
        echo "<script>alert('🗑️ Course deleted successfully!'); window.location.href=window.location.href;</script>";
    } else {
        echo "<script>alert('❌ Error: " . $stmt->error . "');</script>";
    }
}

// Fetch all courses (grouped by semester)
$courses_by_semester = [];
$result = $conn->prepare("SELECT * FROM courses WHERE program_id = ? ORDER BY semester ASC, sr_no ASC");
$result->bind_param("i", $program_id);
$result->execute();
$res = $result->get_result();

while ($row = $res->fetch_assoc()) {
    $courses_by_semester[$row['semester']][] = $row;
}

// Decide max semester count
$max_sem = ($program_type === 'PG') ? 4 : 6;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Course</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { font-family: 'Poppins', sans-serif; background-color: #f5f7fa; }
    .main-content { padding: 30px; max-width: 1200px; margin: auto; }
    .admin-card { background: #fff; border-radius: 15px; padding: 25px; margin-bottom: 30px; box-shadow: 0 6px 20px rgba(0,0,0,0.08); border: none; }
    .admin-card h2, .admin-card h3 { font-weight: 600; margin-bottom: 20px; color: #2E3192; }
    .student-table { border-radius: 12px; overflow: hidden; }
    .student-table thead { background-color: #2E3192; color: #fff; font-size: 15px; }
    .student-table tbody tr:hover { background-color: #f1f3f9; }
    .btn-admin { background-color: #2E3192; color: #fff; border: none; padding: 10px 22px; border-radius: 10px; font-weight: 500; transition: 0.3s; }
    .btn-admin:hover { background-color: #1a1d6e; }
    .btn-danger { border-radius: 8px; padding: 6px 12px; }
    .form-control, .form-select { border-radius: 10px; padding: 10px; }
    .btn-secondary { border-radius: 10px; }
  </style>
</head>
<body>
<div class="main-content">

  <!-- Add Course Form -->
  <div class="admin-card">
    <h2 class="text-center">Add New Course</h2>
    <form method="POST">
      <input type="hidden" name="add_course" value="1">
      <div class="row g-3">
        <div class="col-md-2">
          <label class="form-label">Sr. No.</label>
          <input type="number" name="sr_no" class="form-control" required>
        </div>
        <div class="col-md-2">
          <label class="form-label">Semester</label>
          <select name="semester" class="form-select" required>
            <option value="">Select</option>
            <?php for ($i=1; $i <= $max_sem; $i++): ?>
                <option value="<?= $i ?>">Semester <?= $i ?></option>
            <?php endfor; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Course</label>
          <input type="text" name="course_name" class="form-control" placeholder="e.g. CSE101" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">Title</label>
          <input type="text" name="title" class="form-control" placeholder="Course Title" required>
        </div>
        <div class="col-md-2">
          <label class="form-label">Credits</label>
          <input type="number" name="credits" class="form-control" required>
        </div>
      </div>
      <div class="d-flex justify-content-between mt-4">
        <button type="submit" class="btn-admin">💾 Save Course</button>
        <a href="../AdminDashboard/programs.php" class="btn btn-secondary">⬅ Back</a>
      </div>
    </form>
  </div>

  <!-- Display Courses by Semester -->
  <?php for ($sem = 1; $sem <= $max_sem; $sem++): ?>
    <div class="admin-card">
      <h3>Semester <?= $sem ?> Courses</h3>
      <div class="table-responsive">
        <table class="table table-bordered table-hover student-table align-middle text-center">
          <thead>
            <tr>
              <th>Sr. No.</th>
              <th>Course</th>
              <th>Title</th>
              <th>Credits</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($courses_by_semester[$sem])): ?>
              <?php foreach ($courses_by_semester[$sem] as $course): ?>
                <tr>
                  <td><?= htmlspecialchars($course['sr_no']) ?></td>
                  <td><?= htmlspecialchars($course['course_name']) ?></td>
                  <td><?= htmlspecialchars($course['title']) ?></td>
                  <td><?= htmlspecialchars($course['credits']) ?></td>
                  <td>
                    <form method="POST" style="display:inline;">
                      <input type="hidden" name="course_id" value="<?= $course['course_id'] ?>">
                      <button type="submit" name="delete_course" class="btn btn-sm btn-danger"
                              onclick="return confirm('Are you sure you want to delete this course?')">
                        🗑 Delete
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="5" class="text-center text-muted">No courses added for this semester.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endfor; ?>

</div>
</body>
</html>
