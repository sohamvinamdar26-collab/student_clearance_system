<?php
session_start();
if (!isset($_SESSION['student_logged_in'])) {
    header("Location: student_login.php");
    exit();
}

include('connect.php');
$student_id = $_SESSION['student_id'];

$stmt = $conn->prepare("
SELECT reason, status, admin_comment, request_date 
FROM clearance_requests 
WHERE student_id = ? 
ORDER BY request_date DESC
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$res = $stmt->get_result();

$back_to = "student_dashboard.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Clearance Records</title>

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
  max-width:700px;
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

.pending{ background:#facc15; color:#000; }
.approved{ background:#22c55e; color:#000; }
.rejected{ background:#ef4444; color:#fff; }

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
<h2>📂 Clearance Records</h2>

<?php if ($res->num_rows == 0): ?>
    <div class="empty">No records found</div>
<?php else: ?>

<table>
<tr>
<th>Date</th>
<th>Reason</th>
<th>Status</th>
<th>Admin Comment</th>
</tr>

<?php while ($row = $res->fetch_assoc()): ?>

<?php $status = strtolower($row['status']); ?>

<tr>

<td><?php echo $row['request_date']; ?></td>

<td><?php echo htmlspecialchars($row['reason']); ?></td>

<td>
<?php
if ($status == 'pending') {
    echo '<span class="status pending">Pending</span>';
} elseif ($status == 'approved') {
    echo '<span class="status approved">Approved</span>';
} else {
    echo '<span class="status rejected">Rejected</span>';
}
?>
</td>

<td><?php echo htmlspecialchars($row['admin_comment'] ?? '-'); ?></td>

</tr>

<?php endwhile; ?>

</table>

<?php endif; ?>

</div>

</body>
</html>