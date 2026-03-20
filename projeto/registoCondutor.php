<?php session_start();
ini_set('display_errors',1);
ini_set('display_startup_erros',1);
error_reporting(E_ALL);
  if(isset($_SESSION["condutorInfo"])){
      $condutorInfo = $_SESSION["condutorInfo"]; 
  } else {
      header("Location: registo.php");
      exit();
  }

  if(isset($_SESSION["userLogado"])){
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
    <title>Registo do Condutor</title>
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
            <h3>Informações do veículo</h3><br>
            <form id="veiculoForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST">
                <div class="row mb-3">
                    <div class="col-sm-10">
                    <input type="text" class="form-control" id="condutorMatricula" name="condutorMatricula" placeholder="Matrícula do veículo" minlength="8" maxlength="8" required title="A matrícula deve seguir um dos seguintes formatos: XX-XX-XX ou XX XX XX, sendo X um dígito ou letra">
                    </div>
                </div>

                <div class="row mb-3">
                  <div class="col-sm-10">
                    <select id="condutorMarca" name="condutorMarca" class="form-select" disabled required>
                        <option value="">Marca do veículo</option>
                    </select>
                  </div>
                </div>

                <div class="row mb-3">
                  <div class="col-sm-10">
                    <select id="condutorModelo" name="condutorModelo" class="form-select" disabled required>
                        <option value="">Modelo do veículo</option>
                    </select>
                  </div>
                </div>

                <div class="row mb-3">
                  <div class="col-sm-10">
                    <div class="input-group">
                      <input type="text" class="form-control" id="alterCorText" name="alterCorText" placeholder="Cor do veículo" readonly>
                      <input type="color" class="form-control form-control-color" id="condutorCor" name="condutorCor" value="#563d7c" title="Escolha a cor do veículo">
                    </div>
                  </div>
                </div>

                <input type="hidden" name="marcaNome" id="marcaNomeHidden">
                
                <div class="row">
                  <div class="col-10">
                  <button type="submit" class="btn btn-success w-100" name="submitBtn" id="submitRegisto" value="submitRegisto">Submeter</button>
                  </div>
                </div>
                <div id="goToLogin">
                  <a href="login.php">Ja tem uma conta? Login</a>
                </div>
                <?php 
                if($_SERVER["REQUEST_METHOD"] == "POST"){ #Verifica se houve um POST, ou seja, um form foi submetido
                    if(isset($_POST["submitBtn"])){ #Verifica se houve um submit com um botão de nome "submitBtn"
                        $matricula = $_POST["condutorMatricula"];
                        if(preg_match("/^[A-Z0-9]{2}([- ][A-Z0-9]{2}){2}$/", $matricula)){ #Verifica se a matrícula tem a pattern especificada (não tava a funcionar utilizando o pattern no input)
                            #Inicialização das variáveis
                            $marca = $_POST["marcaNome"];
                            $modelo = $_POST["condutorModelo"];
                            $cor = $_POST["condutorCor"];  
                            if(preg_match("/^#[0-9A-Fa-f]{6}$/", $cor)){
                              $matriculaNormalizada = str_replace(['-', ' '], '', $matricula); #Tira os hifens e espaços, para verificar se já existe a matrícula ou não (não pode haver um 22-22-22 ao mesmo tempo que um 22 22 22, pois são a mesma coisa, atualmente)
                            
                              $nif = $condutorInfo['NIF'];
                              $nome = $condutorInfo['Nome'];
                              $email = $condutorInfo['Email'];
                              $telefone = $condutorInfo['Telefone'];
                              $foto = $condutorInfo['fotoPerfil'];
                              $hashedPasswd = $condutorInfo['Password'];
                              $tipo = $condutorInfo['Tipo'];

                              #Chama o ficheiro para conectar à BD
                              include "conecta.php";
                              #Query que queremos verificar
                              $query = "SELECT * FROM Condutor WHERE matriculaNormalizada = ?";
                              $stmt = $conn->prepare($query);
                              $stmt->bind_param("s", $matriculaNormalizada);
                              $stmt->execute();
                              $result = $stmt->get_result();

                              #Verifica quantas linhas a query retornou, neste caso, se a matrícula já existe
                              if($result->num_rows > 0){
                                echo '
                                <div class="position-fixed top-0 end-0 p-3" style="z-index: 11">
                                  <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                      Veículo já registado.
                                      <button type="button" style="outline: none;box-shadow: none;" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                  </div>
                                </div>
                                ';
                                  $stmt->close();
                                  $conn->close();
                              } else {
                                  if(!empty($foto) and $foto != "default.jpg"){
                                    $pastaFinal = "../projeto/imagens/FotosDePerfil/";
                                    $pastaTemp = "../projeto/imagens/FotosTemporarias/";
                                    $caminhoCompleto = $pastaFinal . $foto;
                                    $caminhoTemp = $pastaTemp . $foto;
                                    rename($caminhoTemp,$caminhoCompleto);
                                  } else {
                                    $foto = "default.jpg";
                                    $caminhoCompleto = "../projeto/imagens/FotosDePerfil/default.jpg";
                                  }
                                  #Preparar para inserir os dados em cada tabela
                                  $stmt = $conn->prepare( "INSERT INTO User (nif, nome, email, nTelefone, fotoPerfil, passwd, tipo) VALUES (?, ?, ?, ?, ?, ?, ?)" );
                                  $stmt->bind_param("issssss", $nif, $nome, $email, $telefone, $foto, $hashedPasswd, $tipo);
                                  $stmt->execute();
                                  $stmt->close();

                                  $stmt = $conn->prepare( "INSERT INTO Condutor (nifCondutor, matriculaCarro, matriculaNormalizada, marcaCarro, modeloCarro, corCarro) VALUES (?, ?, ?, ?, ?, ?)" );
                                  $stmt->bind_param("isssss", $nif, $matricula, $matriculaNormalizada, $marca, $modelo, $cor);
                                  $stmt->execute();
                                  $stmt->close();
                                  $conn->close();

                                  echo '<script>window.location.href = "login.php";</script>'; #Redirecionar para a página de login
                                  session_unset(); #Tirar a sessão
                                  exit();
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
                        } else {
                          echo '
                          <div class="position-fixed top-0 end-0 p-3" style="z-index: 11">
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                Formato de matrícula inválido (XX-XX-XX ou XX XX XX).
                                <button type="button" style="outline: none;box-shadow: none;" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                          </div>
                          ';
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
</body>
</html>