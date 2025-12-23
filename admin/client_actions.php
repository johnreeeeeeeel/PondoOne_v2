<?php
require_once '../db_connect.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = trim($_POST['action'] ?? '');
    $client_id = trim($_POST['client_id'] ?? '');

    if (empty($client_id)) {
        echo json_encode(['error' => 'Invalid client ID']);
        exit();
    }

    try {
        if ($action === 'view') {
            $stmt = $conn->prepare("
                SELECT client_id, lastname, firstname, middlename, sex, birthdate, phone_number,
                       email_address, country, region, province, city, barangay, street_purok, username
                FROM clients 
                WHERE client_id = :client_id
            ");
            $stmt->bindParam(':client_id', $client_id);
            $stmt->execute();
            
            $client = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($client) {
                echo json_encode($client);
            } else {
                echo json_encode(['error' => 'Client not found']);
            }
        } elseif ($action === 'delete') {
            $stmt = $conn->prepare("DELETE FROM clients WHERE client_id = :client_id");
            $stmt->bindParam(':client_id', $client_id);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                echo json_encode(['success' => 'Client deleted successfully']);
            } else {
                echo json_encode(['error' => 'Client not found']);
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