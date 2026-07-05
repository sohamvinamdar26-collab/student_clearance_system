<?php
header('Content-Type: application/json');
include('connect.php');
session_start();
if (!isset($_SESSION['admin_logged_in'])) { echo json_encode([]); exit(); }

$data = [];
$r = $conn->query("SELECT COUNT(*) as c FROM students");
$data['total_students'] = $r->fetch_assoc()['c'] ?? 0;

$r = $conn->query("SELECT status, COUNT(*) as c FROM clearance_requests GROUP BY status");
$data['pending']=0;$data['approved']=0;$data['rejected']=0;
while($row=$r->fetch_assoc()){
  $s = strtolower($row['status']);
  $data[$s] = (int)$row['c'];
}

// recent requests
$res = $conn->query("SELECT cr.id, s.name, s.year_of_study, cr.status FROM clearance_requests cr JOIN students s ON s.id=cr.student_id ORDER BY cr.request_date DESC LIMIT 6");
$recent = [];
while($row = $res->fetch_assoc()){
  $recent[] = ['name'=>$row['name'],'year'=>$row['year_of_study'],'status'=>$row['status']];
}
$data['recent'] = $recent;
echo json_encode($data);
