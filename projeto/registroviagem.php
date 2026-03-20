<?php 
if(isset($_SESSION["userLogado"])){

  if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['submitBtn1']) || isset($_POST['submitBtn2']))) {
    if (isset($_SESSION['lastPost'])) {
      $currentPost = md5(serialize($_POST));
      if ($_SESSION['lastPost'] === $currentPost) {
        echo '<script>window.location.href = "index.php"</script>';
        exit();
      }
    }
  }
  
  $_SESSION['lastPost'] = md5(serialize($_POST));
  echo '<script>var userLogged = true;</script>';

  $userLogado = $_SESSION["userLogado"];
  $email = $userLogado["Email"]; 
  $tipo = $userLogado["Tipo"];

  include "conecta.php";

  $stmt = $conn->prepare("SELECT nif, nome, nTelefone, passwd, fotoPerfil FROM User WHERE email = ? AND tipo = ?");
  $stmt->bind_param("ss", $email, $tipo);
  $stmt->execute();
  $resultado = $stmt->get_result();
  $linhas = $resultado->num_rows;

  if ($linhas > 0) {
    $userData = $resultado->fetch_assoc();
    $nome = $userData['nome'];
    $telefone = $userData['nTelefone'];
    $foto = $userData['fotoPerfil'];
    $nif = $userData["nif"];
  }
} else {
  echo '<script>var userLogged = false;</script>';
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
			integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
			crossorigin=""/>
		<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
			integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
			crossorigin=""></script>  
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" />
    <script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>
    <link rel="stylesheet" href="styles/menu.css">
    <link rel="stylesheet" href="styles/login.css"> 
    <link rel="stylesheet" href="styles/registroviagem.css"> 
    <title>Viagens criadas</title>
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
              <a class="nav-link active" href="index.php">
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
            
    <main class="container mt-4">
    <button id="floatingAddBtn" class="btn btn-success rounded-circle p-3 position-fixed bottom-0 end-0 m-4 d-none">
      <i class="fas fa-plus fs-4"></i>
    </button>
      <?php 
          $stmt2 = $conn->prepare("SELECT * FROM Viagem WHERE nifCondutor = ?");
          $stmt2->bind_param("i", $nif);
          $stmt2->execute();
          $resultado2 = $stmt2->get_result();

          if($resultado2->num_rows > 0){ ?>
          <section id="viagens-disponiveis" class="w-100 mt-4 align-items-center">
            <h3 class="mb-4">Viagens criadas por si</h3>

            <?php 
            while($viagem = $resultado2->fetch_assoc()){ 
              $idViagem = $viagem["id"];
              $dataHoraPartida = new DateTime($viagem['dataHora']);
              $stmtAvaliacao = $conn->prepare("SELECT AVG(avaliacao) as media, COUNT(avaliacao) as total FROM Reserva
                                              WHERE idViagem IN (SELECT id FROM Viagem WHERE nifCondutor = ?)");
              if($stmtAvaliacao){
                $stmtAvaliacao->bind_param("i", $nif);
                $stmtAvaliacao->execute();
                $resultado3 = $stmtAvaliacao->get_result();

                if($resultado3->num_rows > 0){
                  $avalData = $resultado3->fetch_assoc();
                  $avaliacao = round($avalData['media'], 1) ?? 0;
                  $nAvaliacoes = $avalData['total'] ?? 0;
                } else {
                  $avaliacao = 0;
                  $nAvaliacoes = 0;
                }
              } else {
                $avaliacao = 0;
                $nAvaliacoes = 0;
              }?>
              <a href="viagem.php?id=<?php echo htmlspecialchars($idViagem) ?>"><div class="card mb-4 shadow-sm card-viagem" 
                  data-latitude-destino="<?php echo htmlspecialchars($viagem['latitudeDestino'])?>" 
                  data-longitude-destino="<?php echo htmlspecialchars($viagem['longitudeDestino']) ?>"

                  data-latitude-origem="<?php echo htmlspecialchars($viagem['latitudeOrigem'])?>" 
                  data-longitude-origem="<?php echo htmlspecialchars($viagem['longitudeOrigem']) ?>">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-md-8">
                        <div class="d-flex align-items-center mb-2">
                          <h4 class="mb-0"><?php echo htmlspecialchars($viagem['localidadeOrigem']) ?> → <?php echo htmlspecialchars($viagem['localidadeDestino']) ?></h4>
                        </div>
                        <div class="d-flex align-items-center text-muted mb-3 mt-3 mt-md-0">
                          <i class="fas fa-user-circle me-2"></i>
                          <span class="me-3"><?php echo htmlspecialchars($nome) ?></span>
                          <i class="fas fa-star text-warning me-1"></i>
                          <?php
                          if($nAvaliacoes > 1){ ?>
                            <span class="me-3 text-dark fw-bold"><?php echo htmlspecialchars($avaliacao) ?> (<?php echo htmlspecialchars($nAvaliacoes) ?> avaliações)</span>
                          <?php } else { ?>
                            <span class="me-3 text-dark fw-bold"><?php echo htmlspecialchars($avaliacao) ?> (<?php echo htmlspecialchars($nAvaliacoes) ?> avaliação)</span>
                          <?php } ?>
                          <i class="fas fa-road me-1"></i>
                            <span class="distancia">Calculando...</span>  
                        </div>

                        <div class="d-flex mt-3 mt-md-0">
                          <div class="me-4">
                            <small class="text-muted"><?php echo htmlspecialchars($viagem['ruaOrigem']) ?>, nº <?php echo htmlspecialchars($viagem['numeroOrigem']) ?> - <?php echo htmlspecialchars($viagem['localidadeOrigem']) ?></small>
                            <p class="mb-0"><i class="far fa-calendar-alt me-2"></i><?php echo htmlspecialchars($dataHoraPartida->format('d M Y, H:i')) ?></p>
                          </div>
                          <div>
                            <small class="text-muted">Tempo de viagem estimado</small>
                            <p class="mb-0"><i class="far fa-clock me-2"></i><span class="duracao">Calculando...</span></p>
                          </div>
                        </div>
                      </div>

                      <div class="col-md-4 border-start ps-md-4 mt-3 mt-md-0">
                        <div class="d-flex flex-md-column justify-content-between">
                          <div class="me-3 me-md-0 mb-md-3">
                            <span class="text-muted small d-md-block d-none">Preço por pessoa</span>
                            <span class="text-muted small d-inline d-md-none me-1">Preço por pessoa:</span>
                            <h3 class="mb-0 d-inline"><?php echo htmlspecialchars($viagem['preco']) ?>€</h3>
                          </div>
                          <div class="d-flex flex-grow-1 justify-content-between align-items-center">
                            <span class="badge bg-light text-dark border">
                              <i class="fas fa-chair me-1"></i>
                              <?php
                              if($viagem['nLugares'] > 1 or $viagem['nLugares'] == 0){ 
                                echo htmlspecialchars($viagem['nLugares']) . " vagas";
                              } else {
                                echo htmlspecialchars($viagem['nLugares']) . " vaga";
                              }
                              ?> 
                            </span>
                            <button class="btn btn-sm btn-success btn-editar-viagem" data-id="<?php echo htmlspecialchars($idViagem) ?>">
                              <i class="fas fa-edit me-1"></i> Editar
                            </button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              </a>
            <?php }
            ?>
            <div id="formContainer" class="row d-none">
              <div class="col-md-6 mb-4">
                <div class="card h-100 w-100">
                  <div class="card-body">
                    <h3 class="card-title">Registrar Viagem</h3>
                    <form id="registoViagemForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" enctype="multipart/form-data">
                        <!--ORIGEM-->
                        <div class="mb-3">
                          <h5>Origem</h5>
                          <div class="row g-3">
                              <div class="col-md-7">
                                  <input type="text" class="form-control" id="ruaOrigem" name="ruaOrigem" placeholder="Rua" aria-label="Rua" required>
                              </div>
                              <div class="col-md-3">
                                  <input type="text" class="form-control" id="numOrigem" name="numOrigem" placeholder="Número" aria-label="Número">
                              </div>
                              <div class="col-md-5">
                                  <input type="text" class="form-control" id="localOrigem" name="localOrigem" placeholder="Localidade" aria-label="Localidade" required>
                              </div>
                          </div>
                        </div>
                    
                        <!--DESTINO-->
                        <div class="mb-3">
                          <h5>Destino</h5>
                          <div class="row g-3">
                              <div class="col-md-7">
                                  <input type="text" class="form-control" id="ruaDestino" name="ruaDestino" placeholder="Rua" aria-label="Rua" required>
                              </div>
                              <div class="col-md-3">
                                  <input type="text" class="form-control" id="numDestino" name="numDestino" placeholder="Número" aria-label="Número">
                              </div>
                              <div class="col-md-5">
                                  <input type="text" class="form-control" id="localDestino" name="localDestino" placeholder="Localidade" aria-label="Localidade" required>
                              </div>
                          </div>
                        </div>

                        <div class="mb-3">
                          <h5>Data e Hora</h5>
                          <input type="datetime-local" class="form-control" id="registerDate" name="registerDate" placeholder="Data" required>
                        </div>

                        <div class="mb-3">
                          <h5>Número de Lugares</h5>
                          <input type="number" class="form-control" id="registerNumLug" name="registerNumLug" placeholder="Número de Lugares" step="1" min="1" max="10" required>
                        </div>

                        <div class="mb-4">
                          <h5>Preço</h5>
                          <div class="input-group">
                            <input type="number" id="registerPreco" name="preco"  class="form-control" aria-label="Valor da viagem em euros" min="1" step="1" required>
                            <span class="input-group-text">€</span>
                          </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success w-100" name="submitBtn1" id="Viagem" value="Viagem">Registrar Viagem</button> 
                        </div>

                        <?php
                        if($_SERVER["REQUEST_METHOD"] == "POST"){ #Verifica se houve um POST, ou seja, um form foi submetido
                          if(isset($_POST["submitBtn1"])){ #Verifica se houve um submit com um botão de nome "submitBtn"
                            $ruaOrigem= $_POST["ruaOrigem"];
                            $numOrigem = $_POST["numOrigem"];
                            $localOrigem = $_POST["localOrigem"];
                            $ruaDestino = $_POST["ruaDestino"];
                            $numDestino = $_POST["numDestino"];
                            $localDestino = $_POST["localDestino"];
                            $submittedDate= $_POST["registerDate"];
                            $numLug= $_POST["registerNumLug"];
                            $preco = $_POST["preco"];
                            $latitudeOrigem = $_POST["origemLat"];
                            $longitudeOrigem = $_POST["origemLng"];
                            $latitudeDestino = $_POST["destinoLat"];
                            $longitudeDestino = $_POST["destinoLng"];

                            //transformar o datetime-local em DATETIME para o mysql
                            $dataViagem = str_replace('T', ' ', $submittedDate);
                            
                            include "conecta.php";
                            $query = "INSERT INTO Viagem (ruaOrigem, numeroOrigem, localidadeOrigem, ruaDestino,  numeroDestino, localidadeDestino, dataHora, nLugares, preco, nifCondutor, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
                            $stmt = $conn->prepare($query);
                            $stmt->bind_param("sississididddd", $ruaOrigem,$numOrigem, $localOrigem, $ruaDestino, $numDestino, $localDestino, $dataViagem, $numLug, $preco, $nif, $latitudeOrigem, $longitudeOrigem, $latitudeDestino, $longitudeDestino);
                            $stmt->execute();
                            $stmt->close();
                            $conn->close();
                            
                            unset($_SESSION['lastPost']);
                            echo '<script>window.location.href = "index.php"</script>';
                            exit();

                          }
                        }

                        ?>
                        <input type="hidden" id="origemLat" name="origemLat">
                        <input type="hidden" id="origemLng" name="origemLng">
                        <input type="hidden" id="destinoLat" name="destinoLat">
                        <input type="hidden" id="destinoLng" name="destinoLng">
                    </form>
                  </div> 
                </div>
              </div>
              <div class="col-md-6 mb-4">
                <div id="mapa" style="height:600px; width:100%"></div>
                <button type="button" id="resetMarcadores" class="btn btn-warning">
                  <i class="fas fa-sync-alt"></i> Redefinir Marcadores
                </button>
              </div>
              <!-- Botao de Reset -->
               
                
              
            </div>
            </section>
          <?php } else { ?>
            <div id="formContainer" class="row">
              <div class="col-md-6 mb-4">
                <div class="card h-100 w-100">
                  <div class="card-body">
                    <h3 class="card-title">Registrar Viagem</h3>
                    <form id="registoViagemForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" enctype="multipart/form-data">
                        <!--ORIGEM-->
                        <div class="mb-3">
                          <h5>Origem</h5>
                          <div class="row g-3">
                              <div class="col-md-7">
                                  <input type="text" class="form-control" id="ruaOrigem" name="ruaOrigem" placeholder="Rua" aria-label="Rua" required>
                              </div>
                              <div class="col-md-3">
                                  <input type="text" class="form-control" id="numOrigem" name="numOrigem" placeholder="Número" aria-label="Número" required>
                              </div>
                              <div class="col-md-5">
                                  <input type="text" class="form-control" id="localOrigem" name="localOrigem" placeholder="Localidade" aria-label="Localidade" required>
                              </div>
                          </div>
                        </div>
                    
                        <!--DESTINO-->
                        <div class="mb-3">
                          <h5>Destino</h5>
                          <div class="row g-3">
                              <div class="col-md-7">
                                  <input type="text" class="form-control" id="ruaDestino" name="ruaDestino" placeholder="Rua" aria-label="Rua" required>
                              </div>
                              <div class="col-md-3">
                                  <input type="text" class="form-control" id="numDestino" name="numDestino" placeholder="Número" aria-label="Número" required>
                              </div>
                              <div class="col-md-5">
                                  <input type="text" class="form-control" id="localDestino" name="localDestino" placeholder="Localidade" aria-label="Localidade" required>
                              </div>
                          </div>
                        </div>

                        <div class="mb-3">
                          <h5>Data e Hora</h5>
                          <input type="datetime-local" class="form-control" id="registerDate" name="registerDate" placeholder="Data" required>
                        </div>

                        <div class="mb-3">
                          <h5>Número de Lugares</h5>
                          <input type="number" class="form-control" id="registerNumLug" name="registerNumLug" placeholder="Número de Lugares" step="1" min="1" max="10" required>
                        </div>

                        <div class="mb-4">
                          <h5>Preço</h5>
                          <div class="input-group">
                            <input type="number" id="registerPreco" name="preco"  class="form-control" aria-label="Valor da viagem em euros" min="1" step="1" required>
                            <span class="input-group-text">€</span>
                          </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success w-100" name="submitBtn2" id="Viagem" value="Viagem">Registrar Viagem</button> 
                        </div>

                        <?php
                        if($_SERVER["REQUEST_METHOD"] == "POST"){ #Verifica se houve um POST, ou seja, um form foi submetido
                          if(isset($_POST["submitBtn2"])){ #Verifica se houve um submit com um botão de nome "submitBtn"
                            $ruaOrigem= $_POST["ruaOrigem"];
                            $numOrigem = $_POST["numOrigem"];
                            $localOrigem = $_POST["localOrigem"];
                            $ruaDestino = $_POST["ruaDestino"];
                            $numDestino = $_POST["numDestino"];
                            $localDestino = $_POST["localDestino"];
                            $submittedDate= $_POST["registerDate"];
                            $numLug= $_POST["registerNumLug"];
                            $preco = $_POST["preco"];
  	                        $latitudeOrigem = $_POST["origemLat"];
                            $longitudeOrigem = $_POST["origemLng"];
                            $latitudeDestino = $_POST["destinoLat"];
                            $longitudeDestino = $_POST["destinoLng"];

                            //transformar o datetime-local em DATETIME para o mysql
                            $dataViagem = str_replace('T', ' ', $submittedDate);
                            
                            include "conecta.php";

                            $query = "INSERT INTO Viagem (ruaOrigem, numeroOrigem, localidadeOrigem, ruaDestino,  numeroDestino, localidadeDestino, dataHora, nLugares, preco, nifCondutor, latitudeOrigem, longitudeOrigem, latitudeDestino, longitudeDestino) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
                            $stmt = $conn->prepare($query);
                            $stmt->bind_param("sississididddd", $ruaOrigem,$numOrigem, $localOrigem, $ruaDestino, $numDestino, $localDestino, $dataViagem, $numLug, $preco, $nif, $latitudeOrigem, $longitudeOrigem, $latitudeDestino, $longitudeDestino);
                            $stmt->execute();
                            $stmt->close();
                            $conn->close();
                            
                            unset($_SESSION['lastPost']);
                            echo '<script>window.location.href = "index.php"</script>';
                            exit();  
                          }
                        }
                        ?>
                        <input type="hidden" id="origemLat" name="origemLat">
                        <input type="hidden" id="origemLng" name="origemLng">
                        <input type="hidden" id="destinoLat" name="destinoLat">
                        <input type="hidden" id="destinoLng" name="destinoLng">
                    </form>
                  </div> 
                </div>
              </div>
             <div class="col-md-6 mb-4">
              <label class="form-label">Selecione Origem e Destino</label>
              <div id="mapa" style="height:600px; width:100%"></div>
              <!-- Botao de Reset -->
              <button type="button" id="resetMarcadores" class="btn btn-warning">
                  <i class="fas fa-sync-alt"></i> Redefinir Marcadores
                </button>

              
            </div>
            </div>

          <?php } ?>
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
    <script src="scripts/passageiro.js"></script>
    <script type="module" src="scripts/registo.js"></script>
    <script src="scripts/registroviagem.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <div class="modal fade" id="userLoggedModal" tabindex="-1" aria-labelledby="userLoggedModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="userLoggedModalLabel">Aviso</h5>
          </div>
          <div class="modal-body">
            Tem a sessão iniciada como <b><?php echo isset($_SESSION["userLogado"]) ? $_SESSION["userLogado"]['Email'] : ''; ?></b> <br> Deseja terminar a sessão?
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-success" data-bs-dismiss="modal">Não</button>
            <a href="logout.php" class="btn btn-danger">Sim</a>
          </div>
        </div>
      </div>
    </div>
</body>
</html>