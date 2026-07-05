<?php
session_start();
include('connect.php');

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = (int)$_POST['id'];
    $action = $_POST['action'];

    //  Validate action
    if (!in_array($action, ['approve', 'reject'])) {
        header("Location: admin_clearance_requests.php");
        exit();
    }

    //  Check if request exists & is pending
    $check = $conn->prepare("SELECT status FROM clearance_requests WHERE id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows === 0) {
        header("Location: admin_clearance_requests.php");
        exit();
    }

    $row = $res->fetch_assoc();

    if ($row['status'] !== 'pending') {
        header("Location: admin_clearance_requests.php");
        exit();
    }

    //  Decide status
    $status = ($action === 'approve') ? 'approved' : 'rejected';

    $comment = ucfirst($status) . " by admin: " . ($_SESSION['admin_email'] ?? 'admin');

    //  Update
    $stmt = $conn->prepare("
        UPDATE clearance_requests 
        SET status = ?, admin_comment = ? 
        WHERE id = ?
    ");
    $stmt->bind_param("ssi", $status, $comment, $id);
    $stmt->execute();

    header("Location: admin_clearance_requests.php");
    exit();
}
?>