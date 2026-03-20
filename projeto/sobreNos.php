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
} 

include "conecta.php";
$stmt2 = $conn->prepare("SELECT COUNT(*) AS nViagens FROM Reserva");
$stmt2->execute();
$resultado2 = $stmt2->get_result();

if($resultado2->num_rows > 0){
  $resultadoViagens = $resultado2->fetch_assoc();
  $nViagens = $resultadoViagens["nViagens"];
}

$stmt2 = $conn->prepare("SELECT COUNT(nif) AS nPassageiros FROM User WHERE tipo = 'Passageiro'");
$stmt2->execute();
$resultado2 = $stmt2->get_result();

if($resultado2->num_rows > 0){
  $resultadoPassageiros = $resultado2->fetch_assoc();
  $nPassageiros = $resultadoPassageiros["nPassageiros"];
}

$stmt2 = $conn->prepare("SELECT COUNT(nif) AS nCondutores FROM User WHERE tipo = 'Condutor'");
$stmt2->execute();
$resultado2 = $stmt2->get_result();

if($resultado2->num_rows > 0){
  $resultadoCondutores = $resultado2->fetch_assoc();
  $nCondutores = $resultadoCondutores["nCondutores"];
}

$stmt2 = $conn->prepare("SELECT AVG(avaliacao) AS viagensAvaliadas FROM Reserva");
$stmt2->execute();
$resultado2 = $stmt2->get_result();

if($resultado2->num_rows > 0){
  $resultadoAvaliacoes = $resultado2->fetch_assoc();
  $viagensBemAvaliadas = round($resultadoAvaliacoes["viagensAvaliadas"], 1) ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles/menu.css">
    <link rel="stylesheet" href="styles/sobrenos.css">
    <title>Sobre Nós</title>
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
              <a class="nav-link active" href="sobrenos.php">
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
    <section class="py-5 bg-white">
      <div class="container py-4">
        <div class="row align-items-center g-5">
          <div class="col-lg-6">
            <h2 class="display-6 fw-bold mb-4">A Nossa Missão</h2>
            
            <div class="pe-lg-9">
              <p class="lead mb-4">
              Na EcoRide, a nossa missão é revolucionar a mobilidade urbana,
              oferecendo uma experiência de partilha de viagens sustentável, 
              acessível e conveniente. Comprometemo-nos a reduzir as emissões de carbono, 
              diminuir a congestão do trânsito e promover um futuro mais ecológico - uma viagem de cada vez.
              Através de tecnologia inovadora e práticas amigas do ambiente, capacitamos as comunidades a 
              viajar de forma mais inteligente, limpa e eficiente. A EcoRide é mais do que uma simples viagem; 
              é um passo rumo a um amanhã sustentável.
              </p>
              
              <a href="contactenos.php" class="btn btn-success btn-lg w-100 mt-3 px-4">
                Contacte-nos
              </a>
            </div>
          </div>
          
          <div class="col-lg-6">
            <div class="ratio ratio-16x9 rounded overflow-hidden shadow">
              <img src="imagens/loginCar.jpg" alt="Equipe EcoRide" class="object-fit-cover">
            </div>
          </div>
        </div>
      </div>
    </section>
    <hr class="mx-auto" style="width: 85%;">
    <section class="py-5 bg-white">
      <div class="container py-4">
        <div class="row text-center">
          <div class="col-md-3">
            <div class="counter-box p-4">
              <h2 class="display-4 text-success fw-bold"><?php echo htmlspecialchars($nCondutores); ?></h2>
              <p class="text-muted">Condutores registados</p>
            </div>
          </div>
          <div class="col-md-3">
            <div class="counter-box p-4">
              <h2 class="display-4 text-success fw-bold"><?php echo htmlspecialchars($nPassageiros); ?></h2>
              <p class="text-muted">Passageiros registados</p>
            </div>
          </div>
          <div class="col-md-3">
            <div class="counter-box p-4">
              <h2 class="display-4 text-success fw-bold"><?php echo htmlspecialchars($nViagens); ?></h2>
              <p class="text-muted">Viagens realizadas</p>
            </div>
          </div>
          <div class="col-md-3">
            <div class="counter-box p-4">
              <h2 class="display-4 text-success fw-bold"><?php echo htmlspecialchars($viagensBemAvaliadas); ?>/5</h2>
              <p class="text-muted">Média de avaliações dos condutores</p>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="py-5 bg-light">
      <div class="container py-4">
        <div class="text-center mb-5">
          <h2 class="fw-bold">Como funciona a EcoRide</h2>
          <p class="lead text-muted">Conectamos condutores e passageiros de forma fácil, rápida e segura</p>
        </div>
        
        <div class="row g-4">
          <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body text-center p-4">
                <div class="icon-box bg-success bg-opacity-10 text-success rounded-circle mb-4 mx-auto" style="width: 80px; height: 80px; line-height: 80px;">
                  <i class="bi bi-search-heart fs-3"></i>
                </div>
                <h4>1. Encontre e/ou ofereça uma viagem</h4>
                <p>Procure viagens disponíveis ou registe a sua própria viagem, registando os lugares disponíveis</p>
              </div>
            </div>
          </div>
          
          <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body text-center p-4">
                <div class="icon-box bg-success bg-opacity-10 text-success rounded-circle mb-4 mx-auto" style="width: 80px; height: 80px; line-height: 80px;">
                  <i class="bi bi-people fs-3"></i>
                </div>
                <h4>2. Conecte-se</h4>
                <p>Conheça o seu condutor ou passageiro(s) através das informações de contacto e/ou avaliações</p>
              </div>
            </div>
          </div>
          
          <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body text-center p-4">
                <div class="icon-box bg-success bg-opacity-10 text-success rounded-circle mb-4 mx-auto" style="width: 80px; height: 80px; line-height: 80px;">
                  <i class="bi bi-emoji-smile fs-3"></i>
                </div>
                <h4>3. Viaje</h4>
                <p>Desfrute da viagem, enquanto reduz custos e ajuda o ambiente</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="py-5 bg-white">
      <div class="container py-4">
        <div class="row align-items-center">
          <div class="col-lg-6 order-lg-2">
            <img src="imagens/viagem.jpg" alt="" class="img-fluid rounded shadow mb-5 mb-lg-0">
          </div>
          <div class="col-lg-6 order-lg-1 pe-lg-5">
            <h2 class="fw-bold mb-4">Porque escolher a EcoRide?</h2>
            
            <div class="d-flex mb-4 align-items-start">
              <div class="flex-shrink-0 me-3">
                <div class="d-flex align-items-center justify-content-center bg-success text-white rounded-circle" style="width: 50px; height: 50px;">
                  <i class="bi bi-cash-coin fs-5"></i>
                </div>
              </div>
              <div class="flex-grow-1">
                <h4 class="mt-1">Economize dinheiro</h4>
                <p class="text-muted mb-0">Divida os custos da viagem com outras pessoas</p>
              </div>
            </div>
            
            <div class="d-flex mb-4 align-items-start">
              <div class="flex-shrink-0 me-3">
                <div class="d-flex align-items-center justify-content-center bg-success text-white rounded-circle" style="width: 50px; height: 50px;">
                  <i class="bi bi-tree fs-5"></i>
                </div>
              </div>
              <div class="flex-grow-1">
                <h4 class="mt-1">Cuide do ambiente</h4>
                <p class="text-muted mb-0">Cada viagem partilhada significa menos automóveis a circular</p>
              </div>
            </div>
            
            <div class="d-flex mb-4 align-items-start">
              <div class="flex-shrink-0 me-3">
                <div class="d-flex align-items-center justify-content-center bg-success text-white rounded-circle" style="width: 50px; height: 50px;">
                  <i class="bi bi-shield-check fs-5"></i>
                </div>
              </div>
              <div class="flex-grow-1">
                <h4 class="mt-1">Segurança garantida</h4>
                <p class="text-muted mb-0">Há um grande monitoramento das contas criadas, de modo a garantir a veracidade das mesmas</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="py-5 bg-light">
      <div class="container py-4">
        <div class="text-center mb-5">
          <h2 class="fw-bold">Sobre os criadores</h2>
          <p class="lead text-muted">Conheça a equipa por trás da EcoRide</p>
        </div>
        
        <div class="row g-4">
          <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body p-4 text-center">
                  <img src="imagens/FotosDePerfil/default.jpg" class="img-fluid rounded shadow mb-4" width="100%" height="auto" alt="Utilizador">
                  <h4 class="fw-bold mb-2">Leonor Leal</h4>
                  <p class="text-success mb-3">Programadora</p>
                  <p class="mb-3">Estudante do curso de Tecnologias de Informação na Faculdade de Ciências da Universidade de Lisboa. Implementou a EcoRide no ano letivo de 2024/2025, no âmbito da disciplina de Aplicações e Serviços Web</p>
                  <div class="d-flex justify-content-center gap-2">
                    <a class="text-dark"><i class="bi bi-linkedin fs-5"></i></a>
                    <a href="https://github.com/LeonorLeal13" class="text-dark"><i class="bi bi-github fs-5"></i></a>
                    <a href="mailto:fc62210@alunos.fc.ul.pt" class="text-dark"><i class="bi bi-envelope fs-5"></i></a>
                  </div>
              </div>
            </div>
          </div>
          
          <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body p-4 text-center">
                <img src="imagens/FotosDePerfil/default.jpg" class="img-fluid rounded shadow mb-4" width="100%" height="auto" alt="Utilizador">
                <h4 class="fw-bold mb-2">Sara Santos</h4>
                <p class="text-success mb-3">Programadora</p>
                <p class="mb-3">Estudante do curso de Tecnologias de Informação na Faculdade de Ciências da Universidade de Lisboa. Implementou a EcoRide no ano letivo de 2024/2025, no âmbito da disciplina de Aplicações e Serviços Web</p>
                <div class="d-flex justify-content-center gap-2">
                  <a class="text-dark"><i class="bi bi-linkedin fs-5"></i></a>
                  <a href="https://github.com/miau122" class="text-dark"><i class="bi bi-github fs-5"></i></a>
                  <a href="mailto:fc62236@alunos.fc.ul.pt" class="text-dark"><i class="bi bi-envelope fs-5"></i></a>
                </div>
              </div>
            </div>
          </div>
          
          <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
              <div class="card-body p-4 text-center">
                <img src="imagens/FotosDePerfil/default.jpg" class="img-fluid rounded shadow mb-4" width="100%" height="auto" alt="Utilizador">
                <h4 class="fw-bold mb-2">Vasco Nunes</h4>
                <p class="text-success mb-3">Programador</p>
                <p class="mb-3">Estudante do curso de Tecnologias de Informação na Faculdade de Ciências da Universidade de Lisboa. Implementou a EcoRide no ano letivo de 2024/2025, no âmbito da disciplina de Aplicações e Serviços Web</p>
                <div class="d-flex justify-content-center gap-2">
                  <a class="text-dark"><i class="bi bi-linkedin fs-5"></i></a>
                  <a href="https://github.com/vascofn" class="text-dark"><i class="bi bi-github fs-5"></i></a>
                  <a href="mailto:fc62234@alunos.fc.ul.pt" class="text-dark"><i class="bi bi-envelope fs-5"></i></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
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