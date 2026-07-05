<?php session_start(); ?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500&display=swap" rel="stylesheet">

<style>
body {
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #0f2027, #2c5364);
}

.card {
    background: rgba(255,255,255,0.08);
    padding: 40px;
    border-radius: 15px;
    backdrop-filter: blur(12px);
    color: white;
    width: 360px;
}

h2 {
    text-align: center;
}

input {
    width: 100%;
    padding: 10px;
    margin-top: 10px;
    border-radius: 8px;
    border: none;
}

button {
    width: 100%;
    padding: 12px;
    margin-top: 15px;
    background: #00d4ff;
    border: none;
    border-radius: 8px;
    font-weight: bold;
}

.error {
    background: rgba(255,0,0,0.2);
    padding: 10px;
    margin-bottom: 10px;
}
</style>
</head>

<body>

<div class="card">
<h2>Admin Login</h2>

<?php
if (isset($_SESSION['error_message'])) {
    echo "<div class='error'>{$_SESSION['error_message']}</div>";
    unset($_SESSION['error_message']);
}
?>

<form action="admin_login_handler.php" method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button>Login</button>
</form>

</div>

</body>
</html>