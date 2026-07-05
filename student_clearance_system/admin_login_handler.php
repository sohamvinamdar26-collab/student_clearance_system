<?php
session_start();
include('connect.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validate input
    if (empty($email) || empty($password)) {
        $_SESSION['error_message'] = "All fields are required.";
        header("Location: admin_login.php");
        exit();
    }

    // Secure query
    $stmt = $conn->prepare("SELECT id, email, password_hash, role FROM admins WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check admin exists
    if ($result->num_rows === 1) {

        $admin = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $admin['password_hash'])) {

            // 🔥 DESTROY ANY STUDENT SESSION (VERY IMPORTANT)
            unset($_SESSION['student_logged_in']);
            unset($_SESSION['student_id']);
            unset($_SESSION['student_name']);
            unset($_SESSION['student_email']);

            //  Set ADMIN session ONLY
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['admin_role'] = $admin['role'];

            //  FORCE REDIRECT ONLY TO ADMIN DASHBOARD
            header("Location: admin_dashboard.php");
            exit();

        } else {
            $_SESSION['error_message'] = "Invalid email or password.";
            header("Location: admin_login.php");
            exit();
        }

    } else {
        $_SESSION['error_message'] = "Admin account not found.";
        header("Location: admin_login.php");
        exit();
    }

    $stmt->close();
    $conn->close();
}
?>
