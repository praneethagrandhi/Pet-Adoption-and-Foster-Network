<?php
require_once 'conn.php';
if (isset($_SESSION['user_id'])) { header("Location: home.php"); exit; }

$error = "";
$name = $email = $phone = $address = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']); $email = mysqli_real_escape_string($conn, $_POST['email']); $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm = $_POST['confirm']; $phone = mysqli_real_escape_string($conn, $_POST['phone']); $address = mysqli_real_escape_string($conn, $_POST['address']);

    if ($password != $confirm) $error = "Passwords do not match.";
    elseif (strlen($password) < 8) $error = "Password must be at least 8 characters.";
    elseif (!preg_match('/^\d{10}$/', $phone)) $error = "Phone must be 10 digits.";
    elseif (mysqli_num_rows(mysqli_query($conn, "SELECT user_id FROM users WHERE email='$email'")) > 0) $error = "Email is already registered.";
    else {
        mysqli_query($conn, "INSERT INTO users (name, email, password, phone, address, role) VALUES ('$name','$email','$password','$phone','$address','user')");
        $_SESSION['user_id'] = mysqli_insert_id($conn);
        $_SESSION['name'] = $name;
        $_SESSION['role'] = 'user';
        header("Location: home.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sign Up - PAW NETWORK</title>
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
        <h2>Create an Account</h2>
        <?php if ($error != "") { ?><div class="form-error"><?php echo $error; ?></div><?php } ?>
        <form method="POST">
            <label>Full Name</label><input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
            <label>Email</label><input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
            <label>Password (min 8 chars)</label><input type="password" name="password" required>
            <label>Confirm Password</label><input type="password" name="confirm" required>
            <label>Phone (10 digits)</label><input type="tel" name="phone" maxlength="10" value="<?php echo htmlspecialchars($phone); ?>" required>
            <label>Address</label><textarea name="address" rows="3"><?php echo htmlspecialchars($address); ?></textarea>
            <button type="submit" class="btn-primary">SIGN UP</button>
        </form>
        <div class="auth-switch">Already have an account? <a href="login.php">Login</a></div>
    </div>
</div>
</body>
</html>
