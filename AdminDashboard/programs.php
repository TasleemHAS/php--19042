<?php
include '../includes/db_connect.php';

// Delete program
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM programs WHERE program_id = $delete_id");
    header("Location: programs.php");
    exit();
}

// Add program
if (isset($_POST['add_program'])) {
    $program_type = $_POST['program_type'];
    $program_name = $_POST['program_name'];

    $valid_types = ['Under Graduate', 'Post Graduate'];
    if (!in_array($program_type, $valid_types)) {
        die("Invalid program type.");
    }

    $stmt = $conn->prepare("INSERT INTO programs (program_type, program_name) VALUES (?, ?)");
    $stmt->bind_param("ss", $program_type, $program_name);
    $stmt->execute();
    $stmt->close();

    header("Location: programs.php");
    exit();
}

// Fetch programs by type
$ug_result = $conn->query("SELECT * FROM programs WHERE program_type='Under Graduate' ORDER BY program_id ASC");
$pg_result = $conn->query("SELECT * FROM programs WHERE program_type='Post Graduate' ORDER BY program_id ASC");

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Programs</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<style>
body { font-family: Arial, sans-serif; background: #f4f6f9; }
.container { margin-top: 40px; }
.card { background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
table { width: 100%; border-collapse: collapse; margin-top: 15px; }
table th { background: #007bff; color: #fff; padding: 10px; }
table td { padding: 10px; border-bottom: 1px solid #ddd; }
.btn-add, .btn-save { background: #28a745; color: #fff; padding: 5px 10px; border-radius: 5px; text-decoration: none; }
.btn-add:hover, .btn-save:hover { background: #218838; }
.btn-delete { background: #dc3545; color: #fff; padding: 5px 10px; border-radius: 5px; text-decoration: none; }
.btn-delete:hover { background: #c82333; }
.action-buttons { display: flex; gap: 5px; }
</style>
</head>
<body>
<div class="container">
    <div class="card">
        <h2>Programs</h2>

        <!-- Add Program -->
        <form method="POST" class="mb-3 row g-2">
            <div class="col-md-4">
                <select name="program_type" class="form-control" required>
                    <option value="">Select Type</option>
                    <option value="Under Graduate">Under Graduate</option>
                    <option value="Post Graduate">Post Graduate</option>
                </select>
            </div>
            <div class="col-md-6">
                <input type="text" name="program_name" class="form-control" placeholder="Program Name" required>
            </div>
            <div class="col-md-2">
                <button type="submit" name="add_program" class="btn-save w-100"><i class="bi bi-plus-circle"></i> Add</button>
            </div>
        </form>

        <!-- Under Graduate Table -->
        <h4>Under Graduate Programs</h4>
        <table>
            <thead>
                <tr>
                    <th>Sr.no</th>
                    <th>Program Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; while($row = $ug_result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($row['program_name']) ?></td>
                        <td class="action-buttons">
                            <a href="add_course.php?program_id=<?= $row['program_id'] ?>" class="btn-add">+ Add Course</a>
                            <a href="programs.php?delete_id=<?= $row['program_id'] ?>" class="btn-delete" onclick="return confirm('Delete this program?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <br><br>
        <!-- Post Graduate Table -->
        <h4>Post Graduate Programs</h4>
        <table>
            <thead>
                <tr>
                    <th>Sr.No</th>
                    <th>Program Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; while($row = $pg_result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($row['program_name']) ?></td>
                        <td class="action-buttons">
                            <a href="add_course.php?program_id=<?= $row['program_id'] ?>" class="btn-add">+ Add Course</a>
                            <a href="programs.php?delete_id=<?= $row['program_id'] ?>" class="btn-delete" onclick="return confirm('Delete this program?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

    </div>
</div>
</body>
</html>
