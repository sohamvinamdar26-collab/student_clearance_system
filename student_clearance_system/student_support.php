<?php
session_start();
include('connect.php');

if (!isset($_SESSION['student_logged_in'])) {
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$prefill_name = $_SESSION['student_name'] ?? '';
$prefill_email = $_SESSION['student_email'] ?? '';
$back_to = "student_dashboard.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Support</title>

<style>
body{
  margin:0;
  font-family:'Poppins',sans-serif;
  background: linear-gradient(135deg, #0f172a, #111827);
  color:#e5e7eb;
  padding:30px;
}

.box{
  max-width:700px;
  background: rgba(255,255,255,0.05);
  backdrop-filter: blur(12px);
  border:1px solid rgba(255,255,255,0.08);
  padding:24px;
  margin:auto;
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

label{
  display:block;
  margin-top:12px;
  font-weight:600;
}

input, textarea{
  width:100%;
  padding:10px;
  border-radius:8px;
  border:none;
  margin-top:6px;
  background:rgba(255,255,255,0.1);
  color:white;
}

textarea{
  min-height:120px;
}

.btn{
  margin-top:15px;
  padding:12px;
  width:100%;
  background:#6366f1;
  color:white;
  border:none;
  border-radius:10px;
  font-weight:bold;
  cursor:pointer;
}

.msg-success{ color:#4ade80; font-weight:bold; }
.msg-error{ color:#f87171; font-weight:bold; }
</style>

</head>

<body>

<a href="<?php echo $back_to; ?>" class="back-btn">← Back</a>

<div class="box">
<h2>🆘 Contact Support</h2>

<?php
if (isset($_SESSION['support_success'])) {
    echo "<p class='msg-success'>{$_SESSION['support_success']}</p>";
    unset($_SESSION['support_success']);
}
if (isset($_SESSION['support_error'])) {
    echo "<p class='msg-error'>{$_SESSION['support_error']}</p>";
    unset($_SESSION['support_error']);
}
?>

<form action="student_support_handler.php" method="POST">

<label>Name</label>
<input type="text" name="name" required value="<?php echo htmlspecialchars($prefill_name); ?>">

<label>Email</label>
<input type="email" name="email" required value="<?php echo htmlspecialchars($prefill_email); ?>">

<label>Contact Number</label>
<input type="text" name="contact_no" pattern="[0-9]{10}" placeholder="9876543210">

<label>Subject</label>
<input type="text" name="subject" required placeholder="Short summary">

<label>Message</label>
<textarea name="message" required placeholder="Explain your issue..."></textarea>

<button type="submit" class="btn">Submit Query</button>

</form>

</div>

</body>
</html>