<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username']) || empty($_SESSION['username'])) {
    header('Location: auth.php');
    exit();
}
?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="../assets/imgs/save-money.png" type="image/x-icon">
    <link rel="stylesheet" href="../styles/admin/style.css">
    <link rel="stylesheet" href="../styles/admin/new_plan_modal.css">
    <link rel="stylesheet" href="../styles/admin/signout.css">
    <title>PondoOne - Admin Dashboard</title>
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
                    <li id="dashboard" class="active"><a href="../admin/dashboard.html"><img src="../assets/imgs/dashboard.png" alt="reload">Dashboard</a></li>
                    <li id="clientLists"><a href="../admin/clients.php"><img src="../assets/imgs/clients.png" alt="reload">Client Lists</a></li>
                    <li id="paluwaganPlans"><a href="../admin/plans.php"><img src="../assets/imgs/list.png" alt="reload">Paluwagan Plans</a></li>
                    <li id="releasePayout"><a href="../admin/releasePayout.html"><img src="../assets/imgs/wallet.png" alt="reload">Release Payout</a></li>
                </ul>
                <ul id="bottomNav">
                    <li id="newPlan"><a href="#" id="openNewPlanPopup"><img src="../assets/imgs/add.png" alt="error">New Plan</a></li>
                    <li id="signout"><a href="signout.php" id="openSignoutPopup"><img src="../assets/imgs/logout.png" alt="error">Signout</a></li>
                </ul>
            </div>
        </div>
    </label>
    <main>
        <h1 class="pageTitle"><img src="../assets/imgs/dashboard(1).png" alt="error">DASHBOARD</h1>
        <div id="dashboardContent">

            <!-- CLIENT OVERVIEW SECTION -->

            <section class="clientOverviewContainer">
                <h1 class="sectionTitle">Client Overview</h1>
                <div class="clientOverviewGrid">
                    <div class="clientOverviewCard pendingClients">
                        <span class="icon"><img src="../assets/imgs/pending-user.png" alt="reload"></span>
                        <span class="label">Pending Clients</span>
                        <span class="value">3</span>
                    </div>
                    <div class="clientOverviewCard approvedClients">
                        <span class="icon"><img src="../assets/imgs/approved-user.png" alt="reload"></span>
                        <span class="label">Approved Clients</span>
                        <span class="value">12</span>
                    </div>
                    <div class="clientOverviewCard rejectedClients">
                        <span class="icon"><img src="../assets/imgs/reject-user.png" alt="reload"></span>
                        <span class="label">Rejected Clients</span>
                        <span class="value">6</span>
                    </div>
                    <div class="clientOverviewCard removedClients">
                        <span class="icon"><img src="../assets/imgs/delete-user.png" alt="reload"></span>
                        <span class="label">Removed Clients</span>
                        <span class="value">1</span>
                    </div>
                </div>
            </section>

            <!-- QUICK ACTION SECTION -->

            <section class="quickActionsContainer">
                <h1 class="sectionTitle">Quick Actions</h1>
                <div class="quickActionsGrid">
                    <a class="quickActionsCard" href="#newPlanModal">
                        <span class="icon"><img src="../assets/imgs/create-plan.png" alt="reload"></span>
                        <span class="text">Create New Plan</span>
                    </a>
                    <a class="quickActionsCard" href="../admin/paluwaganPlan.html">
                        <span class="icon"><img src="../assets/imgs/view-plan.png" alt="reload"></span>
                        <span class="text">View All Plans</span>
                        <a class="quickActionsCard" href="../admin/releasePayout.html">
                            <span class="icon"><img src="../assets/imgs/release-payout.png" alt="reload"></span>
                            <span class="text">Release Payout</span>
                        </a>
                </div>
            </section>

            <!-- CURRENT CLIENT SECTION -->

            <section id="currentClientsContainer">
                <h1 class="sectionTitle">Current Clients</h1>
                <div class="currentClientsContent">
                    <table class="currentClientsTable">
                        <thead>
                            <tr>
                                <th class="thName">Name</th>
                                <th class="thStatus">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="tdName">Juan Dela Cruz</td>
                                <td class="tdStatus"><span class="status active">Active</span></td>
                            </tr>
                            <tr>
                                <td class="tdName">Jose Rizal</td>
                                <td class="tdStatus"><span class="status active">Active</span></td>
                            </tr>
                            <tr>
                                <td class="tdName">Naruto</td>
                                <td class="tdStatus"><span class="status inactive">Inactive</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- PALUWAGAN OVERVIEW SECTION -->

            <section class="paluwaganOverviewContainer">
                <h1 class="sectionTitle">Paluwagan Overview</h1>
                <div class="paluwaganOverviewGrid">
                    <div class="paluwaganOverviewCard totalContributionCollected">
                        <span class="label">Total Contribution Collected</span>
                        <span class="value">&#8369; 125,000</span>
                    </div>
                    <div class="paluwaganOverviewCard totalPayoutDistributed">
                        <span class="label">Total Payouts Distributed</span>
                        <span class="value">&#8369; 43,000</span>
                    </div>
                </div>
            </section>

            <!-- ACTIVE PLAN SECTION -->

            <section id="activePlansContainer">
                <h1 class="sectionTitle">Active Plans</h1>
                <div class="activePlansContent">
                    <table class="activePlansTable">
                        <thead>
                            <tr>
                                <th class="thPlan">Plan</th>
                                <th class="thID">ID</th>
                                <th class="thMembers">Members</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="tdPlan">1000 - Savings Plan</td>
                                <td class="tdID">PAL-2025-001</td>
                                <td class="tdMembers">12</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- RECENT CONTRIBUTION SECTION -->

            <section id="recentContributionsContainer">
                <h1 class="sectionTitle">Recent Contributions</h1>
                <div class="recentContributionsContent">
                    <table class="recentContributionsTable">
                        <thead>
                            <tr>
                                <th class="thUsername">Member</th>
                                <th class="thPlan">Plan</th>
                                <th class="thAmount">Amount</th>
                                <th class="thDate">Date</th>
                                <th class="thMethod">Method</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="tdUsername">Johnrel</td>
                                <td class="tdPlan">1000 - Savings Plan</td>
                                <td class="tdAmount">&#8369; 1,000.00</td>
                                <td class="tdDate">May 19, 2025</td>
                                <td class="tdMethod">GCash</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- RELEASED PAYOUT SECTION -->

            <section id="releasedPayoutContainer">
                <h1 class="sectionTitle">Released Payout</h1>
                <div class="releasedPayoutContent">
                    <table class="releasedPayoutTable">
                        <thead>
                            <tr>
                                <th class="thUsername">Member</th>
                                <th class="thPlan">Plan</th>
                                <th class="thPayoutID">Payout ID</th>
                                <th class="thAmount">Amount</th>
                                <th class="thDate">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="tdUsername">Johnrel</td>
                                <td class="tdPlan">1000 - Savings Plan</td>
                                <td class="tdPayoutID">PAY-2025-001</td>
                                <td class="tdAmount">&#8369; 12,000</td>
                                <td class="tdDate">Jun 22, 2025</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>

    <!-- New Plan Modal -->
     
    <div id="modalBackdrop" class="modalBackdrop">
        <div id="newPlanModal" class="modal">
            <span class="close">×</span>
            <h2>CREATE NEW PLAN</h2>
            <br>
            <form id="newPlanForm" action="submit_plan.php" method="POST">
                <div class="formGroup">
                    <label for="planName">Plan Name <span class="warning" id="planNameWarning"></span></label>
                    <input type="text" id="planName" name="planName" placeholder="Enter your plan name" />
                </div>

                <div class="formGroup">
                    <label for="contributionAmount">Contribution Amount <span class="warning" id="contributionAmountWarning"></span></label>
                    <input type="tel" id="contributionAmount" name="contributionAmount" placeholder="Enter amount" />
                </div>

                <div class="formGroup">
                    <label for="numberOfSlots">Number of Slots <span class="warning" id="numberOfSlotsWarning"></span></label>
                    <select id="numberOfSlots" name="numberOfSlots">
                        <option value="select" selected disabled>- Select Item -</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                        <option value="6">6</option>
                        <option value="7">7</option>
                        <option value="8">8</option>
                        <option value="9">9</option>
                        <option value="10">10</option>
                        <option value="11">11</option>
                        <option value="12">12</option>
                    </select>
                </div>

                <div class="formGroup">
                    <label for="contributionFrequency">Contribution Frequency <span class="warning" id="contributionFrequencyWarning"></span></label>
                    <select id="contributionFrequency" name="contributionFrequency">
                        <option value="select" selected disabled>- Select Item -</option>
                        <option value="weekly">Weekly</option>
                        <option value="biweekly">Bi-weekly</option>
                        <option value="monthly">Monthly</option>
                    </select>
                </div>

                <!-- Contribution Schedules -->
                <div class="formGroup">
                    <label>Contribution Schedules <span class="warning" id="contributionSchedulesWarning"></span></label>
                    <div id="contributionSchedules" class="dateFlex">
                        <div><label>1st</label><input type="date" class="contributionDate" name="contributionDates[]" /></div>
                        <div><label>2nd</label><input type="date" class="contributionDate" name="contributionDates[]" /></div>
                        <div><label>3rd</label><input type="date" class="contributionDate" name="contributionDates[]" /></div>
                        <div><label>4th</label><input type="date" class="contributionDate" name="contributionDates[]" /></div>
                        <div><label>5th</label><input type="date" class="contributionDate" name="contributionDates[]" /></div>
                        <div><label>6th</label><input type="date" class="contributionDate" name="contributionDates[]" /></div>
                        <div><label>7th</label><input type="date" class="contributionDate" name="contributionDates[]" /></div>
                        <div><label>8th</label><input type="date" class="contributionDate" name="contributionDates[]" /></div>
                        <div><label>9th</label><input type="date" class="contributionDate" name="contributionDates[]" /></div>
                        <div><label>10th</label><input type="date" class="contributionDate" name="contributionDates[]" /></div>
                        <div><label>11th</label><input type="date" class="contributionDate" name="contributionDates[]" /></div>
                        <div><label>12th</label><input type="date" class="contributionDate" name="contributionDates[]" /></div>
                    </div>
                </div>

                <!-- Payout Schedules -->
                <div class="formGroup">
                    <label>Payout Schedule <span class="warning" id="payoutSchedulesWarning"></span></label>
                    <div id="payoutSchedules" class="dateFlex">
                        <div><label>1st</label><input type="date" class="payoutDate" name="payoutDates[]" /></div>
                        <div><label>2nd</label><input type="date" class="payoutDate" name="payoutDates[]" /></div>
                        <div><label>3rd</label><input type="date" class="payoutDate" name="payoutDates[]" /></div>
                        <div><label>4th</label><input type="date" class="payoutDate" name="payoutDates[]" /></div>
                        <div><label>5th</label><input type="date" class="payoutDate" name="payoutDates[]" /></div>
                        <div><label>6th</label><input type="date" class="payoutDate" name="payoutDates[]" /></div>
                        <div><label>7th</label><input type="date" class="payoutDate" name="payoutDates[]" /></div>
                        <div><label>8th</label><input type="date" class="payoutDate" name="payoutDates[]" /></div>
                        <div><label>9th</label><input type="date" class="payoutDate" name="payoutDates[]" /></div>
                        <div><label>10th</label><input type="date" class="payoutDate" name="payoutDates[]" /></div>
                        <div><label>11th</label><input type="date" class="payoutDate" name="payoutDates[]" /></div>
                        <div><label>12th</label><input type="date" class="payoutDate" name="payoutDates[]" /></div>
                    </div>
                </div>

                <div class="formGroup">
                    <label for="payoutAmount">Payout Amount <span class="warning" id="payoutAmountWarning"></span></label>
                    <input type="tel" id="payoutAmount" name="payoutAmount" placeholder="Enter payout amount" readonly />
                </div>

                <div class="formGroup">
                    <label for="message">Message <span class="warning" id="messageWarning"></span></label>
                    <textarea id="message" name="message" placeholder="Enter message"></textarea>
                </div>

                <div class="formGroup">
                    <label for="rulesAndRegulations">Rules and Regulations <span class="warning" id="rulesAndRegulationsWarning"></span></label>
                    <textarea id="rulesAndRegulations" name="rulesAndRegulations" placeholder="Enter rules and regulations"></textarea>
                </div>

                <div id="formMessage" class="formMessage"></div>

                <div class="formGroup">
                    <button type="submit" class="btnGreen">Create Plan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Signout Modal -->
    <div id="signoutModal" class="modal-hidden">
        <div class="modalContent">
            <h3>Confirm Signout</h3>
            <p>Are you sure you want to sign out?</p>
            <button id="confirmSignout" class="btn btnDanger">Signout</button>
            <button id="cancelSignout" class="btn btnSecondary">Cancel</button>
        </div>
    </div>

    <!-- FOOTER -->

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
                <p>Email: <a style="color: rgb(180, 100, 255); text-decoration: none; cursor: pointer;"
                        href="#">admin.pondoone@gmail.com</a></p>
                <p>Smart: 09659338194</p>
                <p>Globe: 09331240123</p>
            </div>
            <div class="rightsReserved">
                <p>&copy; 2025 PondoOne. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="../js/admin/new_plan.js"></script>
    <script src="../js/admin/signout.js"></script>

</body>

</html>