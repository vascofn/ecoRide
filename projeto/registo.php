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
  $stmt = $conn->prepare("SELECT nome, nTelefone, passwd, fotoPerfil FROM User WHERE email = ? AND tipo = ?");
  $stmt->bind_param("ss", $email, $tipo);
  $stmt->execute();
  $resultado = $stmt->get_result();
  $linhas = $resultado->num_rows;

  if ($linhas > 0) {
    $userData = $resultado->fetch_assoc();
    $nome = $userData['nome'];
    $telefone = $userData['nTelefone'];
    $foto = $userData['fotoPerfil'];
  }
} else {
  echo '<script>var userLogged = false;</script>';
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
    <title>Registo</title>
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
      <div id="registo">
        <div class="divForm">
            <h3>Sign In</h3><br>
            <form id="registoForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" enctype="multipart/form-data">
                <div class="row mb-3">
                    <div class="col-sm-10">
                    <input type="text" class="form-control" id="registerNome" name="registerNome" placeholder="Nome Completo" maxlength="100" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-10">
                    <input type="text" class="form-control" id="registerNIF" name="registerNIF" placeholder="Número de Identificação Fiscal (NIF)" minlength="9" maxlength="9" pattern="[0-9]{9}" required title="O NIF deve ser composto por 9 dígitos">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-10">
                    <input type="email" class="form-control" id="registerEmail" name="registerEmail" placeholder="Email" maxlength="255" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-10">
                    <input type="text" class="form-control" id="registerTelefone" name="registerTelefone" placeholder="Número de telefone (+XXXXXXXXXXXX)" minlength="13" maxlength="13" pattern="\+\d{12}" title="O número de telefone deve estar no formato +XXXXXXXXXXXX (12 dígitos)" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-10">
                    <input type="password" class="form-control" id="registerPassword" name="registerPassword" placeholder="Password" minlength="8" maxlength="255" required title="A password deve ser composta por, no mínimo, 8 caracteres">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-10">
                      <div class="custom-file-upload">
                        <label for="registerImagem" class="custom-file-label">
                            Escolher foto de perfil
                        </label>
                        <input type="file" class="form-control" id="registerImagem" name="registerImagem" accept="image/*">
                        <span id="file-name" class="file-name">Nenhuma fotografia selecionada</span>
                      </div>
                    </div>
                </div>
                
                <div class="row">
                  <div class="col-5">
                    <button type="submit" class="btn btn-success w-100" name="submitBtn" id="Condutor" value="Condutor">Sign in como condutor</button> 
                  </div>
                  <div class="col-5">
                    <button type="submit" class="btn btn-success w-100" name="submitBtn" id="Passageiro" value="Passageiro">Sign in como passageiro</button>
                  </div>
                </div>
                <div id="goToLogin">
                  <a href="login.php">Ja tem uma conta? Login</a>
                </div>
                <?php 
                if($_SERVER["REQUEST_METHOD"] == "POST"){ 
                    if(isset($_POST["submitBtn"])){ 
                        
                        $nome = $_POST["registerNome"];
                        $email = $_POST["registerEmail"];
                        $nif = $_POST["registerNIF"];
                        $telefone = $_POST["registerTelefone"];
                        $hashedPasswd = password_hash($_POST["registerPassword"], PASSWORD_DEFAULT);
                        $fotoDePerfil = "";
                        $tipoDeUser = $_POST["submitBtn"];
                        if(isset($_FILES['registerImagem']) && $_FILES['registerImagem']['error'] == 0){
                          $fotoDePerfil = $_FILES['registerImagem']['name'];
                          $pasta = "../projeto/imagens/FotosDePerfil/";
                          $fotoDePerfil = $nif . $tipoDeUser . ".jpeg";
                          $caminhoCompleto = $pasta . $fotoDePerfil;
                        } else {
                          $fotoDePerfil = "default.jpg";
                          $caminhoCompleto = "../projeto/imagens/FotosDePerfil/default.jpg";
                        }

                        include "conecta.php";

                        $stmt = $conn->prepare("SELECT * FROM User WHERE nif != ? AND (email = ? OR nTelefone = ?)");
                        $stmt->bind_param("iss", $nif, $email, $telefone);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        
                        if($result->num_rows > 0){
                          echo '
                          <div class="position-fixed top-0 end-0 p-3" style="z-index: 11">
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                Email ou nº de telefone já registado.
                                <button type="button" style="outline: none;box-shadow: none;" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                          </div>
                          ';                            
                          $stmt->close();
                          $conn->close();
                        } else {
                            $stmt = $conn->prepare("SELECT * FROM User WHERE nif = ? AND tipo = ?");
                            $stmt->bind_param("is", $nif, $tipoDeUser);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            
                            if($result->num_rows > 0){
                                echo '
                                <div class="position-fixed top-0 end-0 p-3" style="z-index: 11">
                                  <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                      Utilizador já registado.
                                      <button type="button" style="outline: none;box-shadow: none;" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                  </div>
                                </div>
                                ';
                                $stmt->close();
                                $conn->close();
                            } else {
                                             
                                if($tipoDeUser == "Passageiro"){
                                    if($_FILES['registerImagem']['error'] == 0){
                                      move_uploaded_file($_FILES['registerImagem']['tmp_name'], $caminhoCompleto);                                   
                                    }
                                    $stmt = $conn->prepare("INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (?, ?, ?, ?, ?, ?, ?)" );
                                    $stmt->bind_param("issssss", $nif, $nome, $email, $telefone, $fotoDePerfil, $hashedPasswd, $tipoDeUser);
                                    $stmt->execute();
                                    $stmt->close();
                                    $conn->close();
                                    echo '<script>window.location.href = "login.php";</script>';
                                    exit();
                                } else if ($tipoDeUser == "Condutor"){
                                    $stmt->close();
                                    $conn->close();
                                    
                                    if($_FILES['registerImagem']['error'] == 0){
                                      $pasta = "../projeto/imagens/FotosTemporarias/";
                                      $caminhoCompleto = $pasta . $fotoDePerfil;
                                      move_uploaded_file($_FILES['registerImagem']['tmp_name'], $caminhoCompleto);                                   
                                    } else {
                                      $fotoDePerfil = "default.jpg";
                                      $caminhoCompleto = "../projeto/imagens/FotosDePerfil/default.jpg";
                                    }
                                    $_SESSION["condutorInfo"] = [
                                        'NIF' => $nif,
                                        'Nome' => $nome,
                                        'Email' => $email,
                                        'Telefone' => $telefone,
                                        'fotoPerfil' => $fotoDePerfil,
                                        'Password' => $hashedPasswd,
                                        'Tipo' => $tipoDeUser
                                    ];

                                    echo '<script>window.location.href = "registoCondutor.php";</script>';
                                    exit();
                                }
        
                            }
                        }
                    }
                }
            ?>
            </form>
        </div> 
        <div class="imagem-form">
          <img src="imagens/registo.jpg">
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