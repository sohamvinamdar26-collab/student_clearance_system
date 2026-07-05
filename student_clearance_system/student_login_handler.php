<?php
session_start();
include('connect.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $_SESSION['error_message'] = "All fields are required.";
        header("Location: student_login.php");
        exit();
    }

    $stmt = $conn->prepare("SELECT id, name, email, password_hash FROM students WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $student = $result->fetch_assoc();

        if (password_verify($password, $student['password_hash'])) {

            $_SESSION['student_logged_in'] = true;
            $_SESSION['student_id'] = $student['id'];
            $_SESSION['student_name'] = $student['name'];
            $_SESSION['student_email'] = $student['email'];

            header("Location: student_dashboard.php");
            exit();

        } else {
            $_SESSION['error_message'] = "Wrong password.";
        }

    } else {
        $_SESSION['error_message'] = "Account not found. Please register first.";
    }

    header("Location: student_login.php");
    exit();
}
?>