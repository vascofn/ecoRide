<?php
ini_set('display_errors',1);
ini_set('display_startup_erros',1);
error_reporting(E_ALL);
session_start();
if(isset($_SESSION["userLogado"])){
  $userLogado = $_SESSION["userLogado"];
  $email = $userLogado["Email"]; 
  $tipo = $userLogado["Tipo"];

  include "conecta.php";
  include "notificacoes_layout.php";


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
  }

  $stmtAvaliacao = $conn->prepare("SELECT AVG(avaliacao) as media, COUNT(avaliacao) as total FROM Reserva
  WHERE idViagem IN (SELECT id FROM Viagem WHERE nifCondutor = ?)");

  if($stmtAvaliacao){
    $stmtAvaliacao->bind_param("i", $nif);
    $stmtAvaliacao->execute();
    $resultado2 = $stmtAvaliacao->get_result();
    
    if($resultado2->num_rows > 0){
      $avalData = $resultado2->fetch_assoc();
      $avaliacao = round($avalData['media'], 1) ?? 0;
      $nAvaliacoes = $avalData['total'] ?? 0;
    } else {
      $avaliacao = 0;
      $nAvaliacoes = 0;
    }
  } else {
    $avaliacao = 0;
    $nAvaliacoes = 0;
  }

} else {
  header("Location: login.php");
  exit();
}?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
        <link rel="stylesheet" href="styles/menu.css">
        <link rel="stylesheet" href="styles/login.css"> 
        <title>Perfil - <?php echo htmlspecialchars($tipo)?></title>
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
    </header>
    <main class="container-fluid px-0">
      <div class="container mt-n5">
        <div>
          <?php
          if($tipo == "Passageiro"){
            $stmtReserva = $conn->prepare("SELECT * FROM Reserva WHERE nifPassageiro = ?");
            $stmtReserva->bind_param("i", $nif);
            $stmtReserva->execute();
            $resultadoReserva = $stmtReserva->get_result();

            if($resultadoReserva->num_rows > 0){ ?>
              <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-success text-white border-0 d-flex justify-content-between align-items-center">
                  <h4 class="mb-0">As minhas viagens</h4>
                </div>
                <div class="overflow-auto px-3 py-2" style="max-height: 80vh;">
                <?php
                while($reserva = $resultadoReserva->fetch_assoc()){
                  $idViagem = $reserva["idViagem"];
                  $stmtViagem = $conn->prepare("SELECT * FROM Viagem WHERE id = ?");
                  $stmtViagem->bind_param("i", $idViagem);
                  $stmtViagem->execute();
                  $resultadoViagem = $stmtViagem->get_result();
                  
                  if ($resultadoViagem->num_rows > 0) {
                    $viagemData = $resultadoViagem->fetch_assoc();
                  } 
                  
                  $dataHoraPartida = new DateTime($viagemData['dataHora']);
                  
                  ?>

                  <div class="card-body">
                    <div class="list-group">
                      <a href="viagem.php?id=<?php echo htmlspecialchars($idViagem)?>" class="list-group-item list-group-item-action border-0">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="mb-1"><?php echo htmlspecialchars($viagemData["localidadeOrigem"]) ?> - <?php echo htmlspecialchars($viagemData["localidadeDestino"]) ?></h6>
                                <?php 
                                if($reserva['nLugares'] > 1 or $reserva['nLugares'] == 0){ ?>
                                  <small class="text-muted"><?php echo htmlspecialchars($dataHoraPartida->format('d M Y · H:i')) ?> · <?php echo htmlspecialchars($reserva["nLugares"]) ?> lugares</small>
                                <?php } else { ?>
                                  <small class="text-muted"><?php echo htmlspecialchars($dataHoraPartida->format('d M Y · H:i')) ?> · <?php echo htmlspecialchars($reserva["nLugares"]) ?> lugar</small>
                                <?php } ?>
                                
                            </div>
                            <div class="text-end">
                                <?php
                                $dataHoraAtual = new DateTime();
                                if($dataHoraAtual >= $dataHoraPartida) { 
                                  if($reserva["avaliacao"] == ""){ ?>
                                    <h6 class="mb-1 text-warning"><?php echo htmlspecialchars($viagemData["preco"]) ?>€</h6>
                                    <span class="badge bg-warning bg-opacity-10 text-warning">Por avaliar</span>
                                  <?php } else {?>
                                  <h6 class="mb-1 text-success"><?php echo htmlspecialchars($viagemData["preco"]) ?>€</h6>
                                  <span class="badge bg-success bg-opacity-10 text-success">Concluída</span>
                                <?php } 
                                } else { ?>
                                  <h6 class="mb-1 text-danger"><?php echo htmlspecialchars($viagemData["preco"]) ?>€</h6>
                                  <span class="badge bg-danger bg-opacity-10 text-danger">Por começar</span>              
                                <?php } ?>
                            </div>
                        </div>
                      </a>
                      <?php if($dataHoraAtual >= $dataHoraPartida && $reserva["avaliacao"] == "") { ?>
                      <div class="mt-2 evaluation-area" style="display: none;">
                        <hr>
                        <h6>Avaliar Condutor</h6>
                        <h6>Adicionar comentário</h6>
                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST">
                          <input type="hidden" id="idViagem" name="idViagem" value="<?php echo htmlspecialchars($idViagem) ?>">
                          
                          <div class="mb-2">
                            <div class="rating">
                              <?php for($i=1; $i<=5; $i++): ?>
                                <input type="radio" id="<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>">
                                <label for="<?php echo $i; ?>"><?php echo $i; ?><i class="fas fa-star text-warning me-1"></i></label>
                              <?php endfor; ?>
                            </div>
                          </div>

                       <h6>Adicionar comentário</h6>
                        <div class="mb-2">
                          <div class="comment">
                            <textarea name="comentario" class="form-control" rows="3" placeholder="Escreve o teu comentário aqui..."></textarea>
                          </div>
                        </div>


                          
                          <button type="submit" id="avaliarBtn" name="avaliarBtn" class="btn btn-sm btn-success w-100">Enviar Avaliação</button>
                        </form>
                      </div>



                      <button class="btn btn-sm btn-outline-secondary mt-2 toggle-evaluation">
                        <i class="fas fa-comment-alt"></i> Avaliar Condutor
                      </button>
                      <?php
                        if ($_SERVER["REQUEST_METHOD"] == "POST") {
                          if (isset($_POST["avaliarBtn"])) { 
                            if (isset($_POST["rating"]) && isset($_POST["comentario"])) {
                              $rating = $_POST["rating"];
                              $comentario = $_POST["comentario"];

                              $stmtAvaliacao = $conn->prepare("UPDATE Reserva SET avaliacao = ?, comentario = ? WHERE idViagem = ?");
                              $stmtAvaliacao->bind_param("isi", $rating, $comentario, $idViagem);
                              $stmtAvaliacao->execute();
                              ?>
                            <script>window.location.reload(true);</script>
                            <?php 
                            }
                          }
                        }
                      } ?>
                    </div>
                  </div>
                <?php }
            } else {
              echo "<div id='noResultsMessage' class='alert alert-info mt-3'>Nenhuma viagem encontrada</div>";
            }
          } ?>
      </div> 
    </div> 

    <div class="container mt-n5">
      <div>
      <?php 
        if($tipo == "Condutor"){
          $stmtViagem = $conn->prepare("SELECT * FROM Viagem WHERE nifCondutor = ?
                                        AND id IN (SELECT idViagem FROM Reserva)");
          $stmtViagem->bind_param("i", $nif);
          $stmtViagem->execute();
          $resultadoViagem = $stmtViagem->get_result();

          if($resultadoViagem->num_rows > 0){ ?>
            <div class="card shadow-sm border-0 mb-4">
              <div class="card-header bg-success text-white border-0 d-flex justify-content-between align-items-center">
                <h4 class="mb-0">As minhas reservas</h4>
              </div>
              <div class="overflow-auto px-3 py-2" style="max-height: 80vh;">
              <?php
              while($viagem = $resultadoViagem->fetch_assoc()){
                $idViagem = $viagem["id"];
                $stmtReserva = $conn->prepare("SELECT * FROM Reserva WHERE idViagem = ?");
                $stmtReserva->bind_param("i", $idViagem);
                $stmtReserva->execute();
                $resultadoReserva = $stmtReserva->get_result();

                if ($resultadoReserva->num_rows > 0) {
                  while($viagemReserva = $resultadoReserva->fetch_assoc()){
                    $stmtUser = $conn->prepare("SELECT * FROM User WHERE nif = ? and tipo = 'Passageiro'");
                    $stmtUser->bind_param("i", $viagemReserva["nifPassageiro"]);
                    $stmtUser->execute();
                    $resultadoUser = $stmtUser->get_result();

                    if($resultadoUser->num_rows > 0){
                      $passageiroData = $resultadoUser->fetch_assoc();
                    }

                    $dataHoraPartida = new DateTime($viagem['dataHora']); ?>
                    <div class="card-body">
                      <div class="list-group">
                        <a href="viagem.php?id=<?php echo htmlspecialchars($idViagem)?>" class="list-group-item list-group-item-action border-0">
                          <div class="d-flex justify-content-between">
                              <div>
                                  <h6 class="mb-1"><?php echo htmlspecialchars($viagem["localidadeOrigem"]) ?> - <?php echo htmlspecialchars($viagem["localidadeDestino"]) ?></h6>
                                  <?php 
                                  // é aqui
                                  if($viagemReserva['nLugares'] > 1 or $viagemReserva['nLugares'] == 0){ ?> 
                                    <small class="text-muted"><?php echo htmlspecialchars($dataHoraPartida->format('d M Y · H:i')) ?> · <?php echo htmlspecialchars($viagemReserva["nLugares"]) ?> lugares</small>
                                  <?php } else { ?>
                                    <small class="text-muted"><?php echo htmlspecialchars($dataHoraPartida->format('d M Y · H:i')) ?> · <?php echo htmlspecialchars($viagemReserva["nLugares"]) ?> lugar</small>
                                  <?php } ?>
                                  
                              </div>
                              <div class="text-end">
                                  <?php
                                  $dataHoraAtual = new DateTime();
                                  if($dataHoraAtual >= $dataHoraPartida) { 
                                    if($viagemReserva["avaliacao"] == ""){ ?>
                                      <h6 class="mb-1 text-warning"><?php echo htmlspecialchars($viagem["preco"]) ?>€</h6>
                                      <span class="badge bg-warning bg-opacity-10 text-warning">Por avaliar</span>
                                    <?php } else {?>
                                    <h6 class="mb-1 text-success"><?php echo htmlspecialchars($viagem["preco"]) ?>€</h6>
                                    <span class="badge bg-success bg-opacity-10 text-success">Concluída</span>
                                  <?php } 
                                  } else { ?>
                                    <h6 class="mb-1 text-danger"><?php echo htmlspecialchars($viagem["preco"]) ?>€</h6>
                                    <span class="badge bg-danger bg-opacity-10 text-danger">Por começar</span>              
                                  <?php } ?>
                              </div>
                          </div>
                        </a>
                        <div class="card-body border-bottom">
                          <div class="d-flex align-items-center mb-2">
                            <img src="../projeto/imagens/FotosDePerfil/<?php echo htmlspecialchars($passageiroData['fotoPerfil']) ?>" 
                            class="rounded-circle me-3" width="60" height="60" alt="Foto do passageiro">
                            <div>
                              <h6 class="mb-1"><?php echo htmlspecialchars($passageiroData['nome']) ?></h6>
                              <div class="d-flex">
                                <a href="tel:<?php echo htmlspecialchars($passageiroData['nTelefone']) ?>" class="btn btn-sm btn-outline-success me-2">
                                    <i class="fas fa-phone me-1"></i> Contactar
                                </a>
                                <a href="mailto:<?php echo htmlspecialchars($passageiroData['email']) ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-envelope me-1"></i> Email
                                </a>
                                <a href="chat.php" class="btn btn-sm btn-info ms-2">
                                  <i class="fas fa-comment-dots me-1"></i> Chat
                                </a>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  <?php }
                } 
              }
          } else {
            echo "<div id='noResultsMessage' class='alert alert-info mt-3'>Nenhuma viagem encontrada</div>";
          }
        } ?>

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
    <script src="scripts/update.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    </body>
</html>
