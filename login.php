<?php
require_once 'conn.php';
if (isset($_SESSION['user_id'])) { header("Location: home.php"); exit; }

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password'");
    if (mysqli_num_rows($res) == 1) {
        $row = mysqli_fetch_assoc($res);
        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['role'] = $row['role'];
        $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'home.php';
        header("Location: $redirect");
        exit;
    }
    $error = "Incorrect email or password.";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - PAW NETWORK</title>
    <link rel="stylesheet" href="main.css">
    <link rel="stylesheet" href="pages.css">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="navbar">
    <h2><a href="home.php" style="text-decoration:none;color:inherit;"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><circle cx="11" cy="4" r="2"/><circle cx="18" cy="8" r="2"/><circle cx="20" cy="16" r="2"/><path d="M9 10a5 5 0 0 1 5 5v3.5a3.5 3.5 0 0 1-6.84 1.045Q6.52 17.48 4.46 16.84A3.5 3.5 0 0 1 5.5 10Z"/></svg> PAW NETWORK</a></h2>
    <div class="pages">
        <a href="home.php">Home</a><a href="foster.php">Foster</a><a href="adopt.php">Adopt a Pet</a><a href="about_us.php">About Us</a>
    </div>
    <div><a href="login.php"><button id="login">LOGIN</button></a><a href="signup.php"><button id="signup">SIGN UP</button></a></div>
</div>
<div class="auth-wrapper">
    <div class="auth-card">
        <h2>Login</h2>
        <?php if ($error != "") { ?><div class="form-error"><?php echo $error; ?></div><?php } ?>
        <form method="POST">
            <label>Email</label><input type="email" name="email" required>
            <label>Password</label><input type="password" name="password" required>
            <button type="submit" class="btn-primary">LOGIN</button>
        </form>
        <div class="auth-switch">Don't have an account? <a href="signup.php">Sign Up</a></div>
    </div>
</div>
</body>
</html>
