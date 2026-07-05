<?php
// admin carries forward a student to next year
session_start();
include('connect.php');
// include admin auth check...

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = (int)$_POST['student_id'];
    $next_academic_year = (int)$_POST['next_academic_year']; // 2025 etc
    // insert new clearance_records row
    $stmt = $conn->prepare("INSERT INTO clearance_records (student_id, academic_year, fee_paid, clearance_status) VALUES (?, ?, 'Not Paid', 'Pending')");
    $stmt->bind_param("ii", $student_id, $next_academic_year);
    $stmt->execute();

    // increment student's year_of_study (optional)
    $stmt2 = $conn->prepare("UPDATE students SET year_of_study = year_of_study + 1 WHERE id = ?");
    $stmt2->bind_param("i",$student_id);
    $stmt2->execute();

    $_SESSION['success_message'] = "Student carried to $next_academic_year.";
    header("Location: admin_view_student.php?id=".$student_id);
    exit();
}
?>
