<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

include('connect.php');

$stmt = $conn->prepare("
  SELECT pr.id, s.name, s.roll_no, s.department,
         pr.academic_year, pr.year_status,
         pr.clearance_status, pr.remarks
  FROM previous_records pr
  JOIN students s ON pr.student_id = s.id
  ORDER BY s.name ASC, pr.academic_year DESC
");

$stmt->execute();
$res = $stmt->get_result();

$back_to = "admin_dashboard.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Previous Records</title>

<style>
body{
  margin:0;
  font-family:'Poppins',sans-serif;
  background:#0f172a;
  color:#e5e7eb;
  padding:20px;
}

.wrap{
  max-width:1100px;
  margin:auto;
}

/* top */
.top{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:15px;
}

.back-btn{
  padding:8px 14px;
  background:#6366f1;
  color:white;
  text-decoration:none;
  border-radius:8px;
}

/* card */
.card{
  background:#111827;
  border-radius:12px;
  padding:20px;
}

/* table */
table{
  width:100%;
  border-collapse:collapse;
}

th, td{
  padding:10px;
  text-align:left;
}

th{
  color:#9ca3af;
  font-size:14px;
}

tr{
  border-top:1px solid rgba(255,255,255,0.08);
}

/* status tags */
.tag{
  padding:4px 10px;
  border-radius:20px;
  font-size:12px;
  font-weight:600;
}

.cleared{
  background:#22c55e;
  color:#000;
}

.pending{
  background:#facc15;
  color:#000;
}

/* empty */
.empty{
  text-align:center;
  padding:20px;
  color:#9ca3af;
}
</style>

</head>

<body>

<div class="wrap">

<div class="top">
  <a href="<?php echo $back_to; ?>" class="back-btn">← Back</a>
</div>

<div class="card">

<h2>Previous Year Records</h2>

<table>
<thead>
<tr>
<th>Student</th>
<th>Roll</th>
<th>Dept</th>
<th>Academic Year</th>
<th>Year</th>
<th>Status</th>
<th>Remarks</th>
</tr>
</thead>

<tbody>

<?php if($res->num_rows == 0): ?>
<tr><td colspan="7" class="empty">No records found</td></tr>
<?php endif; ?>

<?php while($row = $res->fetch_assoc()): ?>
<tr>

<td><?php echo htmlspecialchars($row['name']); ?></td>
<td><?php echo htmlspecialchars($row['roll_no']); ?></td>
<td><?php echo htmlspecialchars($row['department']); ?></td>
<td><?php echo htmlspecialchars($row['academic_year']); ?></td>
<td><?php echo htmlspecialchars($row['year_status']); ?></td>

<td>
<?php if($row['clearance_status'] == 'Cleared'): ?>
<span class="tag cleared">Cleared</span>
<?php else: ?>
<span class="tag pending">Pending</span>
<?php endif; ?>
</td>

<td><?php echo htmlspecialchars($row['remarks']); ?></td>

</tr>
<?php endwhile; ?>

</tbody>
</table>

</div>

</div>

</body>
</html>