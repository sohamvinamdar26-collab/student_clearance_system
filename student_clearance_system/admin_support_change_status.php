<?php
session_start();
include('connect.php');
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $status = $_POST['status'] === 'Resolved' ? 'Resolved' : 'Pending';
    $stmt = $conn->prepare("UPDATE support_queries SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    $_SESSION['support_admin_msg'] = "Status updated.";
    header("Location: admin_view_supports.php");
    exit();
}
header("Location: admin_view_supports.php");
