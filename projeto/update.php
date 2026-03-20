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
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="styles/menu.css">
  <link rel="stylesheet" href="styles/login.css"> 
  <title>Editar perfil - <?php echo htmlspecialchars($tipo)?></title>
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
              <a class="nav-link active" href="update.php">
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
      <div class="row">
        <div class="col-lg-4 mb-4 d-flex">
          <div class="card shadow-sm border-0 mb-4 w-100 h-100">
            <div class="card-header bg-success text-white border-0">
              <h4 class="mb-0" style="opacity: 0;">A</h4>
            </div>
              <div class="card-body text-center pt-5">
                <div class="position-relative d-inline-block">
                  <img id="previewImg" src="../projeto/imagens/FotosDePerfil/<?php echo htmlspecialchars($foto) ?>" 
                        alt="Foto de Perfil" 
                        class="rounded-circle border border-4 border-white"
                        style="width: 150px; height: 150px; object-fit: cover; margin-top: -75px;">
                  <button class="btn btn-light rounded-circle position-absolute bottom-0 end-0"
                          style="width: 40px; height: 40px;"
                          onclick="document.getElementById('alterImagem').click()">
                          <i class="fas fa-pen"></i>
                  </button>
                </div>
                  
                <h3 class="mt-3 mb-1"><?php echo htmlspecialchars($nome) ?></h3>
                <p class="text-muted mb-3"><?php echo htmlspecialchars($tipo) ?></p>
                
                <?php if($tipo == "Condutor"){?>
                <div class="d-flex justify-content-center align-items-center mb-3">
                  <i class="fas fa-star text-warning me-1"></i> 
                  <?php
                  if($nAvaliacoes > 1){ ?>
                    <span class="text-dark fw-bold"><?php echo htmlspecialchars($avaliacao) ?> (<?php echo htmlspecialchars($nAvaliacoes) ?> avaliações)</span>
                  <?php } else { ?>
                    <span class="text-dark fw-bold"><?php echo htmlspecialchars($avaliacao) ?> (<?php echo htmlspecialchars($nAvaliacoes) ?> avaliação)</span>
                  <?php } ?>
                </div>
                <?php } ?>
                <hr class="mx-auto" style="width: 80%;">
                  
                <div class="text-start">
                  <p><strong>Email:</strong> <?php echo htmlspecialchars($email) ?></p>
                  <p><strong>Telefone:</strong> <?php echo htmlspecialchars($telefone) ?></p>
                  <p><strong>NIF:</strong> <?php echo htmlspecialchars($nif) ?></p>
                </div>
              </div>
          </div>
      </div>
      
      <div class="col-lg-8 d-flex flex-column gap-4">
        <div class="card shadow-sm border-0 mb-4">
          <div class="card-header bg-success text-white border-0 flex-grow-1">
            <h4 class="mb-0">Atualização dos Dados</h4>
          </div>
          <div class="card-body">
            <form id="registoForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" enctype="multipart/form-data">
              <input type="file" id="alterImagem" name="alterImagem" accept="image/*" class="d-none">
              
              <div class="row mb-3">
                <div class="col-md-6 w-100">
                <input type="text" class="form-control w-100" id="alterNome" name="alterNome" placeholder="Nome" maxlength="100" value="<?php echo htmlspecialchars($nome)?>"   required>
                </div>
              </div>

              <div class="row mb-3">
                <div class="col-md-6 w-100">
                <input type="text" class="form-control w-100" id="alterTelefone" name="alterTelefone" placeholder="Número de telefone (+XXXXXXXXXXXX)" minlength="13" maxlength="13" pattern="\+\d{12}" title="O número de telefone deve estar no formato +XXXXXXXXXXXX (12 dígitos)" value="<?php echo htmlspecialchars($telefone)?>" required>
                </div>
              </div>

              <div id="passwordFields" style="display: none;">
                <div class="row mb-3">
                  <div class="col-md-6 w-100">
                  <input type="password" class="form-control w-100" id="alterPassword" name="alterPassword" placeholder="Nova Password" minlength="8" maxlength="255" title="A password deve ser composta por, no mínimo, 8 caracteres">
                  </div>
                </div>

                <div class="row mb-3">
                  <div class="col-md-6 w-100">
                  <input type="password" class="form-control w-100" id="confirmPassword" name="confirmPassword" placeholder="Confirmar Nova Password" minlength="8" maxlength="255" title="A password deve ser composta por, no mínimo, 8 caracteres">
                  </div>
                </div>
              </div>

              <div class="row mb-3">
                <div class="col-md-6 w-100">
                  <button type="button" class="btn btn-outline-primary w-100" id="showPasswordFields">Alterar Password</button>
                </div>
              </div>

              <button type="submit" class="btn btn-success w-100" name="submitBtn" id="alterData" value="alterData">Atualizar</button> 
            </form>
            <?php
            if($_SERVER["REQUEST_METHOD"] == "POST"){
              if(isset($_POST["submitBtn"])){
                #inicializar vars
                $nome = $_POST["alterNome"];
                $telefone = $_POST["alterTelefone"];

                if(isset($_FILES['alterImagem']) && $_FILES['alterImagem']['error'] == 0){
                  $fotoDePerfil = $_FILES['alterImagem']['name'];
                  $pasta = "imagens/FotosDePerfil/";
                  $foto = $nif . $tipo . ".jpeg";
                  $caminhoCompleto = $pasta . $foto;
                }  
                                  
                if($_FILES['alterImagem']['error'] == 0){
                  move_uploaded_file($_FILES['alterImagem']['tmp_name'], $caminhoCompleto);                                   
                }

                if(isset($_POST["alterPassword"]) && $_POST["alterPassword"] !== ""){
                  if($_POST["alterPassword"] == $_POST["confirmPassword"]){
                    #inicializar vars
                    $password = $_POST["alterPassword"];
                    $confirmPassword = $_POST["confirmPassword"];
                    
                    $password = password_hash($password, PASSWORD_DEFAULT);

                    $newInfo = $conn->prepare("UPDATE User SET nome = ?, nTelefone = ?, passwd = ?, fotoPerfil = ? WHERE email = ? AND tipo = ?");
                    $newInfo->bind_param("ssssss", $nome, $telefone, $password, $foto, $email, $tipo);
                    
                  } else {
                    echo '
                      <div class="position-fixed top-0 end-0 p-3" style="z-index: 11">
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            As passwords não são iguais
                            <button type="button" style="outline: none;box-shadow: none;" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                      </div>
                      ';
                  }  
                } else {
                  $newInfo = $conn->prepare("UPDATE User SET nome = ?, nTelefone = ?, fotoPerfil = ? WHERE email = ? AND tipo = ?");
                  $newInfo->bind_param("sssss", $nome, $telefone, $foto, $email, $tipo);
                }

                if($newInfo->execute()){
                  ?>
                  <script>window.location.href = "perfil.php";</script>
                  <?php 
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
              } 
            }
            ?>
          </div>
        </div>
        <?php
        if($tipo == "Condutor"){
          $stmtVeiculo = $conn->prepare("SELECT corCarro FROM Condutor WHERE nifCondutor = ?");
            $stmtVeiculo->bind_param("i", $nif);
            $stmtVeiculo->execute();
            $resultadoVeiculo = $stmtVeiculo->get_result();

            if($resultadoVeiculo->num_rows > 0){
              $veiculo = $resultadoVeiculo->fetch_assoc();
              $cor = $veiculo["corCarro"];
            } ?>
            <div class="card shadow-sm border-0 mb-4 flex-grow-1">
              <div class="card-header bg-success text-white border-0">
                <h4 class="mb-0">Dados do Veículo</h4>
              </div>
              <div class="card-body d-flex flex-column">
                <form id="registoVeiculoForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" enctype="multipart/form-data">
                  
                  <div class="row mb-3">
                    <div class="col-md-6 w-100">
                      <div class="input-group">
                        <input type="text" class="form-control" id="alterCorText" name="alterCorText" placeholder="Cor do veículo" readonly>
                        <input type="color" class="form-control form-control-color" id="alterCor" name="alterCor" value="<?php echo htmlspecialchars($cor)?>" title="Escolha a cor do veículo">
                      </div>
                    </div>
                  </div>

                  <button type="submit" class="btn btn-success w-100" name="submitVeiculoBtn" id="submitVeiculoBtn" value="alterData">Atualizar</button> 
                </form>
                <?php
                if($_SERVER["REQUEST_METHOD"] == "POST"){
                  if(isset($_POST["submitVeiculoBtn"])){
                    $corVeiculo = $_POST["alterCor"];
                    
                    if(preg_match("/^#[0-9A-Fa-f]{6}$/", $corVeiculo)){
                      $newInfo = $conn->prepare("UPDATE Condutor SET corCarro = ? WHERE nifCondutor = ?");
                      $newInfo->bind_param("si", $corVeiculo, $nif);
                      if($newInfo->execute()){
                        ?>
                        <script>window.location.href = "perfil.php";</script>
                        <?php 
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
                    } else {
                      echo '
                      <div class="position-fixed top-0 end-0 p-3" style="z-index: 11">
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            Formato de cor inválido (#XXXXXX), sendo X [0-9, Aa-Ff].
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
        <?php }?>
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