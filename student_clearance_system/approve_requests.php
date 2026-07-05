<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

include('connect.php');

if (!isset($_GET['id'])) {
    header("Location: admin_clearance_requests.php");
    exit();
}

$id = (int)$_GET['id'];

// STEP 1: Update request status
$comment = "Approved by admin: " . ($_SESSION['admin_email'] ?? 'admin');

$stmt = $conn->prepare("
UPDATE clearance_requests 
SET status='Approved', admin_comment=? 
WHERE id=?
");

$stmt->bind_param("si", $comment, $id);
$stmt->execute();


// STEP 2: Get student_id
$get = $conn->prepare("SELECT student_id FROM clearance_requests WHERE id=?");
$get->bind_param("i", $id);
$get->execute();
$res = $get->get_result()->fetch_assoc();

$student_id = $res['student_id'];
$year = "2024-25"; // change dynamically if needed


// STEP 3: Sync with previous_records
$check = $conn->prepare("
SELECT id FROM previous_records 
WHERE student_id=? AND academic_year=?
");
$check->bind_param("is", $student_id, $year);
$check->execute();

if ($check->get_result()->num_rows > 0) {

    $stmt2 = $conn->prepare("
    UPDATE previous_records 
    SET clearance_status='Cleared', remarks='Paid'
    WHERE student_id=? AND academic_year=?
    ");

    $stmt2->bind_param("is", $student_id, $year);

} else {

    $stmt2 = $conn->prepare("
    INSERT INTO previous_records 
    (student_id, academic_year, year_status, clearance_status, remarks)
    VALUES (?, ?, 'TY', 'Cleared', 'Paid')
    ");

    $stmt2->bind_param("is", $student_id, $year);
}

$stmt2->execute();

header("Location: admin_clearance_requests.php");
exit();
?>