<?php
session_start();
if (!isset($_SESSION['student_logged_in'])) {
    header("Location: student_login.php");
    exit();
}

$back_to = "student_dashboard.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Submit Clearance</title>

<style>
body{
  margin:0;
  font-family:'Poppins',sans-serif;
  background: linear-gradient(135deg, #0f172a, #111827, #020617);
  color:#e5e7eb;
  padding:30px;
}

.card{
  background: rgba(255,255,255,0.05);
  backdrop-filter: blur(12px);
  border:1px solid rgba(255,255,255,0.08);
  margin:auto;
  padding:25px;
  max-width:450px;
  border-radius:16px;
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

textarea{
  width:100%;
  height:120px;
  padding:10px;
  border-radius:8px;
  border:none;
  outline:none;
  margin-top:10px;
}

.btn{
  margin-top:15px;
  width:100%;
  padding:12px;
  background:#22c55e;
  color:#000;
  font-weight:bold;
  border:none;
  border-radius:10px;
  cursor:pointer;
}

.msg{
  margin-bottom:10px;
  font-weight:bold;
}

.error{ color:#ff6b6b; }
.success{ color:#4ade80; }
</style>
</head>

<body>

<a href="<?php echo $back_to; ?>" class="back-btn">← Back</a>

<div class="card">
<h2>Submit Clearance Request</h2>

<?php
if (isset($_SESSION['error_message'])) {
    echo "<div class='msg error'>{$_SESSION['error_message']}</div>";
    unset($_SESSION['error_message']);
}
if (isset($_SESSION['success_message'])) {
    echo "<div class='msg success'>{$_SESSION['success_message']}</div>";
    unset($_SESSION['success_message']);
}
?>

<form action="student_clearance_request_handler.php" method="POST">
    <textarea name="reason" minlength="10" required placeholder="Explain your clearance request (min 10 characters)..."></textarea>
    <button class="btn">Submit Request</button>
</form>

</div>

</body>
</html>