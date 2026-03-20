<?php
ini_set('display_errors',1);
ini_set('display_startup_errors',1);
error_reporting(E_ALL);
session_start();
setlocale(LC_TIME, 'pt_PT', 'pt_PT.UTF-8', 'pt_PT.UTF-8', 'portuguese'); #stackoverflow
date_default_timezone_set('Europe/Lisbon');

if(isset($_SESSION["userLogado"])){
    $userLogado = $_SESSION["userLogado"];
    $email = $userLogado["Email"]; 
    $tipo = $userLogado["Tipo"];

    include "conecta.php";

    $stmt = $conn->prepare("SELECT nome, nif, nTelefone, passwd, fotoPerfil FROM User WHERE email = ? AND tipo = ?");
    $stmt->bind_param("ss", $email, $tipo);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $linhas = $resultado->num_rows;

    if ($linhas > 0) {
        $userData = $resultado->fetch_assoc();
        $nome = $userData['nome'];
        $telefone = $userData['nTelefone'];
        $foto = $userData['fotoPerfil'];
        $nif = $userData['nif'];
        $passwordInicial = $userData['passwd'];
        $contactoSelecionado = $_POST['contactoSelecionado'] ?? $_GET['contactoSelecionado']  ??  null;
        $viagemSelecionada =  $_POST['viagemSelecionada'] ?? $_GET['viagemSelecionada']  ?? null;
    } else {
        if(isset($_GET['acao'])){
            header('Content-Type: application/json');
            echo json_encode(['sucesso' => false, 'erro' => 'Utilizador não encontrado']);
            exit();
        } else {
            header("Location: registo.php");
            exit();
        }
    }

    $nomeContacto = "Contacto";
    if ($contactoSelecionado) {
        $stmtNomeContacto = $conn->prepare("SELECT nome FROM User WHERE nif = ?");
        $stmtNomeContacto->bind_param("i", $contactoSelecionado);
        $stmtNomeContacto->execute();
        $resNomeContacto = $stmtNomeContacto->get_result();
        if($resNomeContacto->num_rows > 0) {
            $nomeContacto = $resNomeContacto->fetch_assoc()['nome'];
        }
    }

    if(isset($_GET['acao'])){
        header('Content-Type: application/json');

        $acao = $_GET['acao'];

        switch ($acao) {
            case 'getConversas':
                $conversas = [];
                if($tipo && $tipo == "Passageiro"){
                    $stmt2 = $conn->prepare("SELECT DISTINCT v.nifCondutor FROM Reserva r, Viagem v WHERE r.nifPassageiro = ? AND v.id = r.idViagem");
                } else if ($tipo && $tipo == "Condutor") {
                    $stmt2 = $conn->prepare("SELECT DISTINCT r.nifPassageiro FROM Reserva r, Viagem v WHERE v.nifCondutor = ? AND v.id = r.idViagem");
                }
                if($stmt2){
                  $stmt2->bind_param("i", $nif);
                  $stmt2->execute();
                  $resultado2 = $stmt2->get_result();
                  while($utilizadoresDoChat = $resultado2->fetch_assoc()){
                      $nifAProcurar = 0;
                      if($tipo && $tipo == "Passageiro"){
                          $nifAProcurar = $utilizadoresDoChat['nifCondutor'];

                          $stmtNaoLidas = $conn->prepare("SELECT COUNT(*) AS naoLidas FROM Chat WHERE nifPassageiro = ? AND nifCondutor = ? AND nifAutor = ? AND vista = 0");
                          $stmtNaoLidas->bind_param("iii", $nif, $nifAProcurar, $nifAProcurar);
                      } else if ($tipo && $tipo == "Condutor") {
                          $nifAProcurar = $utilizadoresDoChat['nifPassageiro'];

                          $stmtNaoLidas = $conn->prepare("SELECT COUNT(*) AS naoLidas FROM Chat WHERE nifPassageiro = ? AND nifCondutor = ? AND nifAutor = ? AND vista = 0");
                          $stmtNaoLidas->bind_param("iii", $nifAProcurar, $nif, $nifAProcurar);
                      }

                      $stmtNaoLidas->execute();
                      $resNaoLidas = $stmtNaoLidas->get_result()->fetch_assoc();
                      $naoLidas = $resNaoLidas['naoLidas'];
                      
                      $stmt3 = $conn->prepare("SELECT nome FROM User WHERE nif = ?");
                      $stmt3->bind_param("i", $nifAProcurar);
                      $stmt3->execute();
                      $resultado3 = $stmt3->get_result();
                      $nomeAMostrar = $resultado3->fetch_assoc();
                      if($resultado3->num_rows > 0){ 
                              $conversas[] = [
                                  'nifContacto' => $nifAProcurar,
                                  'nomeContacto' => $nomeAMostrar['nome'],
                                  'vista' => $naoLidas
                              ];
                      }  
                      $stmtNaoLidas->close(); 
                      $stmt3->close();
                  } 
                  $stmt2->close();
                }
                echo json_encode(['sucesso' => true, 'conversas' => $conversas]);  
                exit();

            case 'getMensagens':
                if(!$contactoSelecionado || !$viagemSelecionada){
                    echo json_encode(['sucesso' => false, 'erro' => 'Parâmetros em falta']);
                    exit();
                }

                $mensagens = [];
                $stmtMensagens = null;
                $stmtViewMsg = null;

                if ($tipo == "Passageiro") {
                    $stmtMensagens = $conn->prepare("SELECT mensagem, dataHora, nifAutor, vista FROM Chat WHERE nifPassageiro = ? AND nifCondutor = ? AND idViagem = ? ORDER BY dataHora");
                    $stmtMensagens->bind_param("iii", $nif, $contactoSelecionado, $viagemSelecionada);
                    
                    #Se for passageiro, muda a visualização da mensagem enviada por um condutor para vista
                    $stmtViewMsg = $conn->prepare("UPDATE Chat SET vista = 1 WHERE nifPassageiro = ? AND nifCondutor = ? AND nifAutor = ? AND idViagem = ? AND vista = 0");
                    $stmtViewMsg->bind_param("iiii", $nif, $contactoSelecionado, $contactoSelecionado, $viagemSelecionada);
                } else if ($tipo == "Condutor") {
                    $stmtMensagens = $conn->prepare("SELECT mensagem, dataHora, nifAutor, vista FROM Chat WHERE nifPassageiro = ? AND nifCondutor = ? AND idViagem = ? ORDER BY dataHora");
                    $stmtMensagens->bind_param("iii", $contactoSelecionado, $nif, $viagemSelecionada);

                    #Se for condutor, muda a visualização da mensagem enviada por um passageiro para vista
                    $stmtViewMsg = $conn->prepare("UPDATE Chat SET vista = 1 WHERE nifPassageiro = ? AND nifCondutor = ? AND nifAutor = ? AND idViagem = ? AND vista = 0");
                    $stmtViewMsg->bind_param("iiii", $contactoSelecionado, $nif, $contactoSelecionado, $viagemSelecionada);
                }
                
                if($stmtMensagens && $stmtViewMsg){
                    $stmtViewMsg->execute();
                    $stmtMensagens->execute();
                    $resultadoMensagens = $stmtMensagens->get_result();

                    while($mensagem = $resultadoMensagens->fetch_assoc()){
                        $mensagens[] = $mensagem;
                    }
                }

                $conn->close();
                echo json_encode(['sucesso' => true, 'mensagens' => $mensagens]);
                exit();
            
            case 'enviaMensagens':
                $mensagemAEnviar = $_POST['messageInput'] ?? $_GET["messageInput"];

                if(empty($mensagemAEnviar) || !$contactoSelecionado || !$viagemSelecionada){
                    echo json_encode(['sucesso' => false, 'erro' => 'Parâmetros em falta']);
                    exit();
                }

                $horaDeEnvio = new DateTime();
                $horaSubmetida = $horaDeEnvio->format("Y-m-d H:i:s");

                $stmtNewMensagem = $conn->prepare("INSERT INTO Chat (idViagem, nifPassageiro, nifCondutor, mensagem, dataHora, nifAutor) VALUES (?, ?, ?, ?, ?, ?)");

                if($tipo == "Passageiro"){
                    $stmtNewMensagem->bind_param("iiissi", $viagemSelecionada, $nif, $contactoSelecionado, $mensagemAEnviar, $horaSubmetida, $nif);
                } else if ($tipo == "Condutor"){
                    $stmtNewMensagem->bind_param("iiissi", $viagemSelecionada, $contactoSelecionado, $nif, $mensagemAEnviar, $horaSubmetida, $nif);
                }

                if($stmtNewMensagem->execute()){
                    echo json_encode(['sucesso' => true]);
                } else {
                    echo json_encode(['sucesso' => false, 'erro' => 'Mensagem não enviada. Tente mais tarde']);
                }

                $stmtNewMensagem->close();
                $conn->close();
                exit();

            case "getViagensPorPessoa":
                if(!$contactoSelecionado){
                    echo json_encode(['sucesso' => false, 'erro' => 'Parâmetros em falta']);   
                    exit();
                }

                $viagens = [];

                $stmt4 = $conn->prepare("SELECT v.id, v.dataHora, v.ruaOrigem, v.localidadeOrigem, v.ruaDestino, v.localidadeDestino FROM Viagem v, Reserva r WHERE  r.idViagem = v.id AND r.nifPassageiro = ? AND v.nifCondutor = ? ORDER BY v.dataHora DESC");
                if($tipo && $tipo == "Passageiro"){
                    $stmt4->bind_param("ii", $nif, $contactoSelecionado);
                } else if ($tipo && $tipo == "Condutor") {
                    $stmt4->bind_param("ii", $contactoSelecionado, $nif);
                }

                if($stmt4){
                    $stmt4->execute();
                    $resultado4 = $stmt4->get_result();
                    while ($resViagem = $resultado4->fetch_assoc()){
                        $viagens[] = $resViagem;
                    }
                }

                echo json_encode(['sucesso' => true, 'viagens' => $viagens]);
                exit();

        }
    }
} else {
    if(isset($_GET['acao'])){
        header('Content-Type: application/json');
        echo json_encode(['sucesso' => false, 'erro' => 'Sessão não iniciada']);
        exit();   
    } else {
        header("Location: login.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="styles/menu.css">
    <link rel="stylesheet" href="styles/chat.css">
    <title>Chat de conversas</title>
  </head>
  <body>
    <header>
      <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">

          <a class="navbar-brand" href="index.php">
            <img src="imagens/logoEcoRide.png" class="img-fluid" alt="Logo">
          </a>

          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>

          <div class="collapse navbar-collapse w-100" id="navbarNav">
            <!-- Versão Tela Grande -->
            <ul class="navbar-nav d-none d-lg-flex mx-auto d-flex justify-content-center w-100">
              <a class="nav-link" href="index.php">
                <li class="nav-item">Início</li>
              </a>
              <a class="nav-link" href="sobrenos.php">
                <li class="nav-item">Sobre Nós</li>
              </a>
              <a class="nav-link" href="contactenos.php">
                <li class="nav-item">Contacte-nos</li>
              </a>
              <?php 
              if(isset($userLogado)){ ?>
              <a class="nav-link" href="update.php">
                  <li class="nav-item">Editar Perfil</li>
                </a>
              <a class="nav-link" href="chat.php">
                <li class="nav-item">Chat</li>
              </a>
              <a class="nav-link logoutBtn" href="logout.php">
                <li class="nav-item">Logout</li>
              </a>
              <?php } ?>
            </ul>

            <?php if(isset($userLogado)){ ?>
              <div id="fotoPerfilGrande" class="d-none d-lg-flex gap-2">
                <a href="perfil.php">
                  <div class="containerDiferente profile-photo">
                    <img src="../projeto/imagens/FotosDePerfil/<?php echo htmlspecialchars($foto) ?>" alt="Profile Photo" class="rounded-circle object-fit-cover profile-photo">
                    <div class="overlay">
                      <div id="textoPequeno" class="text"><?php echo htmlspecialchars($nome) ?></div>
                    </div>
                  </div>
                </a>
              </div>
            <?php } else { ?>
              <div class="d-none d-lg-flex gap-2">
                <a id="loginBtn" href="login.php"><button type="button" class="btn btn-success" >Login</button></a>
                <a id="registoBtn" href="registo.php"><button type="button" class="btn btn-dark" >Registo</button></a>
              </div>
            <?php } ?>

            <!-- Versão Tela Pequena -->
            <?php 
            if(isset($userLogado)){ ?>
              <div id="fotoPerfilPequena" class="d-lg-none py-3">
                <div class="container-fluid">
                  <div class="d-flex justify-content-center align-items-center">
                    <a href="perfil.php" class="d-flex align-items-center text-decoration-none text-dark">
                      <div class="me-3">  
                        <div class="containerDiferente">
                          <img id="fotoPequena" src="../projeto/imagens/FotosDePerfil/<?php echo htmlspecialchars($foto) ?>" alt="Profile Photo" class="rounded-circle object-fit-cover image">
                          <div class="overlay">
                            <div class="text"><?php echo htmlspecialchars($nome) ?></div>
                          </div>
                        </div>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
            <?php } ?>

            <ul class="navbar-nav d-lg-none mx-auto d-flex justify-content-center w-100">
              <a class="nav-link" href="index.php">
                <li class="nav-item">Início</li>
              </a>
              <a class="nav-link" href="sobrenos.php">
                <li class="nav-item">Sobre Nós</li>
              </a>
              <a class="nav-link" href="contactenos.php">
                <li class="nav-item">Contacte-nos</li>
              </a>
              <?php 
              if(isset($userLogado)){ ?>
              <a class="nav-link" href="update.php">
                <li class="nav-item">Editar Perfil</li>
              </a>
              <a class="nav-link" href="chat.php">
                <li class="nav-item">Chat</li>
              </a>
                <a class="nav-link logoutBtn" href="logout.php">
                  <li class="nav-item"><i class="fas fa-sign-out-alt me-1"></i>Logout</li>
                </a>
              <?php } ?>
            </ul>

            <?php 
            if(!(isset($userLogado))){ ?>
              <div class="d-lg-none mt-3 text-center w-100">
                <a href="login.php">
                  <button type="button" class="btn btn-success w-100">Login</button>
                </a>
                <a href="registo.php">
                  <button type="button" class="btn btn-dark w-100 mt-2">Registo</button>
                </a>
              </div>
            <?php } ?>
          </div>
        </div>
      </nav>   
    <input type="hidden" id="tipoUtilizador" value="<?php echo htmlspecialchars($tipo); ?>">
    <input type="hidden" id="nifLogado" value="<?php echo htmlspecialchars($nif); ?>"> 
    </header>
    <main class="bg-light d-flex justify-content-center align-items-center">
        <div class="container-fluid chat-container shadow d-flex p-0">
            <div class="col-4 border-end d-flex flex-column p-0">
                <div class="bg-success text-white p-3">
                    <h6 class="mb-0">Conversas</h6>
                </div>
                <ul class="list-group list-group-flush flex-grow-1 overflow-auto" id="listaDeConversas">
                    <li class="list-group-item">A carregar conversas...</li>
                </ul>
            </div>

            <div class="col-8 d-flex flex-column p-0">
                <div class="bg-light border-bottom p-2">
                    <strong id="nomeDaConversa"><?php echo htmlspecialchars($nomeContacto);?></strong><br>
                    <div id="viagemContainer" class="p-2 border-bottom bg-white">
                        <strong>Selecione a viagem:</strong>
                        <div id="viagemBtns">
                            <p class="text-muted">Selecione um contacto para ver as viagens.</p>
                        </div>
                    </div>
                </div>

                <div class="flex-grow-1 d-flex flex-column gap-2 p-3 chat-body bg-body" id="mensagensContainer">
                    <!-- Selecionar todas as mensagens com o id da pessoa e do nome contactado -->
                    <!-- Apresenta-las por ordem de tempo -->
                </div>

                <form id="messagemFormTag" method="POST" class="border-top p-2">
                    <div class="input-group p-2">
                        <input type="text" class="form-control" id="messageInput" name="messageInput" placeholder="Digite uma mensagem..." required>
                        <input type="hidden" name="contactoSelecionado" value="<?php echo htmlspecialchars($contactoSelecionado); ?>">
                        <input type="hidden" name="viagemSelecionada" value="<?php echo htmlspecialchars($viagemSelecionada); ?>">
                        <button type="submit" id="messsageForm" name="messsageForm" class="btn btn-success">Enviar</button>
                    </div>
                </form>
            </div>
    </main>
    <footer>
        <div id="footer-image">
        <a href="index.php"><img src="imagens/logoEcoRideGreen.png"></a>
        </div>
        <div class="footer-content">
        <div class="footer-section about">
            <h3>Sobre a EcoRide</h3>
            <p>
            A EcoRide é uma plataforma inovadora de partilha de viagens, comprometida com a sustentabilidade e a redução da pegada de carbono. Junte-se a nós para um futuro mais verde!
            </p>
        </div>
        </div>

        <div class="footer-content">
        <div class="footer-section links">
            <h3>Links Úteis</h3>
            <ul>
            <li><a href="index.php">Início</a></li>
            <li><a href="sobrenos.php">Sobre Nós</a></li>
            <li><a href="contactenos.php">Contacte-nos</a></li>
            </ul>
        </div>

        <div class="footer-section contact">
            <h3>Contactos</h3>
            <ul>
            <li><i class="fas fa-map-marker-alt"></i> Campo Grande 016, 1749-016 Lisboa</li>
            <li><i class="fas fa-phone"></i> 21 750 0000</li>
            </ul>
        </div>
        </div>

        <div class="footer-bottom">
        <p>&copy; 2025 EcoRide. Todos os direitos reservados.</p>
        </div>
    </footer>
    <script src="scripts/chat.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    </body>
</html>