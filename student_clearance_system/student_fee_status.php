<?php
session_start();
if (!isset($_SESSION['student_logged_in'])) {
    header("Location: student_login.php");
    exit();
}

include('connect.php');
$student_id = $_SESSION['student_id'];

$stmt = $conn->prepare("
SELECT academic_year, clearance_status, remarks 
FROM previous_records 
WHERE student_id = ? 
ORDER BY academic_year DESC
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$res = $stmt->get_result();

// 🔥 SUMMARY LOGIC
$total = $res->num_rows;
$pending = 0;

$res->data_seek(0);
while ($r = $res->fetch_assoc()) {
    if (strtolower($r['clearance_status']) == 'pending') {
        $pending++;
    }
}
$res->data_seek(0);

$back_to = "student_dashboard.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Fee Status</title>

<style>
body{
  margin:0;
  font-family:'Poppins',sans-serif;
  background: linear-gradient(135deg, #0f172a, #111827);
  color:#e5e7eb;
  padding:30px;
}

.card{
  background: rgba(255,255,255,0.05);
  backdrop-filter: blur(12px);
  border:1px solid rgba(255,255,255,0.08);
  padding:20px;
  max-width:600px;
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

table{
  width:100%;
  border-collapse:collapse;
  margin-top:15px;
}

th{
  text-align:left;
  padding:10px;
  color:#9ca3af;
}

td{
  padding:10px;
  border-top:1px solid rgba(255,255,255,0.08);
}

.status{
  padding:5px 10px;
  border-radius:8px;
  font-weight:600;
  font-size:13px;
}

.pending{
  background:#facc15;
  color:#000;
}

.cleared{
  background:#22c55e;
  color:#000;
}

.empty{
  text-align:center;
  color:#9ca3af;
  margin-top:15px;
}
</style>

</head>

<body>

<a href="<?php echo $back_to; ?>" class="back-btn">← Back</a>

<div class="card">
<h2>💰 Fee Status</h2>

<!-- 🔥 SUMMARY -->
<div style="margin-bottom:10px;color:#9ca3af;">
  Total Records: <?php echo $total; ?> | Pending: <?php echo $pending; ?>
</div>

<?php if ($res->num_rows == 0): ?>
    <div class="empty">No fee records found</div>
<?php else: ?>

<table>
<tr>
<th>Year</th>
<th>Status</th>
<th>Remark</th>
</tr>

<?php while ($row = $res->fetch_assoc()): ?>

<?php
$current = (strpos($row['academic_year'], date('Y')) !== false);
$status = strtolower($row['clearance_status']);
?>

<tr>

<td style="<?php echo $current ? 'font-weight:bold;color:#4ade80;' : ''; ?>">
  <?php echo htmlspecialchars($row['academic_year']); ?>
</td>

<td>
<?php
if ($status == 'pending') {
    echo '<span class="status pending">Pending</span>';
} else {
    echo '<span class="status cleared">Cleared</span>';
}
?>
</td>

<td><?php echo htmlspecialchars($row['remarks']); ?></td>

</tr>

<?php endwhile; ?>

</table>

<?php endif; ?>

</div>

</body>
</html>