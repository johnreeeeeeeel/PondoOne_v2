<?php
require_once '../db_connect.php';

try {
    // Fetch all clients
    $stmt = $conn->prepare("SELECT client_id, username FROM clients");
    $stmt->execute();
    $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Database error: " . htmlspecialchars($e->getMessage());
}
?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../styles/admin/style.css">
    <link rel="shortcut icon" href="../assets/imgs/save-money.png" type="image/x-icon">
    <title>PondoOne - Admin Client Lists</title>
</head>

<body>
    <label>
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
                    <li id="dashboard"><a href="../admin/dashboard.html"><img src="../assets/imgs/dashboard.png" alt="reload">Dashboard</a></li>
                    <li id="clientLists" class="active"><a href="../admin/clientLists.html"><img src="../assets/imgs/clients.png" alt="reload">Client Lists</a></li>
                    <li id="paluwaganPlans"><a href="../admin/paluwaganPlan.html"><img src="../assets/imgs/list.png" alt="reload">Paluwagan Plans</a></li>
                    <li id="releasePayout"><a href="../admin/releasePayout.html"><img src="../assets/imgs/wallet.png" alt="reload">Release Payout</a></li>
                </ul>
                <ul id="bottomNav">
                    <li id="newPlan"><a href="#newPlanModal"><img src="../assets/imgs/add.png" alt="reload">New Plan</a></li>
                    <li id="signout"><a href="#signoutPopupContainer"><img src="../assets/imgs/logout.png" alt="reload">Signout</a></li>
                </ul>
            </div>
        </div>
    </label>
    <main>
        <h1 class="pageTitle"><img src="../assets/imgs/clients (1).png" alt="reload">CLIENT LISTS</h1>
        <div id="clientListsContainer">
            <section id="clientListsContent">
                <?php if (isset($error)): ?>
                    <div class="error-message"><?php echo $error; ?></div>
                <?php endif; ?>
                <div class="clientCardsContainer">
                    <?php if (empty($clients)): ?>
                        <div class="text-center">No clients found</div>
                    <?php else: ?>
                        <?php foreach ($clients as $client):
                            // Extract initials from username for the avatar
                            $initials = strtoupper(substr($client['username'], 0, 1) . (strlen($client['username']) > 1 ? substr($client['username'], 1, 1) : ''));
                        ?>
                            <div class="clientCard">
                                <div class="clientAvatar"><?php echo htmlspecialchars($initials); ?></div>
                                <div class="clientInfo">
                                    <span class="clientUsername"><?php echo htmlspecialchars($client['username']); ?></span>
                                    <span class="clientId">ID: <?php echo htmlspecialchars($client['client_id']); ?></span>
                                </div>
                                <div class="clientActions">
                                    <a class="clientViewBtn button" data-client-id="<?php echo htmlspecialchars($client['client_id']); ?>" href="#clientDetailsModal"><img src="../assets/imgs/eye.png" alt="reload">View</a>
                                    <a class="clientDeleteBtn button" data-client-id="<?php echo htmlspecialchars($client['client_id']); ?>" href="#deleteConfirmModal"><img src="../assets/imgs/delete.png" alt="reload">Delete</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </main>

    <!-- Client Details Modal -->
    <div id="clientDetailsModal" class="modal-hidden">
        <div class="modalContent">
            <div class="modalHeader">
                <h3>Client Details</h3>
            </div>
            <div class="modalBody">
                <div id="client-details" class="clientDetailsGrid"></div>
            </div>
            <div class="modalFooter">
                <button id="cancelClientDetails" class="btn btnSecondary">Close</button>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteConfirmModal" class="modal-hidden">
        <div class="modalContent">
            <div class="modalHeader">
                <h3>Confirm Deletion</h3>
            </div>
            <div class="modalBody">
                <p>Are you sure you want to delete this client?</p>
            </div>
            <div class="modalFooter">
                <button id="confirmDeleteBtn" class="btn btnDanger">Delete</button>
                <button id="cancelDeleteBtn" class="btn btnSecondary">Cancel</button>
            </div>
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
                <p>© 2025 PondoOne. All rights reserved.</p>
            </div>
        </div>
    </footer>
    <script src="../js/admin/client_lists.js"></script>
</body>

</html>