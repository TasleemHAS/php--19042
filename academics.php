<?php
include './includes/db_connect.php';

// Fetch programs
$programs = $conn->query("SELECT * FROM programs ORDER BY program_type, program_name ASC");

// Fetch courses grouped by program + semester
$all_courses = [];
$result = $conn->query("SELECT * FROM courses ORDER BY program_id, semester, sr_no ASC");
while ($row = $result->fetch_assoc()) {
    $all_courses[$row['program_id']][$row['semester']][] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Academics</title>
<link rel="stylesheet" href="/CollegeWebsite/assets/css/style.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body { background:#f4f8fc; font-family: Arial, sans-serif; color: #333; }
  .page-header { text-align:center; margin:20px 0; padding:20px; background:#1e2a78; color:#fff;
                 border-radius:8px; box-shadow:0 3px 8px rgba(0,0,0,0.15);}
  .page-header img { max-width:100px; height:auto; margin-bottom:10px; }
  .section-title { margin:25px 0 15px; font-weight:600; border-bottom:3px solid #1e2a78;
                   padding-bottom:6px; color:#1e2a78;}
  .program-card { background:#fff; border:none; border-radius:8px; margin-bottom:15px;
                  box-shadow:0 2px 8px rgba(0,0,0,0.1); transition:transform .2s; }
  .program-card:hover { transform: translateY(-3px); }
  .program-header { padding:12px 18px; cursor:pointer; background:#e6f0fa; font-weight:600;
                    color:#1e2a78; display:flex; justify-content:space-between; }
  .program-header:hover { background:#dce9f7; }
  .program-header:after { content:"\f078"; font-family:"Font Awesome 6 Free"; font-weight:900; transition:.3s; }
  .program-header[aria-expanded="true"]:after { transform:rotate(180deg); }
  .semester-title { margin:15px 0 10px; padding:6px 14px; background:#1e2a78; color:#fff; border-radius:6px; display:inline-block; font-weight:500; }
  .table th { background:#2c3e50; color:#fff; text-align:center; }
  .table td { background:#fff; }
  .no-courses { text-align:center; color:#777; font-style:italic; }
</style>
</head>
<body>
<?php include 'loginpage.php'; ?>
<?php include 'partials/_header.php'; ?>

<!-- Image above heading -->
<img src="/CollegeWebsite/assets/images/UG.jpg" alt="College Logo">

<div class="container">
  <div class="page-header">
    <h1><i class="fas fa-book-open me-2"></i> Programs & Courses</h1>
    <p>Explore our academic offerings</p>
  </div>

  <?php
  // Define mapping for program types + semesters
  $programMapping = [
      "Under Graduate" => ["icon" => "fa-graduation-cap", "semesters" => 6],
      "Post Graduate"  => ["icon" => "fa-user-graduate", "semesters" => 4]
  ];

  foreach ($programMapping as $type => $info): ?>
    <h3 class="section-title">
      <i class="fas <?= $info['icon'] ?> me-2"></i> <?= $type ?> Programs
    </h3>

    <?php 
    $programs->data_seek(0); // reset pointer
    while ($program = $programs->fetch_assoc()):
      if ($program['program_type'] !== $type) continue;
      $pid = $program['program_id'];
      $collapseId = "prog" . $pid;
    ?>
      <div class="program-card">
        <div class="program-header" data-bs-toggle="collapse" data-bs-target="#<?= $collapseId ?>">
          <?= htmlspecialchars($program['program_name']) ?>
        </div>
        <div id="<?= $collapseId ?>" class="collapse">
          <div class="p-3">
            <?php for ($sem=1; $sem <= $info['semesters']; $sem++): ?>
              <div class="semester-title">Semester <?= $sem ?></div>
              <div class="table-responsive mb-4">
                <table class="table table-bordered align-middle">
                  <thead>
                    <tr>
                      <th>SR.No</th><th>Course</th><th>Title</th><th>Credits</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (!empty($all_courses[$pid][$sem])): ?>
                      <?php foreach ($all_courses[$pid][$sem] as $c): ?>
                        <tr>
                          <td><?= htmlspecialchars($c['sr_no']) ?></td>
                          <td><?= htmlspecialchars($c['course_name']) ?></td>
                          <td><?= htmlspecialchars($c['title']) ?></td>
                          <td><?= htmlspecialchars($c['credits']) ?></td>
                        </tr>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <tr><td colspan="4" class="no-courses">No courses available</td></tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            <?php endfor; ?>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  <?php endforeach; ?>
</div>

<?php include 'partials/_footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
