<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

include('connect.php');

$stmt = $conn->prepare("
  SELECT s.id, s.name, s.roll_no,
         pr.academic_year, pr.clearance_status, pr.remarks
  FROM students s
  LEFT JOIN previous_records pr 
  ON pr.student_id = s.id 
  AND pr.academic_year = (
      SELECT MAX(academic_year) 
      FROM previous_records 
      WHERE student_id = s.id
  )
  ORDER BY s.id
");

$stmt->execute();
$res = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Fee Management</title>

<style>
body{
  font-family:Poppins;
  background:#0f172a;
  color:#fff;
  padding:20px;
}

table{
  width:100%;
  border-collapse:collapse;
}

th, td{
  padding:10px;
  border-bottom:1px solid rgba(255,255,255,0.1);
}

select, button{
  padding:6px;
  border-radius:6px;
  border:none;
}

button{
  background:#22c55e;
}
</style>

</head>

<body>

<?php include('components/back_button.php'); ?>

<h2 style="text-align:center">Fee Management</h2>

<table>
<tr>
<th>Name</th>
<th>Roll</th>
<th>Year</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = $res->fetch_assoc()): ?>
<tr>

<td><?php echo htmlspecialchars($row['name']); ?></td>
<td><?php echo htmlspecialchars($row['roll_no']); ?></td>

<td><?php echo $row['academic_year'] ?? '2024-25'; ?></td>

<td>
<?php echo $row['clearance_status'] ?? 'Pending'; ?>
</td>

<td>

<form action="admin_fees_handler.php" method="POST">

<input type="hidden" name="student_id" value="<?php echo $row['id']; ?>">

<select name="status">
<option value="Cleared">Paid</option>
<option value="Pending">Pending</option>
</select>

<button type="submit">Update</button>

</form>

</td>

</tr>
<?php endwhile; ?>

</table>

</body>
</html>