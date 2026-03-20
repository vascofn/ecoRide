<?php 
ini_set('display_errors',1);
ini_set('display_startup_errors',1);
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
  }
  
  $idViagem = $_GET['id'] ?? $_POST['idViagem'] ?? null;

  if($idViagem){
    $stmt = $conn->prepare("SELECT * FROM Viagem WHERE id = ?");
    $stmt->bind_param("i", $idViagem);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if($resultado->num_rows > 0){
        $viagem = $resultado->fetch_assoc();

        //Info do condutor
        $stmt2 = $conn->prepare("SELECT nome, fotoPerfil, nTelefone, email FROM User WHERE nif = ?");
        $stmt2->bind_param("i", $viagem["nifCondutor"]);
        $stmt2->execute();
        $condutor = $stmt2->get_result()->fetch_assoc();
        
        $nomeCondutor = $condutor['nome'];
        $fotoCondutor = $condutor['fotoPerfil'];
        $telefoneCondutor = $condutor['nTelefone'];
        $emailCondutor = $condutor['email'];

        //Info do veículo
        $stmt2 = $conn->prepare("SELECT * FROM Condutor WHERE nifCondutor = ?");
        $stmt2->bind_param("i", $viagem["nifCondutor"]);
        $stmt2->execute();
        $resultado4 = $stmt2->get_result();
        
        if($resultado4->num_rows > 0) {
          $veiculo = $resultado4->fetch_assoc();
          
          if($tipo == "Passageiro"){
            $matriculaVeiculo = $veiculo['matriculaCarro'];
            $marcaVeiculo = $veiculo['marcaCarro'];
            $modeloVeiculo = $veiculo['modeloCarro'];
            $corVeiculo = $veiculo['corCarro'];
          }
        }

        $dataHoraPartida = new DateTime($viagem['dataHora']);
        $stmtAvaliacao = $conn->prepare("SELECT AVG(avaliacao) as media, COUNT(avaliacao) as total FROM Reserva
                                              WHERE idViagem IN (SELECT id FROM Viagem WHERE nifCondutor = ?)");
        $stmt = $conn->prepare("SELECT avaliacao, comentario FROM Reserva WHERE idViagem = ?");
        if($stmt){
            $stmt->bind_param("i", $idViagem);
            $stmt->execute();
            $result = $stmt->get_result();

            $avaliacoes = [];

            while ($row = $result->fetch_assoc()) {
                $avaliacoes[] = [
                    'avaliacao' => $row['avaliacao'],
                    'comentario' => $row['comentario']
                ];
            }

            
          
          }
        if($stmtAvaliacao){
            $stmtAvaliacao->bind_param("i", $viagem["nifCondutor"]);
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
      header("Location: index.php");
    }
  } else {
    header("Location: index.php");
  }

} else {
  header("Location: login.php");
} ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/15.7.1/nouislider.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/15.7.1/nouislider.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>    
    <link rel="stylesheet" href="styles/viagem.css">
    <link rel="stylesheet" href="styles/menu.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title><?php echo htmlspecialchars($viagem["localidadeOrigem"]) ?> → <?php echo htmlspecialchars($viagem["localidadeDestino"]) ?></title>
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
    <main>  
      <?php if($tipo == "Passageiro") { ?>
        <div class="container w-100 mt-4 mb-5">
            <div class="row">
                <div class="col-lg-8">
      <?php } else if ($tipo == "Condutor") { ?>
        <div class="container w-100 mt-4 mb-5">
            <div class="row">
              <div class="col-lg-12">
      <?php }?>
              <div class="card h-100">
                  <div class="card-header bg-success text-white">
                      <h4 class="mb-0"><?php echo htmlspecialchars($viagem['localidadeOrigem']) ?> → <?php echo htmlspecialchars($viagem['localidadeDestino']) ?></h4>
                  </div>
                  <input type="hidden" id="originLat" name="originLat" value="<?php echo htmlspecialchars($viagem['latitudeOrigem']) ?>">
                  <input type="hidden" id="originLng" name="originLng" value="<?php echo htmlspecialchars($viagem['longitudeOrigem']) ?>">
                  <input type="hidden" id="destinationLat" name="destinationLat" value="<?php echo htmlspecialchars($viagem['latitudeDestino']) ?>">
                  <input type="hidden" id="destinationLng" name="destinationLng" value="<?php echo htmlspecialchars($viagem['longitudeDestino']) ?>">
                  <div class="card-body">
                      <div id="mapaViagem" style="height: 300px;" class="mb-4 rounded border"></div>

                      <div class="row d-flex align-items-stretch">
                          <div class="col-md-6">
                              <div class="p-3 bg-light rounded h-100">
                                  <h4><i class="fas fa-map-marker-alt text-danger me-2"></i> Partida</h4>
                                  <p class="ms-4 mb-1">
                                      <?php echo htmlspecialchars($viagem['ruaOrigem']) ?>, nº <?php echo htmlspecialchars($viagem['numeroOrigem']) ?>
                                  </p>
                                  <p class="ms-4 text-muted">
                                      <?php echo htmlspecialchars($viagem['localidadeOrigem']) ?>
                                  </p>
                              </div>
                          </div>

                          <div class="col-md-6">
                              <div class="p-3 bg-light rounded h-100">
                                  <h4><i class="fas fa-flag-checkered text-success me-2"></i> Destino</h4>
                                  <p class="ms-4 mb-1">
                                      <?php echo htmlspecialchars($viagem['ruaDestino']) ?>, nº <?php echo htmlspecialchars($viagem['numeroDestino']) ?>
                                  </p>
                                  <p class="ms-4 text-muted">
                                      <?php echo htmlspecialchars($viagem['localidadeDestino']) ?>
                                  </p>
                              </div>
                          </div>
                        </div>
                      <?php
                        // exibir o bloco de avaliações apenas se o utilizador for condutor e a viagem ja tiver ocorrido
                          if($tipo == "Condutor" && $dataHoraPartida < new DateTime()){
                             
                          echo '
                          <div class="container mt-4">
                            <h4 class="mb-3">📝 Avaliações dos Passageiros</h4>';

                          if (!empty($avaliacoes)) {
                              echo '<div class="list-group">';
                              foreach ($avaliacoes as $entry) {
                                  echo '<div class="list-group-item d-flex align-items-center shadow-sm border rounded-3 p-3 mb-2">';
                                  
                                  echo '<div class="star-rating text-warning fs-5 me-2">';
                                  for ($i = 1; $i <= 5; $i++) {
                                      $iconType = $i <= $entry['avaliacao'] ? 's' : 'r';
                                      echo "<i class=\"fa{$iconType} fa-star\"></i>";
                                  }
                                  echo '</div>';

                                  echo '<span class="badge bg-secondary me-3">' . $entry['avaliacao'] . '/5</span>';

                                  echo '<div class="text-muted fst-italic text-wrap">';
                                  echo !empty($entry['comentario']) 
                                      ? '"' . htmlspecialchars($entry['comentario']) . '"' 
                                      : '<span class="text-body-secondary">Sem comentário.</span>';
                                  echo '</div>';

                                  echo '</div>';
                              }
                              echo '</div>';
                          } else {
                              echo '<div class="alert alert-info" role="alert">
                                      Ainda não há avaliações para esta viagem.
                                    </div>';
                          }

                          echo '</div>';
                            
                          }
                        

                      ?>



                      <div id="horario" class="mt-3 alert alert-info">
                          <div class="d-flex align-items-center">
                              <i class="far fa-calendar-alt fa-2x me-3"></i>
                              
                              <div>
                                  <h5 class="mb-1"><?php echo htmlspecialchars($dataHoraPartida->format('d F Y')) ?></h5>
                                  <p class="mb-0">Hora de partida: <?php echo htmlspecialchars($dataHoraPartida->format('H:i')) ?></p>
                              </div>
                          </div>
                      </div>
                      </div>
                  </div>
              </div>
          </div>
        <?php if($tipo == "Passageiro"){ ?>
          <div class="col-lg-4 d-flex flex-column">
              <div class="card h-50 mb-3">
                  <div class="card-header bg-light">
                      <h4 class="mb-0">Sobre o condutor</h4>
                  </div>
                  <div class="card-body">
                      <div class="d-flex align-items-center mb-3">
                          <img src="../projeto/imagens/FotosDePerfil/<?php echo htmlspecialchars($fotoCondutor) ?>" 
                          class="rounded-circle me-3" width="80" height="80" alt="Foto do condutor">
                          <div>
                              <h4 class="mb-1"><?php echo htmlspecialchars($nomeCondutor) ?></h4>
                              <div class="d-flex align-items-center mb-2">
                                  <i class="fas fa-star text-warning me-1"></i>
                                  <span class="me-2"><?php echo htmlspecialchars($avaliacao) ?></span>
                                  <?php
                                  if($nAvaliacoes > 1){ ?>
                                    <small class="text-muted">(<?php echo htmlspecialchars($nAvaliacoes) ?> avaliações)</small>
                                  <?php } else { ?>
                                    <small class="text-muted">(<?php echo htmlspecialchars($nAvaliacoes) ?> avaliações)</small>
                                  <?php } ?>
                              </div>
                              <div class="d-flex">
                                  <a href="tel:<?php echo htmlspecialchars($telefoneCondutor) ?>" class="btn btn-sm btn-outline-success me-2">
                                      <i class="fas fa-phone me-1"></i> Contactar
                                  </a>
                                  <a href="mailto:<?php echo htmlspecialchars($emailCondutor) ?>" class="btn btn-sm btn-outline-primary">
                                      <i class="fas fa-envelope me-1"></i> Email
                                  </a>
                              </div>
                          </div>
                      </div>

                      <hr>
                      <h5><i class="fas fa-car me-2"></i>Veículo</h5>
                      <div class="row">
                          <div class="col-md-6">
                              <ul class="list-unstyled">
                                  <li class="mb-2"><strong>Marca:</strong> <?php echo htmlspecialchars($marcaVeiculo) ?></li>
                                  <li class="mb-2"><strong>Modelo:</strong> <?php echo htmlspecialchars($modeloVeiculo) ?></li>
                              </ul>
                          </div>

                          <div class="col-md-6">
                              <ul class="list-unstyled">
                                  <li class="mb-2"><strong>Cor:</strong>
                                    <input type="color" class="showColor form-control-color" value="<?php echo htmlspecialchars($corVeiculo)?>" disabled>
                                  </li>
                                  <li class="mb-2"><strong>Lugares disponíveis:</strong> <?php echo htmlspecialchars($viagem['nLugares']) ?></li>
                              </ul>
                          </div>
                      </div>
                  </div>
              </div>
              <div class="card h-50">
                  <div class="card-header bg-light">
                      <h4 class="mb-0">Reservar viagem</h4>
                  </div>
                  <div class="card-body">
                      <div class="d-flex justify-content-between align-items-center mb-3">
                          <h5>Preço por pessoa:</h5>
                          <h4 id="precoPorPessoa" class="text-success"><?php echo htmlspecialchars($viagem['preco']) ?>€</h4>
                      </div>

                      <div class="d-flex justify-content-between align-items-center mb-4">
                          <h5>Vagas disponíveis:</h5>
                          <span id="vagasDisponiveis" class="badge bg-success py-2 px-3"><?php echo htmlspecialchars($viagem['nLugares']) ?></span>
                      </div>
                      <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST">
                          <input type="hidden" name="idViagem" id="idViagem" value="<?php echo htmlspecialchars($idViagem) ?>">
                          <div class="mb-3">
                              <label for="numPassageiros" class="form-label">Número de passageiros</label>
                              <input type="number" class="form-control" id="numPassageiros" name="numPassageiros" value=1 min=1 max=<?php echo htmlspecialchars($viagem['nLugares'])?> required>
                          </div>
                          
                          <?php if($viagem['nLugares'] > 0) { ?>
                            <button type="button" class="btn btn-success w-100 py-2" name="reservarBtn" id="reservarBtn" data-bs-toggle="modal" data-bs-target="#confirmReserva">
                              <i class="fas fa-check-circle me-2"></i> Reservar
                            </button>
                          <?php } else {  ?>
                            <button type="button" class="btn btn-success w-100 py-2" name="reservarBtn" id="reservarBtn" data-bs-toggle="modal" data-bs-target="#confirmReserva" disabled>
                              <i class="fas fa-check-circle me-2"></i> Reservar
                            </button>
                          <?php } ?>
                          

                          <div class="modal fade" id="confirmReserva" tabindex="-1" aria-labelledby="confirmReservaLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title" id="confirmReservaLabel">Tem a certeza?</h5>
                                </div>
                                <div class="modal-body">
                                  Deseja reservar <span id="reservaPassageiros"></span> lugar(es) por <span id="reservaPreco"></span>€ de
                                  <?php echo htmlspecialchars($viagem["localidadeOrigem"]) ?> para <?php echo htmlspecialchars($viagem["localidadeDestino"]) ?>
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Não</button>
                                  <button type="submit" class="btn btn-success" name="confirmarReservaBtn" id="confirmarReservaBtn">Sim</a>
                                </div>
                              </div>
                            </div>
                          </div>
                      </form>
                      <?php 
                      if($_SERVER["REQUEST_METHOD"] == "POST"){
                        if(isset($_POST["confirmarReservaBtn"])){

                          $dataHoraNotificacao = date("Y-m-d H:i:s");
                          $stmtNotificacao = $conn->prepare("INSERT INTO Notificacao(nifCondutor, nifPassageiro, idViagem, dataHora, updated) VALUES (?,?,?,?,0)");
                          $stmtNotificacao->bind_param("iiis", $viagem["nifCondutor"], $nif, $idViagem, $dataHoraNotificacao);
                          $stmtNotificacao->execute();

                          $nLugares = $_POST["numPassageiros"];
                          $precoFinal = $viagem["preco"] * $nLugares;
                          $lugaresRestantes = $viagem["nLugares"] - $nLugares;
                          $idViagem = $_POST['idViagem'];

                          $stmtFinal = $conn->prepare("UPDATE Viagem SET nLugares = ? WHERE id = ?");
                          $stmtFinal->bind_param("ii", $lugaresRestantes, $viagem["id"]);
                          if($stmtFinal->execute()){
                            //Verificar se não quer comprar mais lugares de uma viagem q ja tem info
                            $stmtVerify = $conn->prepare("SELECT * FROM Reserva WHERE nifPassageiro = ? AND idViagem = ?");
                            $stmtVerify->bind_param("ii", $nif, $idViagem);
                            $stmtVerify->execute();
                            $existsOrNot = $stmtVerify->get_result();
                            
                            if($existsOrNot->num_rows > 0){
                              $stmtReserva = $conn->prepare("UPDATE Reserva SET nLugares = nLugares + ? WHERE nifPassageiro = ? AND idViagem = ?");
                              $stmtReserva->bind_param("iii", $nLugares, $nif, $idViagem);
                              if($stmtReserva->execute()){
                                echo '<script> window.location.href = "perfil.php"</script>';
                              } else {
                                echo '
                                <div class="position-fixed top-0 end-0 p-3" style="z-index: 11">
                                  <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                      Ocorreu um erro ao tentar reservar a viagem. Por favor, tente novamente.
                                      <button type="button" style="outline: none;box-shadow: none;" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                  </div>
                                </div>
                                ';
                              }
                            } else {
                              $stmtReserva = $conn->prepare("INSERT INTO Reserva(nifPassageiro, idViagem, avaliacao, nLugares) VALUES (?,?,?,?)");
                              $stmtReserva->bind_param("iisi", $nif, $idViagem, $aval, $nLugares);
                              if($stmtReserva->execute()){
                                echo '<script> window.location.href = "perfil.php"</script>';
                                exit();
                              } else {
                                echo '
                                <div class="position-fixed top-0 end-0 p-3" style="z-index: 11">
                                  <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                      Ocorreu um erro ao tentar reservar a viagem. Por favor, tente novamente.
                                      <button type="button" style="outline: none;box-shadow: none;" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                  </div>
                                </div>
                                ';
                              }
                            }
                          } else {
                            echo '
                            <div class="position-fixed top-0 end-0 p-3" style="z-index: 11">
                              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                  Ocorreu um erro ao tentar reservar a viagem. Por favor, tente novamente.
                                  <button type="button" style="outline: none;box-shadow: none;" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                              </div>
                            </div>
                            ';
                          }
                          
                        }
                      } 
                      ?>
                  </div>
              </div>
          </div>
      <?php } ?>
      </div>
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
    <script src="scripts/viagem.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
  </body>
</html>