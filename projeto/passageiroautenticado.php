<?php 
if(isset($_SESSION["userLogado"])){
  $stm2 = $conn->prepare("SELECT min(preco) as precoMin, max(preco) as precoMax FROM Viagem WHERE dataHora >= NOW()");
  $stm2->execute();
  $resultado2 = $stm2->get_result();
  
  if($stm2){
    if($resultado2->num_rows > 0){
      $precos = $resultado2->fetch_assoc();
      $precoMin = $precos["precoMin"];
      $precoMax = $precos["precoMax"];
    } else {
      $precoMin = 0;
      $precoMax = 1000;
    }
  } else {
    $precoMin = 0;
    $precoMax = 1000;
  }
  
  $where = ["dataHora >= NOW()", "nLugares > 0"];
  $parametros = [];
  $tipos = '';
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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/15.7.1/nouislider.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/15.7.1/nouislider.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>    
    <link rel="stylesheet" href="styles/passageiro.css">
    <link rel="stylesheet" href="styles/menu.css">
    <title>Passageiro Autenticado</title>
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
    <main>
    <!-- Área de pesquisa -->
    <div id="initialSearch" class="container w-100 mt-5 mb-4">
      <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST">
        <div class="input-group">
          <input type="search" class="form-control" placeholder="Pesquisar viagens..." id="mainSearch" name="mainSearch" autocomplete="off"
          value="<?php echo !empty($_POST['mainSearch']) ? htmlspecialchars($_POST['mainSearch']) : '' ?>">
          <button class="btn btn-outline-secondary" type="button" id="filterToggle">
            <i class="fas fa-sliders-h"></i> Filtrar
          </button>
          <button class="btn btn-success" type="submit" name="searchSubmit" id="searchSubmit">
            <i class="fas fa-search"></i>
          </button>
        </div>
      </form>
    </div>
    <?php
    if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['searchSubmit']) && !empty($_POST["mainSearch"])){
      $searchTerm = "%" . trim($_POST["mainSearch"]) . "%";

      $where[] = "(localidadeOrigem LIKE ? OR
                  localidadeDestino LIKE ? OR
                  ruaOrigem LIKE ? OR
                  ruaDestino LIKE ?)";
      for($i = 0;$i < 4;$i++){
        $parametros[] = $searchTerm;
        $tipos = $tipos . "s";
      }
    }
    ?>

    <div id="searchArea" class="container w-100 mb-5" style="display: none;">
      <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST" class="bg-light p-4 rounded shadow-sm" id="filterForm">
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label for="origem" class="form-label small">Origem</label>
              <div class="input-group">
                <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                <input type="text" class="form-control" id="origem" name="origem" 
                placeholder="<?php echo !empty($_POST['origem']) ? htmlspecialchars($_POST['origem']) : 'Ex: Lisboa, Avenida da Liberdade'?>"
                value="<?php echo !empty($_POST['origem']) ? htmlspecialchars($_POST['origem']) : ''?>">
                <small class="text-muted" id="origemFeedback"></small>
              </div>
              <div id="mapOrigem" style="height: 250px; border-radius: 4px;"></div>
              <input type="hidden" id="origemLat" name="origemLat">
              <input type="hidden" id="origemLng" name="origemLng">
              <small class="text-muted">Clique no mapa para selecionar a origem</small>
            </div>
            <div class="col-md-6">
              <label for="destino" class="form-label small">Destino</label>
              <div class="input-group">
                <span class="input-group-text"><i class="fas fa-flag-checkered"></i></span>
                <input type="text" class="form-control" id="destino" name="destino" 
                placeholder="<?php echo !empty($_POST['destino']) ? htmlspecialchars($_POST['destino']) : 'Ex: Porto, Rua de Santa Catarina'?>"
                value="<?php echo !empty($_POST['destino']) ? htmlspecialchars($_POST['destino']) : ''?>">
                <small class="text-muted" id="destinoFeedback"></small>
              </div>
              <div id="mapDestino" style="height: 250px; border-radius: 4px;"></div>
              <input type="hidden" id="destinoLat" name="destinoLat">
              <input type="hidden" id="destinoLng" name="destinoLng">
              <small class="text-muted">Clique no mapa para selecionar o destino</small>
            </div>
          </div>

          <div class="row g-3 align-items-end">
            <div class="col-md-6">
              <label for="data" class="form-label small">Data</label>
              <input type="date" class="form-control" id="data" name="data"
              placeholder="<?php echo !empty($_POST['data']) ? htmlspecialchars($_POST['data']) : ''?>"
              value="<?php echo !empty($_POST['data']) ? htmlspecialchars($_POST['data']) : ''?>">
            </div>
            <div class="col-md-6">
              <label class="form-label small">Preço: <span id="precoValue">€<?php echo htmlspecialchars($_POST['precoMin'] ?? $precoMin) ?> - €<?php echo htmlspecialchars($_POST['precoMax'] ?? $precoMax) ?>"</span></label>
              <div id="precoRange" class="my-2"></div>
              <input type="hidden" id="precoMin" name="precoMin"
              value="<?php echo htmlspecialchars($_POST['precoMin'] ?? $precoMin) ?>"
              data-default-min="<?php echo htmlspecialchars($precoMin)?>">
              <input type="hidden" id="precoMax" name="precoMax"
              value="<?php echo htmlspecialchars($_POST['precoMax'] ?? $precoMax) ?>"
              data-default-max="<?php echo htmlspecialchars($precoMax)?>"> 
            </div>
          </div>
          <div class="row mt-4">
            <?php 
            if(!empty($_POST["origem"]) || !empty($_POST["destino"]) || !empty($_POST["data"]) || (isset($_POST["precoMin"]) && $_POST["precoMin"] != $precoMin) || (isset($_POST["precoMax"]) && $_POST["precoMax"] != $precoMax)){ ?>
              <div class="col-4">
                <button type="button" class="btn btn-outline-secondary w-100" id="hideFilters">
                  <i class="fas fa-times"></i> Ocultar Filtros
                </button>
              </div>
              <div class="col-4">
                <button type="button" id="limparFiltros" class="btn btn-outline-danger w-100">
                  <i class="fas fa-eraser"></i> Limpar
                </button>
              </div>
              <div class="col-4">
                <button type="submit" name="aplicarFiltros" id="aplicarFiltros" class="btn btn-success w-100">
                  <i class="fas fa-search me-1"></i> Pesquisar
                </button>
              </div>
            <?php } else { ?>
              <div class="col-6">
              <button type="button" class="btn btn-outline-secondary w-100" id="hideFilters">
                <i class="fas fa-times"></i> Ocultar Filtros
              </button>
            </div>
            <div class="col-6">
              <button type="submit" name="aplicarFiltros" id="aplicarFiltros" class="btn btn-success w-100">
                <i class="fas fa-search me-1"></i> Pesquisar
              </button>
            </div>
            <?php } ?>
          </div>
      </form>
    </div>
    <?php
    if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['aplicarFiltros'])){
      if(!empty($_POST["origem"])){
        $where[] = "localidadeOrigem LIKE ?";
        $parametros[] = "%" . trim($_POST["origem"]) . "%";
        $tipos = $tipos . "s";
      }

      if(!empty($_POST["origemLat"]) && !empty($_POST["origemLng"])){
        $origemLatFiltro = (float)$_POST["origemLat"];
        $origemLngFiltro = (float)$_POST["origemLng"];
        $raioKmOrigem = 5;

        #Formula de haversine
        #Compara distância de um ponto com as coordenadas na BD
        #Calcula distância (km) entre uma coordenada e outra, e verifica se está dentro do raio
        $where[] = "((6371 * ACOS(
                            COS(RADIANS(?)) * COS(RADIANS(latitudeOrigem)) *
                            COS(RADIANS(longitudeOrigem) - RADIANS(?)) +
                            SIN(RADIANS(?)) * SIN(RADIANS(latitudeOrigem))
                    )) <= ?)";
        $parametros[] = $origemLatFiltro;
        $parametros[] = $origemLngFiltro;
        $parametros[] = $origemLatFiltro;
        $parametros[] = $raioKmOrigem;
        $tipos .= "dddd";
      }

      if(!empty($_POST["destinoLat"]) && !empty($_POST["destinoLng"])){
        $destinoLatFiltro = (float)$_POST["destinoLat"];
        $destinoLngFiltro = (float)$_POST["destinoLng"];
        $raioKmDestino = 5;

        #Formula de haversine
        #Compara distância de um ponto com as coordenadas na BD
        #Calcula distância (km) entre uma coordenada e outra, e verifica se está dentro do raio 
        $where[] = "((6371 * ACOS(
                            COS(RADIANS(?)) * COS(RADIANS(latitudeDestino)) *
                            COS(RADIANS(longitudeDestino) - RADIANS(?)) +
                            SIN(RADIANS(?)) * SIN(RADIANS(latitudeDestino))
                    )) <= ?)";
        $parametros[] = $destinoLatFiltro;
        $parametros[] = $destinoLngFiltro;
        $parametros[] = $destinoLatFiltro;
        $parametros[] = $raioKmDestino;
        $tipos .= "dddd";
      }

      if(!empty($_POST["destino"])){
        $where[] = "localidadeDestino LIKE ?";
        $parametros[] = "%" . trim($_POST["destino"]) . "%";
        $tipos = $tipos . "s";
      }

      if(!empty($_POST["data"])){
        $where[] = "DATE(dataHora) = ?";
        $parametros[] = $_POST['data'];
        $tipos = $tipos . "s";
      }

      if(!empty($_POST["precoMin"])){
        $where[] = "preco >= ?";
        $parametros[] = (float)$_POST["precoMin"];
        $tipos = $tipos . "d";
      }

      if(!empty($_POST["precoMax"])){
        $where[] = "preco <= ?";
        $parametros[] = (float)$_POST["precoMax"];
        $tipos = $tipos . "d";
      }
    }

    $filtros = implode(" AND ", $where);
    ?>
    <!-- Viagens disponíveis - Atualizar com procura -->
    <section id="viagens-disponiveis" class="container w-100 mt-4 align-items-center">
        <?php 
          $stmt = $conn->prepare("SELECT * FROM Viagem WHERE $filtros ORDER BY dataHora ASC");

          if(!empty($parametros)){
            $stmt->bind_param($tipos, ...$parametros);
          }

          $stmt->execute();
          $resultado = $stmt->get_result();

          if($resultado->num_rows > 0){ ?>
            <h3 class="mb-4">Viagens Disponíveis</h3>
            
            <?php 
            while($viagem = $resultado->fetch_assoc()){ 
              $idViagem = $viagem["id"];
              $stmtNome = $conn->prepare("SELECT nome FROM User WHERE nif = ? and tipo = 'Condutor'");
              $stmtNome->bind_param("i", $viagem["nifCondutor"]);
              $stmtNome->execute();
              $resultado2 = $stmtNome->get_result();

              if ($resultado2->num_rows > 0) {
                $userData = $resultado2->fetch_assoc();
                $nomeCondutor = $userData["nome"];
              }

              $dataHoraPartida = new DateTime($viagem['dataHora']);
              $stmtAvaliacao = $conn->prepare("SELECT AVG(avaliacao) as media, COUNT(avaliacao) as total FROM Reserva
                                              WHERE idViagem IN (SELECT id FROM Viagem WHERE nifCondutor = ?)");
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
              
              ?>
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
                          <span class="me-3"><?php echo htmlspecialchars($nomeCondutor) ?></span>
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
                            <button class="btn btn-sm btn-success">Reservar</button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div></a>
            <?php }
          } else {
            echo "<div id='noResultsMessage' class='alert alert-info mt-3'>Nenhuma viagem encontrada</div>";
          }
        ?>
      </h2>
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
    <script src="scripts/passageiro.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>