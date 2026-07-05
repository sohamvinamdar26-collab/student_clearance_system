<?php
include('connect.php');
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $roll_no = trim($_POST['roll_no']);
    $contact_no = trim($_POST['contact_no']);
    $department = trim($_POST['department']);
    $year_of_study = (int)$_POST['year_of_study'];

    if (empty($name) || empty($email) || empty($password) || empty($roll_no)) {
        $_SESSION['error_message'] = "All fields are required.";
        header("Location: student_register.php");
        exit();
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check duplicate
    $check = $conn->prepare("SELECT id FROM students WHERE email=? OR roll_no=?");
    $check->bind_param("ss", $email, $roll_no);
    $check->execute();

    if ($check->get_result()->num_rows > 0) {
        $_SESSION['error_message'] = "Email or Roll No already exists.";
        header("Location: student_register.php");
        exit();
    }

    // Insert
    $stmt = $conn->prepare("
        INSERT INTO students (name, email, password_hash, roll_no, contact_no, department, year_of_study)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("ssssssi", $name, $email, $hashed_password, $roll_no, $contact_no, $department, $year_of_study);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Registration successful! Login now.";
        header("Location: student_login.php");
        exit();
    } else {
        $_SESSION['error_message'] = "Something went wrong.";
        header("Location: student_register.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Registration</title>

<style>
body {
    font-family: Arial;
    background: linear-gradient(135deg,#0f172a,#1e293b);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
    color:white;
}

.container {
    background: rgba(255,255,255,0.05);
    padding:25px;
    border-radius:12px;
    width:420px;
    backdrop-filter: blur(10px);
}

h2 { text-align:center; }

input, select {
    width:100%;
    padding:10px;
    margin-top:8px;
    margin-bottom:12px;
    border-radius:6px;
    border:none;
}

button {
    width:100%;
    padding:12px;
    background:#22c55e;
    border:none;
    border-radius:6px;
    font-weight:bold;
    cursor:pointer;
}

.error {color:red; text-align:center;}
.success {color:lightgreen; text-align:center;}
</style>
</head>

<body>

<div class="container">
<h2>📝 Student Registration</h2>

<?php 
if (isset($_SESSION['error_message'])) {
    echo '<p class="error">'.$_SESSION['error_message'].'</p>';
    unset($_SESSION['error_message']);
}
?>

<form method="POST">

<input type="text" name="name" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<input type="text" name="roll_no" placeholder="Roll Number" required>

<input type="text" name="contact_no" placeholder="Contact Number" pattern="[0-9]{10}" required>

<select name="department" required>
    <option value="">Select Department</option>
    <option>BSc Computer Science</option>
    <option>BSc IT</option>
    <option>BSc Statistics</option>
    <option>BSc Mathematics</option>
    <option>BSc Physics</option>
    <option>BSc Chemistry</option>
    <option>BA Economics</option>
    <option>BA Sociology</option>
    <option>BA Psychology</option>
    <option>BA Political Science</option>
    <option>BCom General</option>
    <option>BCom Accounting</option>
    <option>BBA</option>
    <option>BCA</option>
    <option>BA Civil Services</option>
</select>

<select name="year_of_study" required>
    <option value="">Select Year</option>
    <option value="1">FY</option>
    <option value="2">SY</option>
    <option value="3">TY</option>
</select>

<button type="submit">Register</button>

</form>

<br>
<div style="text-align:center;">
Already have an account? 
<a href="student_login.php" style="color:#4ade80;">Login</a>
</div>

</div>

</body>
</html>