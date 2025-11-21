

<?php
session_start();
session_unset();
session_destroy();
header("Location: /COLLEGEWEBSITE/index.php"); // Change to your login page
exit();
?>
