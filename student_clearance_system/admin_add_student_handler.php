<?php
session_start();
include('connect.php');

// SECURITY CHECK
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $roll_no = trim($_POST['roll_no']);
    $contact_no = trim($_POST['contact_no']);
    $department = trim($_POST['department']);
    $year_of_study = (int)$_POST['year_of_study'];

    //  PASSWORD LOGIC (YOUR CUSTOM)

    // Remove spaces & special chars
    $clean_name = preg_replace("/[^a-zA-Z]/", "", $name);

    // Proper format (first letter capital)
    $formatted_name = ucfirst(strtolower($clean_name));

    // First letter capital
    $first_letter = strtoupper(substr($formatted_name, 0, 1));

    // Random symbol
    $symbols = ['@', '#', '$', '%', '&'];
    $symbol = $symbols[array_rand($symbols)];

    // Random number
    $number = rand(1, 99);

    // Final password
    $password = $formatted_name . $first_letter . $symbol . $number;

    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // INSERT
    $stmt = $conn->prepare("
        INSERT INTO students 
        (name, email, password_hash, roll_no, contact_no, department, year_of_study)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param("ssssssi", $name, $email, $password_hash, $roll_no, $contact_no, $department, $year_of_study);

    if ($stmt->execute()) {
        $_SESSION['add_success'] = "Student Added! Password: <b>$password</b>";
    } else {
        $_SESSION['add_error'] = "Error: Email or Roll No already exists.";
    }

    header("Location: admin_add_student.php");
    exit();
}
?>