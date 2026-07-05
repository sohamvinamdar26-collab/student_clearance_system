<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

include('connect.php');

if (!isset($_GET['id'])) {
    die("Invalid request");
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

if (!$student) {
    die("Student not found");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>View Student</title>

<style>
body{
  margin:0;
  font-family:'Poppins',sans-serif;
  background:#0f172a;
  color:#e5e7eb;
  padding:30px;
}

.card{
  max-width:500px;
  margin:auto;
  background:#111827;
  padding:20px;
  border-radius:12px;
}

.row{
  margin:10px 0;
}
</style>

</head>

<body>

<div class="card">
<h2>Student Details</h2>

<div class="row"><b>Name:</b> <?php echo htmlspecialchars($student['name']); ?></div>
<div class="row"><b>Email:</b> <?php echo htmlspecialchars($student['email']); ?></div>
<div class="row"><b>Roll:</b> <?php echo htmlspecialchars($student['roll_no']); ?></div>
<div class="row"><b>Contact:</b> <?php echo htmlspecialchars($student['contact_no']); ?></div>
<div class="row"><b>Department:</b> <?php echo htmlspecialchars($student['department']); ?></div>
<div class="row"><b>Year:</b> <?php echo htmlspecialchars($student['year_of_study']); ?></div>

</div>

</body>
</html>