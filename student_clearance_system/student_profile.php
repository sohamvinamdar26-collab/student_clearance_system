<?php
session_start();
if (!isset($_SESSION['student_logged_in'])) {
    header("Location: student_login.php");
    exit();
}

include('connect.php');

$student_id = $_SESSION['student_id'];

$stmt = $conn->prepare("
SELECT name, email, roll_no, contact_no, department, year_of_study 
FROM students WHERE id = ?
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

$back_to = "student_dashboard.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>

<style>
body{
  margin:0;
  font-family:'Poppins',sans-serif;
  background: linear-gradient(135deg, #0f172a, #111827);
  color:#e5e7eb;
  padding:30px;
}

.back-btn{
  display:inline-block;
  margin-bottom:15px;
  padding:10px 14px;
  background:#6366f1;
  color:white;
  text-decoration:none;
  border-radius:8px;
}

/* card */
.card{
  background: rgba(255,255,255,0.05);
  backdrop-filter: blur(12px);
  border:1px solid rgba(255,255,255,0.08);
  padding:25px;
  max-width:500px;
  margin:auto;
  border-radius:16px;
}

.title{
  text-align:center;
  font-size:24px;
  font-weight:bold;
  margin-bottom:15px;
}

/* rows */
.row{
  margin:12px 0;
  font-size:16px;
  display:flex;
  justify-content:space-between;
  border-bottom:1px solid rgba(255,255,255,0.08);
  padding-bottom:6px;
}

.label{
  font-weight:600;
  color:#9ca3af;
}
</style>

</head>

<body>

<a href="<?php echo $back_to; ?>" class="back-btn">← Back</a>

<div class="card">
<div class="title">👤 My Profile</div>

<div class="row">
<span class="label">Name</span>
<span><?php echo htmlspecialchars($student['name']); ?></span>
</div>

<div class="row">
<span class="label">Email</span>
<span><?php echo htmlspecialchars($student['email']); ?></span>
</div>

<div class="row">
<span class="label">Roll No</span>
<span><?php echo htmlspecialchars($student['roll_no']); ?></span>
</div>

<div class="row">
<span class="label">Contact</span>
<span><?php echo htmlspecialchars($student['contact_no']); ?></span>
</div>

<div class="row">
<span class="label">Department</span>
<span><?php echo htmlspecialchars($student['department']); ?></span>
</div>

<div class="row">
<span class="label">Year</span>
<span><?php echo htmlspecialchars($student['year_of_study']); ?></span>
</div>

</div>

</body>
</html>