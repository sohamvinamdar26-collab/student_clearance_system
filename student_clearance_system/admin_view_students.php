<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
include('connect.php');

$search = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($search !== '') {
    $like = "%$search%";
    $stmt = $conn->prepare("
        SELECT id, name, email, roll_no, contact_no, department, year_of_study 
        FROM students 
        WHERE name LIKE ? OR email LIKE ? OR roll_no LIKE ? 
        ORDER BY id DESC
    ");
    $stmt->bind_param("sss", $like, $like, $like);
} else {
    $stmt = $conn->prepare("
        SELECT id, name, email, roll_no, contact_no, department, year_of_study 
        FROM students 
        ORDER BY id DESC
    ");
}

$stmt->execute();
$res = $stmt->get_result();

$back_to = "admin_dashboard.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Registered Students</title>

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

/* top bar */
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

.search-box input{
  padding:8px;
  border-radius:6px;
  border:none;
}

/* table container */
.card{
  background:#111827;
  border-radius:12px;
  padding:18px;
}

/* table */
table{
  width:100%;
  border-collapse:collapse;
}

th,td{
  padding:10px;
  text-align:left;
}

th{
  color:#9ca3af;
}

tr{
  border-top:1px solid rgba(255,255,255,0.08);
}

/* action buttons */
.action a{
  margin-right:8px;
  text-decoration:none;
  padding:5px 10px;
  border-radius:6px;
  font-size:13px;
}

.view{
  background:#22c55e;
  color:#000;
}

.edit{
  background:#3b82f6;
  color:#fff;
}
</style>

</head>

<body>

<div class="wrap">

<div class="top">
  <a href="<?php echo $back_to; ?>" class="back-btn">← Back</a>

  <form method="GET" class="search-box">
    <input type="text" name="q" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
  </form>
</div>

<div class="card">

<h2>Registered Students</h2>

<table>
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Roll</th>
<th>Contact</th>
<th>Dept</th>
<th>Year</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php if($res->num_rows == 0): ?>
<tr><td colspan="8">No students found</td></tr>
<?php endif; ?>

<?php while($row = $res->fetch_assoc()): ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo htmlspecialchars($row['name']); ?></td>
<td><?php echo htmlspecialchars($row['email']); ?></td>
<td><?php echo htmlspecialchars($row['roll_no']); ?></td>
<td><?php echo htmlspecialchars($row['contact_no'] ?? '-'); ?></td>
<td><?php echo htmlspecialchars($row['department']); ?></td>
<td><?php echo $row['year_of_study']; ?></td>

<td class="action">
  <a class="view" href="admin_view_student_single.php?id=<?php echo $row['id']; ?>">View</a>
  <a class="edit" href="admin_edit_student.php?id=<?php echo $row['id']; ?>">Edit</a>
</td>


</tr>
<?php endwhile; ?>

</tbody>
</table>

</div>

</div>

</body>
</html>
