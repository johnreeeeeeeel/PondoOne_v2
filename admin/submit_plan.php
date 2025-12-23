<?php
header('Content-Type: application/json');

require_once '../db_connect.php';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Retrieve raw POST data
    $planName = filter_input(INPUT_POST, 'planName', FILTER_SANITIZE_STRING);
    $contributionAmount = filter_input(INPUT_POST, 'contributionAmount', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $numberOfSlots = filter_input(INPUT_POST, 'numberOfSlots', FILTER_SANITIZE_NUMBER_INT);
    $contributionFrequency = filter_input(INPUT_POST, 'contributionFrequency', FILTER_SANITIZE_STRING);
    $rawContributionDates = $_POST['contributionDates'] ?? '';
    $rawPayoutDates = $_POST['payoutDates'] ?? '';
    $payoutAmount = filter_input(INPUT_POST, 'payoutAmount', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);
    $rulesAndRegulations = filter_input(INPUT_POST, 'rulesAndRegulations', FILTER_SANITIZE_STRING);

    // Log raw data for debugging
    error_log('Raw contributionDates: ' . $rawContributionDates);
    error_log('Raw payoutDates: ' . $rawPayoutDates);

    // Decode JSON dates
    $contributionDates = json_decode($rawContributionDates, true);
    $payoutDates = json_decode($rawPayoutDates, true);

    // Log decoded data
    error_log('Decoded contributionDates: ' . print_r($contributionDates, true));
    error_log('Decoded payoutDates: ' . print_r($payoutDates, true));

    // Check JSON decoding errors
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('Invalid JSON format for dates: ' . json_last_error_msg());
    }

    // Function to add ordinal suffix (1st, 2nd, 3rd, etc.)
    function addOrdinalSuffix($number)
    {
        $suffixes = ['th', 'st', 'nd', 'rd'];
        $lastDigit = $number % 10;
        $lastTwoDigits = $number % 100;
        if ($lastTwoDigits >= 11 && $lastTwoDigits <= 13) {
            return $number . 'th';
        }
        return $number . ($suffixes[$lastDigit] ?? 'th');
    }

    // Transform dates to include ordinal indicators as keys
    $formattedContributionDates = [];
    $formattedPayoutDates = [];
    $prevDate = null;
    foreach ($contributionDates as $index => $date) {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !strtotime($date)) {
            throw new Exception('Invalid contribution date format: ' . $date);
        }
        $currentDate = new DateTime($date);
        if ($prevDate && $currentDate <= $prevDate) {
            throw new Exception('Contribution dates must be in ascending order');
        }
        $prevDate = $currentDate;
        $formattedContributionDates[] = addOrdinalSuffix($index + 1) . ': ' . $date;
    }
    $prevDate = null;
    foreach ($payoutDates as $index => $date) {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !strtotime($date)) {
            throw new Exception('Invalid payout date format: ' . $date);
        }
        $currentDate = new DateTime($date);
        if ($prevDate && $currentDate <= $prevDate) {
            throw new Exception('Payout dates must be in ascending order');
        }
        $prevDate = $currentDate;
        $formattedPayoutDates[] = addOrdinalSuffix($index + 1) . ': ' . $date;
    }

    // Generate unique plan_id in the format PAL-22-XXXX
    $maxAttempts = 10;
    $attempt = 0;
    do {
        $randomNum = mt_rand(1000, 9999); // Random 4-digit number
        $planId = sprintf("PAL-22-%04d", $randomNum);

        // Check if plan_id already exists
        $checkStmt = $conn->prepare("SELECT COUNT(*) FROM plan WHERE plan_id = :plan_id");
        $checkStmt->execute([':plan_id' => $planId]);
        $exists = $checkStmt->fetchColumn() > 0;

        $attempt++;
        if ($attempt >= $maxAttempts) {
            throw new Exception('Unable to generate a unique plan ID after multiple attempts');
        }
    } while ($exists);

    // Prepare and execute the insert query
    $stmt = $conn->prepare("
        INSERT INTO plan (
            plan_id, plan_name, contribution_amount, number_of_slots, contribution_frequency,
            contribution_schedules, payout_schedules, payout_amount, message, rules_and_regulations
        ) VALUES (:plan_id, :plan_name, :contribution_amount, :number_of_slots, :contribution_frequency,
                 :contribution_schedules, :payout_schedules, :payout_amount, :message, :rules_and_regulations)
    ");

    $stmt->execute([
        ':plan_id' => $planId,
        ':plan_name' => $planName,
        ':contribution_amount' => $contributionAmount,
        ':number_of_slots' => $numberOfSlots,
        ':contribution_frequency' => $contributionFrequency,
        ':contribution_schedules' => json_encode($formattedContributionDates),
        ':payout_schedules' => json_encode($formattedPayoutDates),
        ':payout_amount' => $payoutAmount,
        ':message' => $message,
        ':rules_and_regulations' => $rulesAndRegulations
    ]);

    echo json_encode(['success' => true, 'plan_id' => $planId]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}