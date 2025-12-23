<?php
session_start();
require_once '../db_connect.php';

$warningMessage = "";
$usernameValue = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Login form submission
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $usernameValue = htmlspecialchars($username);

    if (empty($username) || empty($password)) {
        $warningMessage = "Please fill in all fields.";
    } else {
        try {
            $stmt = $conn->prepare("SELECT client_id, username, password FROM clients WHERE username = :username");
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['client_id'] = $user['client_id'];
                $_SESSION['username'] = $user['username'];
                header("Location: home.php");
                exit();
            } else {
                $warningMessage = "Incorrect username or password.";
            }
        } catch (PDOException $e) {
            $warningMessage = "Database error: " . htmlspecialchars($e->getMessage());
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
    <link rel="stylesheet" href="../styles/client/auth.css" />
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
                <li><a href="../admin/auth.html" class="navLink admin">Admin</a></li>
                <li><a href="../client/auth.html" class="navLink client">Client</a></li>
            </ul>
        </nav>
    </header>

    <!-- Sign In Container -->
    <div id="signInContainer">
        <div class="signinContent">
            <h2 class="signinHeading">CLIENT AUTH</h2>
            <?php if ($warningMessage): ?>
                <div id="warningMessage"
                    style="color: red; text-align: center; margin-bottom: 10px; font-size: 14px;">
                    <?= $warningMessage ?>
                </div>
            <?php endif; ?>
            <form id="loginForm" action="" method="POST">
                <div>
                    <input type="text" name="username" id="username" placeholder="Enter your username"
                        class="textInput" value="<?= $usernameValue ?>" />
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
                    <a href="#" class="forgotPassword">Forgot Password?</a>
                </div>
                <button type="submit" id="signInBtn" class="signInBtn">Sign In</button>
            </form>
            <div class="signUpNowText">
                Don't have an account? <a href="#" class="signUpNow">Sign up</a>
            </div>
        </div>
    </div>

    <!-- Sign Up Modal -->
    <div id="signUpContainerModal">
        <div class="signupModalContent">
            <div id="signUpContainer">
                <h2>REGISTER</h2>
                <div class="signUpContent">
                    <form action="register.php" method="POST">
                        <!-- Name Section -->
                        <p>Last Name <span class="warning" id="lastNameWarning"></span></p>
                        <input type="text" name="lastName" id="lastName" placeholder="Enter your last name" />

                        <p>First Name <span class="warning" id="firstNameWarning"></span></p>
                        <input type="text" name="firstName" id="firstName" placeholder="Enter your first name" />

                        <p>Middle Name <span class="warning" id="middleNameWarning"></span></p>
                        <input type="text" name="middleName" id="middleName" placeholder="Enter your middle name" />

                        <!-- Sex Section -->
                        <div id="sexLabel">
                            <span>Sex</span>
                            <input type="radio" id="female" name="sex" value="female" required /> Female
                            <input type="radio" id="male" name="sex" value="male" /> Male
                            <input type="radio" id="prefer_not_to_say" name="sex" value="prefer_not_to_say" /> Prefer
                            not to say
                        </div>

                        <!-- Personal Details -->
                        <p>Birthdate <span class="warning" id="birthdateWarning"></span></p>
                        <input type="date" name="birthdate" id="birthdate" />

                        <p>Phone Number <span class="warning" id="phoneWarning"></span></p>
                        <input type="tel" name="phone" id="phone" placeholder="e.g., 09123456789" />

                        <p>Email Address <span class="warning" id="emailWarning"></span></p>
                        <input type="email" name="email" id="email" placeholder="your.email@example.com" />

                        <!-- Address Section -->
                        <p>Country <span class="warning" id="countryWarning"></span></p>
                        <select id="country" name="country">
                            <option value="Philippines" selected>Philippines</option>
                        </select>

                        <p>Region <span class="warning" id="regionWarning"></span></p>
                        <select id="region" name="region">
                            <option value="" disabled selected>Select Region</option>
                            <option value="Region I">Region I</option>
                            <option value="Region II">Region II</option>
                            <option value="Region III">Region III</option>
                            <option value="Region IV-A">Region IV-A</option>
                            <option value="MIMAROPA">MIMAROPA</option>
                            <option value="Region V">Region V</option>
                            <option value="Region VI">Region VI</option>
                            <option value="Region VII">Region VII</option>
                            <option value="Region VIII">Region VIII</option>
                            <option value="Region IX">Region IX</option>
                            <option value="Region X">Region X</option>
                            <option value="Region XI">Region XI</option>
                            <option value="Region XII">Region XII</option>
                            <option value="Region XIII">Region XIII</option>
                            <option value="BARMM">BARMM</option>
                            <option value="NCR">NCR</option>
                            <option value="CAR">CAR</option>
                        </select>

                        <p>Provinces <span class="warning" id="provinceWarning"></span></p>
                        <select id="province" name="province">
                            <option value="" selected disabled>Select Province</option>
                        </select>

                        <p>City/Municipality <span class="warning" id="city_municipalityWarning"></span></p>
                        <select id="city_municipality" name="city_municipality">
                            <option value="" selected disabled>Select City/Municipality</option>
                        </select>

                        <p>Barangay <span class="warning" id="barangayWarning"></span></p>
                        <select id="barangay" name="barangay">
                            <option value="" selected disabled>Select Barangay</option>
                        </select>

                        <p>Street/Purok <span class="warning" id="streetWarning"></span></p>
                        <input type="text" name="street_purok" id="street_purok" placeholder="Enter Street and Purok" />

                        <!-- Credentials -->
                        <p>Username <span class="warning" id="usernameWarning"></span></p>
                        <input type="text" name="username" id="signupUsername" placeholder="Enter username" />

                        <p>Password <span class="warning" id="passwordWarning"></span></p>
                        <input type="text" name="password" id="signupPassword" placeholder="Enter your password" />

                        <button id="signUpBtn" type="submit">Sign Up</button>
                        <p class="askingAccount">Already have account? <a id="alreadyHaveAccountBtn" href="#">Signin
                                here.</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Forgot Password Modal -->
    <div id="forgotPasswordModal">
        <div class="modalContent">
            <h2>Reset Password</h2>
            <form action="resetPassword.php" method="POST">
                <input type="email" name="resetEmail" id="resetEmail" placeholder="Email" required />
                <span class="warning" id="resetEmailWarning"></span>
                <div class="modalButtons">
                    <button type="submit">Send</button>
                    <a href="#" id="forgotPasswordCancel">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="successModal" style="display: none;">
        <div class="successModalContent">
            <h2>Success!</h2>
            <p>Your account has been created successfully. Please sign in to continue.</p>
            <button id="successModalCloseBtn" class="modalBtn">Sign In</button>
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
                <p>Email: <a href="mailto:admin.pondoone@gmail.com"
                        style="color: rgb(180, 100, 255); text-decoration: none;">admin.pondoone@gmail.com</a></p>
                <p>Smart: 09659338194</p>
                <p>Globe: 09331240123</p>
            </div>
            <div class="rightsReserved">
                <p>© 2025 PondoOne. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="../js/client/auth.js"></script>
    <script src="../js/client/address.js"></script>
</body>

</html>
