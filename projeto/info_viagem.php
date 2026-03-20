<?php
header('Content-Type: application/json');
include 'conecta.php';

function getInfoViagem($conn, $id_viagem) {
    $info = [];

    $stmt = $conn->prepare("
        SELECT V.id, V.preco, V.ruaOrigem, V.numeroOrigem, V.localidadeOrigem,
               V.ruaDestino, V.numeroDestino, V.localidadeDestino, V.dataHora,
               U.nome AS nomeCondutor
        FROM Viagem V
        JOIN Condutor C ON C.nifCondutor = V.nifCondutor
        JOIN User U ON U.nif = C.nifCondutor
        WHERE V.id = ?
    ");
    $stmt->bind_param("i", $id_viagem);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($viagem = $result->fetch_assoc()) {
        $info['id'] = $viagem['id'];
        $info['preco'] = $viagem['preco'];
        $info['dataHora'] = $viagem['dataHora'];
        $info['origem'] = $viagem['ruaOrigem'] . ", " . $viagem['numeroOrigem'] . " - " . $viagem['localidadeOrigem'];
        $info['destino'] = $viagem['ruaDestino'] . ", " . $viagem['numeroDestino'] . " - " . $viagem['localidadeDestino'];
        $info['condutor'] = $viagem['nomeCondutor'];
    } else {
        return ['erro' => 'Viagem não encontrada.'];
    }

    $stmt->close();

    $stmt = $conn->prepare("
        SELECT U.nome
        FROM Reserva R
        JOIN User U ON R.nifPassageiro = U.nif
        WHERE R.idViagem = ?
        GROUP BY R.nifPassageiro
    ");
    $stmt->bind_param("i", $id_viagem);
    $stmt->execute();
    $result = $stmt->get_result();

    $passageiros = [];
    while ($row = $result->fetch_assoc()) {
        $passageiros[] = $row['nome'];
    }

    $info['passageiros'] = $passageiros;

    $stmt->close();
    return $info;
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    echo json_encode(getInfoViagem($conn, $id));
} else {
    echo json_encode(['erro' => 'ID inválido']);
}
?>
