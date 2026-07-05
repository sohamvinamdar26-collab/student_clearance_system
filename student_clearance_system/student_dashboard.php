<?php
session_start();
if (!isset($_SESSION['student_logged_in']) || $_SESSION['student_logged_in'] !== true) {
    header("Location: student_login.php");
    exit();
}

$student_name = $_SESSION['student_name'] ?? 'Student';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
:root{
  --bg1:#0f172a;
  --bg2:#1e293b;
  --accent:#00d4ff;
  --accent2:#7c3aed;
}

body{
  margin:0;
  font-family:'Poppins',sans-serif;
  background: radial-gradient(1200px 600px at 10% -10%, #1f3b7a33, transparent),
              radial-gradient(1000px 500px at 110% 10%, #7c3aed33, transparent),
              linear-gradient(135deg,var(--bg1),var(--bg2));
  color:#e6edf6;
}

.main{
  margin-left:250px;
  padding:28px;
}

.top{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:22px;
}

.top h1{
  margin:0;
  font-weight:600;
}

.top p{
  margin-top:6px;
  color:#a9b6c8;
  font-size:14px;
}

.btn{
  display:inline-block;
  padding:10px 16px;
  border-radius:10px;
  text-decoration:none;
  color:#06131a;
  font-weight:600;
  background:linear-gradient(135deg,var(--accent),#3af0ff);
  box-shadow:0 10px 25px #00d4ff44;
  transition:.3s;
}

.btn:hover{
  transform:translateY(-2px);
  box-shadow:0 15px 35px #00d4ff66;
}

.cards{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
  gap:20px;
}

.card{
  position:relative;
  padding:20px;
  border-radius:16px;
  background:rgba(255,255,255,0.06);
  backdrop-filter: blur(16px);
  border:1px solid rgba(255,255,255,0.08);
  overflow:hidden;
  transition:.35s;
}

.card:hover{
  transform:translateY(-8px);
}

.icon{
  width:48px;
  height:48px;
  border-radius:12px;
  display:flex;
  align-items:center;
  justify-content:center;
  margin-bottom:10px;
  background:linear-gradient(135deg,var(--accent2),#00d4ff);
  font-size:20px;
}

.card h3{
  margin:6px 0;
}

.card p{
  margin:0;
  color:#b8c5d6;
  font-size:13px;
}

@media (max-width:900px){
  .main{margin-left:0;}
}
</style>

</head>
<body>

<?php include('components/header.php'); ?>
<?php include('components/sidebar.php'); ?>

<div class="main">

<div class="top">
    <div>
        <h1>Welcome, <?php echo htmlspecialchars($student_name); ?> 👋</h1>
        <p>Manage your clearance efficiently</p>
    </div>
    <a class="btn" href="./student_profile.php">Profile</a>
</div>

<div class="cards">

  <div class="card">
    <div class="icon">📄</div>
    <h3>Submit Clearance</h3>
    <p>Send clearance request to admin</p>
    <a class="btn" href="./student_clearance_request.php">Go</a>
  </div>

  <div class="card">
    <div class="icon">💰</div>
    <h3>Fee Status</h3>
    <p>Check your payment status</p>
    <a class="btn" href="./student_fee_status.php">Check</a>
  </div>

  <div class="card">
    <div class="icon">📚</div>
    <h3>Records</h3>
    <p>View academic history</p>
    <a class="btn" href="./student_records.php">View</a>
  </div>

  <div class="card">
    <div class="icon">🆘</div>
    <h3>Support</h3>
    <p>Contact admin for help</p>
    <a class="btn" href="#">Help</a>
  </div>

</div>

</div>

</body>
</html>