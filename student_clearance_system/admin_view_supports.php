<?php
session_start();
include('connect.php');

// Admin auth check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$back_to = "admin_dashboard.php";
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin - Support Queries</title>
  <style>
    body{font-family:Arial;padding:20px;background:#f4f4f4;}
    .wrap{max-width:1100px;margin:auto;background:#fff;padding:18px;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,0.06);}
    table{width:100%;border-collapse:collapse;margin-top:12px;}
    th,td{padding:10px;border-bottom:1px solid #eee;text-align:left;}
    .btn{padding:6px 10px;border-radius:6px;border:none;cursor:pointer;font-weight:700;}
    .btn-approve{background:#28a745;color:#fff;}
    .btn-pend{background:#ffc107;color:#000;}
    .btn-resolve{background:#6c757d;color:#fff;}
    .reply-form textarea{width:100%;min-height:80px;padding:8px;border-radius:6px;border:1px solid #ccc;}
  </style>
</head>
<body>

<?php include('components/back_button.php'); ?>

<div class="wrap">
  <h2>Support Queries</h2>

  <?php
    if (isset($_SESSION['support_admin_msg'])) { echo '<p style="color:green;">'.htmlspecialchars($_SESSION['support_admin_msg']).'</p>'; unset($_SESSION['support_admin_msg']); }
  ?>

  <table>
    <thead>
      <tr>
        <th>ID</th><th>Student</th><th>Subject</th><th>Message</th><th>Contact</th><th>Status</th><th>Received</th><th>Admin Reply / Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php
      $q = $conn->query("SELECT s.*, st.name AS student_name, st.roll_no FROM support_queries s LEFT JOIN students st ON s.student_id = st.id ORDER BY s.created_at DESC");
      while($row = $q->fetch_assoc()):
    ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo ($row['student_name'] ? htmlspecialchars($row['student_name']) . " (".htmlspecialchars($row['roll_no']).")" : htmlspecialchars($row['name'])); ?></td>
        <td><?php echo htmlspecialchars($row['subject']); ?></td>
        <td><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
        <td><?php echo htmlspecialchars($row['email']) . ($row['contact_no'] ? "<br>".$row['contact_no'] : ""); ?></td>
        <td>
          <?php
            $st = $row['status'];
            $color = $st=='Open' ? '#ffc107' : ($st=='Pending' ? '#17a2b8' : '#28a745');
            echo "<span style='background:$color;padding:6px 10px;border-radius:6px;color:#fff;font-weight:700;'>".htmlspecialchars($st)."</span>";
          ?>
        </td>
        <td><?php echo $row['created_at']; ?></td>
        <td style="width:340px;">
          <!-- Quick status change links -->
          <form style="display:inline-block" action="support_change_status.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <input type="hidden" name="status" value="Pending">
            <button class="btn btn-pend">Pending</button>
          </form>

          <form style="display:inline-block" action="support_change_status.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <input type="hidden" name="status" value="Resolved">
            <button class="btn btn-resolve">Resolve</button>
          </form>

          <!-- Reply form -->
          <form class="reply-form" action="support_reply.php" method="POST" style="margin-top:8px;">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <textarea name="reply" placeholder="Write reply to student (email will be sent if configured)"><?php echo htmlspecialchars($row['admin_reply']); ?></textarea>
            <button class="btn btn-approve" type="submit" style="margin-top:6px;">Save & Send</button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
