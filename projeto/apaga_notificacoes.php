<?php
session_start();
header('Content-Type: application/json');
include 'conecta.php';

if (!isset($_SESSION['nif'])) {
    echo json_encode(['error' => 'Utilizador não autenticado']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['ids']) || !is_array($input['ids'])) {
    echo json_encode(['error' => 'IDs inválidos']);
    exit;
}

$ids = $input['ids'];

if (empty($ids)) {
    echo json_encode(['success' => false, 'message' => 'Nenhum ID recebido']);
    exit;
}

$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $conn->prepare("DELETE FROM Notificacao WHERE id IN ($placeholders)");
$types = str_repeat('i', count($ids));
$stmt->bind_param($types, ...$ids);
$stmt->execute();

echo json_encode(['success' => true, 'apagados' => $stmt->affected_rows]);

$stmt->close();
$conn->close();
?>
