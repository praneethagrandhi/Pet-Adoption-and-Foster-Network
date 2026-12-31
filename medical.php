<?php
require_once 'conn.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$petId = isset($_GET['pet_id']) ? (int)$_GET['pet_id'] : 0;
$pet = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pets WHERE pet_id=$petId"));
if (!$pet) { header("Location: home.php"); exit; }
$recs = mysqli_query($conn, "SELECT * FROM medical_records WHERE pet_id=$petId ORDER BY record_no ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Medical Records - <?php echo htmlspecialchars($pet['name']); ?></title>
    <link rel="stylesheet" href="main.css">
    <link rel="stylesheet" href="pages.css">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="navbar">
    <h2><a href="home.php" style="text-decoration:none;color:inherit;"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><circle cx="11" cy="4" r="2"/><circle cx="18" cy="8" r="2"/><circle cx="20" cy="16" r="2"/><path d="M9 10a5 5 0 0 1 5 5v3.5a3.5 3.5 0 0 1-6.84 1.045Q6.52 17.48 4.46 16.84A3.5 3.5 0 0 1 5.5 10Z"/></svg> PAW NETWORK</a></h2>
    <div class="pages">
        <a href="home.php">Home</a><a href="foster.php">Foster</a><a href="adopt.php">Adopt a Pet</a><a href="about_us.php">About Us</a>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') { ?><a href="admin.php">Admin</a><?php } ?>
    </div>
    <div class="nav-auth">
        <span class="nav-username">Hi, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
        <a href="logout.php"><button id="login">LOGOUT</button></a>
    </div>
</div>
<div class="content-card" style="margin-top:30px;">
    <div style="display:flex;gap:24px;align-items:flex-start;flex-wrap:wrap;">
        <img src="<?php echo htmlspecialchars($pet['photo_url']); ?>" style="width:120px;height:120px;object-fit:cover;border-radius:6px;">
        <div>
            <h2 style="margin-top:0;"><?php echo htmlspecialchars($pet['name']); ?></h2>
            <p style="font-size:15px;"><b>Species:</b> <?php echo htmlspecialchars($pet['species']); ?> | <b>Breed:</b> <?php echo htmlspecialchars($pet['breed']); ?> | <b>Age:</b> <?php echo $pet['age']; ?> yr | <b>Gender:</b> <?php echo htmlspecialchars($pet['gender']); ?></p>
        </div>
    </div>
    <hr style="margin:24px 0;border:none;border-top:1px solid #eee;">
    <h2 style="font-size:20px;">Medical Records</h2>
    <?php if (mysqli_num_rows($recs) == 0) { ?>
        <p style="color:#888;font-style:italic;">No medical records have been added yet.</p>
    <?php } else { while ($r = mysqli_fetch_assoc($recs)) { ?>
        <div class="medical-record-card">
            <div class="record-header">Record #<?php echo $r['record_no']; ?></div>
            <div class="record-vet">Vet: <?php echo htmlspecialchars($r['vet_name']); ?></div>
            <div class="record-notes"><?php echo nl2br(htmlspecialchars($r['notes'])); ?></div>
        </div>
    <?php } } ?>
    <div style="margin-top:24px;"><a href="javascript:history.back()" style="font-size:14px;color:#333;">← Back</a></div>
</div>
<div class="about" style="margin-top:0;"><hr><div class="contact"><h2>Contact Us</h2><p>gmail@gmail.com</p><p>+91 9876543210</p></div></div>
</body>
</html>
