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

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];

    $update = $conn->prepare("UPDATE students SET name=?, email=? WHERE id=?");
    $update->bind_param("ssi", $name, $email, $id);
    $update->execute();

    header("Location: admin_view_students.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Student</title>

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

input{
  width:100%;
  padding:10px;
  margin:10px 0;
  border:none;
  border-radius:8px;
}

button{
  padding:10px;
  width:100%;
  background:#22c55e;
  border:none;
  border-radius:8px;
  font-weight:bold;
}
</style>

</head>

<body>

<div class="card">
<h2>Edit Student</h2>

<form method="POST">

<input name="name" value="<?php echo htmlspecialchars($student['name']); ?>">
<input name="email" value="<?php echo htmlspecialchars($student['email']); ?>">

<button type="submit">Update</button>

</form>

</div>

</body>
</html>
