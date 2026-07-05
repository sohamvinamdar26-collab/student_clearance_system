<?php
session_start();
include('connect.php');

if (!isset($_SESSION['student_logged_in'])) {
    header("Location: student_login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $student_id = $_SESSION['student_id'];
    $reason = trim($_POST['reason']);

    // 🚫 Prevent duplicate pending requests
    $check = $conn->prepare("
    SELECT id FROM clearance_requests 
    WHERE student_id=? AND status='Pending'
    ");
    $check->bind_param("i", $student_id);
    $check->execute();

    if ($check->get_result()->num_rows > 0) {
        $_SESSION['error_message'] = "You already have a pending request.";
        header("Location: student_dashboard.php");
        exit();
    }

    // Insert request
    $stmt = $conn->prepare("
    INSERT INTO clearance_requests (student_id, reason, status) 
    VALUES (?, ?, 'Pending')
    ");
    $stmt->bind_param("is", $student_id, $reason);

    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Request submitted successfully!";
        header("Location: student_dashboard.php");
    } else {
        $_SESSION['error_message'] = "Something went wrong.";
        header("Location: student_clearance_request.php");
    }

    exit();
}
?>