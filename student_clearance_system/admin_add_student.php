<?php
session_start();

// SECURITY CHECK
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Add Student</title>

<style>
body{
  margin:0;
  font-family:'Poppins',sans-serif;
  background:#0f172a;
  color:#e5e7eb;
  padding:30px;
}

.container{
  max-width:500px;
  margin:auto;
  background:#111827;
  padding:25px;
  border-radius:12px;
}

h2{
  text-align:center;
  margin-bottom:20px;
}

/* inputs */
input, select{
  width:100%;
  padding:10px;
  margin-top:8px;
  border:none;
  border-radius:8px;
  margin-bottom:12px;
}

/* button */
button{
  width:100%;
  padding:12px;
  background:#22c55e;
  border:none;
  border-radius:8px;
  font-weight:bold;
  cursor:pointer;
}

/* back */
.back-btn{
  display:inline-block;
  margin-bottom:15px;
  padding:8px 14px;
  background:#6366f1;
  color:#fff;
  text-decoration:none;
  border-radius:8px;
}

/* messages */
.success{
  background:#22c55e;
  color:#000;
  padding:10px;
  border-radius:8px;
  text-align:center;
}

.error{
  background:#ef4444;
  color:#fff;
  padding:10px;
  border-radius:8px;
  text-align:center;
}

.small{
  font-size:12px;
  text-align:center;
  color:#9ca3af;
}
</style>

</head>

<body>

<a href="admin_dashboard.php" class="back-btn">← Back</a>

<div class="container">

<h2>Add New Student</h2>

<?php
if (isset($_SESSION['add_success'])) {
    echo "<p class='success'>".$_SESSION['add_success']."</p>";
    unset($_SESSION['add_success']);
}
if (isset($_SESSION['add_error'])) {
    echo "<p class='error'>".$_SESSION['add_error']."</p>";
    unset($_SESSION['add_error']);
}
?>

<form action="admin_add_student_handler.php" method="POST">

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="text" name="roll_no" placeholder="Roll Number" required>

<input type="text" name="contact_no" placeholder="Contact Number" maxlength="10" pattern="[0-9]{10}" required>

<select name="department">
<option>BSC Computer Science</option>
<option>BSC Statistics</option>
<option>BA Sociology</option>
<option>BA Civil Services</option>
</select>

<select name="year_of_study">
<option value="1">FY</option>
<option value="2">SY</option>
<option value="3">TY</option>
</select>

<button type="submit">Add Student</button>

<p class="small">Password will be auto-generated</p>

</form>

</div>

</body>
</html>