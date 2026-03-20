<?php 
session_start();
ini_set('display_errors',1);
ini_set('display_startup_erros',1);
error_reporting(E_ALL);
if(isset($_SESSION["userLogado"])){
  echo '<script>var userLogged = true;</script>';

  $userLogado = $_SESSION["userLogado"];
  $email = $userLogado["Email"]; 
  $tipo = $userLogado["Tipo"];

  include "conecta.php";
  include "notificacoes_layout.php";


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

  $idViagem = $_GET['id'] ?? $_POST['idViagem'] ?? null;

  if($idViagem){
    include "conecta.php";

    $stmt = $conn->prepare("SELECT * FROM Viagem WHERE id = ?");
    $stmt->bind_param("i", $idViagem);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $row = $resultado->num_rows;

    if($row > 0){
      $dadosViagem = $resultado->fetch_assoc();
      $ruaOrigem= $dadosViagem["ruaOrigem"];
      $numOrigem = $dadosViagem["numeroOrigem"];
      $localOrigem = $dadosViagem["localidadeOrigem"];
      $ruaDestino = $dadosViagem["ruaDestino"];
      $numDestino = $dadosViagem["numeroDestino"];
      $localDestino = $dadosViagem["localidadeDestino"];
      $submittedDate= $dadosViagem["dataHora"];
      $numLug= $dadosViagem["nLugares"];
      $preco = $dadosViagem["preco"];
    } else {
      echo '<script> window.location.href = "index.php"</script>';
    }
  } else {
    echo '<script> window.location.href = "index.php"</script>';
  }

} else {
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
    <link rel="stylesheet" href="styles/menu.css">
    <link rel="stylesheet" href="styles/login.css"> 
    <title>Atualizar Viagem</title>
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
      <div class="row">
        <div class="col-md-6 mb-4">
          <div class="card h-100 w-100">
            <div class="card-body">
              <h3 class="card-title">Alterar Viagem</h3>
              <form id="registoViagemForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="idViagem" id="idViagem" value="<?php echo htmlspecialchars($idViagem) ?>">
                  <!--ORIGEM-->
                  <div class="mb-3">
                    <h5>Origem</h5>
                    <div class="row g-3">
                        <div class="col-md-7">
                            <input type="text" class="form-control" id="ruaOrigem" name="ruaOrigem" placeholder="Rua" aria-label="Rua" value="<?php echo htmlspecialchars($ruaOrigem)?>">
                        </div>
                        <div class="col-md-3">
                            <input type="text" class="form-control" id="numOrigem" name="numOrigem" placeholder="Número" aria-label="Número" value="<?php echo htmlspecialchars($numOrigem)?>">
                        </div>
                        <div class="col-md-5">
                            <input type="text" class="form-control" id="localOrigem" name="localOrigem" placeholder="Localidade" aria-label="Localidade" value="<?php echo htmlspecialchars($localOrigem)?>">
                        </div>
                    </div>
                  </div>
              
                  <!--DESTINO-->
                  <div class="mb-3">
                    <h5>Destino</h5>
                    <div class="row g-3">
                        <div class="col-md-7">
                            <input type="text" class="form-control" id="ruaDestino" name="ruaDestino" placeholder="Rua" aria-label="Rua" value="<?php echo htmlspecialchars($ruaDestino)?>">
                        </div>
                        <div class="col-md-3">
                            <input type="text" class="form-control" id="numDestino" name="numDestino" placeholder="Número" aria-label="Número" value="<?php echo htmlspecialchars($numDestino)?>">
                        </div>
                        <div class="col-md-5">
                            <input type="text" class="form-control" id="localDestino" name="localDestino" placeholder="Localidade" aria-label="Localidade" value="<?php echo htmlspecialchars($localDestino)?>">
                        </div>
                    </div>
                  </div>

                  <div class="mb-3">
                    <h5>Data e Hora</h5>
                    <input type="datetime-local" class="form-control" id="registerDate" name="registerDate" placeholder="Data" value="<?php echo htmlspecialchars($submittedDate)?>">
                  </div>

                  <div class="mb-3">
                    <h5>Número de Lugares</h5>
                    <input type="number" class="form-control" id="registerNumLug" name="registerNumLug" placeholder="Número de Lugares" step="1" min="0" max="10" value="<?php echo htmlspecialchars($numLug)?>">
                  </div>

                  <div class="mb-4">
                    <h5>Preço</h5>
                    <div class="input-group">
                      <input type="number" id="registerPreco" name="preco"  class="form-control" aria-label="Valor da viagem em euros" value="<?php echo htmlspecialchars($preco)?>">
                      <span class="input-group-text">€</span>
                    </div>
                  </div>

                  <div class="d-grid gap-2">
                      <button type="submit" class="btn btn-success w-100" name="submitBtn" id="Viagem" value="Viagem">Atualizar Viagem</button> 
                  </div>

                  <div class="d-grid gap-2 mt-4">
                      <button type="submit" class="btn btn-danger w-100" name="deleteBtn" id="deleteBtn" value="deleteBtn">Eliminar Viagem</button> 
                  </div>
              </form>
              <?php
                if($_SERVER["REQUEST_METHOD"] == "POST"){
                  if(isset($_POST["submitBtn"])){
                      #inicializar vars
                      $ruaOrigem= $_POST["ruaOrigem"];
                      $numOrigem = $_POST["numOrigem"];
                      $localOrigem = $_POST["localOrigem"];
                      $ruaDestino = $_POST["ruaDestino"];
                      $numDestino = $_POST["numDestino"];
                      $localDestino = $_POST["localDestino"];
                      $submittedDate= $_POST["registerDate"];
                      $numLug= $_POST["registerNumLug"];
                      $preco = $_POST["preco"];
                      $idViagem = $_POST['idViagem'];
                      

                      $dataViagem = str_replace('T', ' ', $submittedDate);







                      $dataHora = date("Y-m-d H:i:s");

                      // 1. Obter nif do condutor
                      $stmtCondutor = $conn->prepare("SELECT nifCondutor FROM Viagem WHERE id = ?");
                      $stmtCondutor->bind_param("i", $idViagem);
                      $stmtCondutor->execute();
                      $stmtCondutor->bind_result($nifCondutor);
                      $stmtCondutor->fetch();
                      $stmtCondutor->close();

                      // 2. Obter nif dos passageiros e guardar num array
                      $stmtPassageiros = $conn->prepare("SELECT nifPassageiro FROM Reserva WHERE idViagem = ?");
                      $stmtPassageiros->bind_param("i", $idViagem);
                      $stmtPassageiros->execute();
                      $stmtPassageiros->bind_result($nifPassageiro);

                      $passageiros = [];
                      while ($stmtPassageiros->fetch()) {
                          $passageiros[] = $nifPassageiro;
                      }
                      $stmtPassageiros->close(); // <- fecha antes do novo prepare!

                      // 3. Inserir notificações
                      $stmtInsert = $conn->prepare("INSERT INTO Notificacao (nifCondutor, nifPassageiro, idViagem, dataHora, updated) VALUES (?, ?, ?, ?, 1)");
                      foreach ($passageiros as $nifPassageiro) {
                          $stmtInsert->bind_param("iiis", $nifCondutor, $nifPassageiro, $idViagem, $dataHora);
                          $stmtInsert->execute();
                      }
                      $stmtInsert->close();





                      $newInfo = $conn->prepare("UPDATE Viagem SET ruaOrigem = ?, numeroOrigem = ?, localidadeOrigem = ?, ruaDestino = ?, numeroDestino= ?, localidadeDestino = ?, dataHora = ?, nLugares = ?, preco = ? WHERE id = ? AND nifCondutor = ?");
                      $newInfo->bind_param("sssssssidii", $ruaOrigem,$numOrigem, $localOrigem, $ruaDestino, $numDestino, $localDestino, $dataViagem, $numLug, $preco, $idViagem, $nif);
                      $newInfo->execute();

                      if($newInfo->execute()){
                        echo '<script> window.location.href = "index.php"</script>';
                      } else {
                        echo '
                        <div class="position-fixed top-0 end-0 p-3" style="z-index: 11">
                          <div class="alert alert-danger alert-dismissible fade show" role="alert">
                              Ocorreu um erro ao atualizar a informação. Por favor, tente novamente.
                              <button type="button" style="outline: none;box-shadow: none;" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>
                        </div>
                        ';
                      }
                      $newInfo->close();
                      $conn->close();  
                  }

                  if(isset($_POST["deleteBtn"])){
                    $idViagem = $_POST['idViagem'];

                    $newInfo = $conn->prepare("DELETE FROM Viagem WHERE id = ?");
                    $newInfo->bind_param("i", $idViagem);
                    $newInfo->execute();
                    echo '<script> window.location.href = "index.php"</script>';
                  }
                } 
                ?>
            </div>
          </div>
        </div>
        <div class="col-md-6 mb-4">
          <img src="imagens/registo.jpg" class="img-fluid rounded h-100 w-100" alt="Imagem de registro">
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
    <script type="module" src="scripts/registo.js"></script>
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