<?php
require_once '../db_connect.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = trim($_POST['action'] ?? '');
    $plan_id = trim($_POST['plan_id'] ?? '');

    if (empty($plan_id)) {
        echo json_encode(['error' => 'Invalid plan ID']);
        exit();
    }

    try {
        if ($action === 'view') {
            $stmt = $conn->prepare("
                SELECT plan_id, plan_name, contribution_amount, number_of_slots, contribution_frequency,
                       contribution_schedules, payout_schedules, payout_amount, message, rules_and_regulations
                FROM plan 
                WHERE plan_id = :plan_id
            ");
            $stmt->bindParam(':plan_id', $plan_id);
            $stmt->execute();
            
            $plan = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($plan) {
                // Validate JSON fields
                $contribution_schedules = $plan['contribution_schedules'];
                $payout_schedules = $plan['payout_schedules'];
                
                // Ensure contribution_schedules is valid JSON
                if (!empty($contribution_schedules) && !json_decode($contribution_schedules)) {
                    $plan['contribution_schedules'] = '[]'; // Fallback to empty array
                }
                // Ensure payout_schedules is valid JSON
                if (!empty($payout_schedules) && !json_decode($payout_schedules)) {
                    $plan['payout_schedules'] = '[]'; // Fallback to empty array
                }
                
                echo json_encode($plan);
            } else {
                echo json_encode(['error' => 'Plan not found']);
            }
        } elseif ($action === 'delete') {
            $stmt = $conn->prepare("DELETE FROM plan WHERE plan_id = :plan_id");
            $stmt->bindParam(':plan_id', $plan_id);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                echo json_encode(['success' => 'Plan deleted successfully']);
            } else {
                echo json_encode(['error' => 'Plan not found']);
            }
        } else {
            echo json_encode(['error' => 'Invalid action']);
        }
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['error' => 'Invalid request method']);
}
?>