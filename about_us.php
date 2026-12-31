<?php
require_once 'conn.php';

$stAdopt   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM adoptions"))[0];
$stFoster  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM fosters"))[0];
$stUsers   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users"))[0];
$stWaiting = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM pets WHERE status='available'"))[0];

$res = mysqli_query($conn, "SELECT name, photo_url FROM pets WHERE status='adopted' ORDER BY pet_id DESC");
$marqueeRows = array();
while ($row = mysqli_fetch_assoc($res)) {
    $marqueeRows[] = $row;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>About Us - PAW NETWORK</title>
    <link rel="stylesheet" href="main.css">
    <link rel="stylesheet" href="pages.css">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="navbar">
    <h2><a href="home.php" style="text-decoration:none;color:inherit;"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><circle cx="11" cy="4" r="2"/><circle cx="18" cy="8" r="2"/><circle cx="20" cy="16" r="2"/><path d="M9 10a5 5 0 0 1 5 5v3.5a3.5 3.5 0 0 1-6.84 1.045Q6.52 17.48 4.46 16.84A3.5 3.5 0 0 1 5.5 10Z"/></svg> PAW NETWORK</a></h2>
    <div class="pages">
        <a href="home.php">Home</a>
        <a href="foster.php">Foster</a>
        <a href="adopt.php">Adopt a Pet</a>
        <a href="about_us.php" class="active">About Us</a>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') { ?>
            <a href="admin.php">Admin</a>
        <?php } ?>
    </div>
    <div class="nav-auth">
        <?php if (isset($_SESSION['user_id'])) { ?>
            <span class="nav-username">Hi, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
            <a href="logout.php"><button id="login">LOGOUT</button></a>
        <?php } else { ?>
            <a href="login.php"><button id="login">LOGIN</button></a>
            <a href="signup.php"><button id="signup">SIGN UP</button></a>
        <?php } ?>
    </div>
</div>

<div class="content-card" style="margin-top:40px;">
    <h2>Brief About Our Network</h2>
    <p>PAW NETWORK is a platform that connects pet lovers, foster parents, and people looking to adopt animals. Our goal is to help every pet find a safe and loving home.</p>
    <p>Whether you want to adopt a pet, foster an animal temporarily, or help pets in need, our network makes it easier to make a difference in their lives.</p>
</div>

<div class="content-card">
    <h2>Our Impact</h2>
    <div class="stats-row">
        <div class="stat-card"><span class="stat-number"><?php echo $stAdopt; ?></span><span class="stat-label">Pets Adopted</span></div>
        <div class="stat-card"><span class="stat-number"><?php echo $stFoster; ?></span><span class="stat-label">Pets Fostered</span></div>
        <div class="stat-card"><span class="stat-number"><?php echo $stUsers; ?></span><span class="stat-label">Registered Users</span></div>
        <div class="stat-card"><span class="stat-number"><?php echo $stWaiting; ?></span><span class="stat-label">Pets Waiting for a Home</span></div>
    </div>
</div>

<?php if (count($marqueeRows) > 0) { ?>
<div class="content-card">
    <h2>Pets We've Helped Find a Home</h2>
    <div class="marquee-wrapper">
        <div class="marquee-track">
            <?php foreach ($marqueeRows as $mp) { ?>
                <div class="marquee-pet-card">
                    <img src="<?php echo htmlspecialchars($mp['photo_url']); ?>" alt="<?php echo htmlspecialchars($mp['name']); ?>">
                    <span><?php echo htmlspecialchars($mp['name']); ?></span>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
<?php } ?>

<div class="about" style="margin-top:0;"><hr><div class="contact"><h2>Contact Us</h2><p>gmail@gmail.com</p><p>+91 9876543210</p></div></div>

</body>
</html>
