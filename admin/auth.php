<?php
session_start();
require_once '../db_connect.php';

$warning = '';
$usernamePrefill = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $usernamePrefill = htmlspecialchars($username); // For prefilling field safely

    if (empty($username) || empty($password)) {
        $warning = "Please fill in all fields.";
    } else {
        try {
            $stmt = $conn->prepare("SELECT username, password FROM admin WHERE username = :username");
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            // In production, use password_hash() and password_verify()
            if ($admin && $password === $admin['password']) {
                $_SESSION['username'] = $admin['username'];
                header("Location: dashboard.php");
                exit();
            } else {
                $warning = "Incorrect username or password.";
            }
        } catch (PDOException $e) {
            $warning = "Database error. Please try again later.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>PondoOne | Client Auth</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="../styles/admin/auth.css">
    <link rel="shortcut icon" href="../assets/imgs/save-money.png" type="image/x-icon" />
</head>

<body>
    <!-- Header -->
    <header>
        <div class="logo">
            <a href="../index.html">
                <img src="../assets/imgs/logo.png" alt="PondoOne" />
            </a>
        </div>
        <nav>
            <ul class="navList">
                <li><a href="../index.html#features" class="navLink">Features</a></li>
                <li><a href="../index.html#howItWorks" class="navLink">How It Works</a></li>
                <li><a href="../index.html#faq" class="navLink">FAQ</a></li>
                <li><a href="../index.html#about" class="navLink">About Us</a></li>
                <li><a href="../index.html#contactUs" class="navLink">Contact</a></li>
                <li><a href="../admin/auth.php" class="navLink admin">Admin</a></li>
                <li><a href="../client/auth.html" class="navLink client">Client</a></li>
            </ul>
        </nav>
    </header>

    <!-- Sign In Container -->
    <div id="signInContainer">
        <div class="signinContent">
            <h2 class="signinHeading">ADMIN AUTH</h2>
            <?php if (!empty($warning)): ?>
                <div id="warningMessage" style="color: red; text-align: center; margin-bottom: 10px; font-size: 14px;">
                    <?= $warning ?>
                </div>
            <?php endif; ?>
            <form id="loginForm" action="auth.php" method="POST">
                <div>
                    <input type="text" name="username" id="username" placeholder="Enter your username"
                        class="textInput" value="<?= $usernamePrefill ?>" />
                </div>
                <div>
                    <input type="password" name="password" id="password" placeholder="Enter your password"
                        class="textInput" />
                </div>
                <div class="optionsRow">
                    <div id="showPasswordContainer">
                        <input type="checkbox" name="show" id="show" class="showswerdCheckbox" />
                        <label for="show" class="showPasswordLabel">Show Password</label>
                    </div>
                </div>
                <button type="submit" id="signInBtn" class="signInBtn">Sign In</button>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div id="footerContainer">
            <div class="logoContainer">
                <img src="../assets/imgs/logo.png" alt="reload" />
                <p>Your Trusted Online Paluwagan Website</p>
            </div>
            <div class="linksContainer">
                <ul>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">Help</a></li>
                    <li><a href="#">About</a></li>
                    <li><a href="#">Rules & Regulations</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>
            <div class="socialsContainer">
                <a href="#"><img src="../assets/imgs/socials/facebook.png" alt="Facebook" /></a>
                <a href="#"><img src="../assets/imgs/socials/twitter.png" alt="Twitter" /></a>
                <a href="#"><img src="../assets/imgs/socials/instagram.png" alt="Instagram" /></a>
                <a href="#"><img src="../assets/imgs/socials/youtube.png" alt="YouTube" /></a>
                <a href="#"><img src="../assets/imgs/socials/tiktok.png" alt="TikTok" /></a>
            </div>
            <div class="contactUs">
                <p class="contactTitle">Contact Us</p>
                <p class="contactSubtitle">Have questions? Reach out to us!</p>
                <p>Email: <a href="mailto:admin.pondoone@gmail.com" style="color: rgb(180, 100, 255); text-decoration: none;">admin.pondoone@gmail.com</a></p>
                <p>Smart: 09659338194</p>
                <p>Globe: 09331240123</p>
            </div>
            <div class="rightsReserved">
                <p>© 2025 PondoOne. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="../js/admin/auth.js"></script>
</body>
</html>
