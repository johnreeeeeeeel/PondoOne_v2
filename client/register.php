<?php
require_once '../db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get and sanitize input values
    $lastname       = trim($_POST['lastName'] ?? '');
    $firstname      = trim($_POST['firstName'] ?? '');
    $middlename     = trim($_POST['middleName'] ?? '');
    $sex            = trim($_POST['sex'] ?? '');
    $birthdate      = trim($_POST['birthdate'] ?? '');
    $phone          = trim($_POST['phone'] ?? '');
    $email          = trim($_POST['email'] ?? '');
    $country        = trim($_POST['country'] ?? '');
    $region         = trim($_POST['region'] ?? '');
    $province       = trim($_POST['province'] ?? '');
    $city           = trim($_POST['city_municipality'] ?? '');
    $barangay       = trim($_POST['barangay'] ?? '');
    $street_purok   = trim($_POST['street_purok'] ?? '');
    $username       = trim($_POST['username'] ?? '');
    $password       = trim($_POST['password'] ?? '');

    // Validate required fields
    if (
        empty($lastname) || empty($firstname) || empty($sex) || empty($birthdate) || empty($phone) ||
        empty($email) || empty($country) || empty($region) || empty($province) || empty($city) ||
        empty($barangay) || empty($street_purok) || empty($username) || empty($password)
    ) {
        header("Location: auth.html?signup_error=please_fill_in_all_required_fields#signUpContainerModal");
        exit();
    }

    // Validate username
    if (!preg_match('/^[a-zA-Z0-9_-]{3,20}$/', $username)) {
        header("Location: auth.html?signup_error=Username must be 3-20 characters (letters, numbers, _, - only)#signUpContainerModal");
        exit();
    }

    // Validate password
    if (!preg_match('/^(?!.*\s)(?=.*[A-Z])(?=.*\d)[a-zA-Z\d]{8,50}$/', $password)) {
        header("Location: auth.html?signup_error=Password must be 8-50 characters, with at least one uppercase letter and one number#signUpContainerModal");
        exit();
    }

    try {
        // Check if username or email already exists
        $stmt = $conn->prepare("SELECT COUNT(*) FROM clients WHERE username = :username OR email_address = :email");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->fetchColumn() > 0) {
            header("Location: auth.html?signup_error=Username or email already exists#signUpContainerModal");
            exit();
        }

        // Generate a unique client ID: PAL-11-XXXX
        $max_attempts = 10;
        $attempts = 0;

        do {
            $random_number = sprintf("%04d", mt_rand(0, 9999));
            $client_id = "PAL-11-" . $random_number;

            $stmt = $conn->prepare("SELECT COUNT(*) FROM clients WHERE client_id = :client_id");
            $stmt->bindParam(':client_id', $client_id);
            $stmt->execute();

            $exists = $stmt->fetchColumn();
            $attempts++;

            if ($attempts >= $max_attempts) {
                header("Location: auth.html?signup_error=Unable to generate a unique client ID. Please try again later.#signUpContainerModal");
                exit();
            }
        } while ($exists > 0);

        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert new client into database
        $stmt = $conn->prepare("
            INSERT INTO clients (
                client_id, lastname, firstname, middlename, sex, birthdate, phone_number, 
                email_address, country, region, province, city, barangay, street_purok, 
                username, password
            ) VALUES (
                :client_id, :lastname, :firstname, :middlename, :sex, :birthdate, :phone, 
                :email, :country, :region, :province, :city, :barangay, :street_purok, 
                :username, :password
            )
        ");

        $stmt->bindParam(':client_id', $client_id);
        $stmt->bindParam(':lastname', $lastname);
        $stmt->bindParam(':firstname', $firstname);
        $stmt->bindParam(':middlename', $middlename);
        $stmt->bindParam(':sex', $sex);
        $stmt->bindParam(':birthdate', $birthdate);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':country', $country);
        $stmt->bindParam(':region', $region);
        $stmt->bindParam(':province', $province);
        $stmt->bindParam(':city', $city);
        $stmt->bindParam(':barangay', $barangay);
        $stmt->bindParam(':street_purok', $street_purok);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $hashed_password);

        $stmt->execute();

        header("Location: auth.php?signup_success=Registration successful! Please sign in");
        exit();

    } catch (PDOException $e) {
        header("Location: auth.php?signup_error=Database error: " . urlencode($e->getMessage()) . "#signUpContainerModal");
        exit();
    }
}
?>