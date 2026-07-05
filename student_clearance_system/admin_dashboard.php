<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
include('connect.php');

$admin_email = $_SESSION['admin_email'] ?? 'admin';

$menu_items = [
  ['Dashboard'=>'admin_dashboard.php'],
  ['View Students'=>'admin_view_students.php'],
  ['Clearance Requests'=>'admin_clearance_requests.php'],
  ['Previous Records'=>'admin_previous_records.php'],
  ['Add Student'=>'admin_add_student.php'],
  ['Fees'=>'admin_fees.php']
];
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500&display=swap" rel="stylesheet">

<style>
body{
  margin:0;
  font-family:'Poppins',sans-serif;
  background:#0f172a;
  color:#e5e7eb;
}

.main{
  margin-left:250px;
  padding:25px;
}

/* header */
.top h1{
  margin:0;
  font-size:26px;
}

.top p{
  color:#9ca3af;
  margin:6px 0 15px;
}

/* button */
.btn{
  padding:8px 14px;
  background:#22c55e;
  color:#000;
  border-radius:8px;
  text-decoration:none;
  font-weight:600;
}

/* cards */
.topcards{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
  gap:15px;
  margin-top:15px;
}

.stat{
  background:#111827;
  padding:18px;
  border-radius:12px;
}

.stat p{
  margin:0;
  color:#9ca3af;
}

.stat h2{
  margin-top:5px;
  color:#22c55e;
}

/* table */
.table{
  margin-top:25px;
  background:#111827;
  padding:18px;
  border-radius:12px;
}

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

/* badges */
.badge{
  padding:4px 8px;
  border-radius:6px;
  font-size:13px;
  font-weight:600;
}

.pending{background:#facc15;color:#000;}
.approved{background:#22c55e;color:#000;}
.rejected{background:#ef4444;color:#fff;}

@media(max-width:900px){
  .main{margin-left:0;}
}
</style>
</head>

<body>

<?php include('components/header.php'); ?>
<?php include('components/sidebar.php'); ?>

<div class="main">

<div class="top">
  <h1>Admin Dashboard</h1>
  <p>Logged in as <?php echo htmlspecialchars($admin_email); ?></p>
  <a class="btn" href="admin_view_students.php">View Students</a>
</div>

<div class="topcards">
  <div class="stat">
    <p>Total Students</p>
    <h2 id="totalStudents">--</h2>
  </div>

  <div class="stat">
    <p>Pending</p>
    <h2 id="pendingReq">--</h2>
  </div>

  <div class="stat">
    <p>Approved</p>
    <h2 id="approvedReq">--</h2>
  </div>

  <div class="stat">
    <p>Rejected</p>
    <h2 id="rejectedReq">--</h2>
  </div>
</div>

<div class="table">
  <h3>Recent Requests</h3>
  <div id="recentRequests">Loading...</div>
</div>

</div>

<script>
fetch('admin_stats_ajax.php')
.then(r=>r.json())
.then(data=>{

  document.getElementById('totalStudents').innerText = data.total_students||0;
  document.getElementById('pendingReq').innerText = data.pending||0;
  document.getElementById('approvedReq').innerText = data.approved||0;
  document.getElementById('rejectedReq').innerText = data.rejected||0;

  let html = '<table><tr><th>Name</th><th>Status</th><th>Action</th></tr>';

  (data.recent || []).forEach(r=>{
    let cls = r.status.toLowerCase();
    html += `
      <tr>
        <td>${r.name}</td>
        <td><span class="badge ${cls}">${r.status}</span></td>
        <td><a href="admin_clearance_requests.php">Open</a></td>
      </tr>
    `;
  });

  html += '</table>';

  document.getElementById('recentRequests').innerHTML = html;
});
</script>

</body>
</html>