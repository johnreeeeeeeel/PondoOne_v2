<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['client_id']) || !isset($_SESSION['username'])) {
    header("Location: auth.php");
    exit();
}

// Get the username from session
$username = htmlspecialchars($_SESSION['username']);
?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="../assets/imgs/save-money.png" type="image/x-icon">
    <link rel="stylesheet" href="../styles/client/style.css">
    <link rel="stylesheet" href="../styles/client/signout.css">
    <title>PondoOne - Home</title>
</head>

<body>
    <label> <!-- USE LABEL TO MAKE THE HAMBURGER WORK -->
        <input class="toggleInput" type="checkbox">
        <div class="toggleNav">
            <span class="topLine common"></span>
            <span class="middleLine common"></span>
            <span class="bottomLine common"></span>
        </div>
        <div class="slideNav">
            <div class="logoContainer">
                <img src="../assets/imgs/logo.png" alt="logo">
            </div>
            <div class="navLinks">
                <ul id="topNav">
                    <li id="home" class="active"><a href="../client/home.html"><img src="../assets/imgs/home.png" alt="reload">Home</a></li>
                    <li id="browsePlan"><a href="../client/browsePlan.html"><img src="../assets/imgs/list.png" alt="reload">Browse Plans</a></li>
                    <li id="myPlan"><a href="../client/myPlan.html"><img src="../assets/imgs/list.png" alt="reload">My Plans</a></li>
                </ul>
                <ul id="bottomNav">
                    <li id="myProfile"><a href="../client/myProfile.html"><img src="../assets/imgs/user.png" alt="error">My Profile</a></li>
                    <li id="signout"><a href="signout.php" id="openSignoutPopup"><img src="../assets/imgs/logout.png" alt="error">Signout</a></li>
                </ul>
            </div>
        </div>
    </label>

    <main>
        <h1><img src="../assets/imgs/home(1).png" alt="error">HOME</h1>
        <section class="heroSection">
            <h2 class="heroTitle">
                Welcome, <span><?php echo $username; ?>!</span>
            </h2>
            <p class="heroSubtitle">Manage your savings, track payments, and discover new opportunities with PondoOne.</p>
            <a href="../client/browsePlan.html" class="heroButton">Explore Paluwagan Plans</a>
        </section>

        <section class="accountSummaryContainer">
            <h1 class="sectionTitle">My Account Summary</h1>
            <div class="accountSummaryGrid">
                <div class="summaryCard totalContributions">
                    <span class="icon">📈</span>
                    <span class="label">Total Contributions</span>
                    <span class="value">₱ 85,000</span>
                </div>
                <div class="summaryCard totalPayouts">
                    <span class="icon">💰</span>
                    <span class="label">Total Payouts Received</span>
                    <span class="value">₱ 36,000</span>
                </div>
            </div>
        </section>

        <section class="quickActionsContainer">
            <h1 class="sectionTitle">Quick Actions</h1>
            <div class="quickActionsGrid">
                <div class="actionCard">
                    <span class="actionIcon">💸</span>
                    <span class="actionText">Make Payment</span>
                </div>
                <div class="actionCard">
                    <span class="actionIcon">💬</span>
                    <span class="actionText">Contact Admin</span>
                </div>
            </div>
        </section>

        <section class="quickLinksContainer">
            <h1 class="sectionTitle">Quick Links</h1>
            <div class="quickLinksSection">
                <div class="quickLinksGrid">
                    <a href="#" class="quickLinkItem">
                        <span class="quickLinkIcon">❓</span>
                        <span class="quickLinkText">FAQ & Help Center</span>
                    </a>
                    <a href="#" class="quickLinkItem">
                        <span class="quickLinkIcon">⚙️</span>
                        <span class="quickLinkText">Account Settings</span>
                    </a>
                    <a href="#" class="quickLinkItem">
                        <span class="quickLinkIcon">📜</span>
                        <span class="quickLinkText">Terms & Conditions</span>
                    </a>
                    <a href="#" class="quickLinkItem">
                        <span class="quickLinkIcon">🔒</span>
                        <span class="quickLinkText">Privacy Policy</span>
                    </a>
                </div>
            </div>
        </section>

        <section class="myActivePlanContainer">
            <h1 class="sectionTitle">My Active Plan</h1>
            <div class="myActivePlanGrid">
                <div class="card cardActive">
                    <h4 class="cardTitle">Monthly Savings Circle - Group A</h4>
                    <p class="cardMeta">Next Payout: <span>June 15, 2025</span></p>
                    <div class="cardDetails">
                        <span>Your Contribution:</span>
                        <span>₱ 5,000 / month</span>
                    </div>
                    <div class="cardDetails">
                        <span>Total Members:</span>
                        <span>10</span>
                    </div>
                    <div class="progressBarContainer">
                        <div class="progressBar" style="width: 70%;"></div>
                    </div>
                    <p class="cardProgressText">7 of 10 payments made</p>
                    <a href="#" class="cardButton">View Details</a>
                </div>
            </div>
            <div>
                <a href="#" class="viewAllPlan">View All My Paluwagan</a>
            </div>
        </section>

        <section class="discoverNewPlansContainer">
            <h3 class="sectionTitle">Discover New Plans</h3>
            <div class="discoverNewPlansGrid">
                <div class="card discoverNewPlansCard">
                    <h4 class="cardTitle">Travel Fund - Europe 2026</h4>
                    <p class="cardMeta">Contribution: <span>₱ 10,000 / month</span></p>
                    <p class="cardMeta">Duration: <span>12 Months</span></p>
                    <div class="cardDetails">
                        <span>Slots Available:</span>
                        <span>3</span>
                    </div>
                    <a href="#" class="seeMoreDetailsBtn">See More Details</a>
                    <a href="#" class="joinPlanBtn">Join Plan</a>
                </div>
            </div>
            <div>
                <a href="#" class="exploreMorePlan">Explore More Plans</a>
            </div>
        </section>

        <section class="upcomingScheduleContainer">
            <h1 class="sectionTitle">Upcoming Schedules</h1>
            <div class="upcomingSchedulesSection">
                <table class="scheduleTable">
                    <thead>
                        <tr>
                            <th>Plan</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Monthly Savings Circle</td>
                            <td>June 15, 2025</td>
                            <td>₱5,000</td>
                            <td><span class="scheduleTag contribution">Contribution Due</span></td>
                        </tr>
                        <tr>
                            <td>Gadget Fund</td>
                            <td>July 1, 2025</td>
                            <td>₱12,500</td>
                            <td><span class="scheduleTag payout">Payout Expected</span></td>
                        </tr>
                        <tr>
                            <td>Emergency Fund</td>
                            <td>August 20, 2025</td>
                            <td>₱1,000</td>
                            <td><span class="scheduleTag contribution">Contribution Due</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="recentActivityContainer">
            <h1 class="sectionTitle">Recent Activity</h1>
            <div class="transactionHistorySection">
                <div class="transactionItem">
                    <div class="transactionDetails">
                        <div class="transactionType">Contribution - Monthly Savings Circle</div>
                        <div class="transactionDateTime">May 29, 2025 at 10:30 AM</div>
                    </div>
                    <div class="transactionAmount debit">-₱ 5,000</div>
                </div>
                <div class="transactionItem">
                    <div class="transactionDetails">
                        <div class="transactionType">Payout - Gadget Fund</div>
                        <div class="transactionDateTime">May 20, 2025 at 03:15 PM</div>
                    </div>
                    <div class="transactionAmount credit">+₱ 12,000</div>
                </div>
                <div class="transactionItem">
                    <div class="transactionDetails">
                        <div class="transactionType">Contribution - Emergency Fund</div>
                        <div class="transactionDateTime">May 15, 2025 at 09:00 AM</div>
                    </div>
                    <div class="transactionAmount debit">-₱ 1,000</div>
                </div>
                <div class="transactionItem">
                    <div class="transactionDetails">
                        <div class="transactionType">Contribution - Monthly Savings Circle</div>
                        <div class="transactionDateTime">April 29, 2025 at 10:30 AM</div>
                    </div>
                    <div class="transactionAmount debit">-₱ 5,000</div>
                </div>
            </div>
        </section>

        <section class="notifAndAnnouncementContainer">
            <h1 class="sectionTitle">Notifications & Announcements</h1>
            <div class="notificationsSection">
                <div class="notificationItem">
                    <span class="notificationIcon">🔔</span>
                    <div class="notificationContent">
                        <div class="notificationTitle">New Paluwagan Plan: "Dream Vacation 2026" is now open!</div>
                        <div class="notificationDate">May 28, 2025</div>
                    </div>
                </div>
                <div class="notificationItem">
                    <span class="notificationIcon">✅</span>
                    <div class="notificationContent">
                        <div class="notificationTitle">Your contribution for "Monthly Savings Circle - Group A" is due today.</div>
                        <div class="notificationDate">May 30, 2025</div>
                    </div>
                </div>
                <div class="notificationItem">
                    <span class="notificationIcon">⭐</span>
                    <div class="notificationContent">
                        <div class="notificationTitle">Exciting new features coming soon to PondoOne! Stay tuned!</div>
                        <div class="notificationDate">May 25, 2025</div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Signout Modal -->
    <div id="signoutModal" class="modal-hidden">
        <div class="modalContent">
            <h3>Confirm Signout</h3>
            <p>Are you sure you want to sign out?</p>
            <button id="confirmSignout" class="btn btnDanger">Signout</button>
            <button id="cancelSignout" class="btn btnSecondary">Cancel</button>
        </div>
    </div>

    <footer>
        <div id="footerContainer">
            <div class="logoContainer">
                <img src="../assets/imgs/logo.png" alt="reload">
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
                <a href="#"><img src="../assets/imgs/socials/facebook.png" alt="reload"></a>
                <a href="#"><img src="../assets/imgs/socials/twitter.png" alt="reload"></a>
                <a href="#"><img src="../assets/imgs/socials/instagram.png" alt="reload"></a>
                <a href="#"><img src="../assets/imgs/socials/youtube.png" alt="reload"></a>
                <a href="#"><img src="../assets/imgs/socials/tiktok.png" alt="reload"></a>
            </div>
            <div class="contactUs">
                <p class="contactTitle">Contact Us</p>
                <p class="contactSubtitle">Have questions? Reach out to us!</p>
                <p>Email: <a style="color: rgb(180, 100, 255); text-decoration: none; cursor: pointer;" href="#">admin.pondoone@gmail.com</a></p>
                <p>Smart: 09659338194</p>
                <p>Globe: 09331240123</p>
            </div>
            <div class="rightsReserved">
                <p>&copy; 2025 PondoOne. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="../js/client/signout.js"></script>

</body>

</html>