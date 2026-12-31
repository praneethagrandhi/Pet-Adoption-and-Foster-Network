<?php require_once 'conn.php'; ?>
<!DOCTYPE html>
<html>
    <head>
        <title>PAW NETWORK - Home</title>
        <link rel="stylesheet" type="text/css" href="main.css">
        <link rel="stylesheet" type="text/css" href="pages.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    </head>
    <body>
        <div class="navbar">
            <h2><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><circle cx="11" cy="4" r="2"/><circle cx="18" cy="8" r="2"/><circle cx="20" cy="16" r="2"/><path d="M9 10a5 5 0 0 1 5 5v3.5a3.5 3.5 0 0 1-6.84 1.045Q6.52 17.48 4.46 16.84A3.5 3.5 0 0 1 5.5 10Z"/></svg> PAW NETWORK</h2>
            <div class="pages">
                <a href="home.php" class="active">Home</a>
                <a href="foster.php">Foster</a>
                <a href="adopt.php">Adopt a Pet</a>
                <a href="about_us.php">About Us</a>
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
        <div class="home">
            <h1>Give Every Pet a Place to Call Home.</h1>
            <p>
                Find your perfect companion, foster a pet in need,
                and help animals find loving homes. Every pet
                deserves love and care.
            </p>
            <div>
                <?php if (isset($_SESSION['user_id'])) { ?>
                    <a href="foster.php"><button id="login">FOSTER</button></a>
                    <a href="adopt.php"><button id="signup">ADOPT</button></a>
                <?php } else { ?>
                    <a href="login.php"><button id="login">LOGIN</button></a>
                    <a href="signup.php"><button id="signup">SIGN UP</button></a>
                <?php } ?>
            </div>
        </div>
        <div class="about" id="about">
            <h2>Brief About Our Network</h2>
            <p>
                PAW NETWORK is a platform that connects pet lovers,
                foster parents, and people looking to adopt animals.
                Our goal is to help every pet find a safe and loving home.
            </p>
            <p>
                Whether you want to adopt a pet, foster an animal
                temporarily, or help pets in need, our network makes
                it easier to make a difference in their lives.
            </p>
            <hr>
            <div class="contact">
                <h2>Contact Us</h2>
                <p>gmail@gmail.com</p>
                <p>+91 9876543210</p>
            </div>
        </div>
    </body>
</html>
