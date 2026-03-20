<?php
session_start();
header('Content-Type: application/json');
include 'conecta.php';

if (!isset($_SESSION['nif']) || !isset($_SESSION['tipo'])) {
    echo json_encode(['error' => 'Utilizador não autenticado']);
    exit;
}

$nif = $_SESSION['nif'];
$tipo = $_SESSION['tipo'];

if ($tipo == "Condutor") {
    $sql = "SELECT N.id, U.nome, V.ruaOrigem, V.localidadeOrigem, V.ruaDestino, V.localidadeDestino, N.dataHora, N.updated
            FROM Notificacao N
            JOIN Viagem V ON N.idViagem = V.id
            JOIN User U ON N.nifPassageiro = U.nif
            WHERE N.nifCondutor = ? AND N.updated = 0
            ORDER BY N.dataHora DESC
            LIMIT 5";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $nif);
} else if ($tipo == "Passageiro") {
    $sql = "SELECT N.id, U.nome, V.ruaOrigem, V.localidadeOrigem, V.ruaDestino, V.localidadeDestino, N.dataHora, N.updated
            FROM Notificacao N
            JOIN Viagem V ON N.idViagem = V.id
            JOIN User U ON N.nifCondutor = U.nif
            WHERE N.nifPassageiro = ? AND N.updated = 1
            ORDER BY N.dataHora DESC
            LIMIT 5";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $nif);
} else {
    echo json_encode([]);
    exit;
}

$stmt->execute();
$result = $stmt->get_result();

$notificacoes = [];
while ($row = $result->fetch_assoc()) {
    $notificacoes[] = $row;
}

echo json_encode($notificacoes);
$stmt->close();
$conn->close();
?>