<?php
session_start();
include('connect.php');

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

$student_id = $_POST['student_id'];
$status = $_POST['status'];

$year = "2024-25";

// check if exists
$check = $conn->prepare("
SELECT id FROM previous_records 
WHERE student_id=? AND academic_year=?
");
$check->bind_param("is", $student_id, $year);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {

    // update
    $stmt = $conn->prepare("
    UPDATE previous_records 
    SET clearance_status=?, remarks=? 
    WHERE student_id=? AND academic_year=?
    ");

    $remark = ($status == 'Cleared') ? "Paid" : "Awaiting Fee Payment";

    $stmt->bind_param("ssis", $status, $remark, $student_id, $year);

} else {

    // insert
    $stmt = $conn->prepare("
    INSERT INTO previous_records 
    (student_id, academic_year, year_status, clearance_status, remarks)
    VALUES (?, ?, 'TY', ?, ?)
    ");

    $remark = ($status == 'Cleared') ? "Paid" : "Awaiting Fee Payment";

    $stmt->bind_param("isss", $student_id, $year, $status, $remark);
}

$stmt->execute();

header("Location: admin_fees.php");
exit();
?>