<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'db_config.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Разрешены только POST-запросы');
    }

    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $program = trim($_POST['program'] ?? '');

    if ($name === '' || $phone === '' || $program === '') {
        throw new Exception('Заполните все поля');
    }

    $pdo = getDBConnection();
    $stmt = $pdo->prepare("INSERT INTO signup_requests (name, phone, program) VALUES (?, ?, ?)");
    $stmt->execute([$name, $phone, $program]);

    echo json_encode(['success' => true, 'message' => 'Заявка успешно сохранена'], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
?>