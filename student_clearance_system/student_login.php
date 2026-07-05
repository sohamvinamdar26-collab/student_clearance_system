<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Poppins", sans-serif;
}

body {
    height: 100vh;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Card */
.login-card {
    width: 380px;
    padding: 40px;
    border-radius: 18px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(15px);
    box-shadow: 0 10px 40px rgba(0,0,0,0.4);
    color: #fff;
    text-align: center;
    animation: fadeIn 0.8s ease;
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(25px);}
    to {opacity: 1; transform: translateY(0);}
}

/* Title */
.login-card h2 {
    margin-bottom: 25px;
    font-size: 28px;
}

/* Inputs */
.input-box {
    margin-bottom: 18px;
    text-align: left;
}

.input-box label {
    font-size: 14px;
    margin-bottom: 5px;
    display: block;
}

.input-box input {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.2);
    color: #fff;
    font-size: 14px;
}

.input-box input::placeholder {
    color: #ddd;
}

/* Button */
.login-btn {
    width: 100%;
    padding: 12px;
    background: #00d4ff;
    border: none;
    border-radius: 10px;
    font-size: 17px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.login-btn:hover {
    background: #00aacc;
}

/* Error */
.error {
    background: rgba(255, 0, 0, 0.2);
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
    font-size: 14px;
}

/* Footer */
.footer {
    margin-top: 15px;
    font-size: 13px;
}

.footer a {
    color: #00d4ff;
    text-decoration: none;
}
</style>
</head>

<body>

<div class="login-card">
    <h2>🎓 Student Login</h2>

    <?php
    if (isset($_SESSION['error_message'])) {
        echo "<div class='error'>{$_SESSION['error_message']}</div>";
        unset($_SESSION['error_message']);
    }
    ?>

    <form action="student_login_handler.php" method="POST">
        
        <div class="input-box">
            <label>Email</label>
            <input type="email" name="email" placeholder="Enter Email" required>
        </div>

        <div class="input-box">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter Password" required>
        </div>

        <button class="login-btn">Login</button>
    </form>

    <div class="footer">
        Don't have an account? <a href="student_register.php">Register</a>
    </div>
</div>

</body>
</html>