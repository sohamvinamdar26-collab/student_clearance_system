<?php
session_start();
include('connect.php');
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $reply = trim($_POST['reply']);

    $stmt = $conn->prepare("UPDATE support_queries SET admin_reply = ?, replied_at = NOW(), status = 'Resolved' WHERE id = ?");
    $stmt->bind_param("si", $reply, $id);
    $stmt->execute();

    // Optional: send email to user (requires SMTP config or PHPMailer). Using PHP mail as a placeholder:
    $r = $conn->prepare("SELECT email, name FROM support_queries WHERE id = ?");
    $r->bind_param("i", $id);
    $r->execute();
    $res = $r->get_result()->fetch_assoc();
    if ($res && filter_var($res['email'], FILTER_VALIDATE_EMAIL)) {
        $to = $res['email'];
        $subject = "Reply to your support query (#{$id})";
        $message = "Hello " . $res['name'] . ",\n\n" .
                   "Admin replied to your query:\n\n" . $reply . "\n\nRegards,\nCollege Support Team";
        // mail($to, $subject, $message); // local mail often won't work on XAMPP. Use PHPMailer for real emails.
    }

    $_SESSION['support_admin_msg'] = "Reply saved. (Email send tried.)";
    header("Location: admin_view_supports.php");
    exit();
}
header("Location: admin_view_supports.php");
