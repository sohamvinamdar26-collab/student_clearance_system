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

$comment = "Rejected by admin: " . ($_SESSION['admin_email'] ?? 'admin');

$stmt = $conn->prepare("
UPDATE clearance_requests 
SET status='Rejected', admin_comment=? 
WHERE id=?
");

$stmt->bind_param("si", $comment, $id);
$stmt->execute();

header("Location: admin_clearance_requests.php");
exit();
?>