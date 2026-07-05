<?php
session_start();

// SECURITY CHECK
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

include('connect.php');

// FIXED CURRENT YEAR FOR FINAL LIST
$current_academic_year = "2024-25";

// Fetch students + their clearance status for current ACY
$query = "
    SELECT 
        s.id,
        s.name,
        s.roll_no,
        cr.clearance_status
    FROM students s
    LEFT JOIN clearance_records cr 
        ON s.id = cr.student_id 
        AND cr.academic_year = ?
    ORDER BY s.roll_no ASC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("s", $current_academic_year);
$stmt->execute();
$result = $stmt->get_result();

// ALWAYS RETURN TY
function yearText() {
    return "TY";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Final List - Current Year</title>
<style>
body { font-family: Arial; background: #f4f4f4; padding: 30px; }
table { width: 100%; border-collapse: collapse; background: white; }
th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
th { background: #007bff; color: white; }
.status-cleared { color: green; font-weight: bold; }
.status-pending { color: orange; font-weight: bold; }
.status-rejected { color: red; font-weight: bold; }
.back-btn {
    display:inline-block; padding:10px 18px; margin-bottom:20px;
    background:#007bff; color:white; text-decoration:none; border-radius:5px;
}
</style>
</head>

<body>

<a class="back-btn" href="admin_dashboard.php">← Back</a>

<h2>Final List (Academic Year <?= $current_academic_year ?>)</h2>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Roll Number</th>
            <th>Year</th>
            <th>Clearance Status</th>
        </tr>
    </thead>

    <tbody>
    <?php while($row = $result->fetch_assoc()): 
        $status = $row['clearance_status'] ?? "Pending";
        $class = ($status == "Cleared") ? "status-cleared" :
                 (($status == "Rejected") ? "status-rejected" : "status-pending");
    ?>
        <tr>
            <td><?= htmlspecialchars($row['name']); ?></td>
            <td><?= htmlspecialchars($row['roll_no']); ?></td>

            <!-- ALWAYS SHOW TY -->
            <td><?= yearText(); ?></td>

            <td class="<?= $class ?>"><?= $status ?></td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>
