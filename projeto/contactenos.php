<?php 
session_start();
ini_set('display_errors',1);
ini_set('display_startup_erros',1);
error_reporting(E_ALL);
if(isset($_SESSION["userLogado"])){
  $userLogado = $_SESSION["userLogado"];
  $email = $userLogado["Email"]; 
  $tipo = $userLogado["Tipo"];

  include "conecta.php";
  include "notificacoes_layout.php";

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
} ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="styles/menu.css">
    <title>Contacte-nos</title>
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
              <a class="nav-link active" href="contactenos.php">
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
    <div class="container py-5">
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="card shadow-sm h-100">
            <div class="card-header contact-header bg-success text-white py-3">
              <h2 class="h4 mb-0"><i class="bi bi-send me-2"></i>Envie-nos uma mensagem</h2>
            </div>
            <div class="card-body">
              <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" enctype="multipart/form-data">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label for="nome" class="form-label">Nome completo</label>
                    <input type="text" class="form-control" id="nome" name="nome" required>
                  </div>
                  <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                  </div>
                  <div class="col-12">
                    <label for="assunto" class="form-label">Assunto</label>
                    <select class="form-select" id="assunto" name="assunto" required onchange="updateSubassunto()">
                      <option value="" selected disabled>Selecione um assunto</option>
                      <option value="duvida">Dúvida</option>
                      <option value="sugestao">Sugestão</option>
                      <option value="elogio">Elogio</option>
                      <option value="reclamacao">Reclamação</option>
                      <option value="problemas">Resolução de Problemas</option>
                      <option value="outro">Outro</option>
                    </select>
                  </div>
                  <div class="col-12">
                      <label for="subassunto" class="form-label">Sub-assunto</label>
                      <select class="form-select" id="subassunto" name="subassunto" required disabled>
                        <option value="" selected disabled>Primeiro selecione um assunto</option>
                      </select>
                    </div>
                  <div class="col-12">
                    <label for="mensagem" class="form-label">Mensagem</label>
                    <textarea class="form-control" id="mensagem" name="mensagem" rows="5" required></textarea>
                  </div>
                  <div class="col-12">
                    <button type="submit" class="btn btn-success" name="submitBtn">Enviar mensagem</button>
                  </div>
                </div>
                <?php 
                if($_SERVER["REQUEST_METHOD"] == "POST"){ 
                  if(isset($_POST["submitBtn"])){ 
                    $nome = $_POST['nome'];
                    $email = $_POST['email'];
                    $assunto = $_POST['assunto'];
                    $subassunto = "";
                    if($assunto != "sugestao" && $assunto != "outro"){
                      $subassunto = $_POST['subassunto'];
                    }
                    $mensagem = $_POST['mensagem'];
                  

                  include "conecta.php";
                  include("notificacoes_layout.php");
                  $query = "SELECT * FROM Contactenos WHERE nome = ? AND email = ? AND assunto = ? AND subassunto = ? AND mensagem = ?";
                  $stmt = $conn->prepare($query);
                  $stmt->bind_param("sssss", $nome, $email, $assunto, $subassunto, $mensagem);
                  $stmt->execute();
                  $result = $stmt->get_result();

                  if($result->num_rows > 0){
                    echo '
                      <div class="position-fixed top-0 end-0 p-3" style="z-index: 11">
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            Ocorreu um erro ao enviar a mensagem. Por favor, tente novamente.
                            <button type="button" style="outline: none;box-shadow: none;" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                      </div>
                    ';
                    $stmt->close();
                    $conn->close();
                  } else {
                    $stmt = $conn->prepare("INSERT INTO Contactenos (nome, email, assunto, subassunto, mensagem) VALUES (?, ?, ?, ?, ?)" );
                    $stmt->bind_param("sssss", $nome, $email, $assunto, $subassunto, $mensagem);
                    
                    if($stmt->execute()) {
                      echo '
                      <div class="position-fixed top-0 end-0 p-3" style="z-index: 11">
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            Mensagem enviada com sucesso!
                            <button type="button" style="outline: none;box-shadow: none;" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                      </div>';
                    } else {
                      echo '
                      <div class="position-fixed top-0 end-0 p-3" style="z-index: 11">
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            Ocorreu um erro ao enviar a mensagem. Por favor, tente novamente.
                            <button type="button" style="outline: none;box-shadow: none;" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                      </div>
                      ';
                    }

                    $stmt->close();
                    $conn->close();
                  }
                  }
                }
                ?>
              </form>
            </div>
          </div>
        </div>
          
        <div class="col-lg-6">
          <!-- Mapa -->
          <div class="card shadow-sm mb-4 h-100">
            <div class="card-body p-0">
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3111.312964641844!2d-9.157960688566948!3d38.756525271636626!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd1932fc1d6c5e9b%3A0xe04b42461bdb164c!2sFaculdade%20de%20Ci%C3%AAncias%20da%20Universidade%20de%20Lisboa!5e0!3m2!1spt-PT!2spt!4v1742989258231!5m2!1spt-PT!2spt" 
                      width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
          </div>
        </div>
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
    <script src="scripts/contactenos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
  </body>
</html>