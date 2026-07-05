<?php
session_start();
include('connect.php');

//  Secure check
if (!isset($_SESSION['student_logged_in'])) {
    header("Location: student_login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: student_support.php");
    exit();
}

//  Always use session
$student_id = $_SESSION['student_id'];

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$contact_no = trim($_POST['contact_no']) ?: null;
$subject = trim($_POST['subject']);
$message = trim($_POST['message']);

// Validation
if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    $_SESSION['support_error'] = "Please fill all required fields.";
    header("Location: student_support.php");
    exit();
}

//  Insert
$stmt = $conn->prepare("
INSERT INTO support_queries 
(student_id, name, email, contact_no, subject, message, status) 
VALUES (?, ?, ?, ?, ?, ?, 'open')
");

$stmt->bind_param("isssss", $student_id, $name, $email, $contact_no, $subject, $message);

if ($stmt->execute()) {
    $_SESSION['support_success'] = "Query submitted successfully!";
} else {
    $_SESSION['support_error'] = "Something went wrong.";
}

header("Location: student_support.php");
exit();
?>