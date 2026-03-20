<?php
session_start();
include "concecta.php"; 
if(isset($_SESSION["userLogado"])){
    $nifCondutor = $_SESSION['nif']; // Supõe-se que está autenticado

    $query = $pdo->prepare("SELECT N.*, U.nome
                            FROM Notificacao N
                            JOIN User U ON N.nifPassageiro = U.nif
                            WHERE N.nifCondutor = ? AND N.dataHora >= NOW()
                            ORDER BY N.dataHora DESC");
    $query->execute([$nifCondutor]);

    $notificacoes = $query->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($notificacoes);
}
?>