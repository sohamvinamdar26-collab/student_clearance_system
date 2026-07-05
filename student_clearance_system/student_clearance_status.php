<?php
session_start();
include('connect.php');

// SECURITY: Only logged-in students can access
if (!isset($_SESSION['student_logged_in'])) {
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch all clearance requests for this student
$stmt = $conn->prepare("
    SELECT reason, request_date, status, admin_comment 
    FROM clearance_requests 
    WHERE student_id = ?
    ORDER BY request_date DESC
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

// BACK BUTTON
$back_to = "student_dashboard.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clearance Request Status</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 30px;
        }
        .container {
            background: white;
            max-width: 700px;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; color: #007bff; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th {
            background: #007bff;
            color: white;
            padding: 10px;
        }
        td {
            padding: 10px;
            background: #fafafa;
        }
        .back-btn {
            display:inline-block;
            margin-bottom:15px;
            padding:10px 18px;
            background:#007bff;
            color:white;
            text-decoration:none;
            border-radius:6px;
            font-weight:bold;
        }
        .back-btn:hover {
            background:#0056b3;
        }
    </style>
</head>
<body>

<a href="<?php echo $back_to; ?>" class="back-btn">← Back</a>

<div class="container">
    <h2>My Clearance Requests</h2>

    <table>
        <tr>
            <th>Reason</th>
            <th>Date</th>
            <th>Status</th>
            <th>Admin Comment</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['reason']); ?></td>
            <td><?php echo $row['request_date']; ?></td>
            <td>
            <?php
            if ($row['status'] == "Approved") {
            echo "<span style='color: green; font-weight: bold;'>Approved</span>";
            } 
            else if ($row['status'] == "Rejected") {
            echo "<span style='color: red; font-weight: bold;'>Rejected</span>";
            } 
            else {
            echo "<span style='color: orange; font-weight: bold;'>Pending</span>";
            }
            ?>
            </td>

            <td><?php echo $row['admin_comment'] ?? "—"; ?></td>
        </tr>
        <?php endwhile; ?>

    </table>

</div>

</body>
</html>
