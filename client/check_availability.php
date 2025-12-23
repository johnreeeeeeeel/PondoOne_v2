<?php
require_once '../db_connect.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $field = $_POST['field'] ?? '';
        $value = $_POST['value'] ?? '';

        if (!in_array($field, ['username', 'email']) || empty($value)) {
            echo json_encode(['exists' => false, 'error' => 'Invalid input']);
            exit();
        }

        $column = $field === 'username' ? 'username' : 'email_address';
        $stmt = $conn->prepare("SELECT COUNT(*) FROM clients WHERE $column = :value");
        $stmt->bindParam(':value', $value);
        $stmt->execute();

        $exists = $stmt->fetchColumn() > 0;
        echo json_encode(['exists' => $exists]);
    } catch (PDOException $e) {
        echo json_encode(['exists' => false, 'error' => 'Database error']);
    }
} else {
    echo json_encode(['exists' => false, 'error' => 'Invalid request method']);
}
?>