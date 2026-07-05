<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}
include('connect.php');

$stmt = $conn->prepare("
  SELECT cr.id, cr.student_id, s.name, s.roll_no, s.department, cr.reason, cr.request_date, cr.status, cr.admin_comment
  FROM clearance_requests cr
  JOIN students s ON cr.student_id = s.id
  ORDER BY cr.request_date DESC
");
$stmt->execute();
$res = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Clearance Requests</title>

<style>
body{
  margin:0;
  font-family:'Poppins',sans-serif;
  background: linear-gradient(135deg, #0f172a, #111827);
  color:#e5e7eb;
  padding:20px;
}

h2{
  text-align:center;
  margin-bottom:20px;
}

/* table container */
.table-box{
  background: rgba(255,255,255,0.05);
  border-radius:16px;
  padding:15px;
  backdrop-filter:blur(12px);
}

/* table */
table{
  width:100%;
  border-collapse:collapse;
}

th{
  background:#1f2937;
  padding:12px;
}

td{
  padding:10px;
  border-bottom:1px solid rgba(255,255,255,0.08);
}

/* hover */
tr:hover{
  background:rgba(255,255,255,0.04);
}

/* status */
.status{
  padding:6px 10px;
  border-radius:8px;
  font-size:13px;
  font-weight:600;
}

.pending{ background:#facc15; color:#000; }
.approved{ background:#22c55e; color:#000; }
.rejected{ background:#ef4444; color:#fff; }

/* buttons */
.btn{
  padding:6px 10px;
  border:none;
  border-radius:6px;
  cursor:pointer;
  font-weight:600;
}

.approve-btn{
  background:#22c55e;
  color:#000;
}

.reject-btn{
  background:#ef4444;
  color:#fff;
}

.btn:hover{
  opacity:0.85;
}
</style>
</head>

<body>

<h2>Clearance Requests</h2>

<div class="table-box">
<table>
<thead>
<tr>
<th>ID</th>
<th>Student</th>
<th>Roll</th>
<th>Dept</th>
<th>Reason</th>
<th>Date</th>
<th>Status</th>
<th>Comment</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php while($row = $res->fetch_assoc()): ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo htmlspecialchars($row['name']); ?></td>
<td><?php echo htmlspecialchars($row['roll_no']); ?></td>
<td><?php echo htmlspecialchars($row['department']); ?></td>
<td><?php echo htmlspecialchars($row['reason']); ?></td>
<td><?php echo $row['request_date']; ?></td>

<td>
<?php
if ($row['status'] === 'pending') {
  echo '<span class="status pending">Pending</span>';
} elseif ($row['status'] === 'approved') {
  echo '<span class="status approved">Approved</span>';
} else {
  echo '<span class="status rejected">Rejected</span>';
}
?>
</td>

<td><?php echo htmlspecialchars($row['admin_comment'] ?? ''); ?></td>

<td>
<?php if ($row['status'] === 'pending'): ?>

<form action="update_request_status.php" method="POST" style="display:inline;">
  <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
  <input type="hidden" name="action" value="approve">
  <button class="btn approve-btn">Approve</button>
</form>

<form action="update_request_status.php" method="POST" style="display:inline;">
  <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
  <input type="hidden" name="action" value="reject">
  <button class="btn reject-btn">Reject</button>
</form>

<?php else: ?>
<em>Done</em>
<?php endif; ?>
</td>

</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

</body>
</html>