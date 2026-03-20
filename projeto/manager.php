<?php 
session_start();
ini_set('display_errors',1);
ini_set('display_startup_erros',1);
error_reporting(E_ALL);

include "conecta.php";

if (isset($_GET['apagar']) && is_numeric($_GET['apagar'])) {
    $id_viagem = intval($_GET['apagar']);

    $stmt = $conn->prepare("DELETE FROM Viagem WHERE id = ?");
    $stmt->bind_param("i", $id_viagem);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        $_SESSION['mensagem'] = "Viagem apagada com sucesso.";
    } else {
        $_SESSION['mensagem'] = "Erro ao apagar a viagem.";
    }

    $stmt->close();
    header("Location: manager.php");
    exit;
}

if(isset($_SESSION["userLogado"])){
  $userLogado = $_SESSION["userLogado"];
  $email = $userLogado["Email"]; 
  $tipo = $userLogado["Tipo"];

  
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
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="styles/menu.css">
    <link rel="stylesheet" href="styles/manager.css"> 
    <script src="scripts/contactenos.js"></script>
    <title>Administrador</title>
    <script>
  let viagemParaApagar = null;

  function confirmarApagar(id) {
    viagemParaApagar = id;
    document.getElementById("popupConfirmacao").style.display = "flex";
  }

  function fecharPopup() {
    document.getElementById("popupConfirmacao").style.display = "none";
    viagemParaApagar = null;
  }

  function confirmarApagarSim() {
    if (viagemParaApagar !== null) {
      window.location.href = 'manager.php?apagar=' + viagemParaApagar;
    } else {
      alert("Erro: Nenhuma viagem selecionada.");
    }
  }

  function mostrarInfoViagem(id) {
  fetch('info_viagem.php?id=' + id)
    .then(response => response.json())
    .then(data => {
      if (data.erro) {
        document.getElementById('conteudoInfoViagem').innerHTML = "<p>" + data.erro + "</p>";
      } else {
        document.getElementById('conteudoInfoViagem').innerHTML = `
          <p><strong>ID:</strong> ${data.id}</p>
          <p><strong>Origem:</strong> ${data.origem}</p>
          <p><strong>Destino:</strong> ${data.destino}</p>
          <p><strong>Preço:</strong> ${data.preco}€</p>
          <p><strong>Data/Hora:</strong> ${data.dataHora}</p>
          <p><strong>Condutor:</strong> ${data.condutor}</p>
          <p><strong>Passageiros:</strong> ${data.passageiros.join(', ')}</p>
        `;
      }

      document.getElementById('popupInfo').style.display = 'flex';
    })
    .catch(error => {
      document.getElementById('conteudoInfoViagem').innerHTML = "<p>Erro ao carregar informações.</p>";
      document.getElementById('popupInfo').style.display = 'flex';
    });
}

function fecharPopupInfos() {
  document.getElementById('popupInfo').style.display = 'none';
}
</script>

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
    <main class="py-4">
      <p class="text-center fs-1 text-muted">ADMINISTRADOR</p>
      <div class="container-fluid h-100">
        <div class="row h-100">
          <div class="d-none d-lg-block col-lg-3 h-100">
            <div class="btn-grid d-flex flex-column h-100">
              <form method="POST" class="h-100">
                  <button class="btn w-100 h-100" type="submit" name="mostrar_utilizadores">Utilizadores</button>
              </form>
              <form method="POST" class="h-100">
                  <button class="btn w-100 h-100" type="submit" name="mostrar_condutores">Condutores</button>
              </form>
              <form method="POST" class="h-100">
                  <button class="btn w-100 h-100" type="submit" name="mostrar_viagens">Viagens</button>
              </form>
              <form method="POST" class="h-100">
                  <button class="btn w-100 h-100" type="submit" name="mostrar_carros">Veículos</button>
              </form>
              <form method="POST" class="h-100">
                  <button class="btn w-100 h-100" type="submit" name="mostrar_passgeiros">Passageiros</button>
              </form>
              <form method="POST" class="h-100">
                  <button class="btn w-100 h-100" type="submit" name="mostrar_percentagem_users">Percentagem de utilizadores</button>
              </form>
              <form method="POST" class="h-100">
                  <button class="btn w-100 h-100" type="submit" name="mostrar_média_notas">Estatísticas das notas</button>
              </form>
              <form method="POST" class="h-100">
                  <button class="btn w-100 h-100" type="submit" name="mostrar_nr_viagens">Nº de viagens por utilizador</button>
              </form>
              <form method="POST" class="h-100">
                  <button class="btn w-100 h-100" type="submit" name="mostrar_contactos">Contactos por utilizadores</button>
              </form>
            </div>
          </div>
          <div class="col-12 col-lg-9 h-auto">
            <div class="container table-responsive p-3 h-auto w-auto">
              <?php
                 if (isset($_POST['mostrar_utilizadores'])) {
                  $query = "SELECT U.nif, U.nome, U.email, U.nTelefone, U.tipo FROM User U";
                  $stmt = $conn->prepare($query);
                  $stmt->execute();
                  $result = $stmt->get_result();
              
                  if ($result->num_rows > 0) {
                      echo "<h3>Utilizadores</h3>";
                      echo "<table border='1' class='table table-striped'>";
                      echo "<thead class='table-dark'>
                              <tr>
                                  <th>NIF</th>
                                  <th>Nome</th>
                                  <th>Email</th>
                                  <th>Telefone</th>
                                  <th>Tipo</th>
                              </tr>
                            </thead>";
                      echo "<tbody>";
              
                      while ($row = $result->fetch_assoc()) {
                          echo "<tr class='tabela-hover'>";
                          echo "<td>" . htmlspecialchars($row['nif']) . "</td>";
                          echo "<td>" . htmlspecialchars($row['nome']) . "</td>";
                          echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                          echo "<td>" . htmlspecialchars($row['nTelefone']) . "</td>";
                          echo "<td>" . htmlspecialchars($row['tipo']) . "</td>";
                          echo "</tr>";
                      }
              
                      echo "</tbody>";
                      echo "</table>";
                  } else {
                      echo "<p>Nenhum utilizador encontrado.</p>";
                  }
              
              
                
                    $stmt->close();
                }
              
                if (isset($_POST['mostrar_condutores'])) {
                  $query = "SELECT U.nif, U.nome, U.email, U.nTelefone, C.matriculaCarro FROM Condutor C
                            JOIN User U ON C.nifCondutor = U.nif
                            GROUP BY U.nif, U.nome, U.email, U.nTelefone, C.matriculaCarro";
                  $stmt = $conn->prepare($query);
                  $stmt->execute();
                  $result = $stmt->get_result();
                  echo "<h3>Condutores</h3>";

              
                  if ($result->num_rows > 0) {
                      echo "<table border='1' class='table table-striped'>";
                      echo "<thead class='table-dark'><tr><th>NIF</th><th>Nome</th><th>Email</th><th>Nº de telefone</th><th>Matrícula do Veículo</th></tr></thead>";
                      echo "<tbody>";
              
                      while ($row = $result->fetch_assoc()) {
                          echo "<tr>";
                          echo "<td>" . htmlspecialchars($row['nif']) . "</td>";
                          echo "<td>" . htmlspecialchars($row['nome']) . "</td>";
                          echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                          echo "<td>" . htmlspecialchars($row['nTelefone']) . "</td>";
                          echo "<td>" . htmlspecialchars($row['matriculaCarro']) . "</td>";
                          echo "</tr>";
                      }
              
                      echo "</tbody>";
                      echo "</table>";
                  } else {
                      echo "<p>Nenhum condutor encontrado.</p>";
                  }
              
                  $stmt->close();
              }
                  
                  if (isset($_POST['mostrar_carros'])) {
                  $query = "SELECT matriculaCarro, matriculaNormalizada, marcaCarro, modeloCarro, corCarro FROM Condutor;";                  
                  $stmt = $conn->prepare($query);
                  $stmt->execute();
                  $result = $stmt->get_result();
                  echo "<h3>Veículos</h3>";
                  if ($result->num_rows > 0) {
                   
                    echo "<table border='1' class='table table-striped'>";
                      echo "<thead class='table-dark'><tr><th>Marca do Veículo</th><th>Modelo do Veículo</th><th>Matrícula do Veículo</th><th>Cor do Veículo</th></tr></thead>";
                      echo "<tbody>";
                    

                    while ($row = $result->fetch_assoc()) {
                      echo "<tr>
                              <td>" . htmlspecialchars($row['marcaCarro']) . "</td>
                              <td>" . htmlspecialchars($row['modeloCarro']) ."</td>
                              <td>" . htmlspecialchars($row['matriculaCarro']) . "</td>
                              <td>" . htmlspecialchars($row['corCarro']) . "</td>
                            </tr>";
                    }

                    echo "</tbody></table>";
                    }
                    else{
                      echo "<p>Nenhum veículo encontrado</p>";
                    }
                    $stmt->close();
                  
                }

              
                  if (isset($_POST['mostrar_viagens'])) {
                      $query = "SELECT id, preco, ruaOrigem, localidadeOrigem, numeroOrigem, ruaDestino, localidadeDestino, numeroDestino, dataHora FROM Viagem";
                      $stmt = $conn->prepare($query);
                      $stmt->execute();
                      $result = $stmt->get_result();
                      echo "<h3>Viagens</h3>";
                      if ($result->num_rows > 0) {
                        
                        echo "<table border='1' class='table table-striped'>";
                        echo "<thead class='table-dark'><tr><th>ID</th><th>Preço</th><th>Origem</th><th>Destino</th><th>Data/Hora</th><th></th></tr></thead>";
                        echo "<tbody>";
                      
                        while ($row = $result->fetch_assoc()) {
                          $origem = htmlspecialchars($row['ruaOrigem']) . ", " . htmlspecialchars($row['numeroOrigem']) . " - " . htmlspecialchars($row['localidadeOrigem']);
                          $destino = htmlspecialchars($row['ruaDestino']) . ", " . htmlspecialchars($row['numeroDestino']) . " - " . htmlspecialchars($row['localidadeDestino']);
              
                          echo "<tr>
                                  <td>" . htmlspecialchars($row['id']) . "</td>
                                  <td>" . htmlspecialchars($row['preco']) . "€</td>
                                  <td>" . htmlspecialchars($origem) . "</td>
                                  <td>" . htmlspecialchars($destino) . "</td>
                                  <td>" . htmlspecialchars($row['dataHora']) . "</td>
                                  <td>";

                                    echo "<button 
                                      class='btn btn-sm btn-danger' 
                                      onclick='confirmarApagar(" . $row['id'] . ")'>
                                      <img src='imagens/lixo.webp' alt='Apagar' style='width: 20px; height: 20px;'>
                                    </button>";
                                    echo "       ";
                                    echo "<button 
                                    class='btn btn-sm btn-info action-btn' 
                                    onclick='mostrarInfoViagem(" . $row['id'] . ")'>
                                    <img src='imagens/info.png' alt='Info' style='width: 20px; height: 20px;'>
                                  </button>
                                  </td>
                                </tr>";
                      }
                      
                      echo "</tbody></table>";
                      echo "<div id='popupConfirmacao'>
                              <div style='background:white; padding:20px; border-radius:10px; text-align:center;'>
                                <h3>Apagar viagem</h3>
                                <p>Deseja mesmo apagar esta viagem?</p>
                                <button class='btn btn-danger' onclick='confirmarApagarSim()'>Sim</button>
                                <button class='btn btn-secondary' onclick='fecharPopup()'>Não</button>
                              </div>
                            </div>"; 

                            echo "<div id='popupInfo' style='display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.5); z-index:1000; justify-content:center; align-items:center;'>
                            <div style='background:white; padding:20px; border-radius:10px; text-align:center;'>
                              <h3>Informações da viagem</h3>
                              <div id='conteudoInfoViagem'></div>
                              <button class='btn' onclick='fecharPopupInfos()'>Ok</button>
                            </div>
                          </div>";
                     
                      }     
                    else{
                      echo "<p>Nenhuma viagem registada</p>";
                    }
                      $stmt->close();
                    
                  }

                  if (isset($_POST['mostrar_passgeiros'])) {
                      $query = "SELECT nif, nome, email, nTelefone, fotoPerfil FROM User WHERE tipo = 'Passageiro'";
                      $stmt = $conn->prepare($query);
                      $stmt->execute();
                      $result = $stmt->get_result();
                      echo "<h3>Passageiros</h3>";

                      if ($result->num_rows > 0) {
                        echo "<table border='1' class='table table-striped'>";
                        echo "<thead class='table-dark'>
                                <tr>
                                    <th>NIF</th>
                                    <th>Nome</th>
                                    <th>Email</th>
                                    <th>Nº de Telefone</th>
                                    <th>Foto de Perfil</th>
                                </tr>
                              </thead>";
                        echo "<tbody>";
                
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['nif']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['nome']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['nTelefone']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['fotoPerfil']) . "</td>";
                            echo "</tr>";
                        }
                
                        echo "</tbody></table>";
                    } else {
                        echo "Nenhum passageiro encontrado.";
                    }

                      $stmt->close();
                  }

                  if (isset($_POST['mostrar_média_notas'])) {
                    $query_media = "SELECT AVG(avaliacao) as media FROM Reserva";
                    $stmt = $conn->prepare($query_media);
                    $stmt->execute();
                    $result_media = $stmt->get_result();
                    $media = $result_media->fetch_assoc()['media'];
                
                    $query_avaliacoes = "SELECT avaliacao FROM Reserva ORDER BY avaliacao";
                    $stmt = $conn->prepare($query_avaliacoes);
                    $stmt->execute();
                    $result_avaliacoes = $stmt->get_result();
                    $avaliacoes = [];
                    
                    while ($row = $result_avaliacoes->fetch_assoc()) {
                        $avaliacoes[] = htmlspecialchars($row['avaliacao']);
                    }
                    
                    $mediana = null;
                    $num_avaliacoes = count($avaliacoes);
                    
                    if ($num_avaliacoes > 0) {
                        if ($num_avaliacoes % 2 == 0) {
                            // Se o número de avaliações for par, a mediana é a média dos dois valores centrais
                            $mediana = ($avaliacoes[$num_avaliacoes / 2 - 1] + $avaliacoes[$num_avaliacoes / 2]) / 2;
                        } else {
                            // Se o número de avaliações for ímpar, a mediana é o valor central
                            $mediana = $avaliacoes[floor($num_avaliacoes / 2)];
                        }
                    }
                
                    // Exibir a média e a mediana em uma tabela
                    echo "<h3>Estatísticas das Notas</h3>";

                      
                    
                    if ($media !== null && $mediana !== null) {
                      echo "<table border='1' class='table table-striped'>";
                      echo "<thead class='table-dark'>
                              <tr>
                                  <th>Média das Notas</th>
                                  <th>Mediana das Notas</th>
                              </tr>
                            </thead>";
                      echo "<tbody>";
                        echo "<tr>
                                <td>" . number_format($media, 2) . "</td>
                                <td>" . number_format($mediana, 2) . "</td>
                              </tr>";

                              echo "</tbody></table>";
                    } else {
                        echo "<p>Nenhuma viagem registada</p>";
                    }
                    
                    
                
                    $stmt->close();
                }

                if (isset($_POST['mostrar_nr_viagens'])) {
                  $query_condutor = "SELECT U.nif, U.nome, COUNT(V.id) as viagens_condutor 
                                      FROM User U 
                                      JOIN Condutor C ON U.nif = C.nifCondutor
                                      JOIN Viagem V ON C.nifCondutor = U.nif
                                      GROUP BY U.nif, U.nome";
                  $stmt = $conn->prepare($query_condutor);
                  $stmt->execute();
                  $result_condutor = $stmt->get_result();

                  $query_passageiro = "SELECT U.nif, U.nome, COUNT(R.idViagem) as viagens_passageiro 
                                        FROM User U 
                                        JOIN Reserva R ON U.nif = R.nifPassageiro 
                                        GROUP BY U.nif, U.nome";
                  $stmt = $conn->prepare($query_passageiro);
                  $stmt->execute();
                  $result_passageiro = $stmt->get_result();
              
                  echo "<h3>Número de Viagens por Utilizador</h3>";
                  if ($result_passageiro->num_rows > 0 or $result_condutor->num_rows > 0) {
                    echo "<table border='1' class='table table-striped'>";
                    echo "<thead class='table-dark'><tr>
                            <th>NIF</th>
                            <th>Nome</th>
                            <th>Viagens como Condutor</th>
                            <th>Viagens como Passageiro</th>
                            <th>Percentagem Condutor</th>
                            <th>Percentagem Passageiro</th>
                          </tr></thead>";
                    echo "<tbody>";
                
                    $viagens_utilizadores = [];
                
                    while ($row = $result_condutor->fetch_assoc()) {
                        $nif = htmlspecialchars($row['nif']);
                        $viagens_utilizadores[$nif]['nome'] = htmlspecialchars($row['nome']);
                        $viagens_utilizadores[$nif]['viagens_condutor'] = htmlspecialchars($row['viagens_condutor']);
                    }
                
                    while ($row = $result_passageiro->fetch_assoc()) {
                        $nif = htmlspecialchars($row['nif']);
                        $viagens_utilizadores[$nif]['nome'] = htmlspecialchars($row['nome']);
                        $viagens_utilizadores[$nif]['viagens_passageiro'] = htmlspecialchars($row['viagens_passageiro']);
                    }
                
                    foreach ($viagens_utilizadores as $nif => $dados) {
                        $nome = $dados['nome'];
                        $viagens_condutor = isset($dados['viagens_condutor']) ? $dados['viagens_condutor'] : 0;
                        $viagens_passageiro = isset($dados['viagens_passageiro']) ? $dados['viagens_passageiro'] : 0;
                        $total_viagens = $viagens_condutor + $viagens_passageiro;
                
                        $percent_condutor = ($total_viagens > 0) ? number_format(($viagens_condutor / $total_viagens) * 100, 0) . '%' : '0%';
                        $percent_passageiro = ($total_viagens > 0) ? number_format(($viagens_passageiro / $total_viagens) * 100, 0) . '%' : '0%';
                
                        echo "<tr>
                                <td>$nif</td>
                                <td>$nome</td>
                                <td>$viagens_condutor</td>
                                <td>$viagens_passageiro</td>
                                <td>$percent_condutor</td>
                                <td>$percent_passageiro</td>
                              </tr>";
                    }
                
                    echo "</tbody></table>";
                  }
                  else {
                    echo "<p>Nenhum registo encontrado.</p>";
                    }
              
                  $stmt->close();
              }

              if (isset($_POST['mostrar_contactos'])){
                  
                echo ' <h3>Mensagens recebidas</h3>
                <div class="row g-4">
                  <div class="col-lg-6">
                    <div class="card shadow-sm h-100">
                      <div class="card-body">
                        <form action="' . htmlspecialchars($_SERVER["PHP_SELF"]) . '" method="POST" enctype="multipart/form-data">
                          <div class="row g-3">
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
                              <button type="submit" class="btn btn-success" name="submitBtn">Pesquisar</button>
                            </div>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>';
              
              
                  }


                  if (isset($_POST['submitBtn'])) {
                    $assunto = $_POST['assunto'];
                    $subassunto = $_POST['subassunto'] ?? null;
                
                    echo "<h3>Mensagens Recebidas</h3>";
                    $subassunto = str_replace("-", " ", $subassunto);
                    if ($subassunto === null || $subassunto === "") {
                        $query_total = "SELECT nome, mensagem, email FROM Contactenos WHERE assunto = ? AND (subassunto IS NULL OR subassunto = '')";
                        $stmt = $conn->prepare($query_total);
                        $stmt->bind_param("s", $assunto);
                    } else {
                        $query_total = "SELECT nome, mensagem, email FROM Contactenos WHERE assunto = ? AND subassunto = ?";
                        $stmt = $conn->prepare($query_total);
                        $stmt->bind_param("ss", $assunto, $subassunto);
                    }
                
                    $stmt->execute();
                    $result = $stmt->get_result();
                
                    if ($result && $result->num_rows > 0) {
                        echo "<p>Assunto: $assunto</p>";
                        if ($subassunto !== null){
                          echo "<p>Sub-assunto: $subassunto</p>";
                        }
                        echo "<table class='table table-striped'>";
                        echo "<thead class='table-dark'>
                                <tr>
                                    <th>Nome</th>
                                    <th>Email</th>
                                    <th>Mensagem</th>
                                </tr>
                              </thead>";
                        echo "<tbody>";
                        while ($linha = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>" . htmlspecialchars($linha['nome']) . "</td>
                                    <td>" . htmlspecialchars($linha['email']) . "</td>
                                    <td>" . nl2br(htmlspecialchars($linha['mensagem'])) . "</td>
                                  </tr>";
                        }
                        echo "</tbody></table>";
                        
                    } else {
                        echo "<p>Nenhuma mensagem encontrada para o assunto selecionado.</p>";
                    }
                    echo '<form method="POST">
                    <button class="btn" type="submit" name="mostrar_contactos">Voltar</button>
                </form>';
                    $stmt->close();
                }
                
                
                
    

                  

                if (isset($_POST['mostrar_percentagem_users'])) {
                  $query_total = "SELECT COUNT(*) as total FROM User";
                  $stmt = $conn->prepare($query_total);
                  $stmt->execute();
                  $result_total = $stmt->get_result();

                  $query_condutores = "SELECT COUNT(*) as condutores FROM User WHERE tipo = 'Condutor'";
                  $stmt = $conn->prepare($query_condutores);
                  $stmt->execute();
                  $result_condutores = $stmt->get_result();

                  $query_passageiros = "SELECT COUNT(*) as passageiros FROM User WHERE tipo = 'Passageiro'";
                  $stmt = $conn->prepare($query_passageiros);
                  $stmt->execute();
                  $result_passageiros = $stmt->get_result();
              
                  if ($result_total && $result_condutores && $result_passageiros) {
                      $total = $result_total->fetch_assoc()['total'];
                      $condutores = $result_condutores->fetch_assoc()['condutores'];
                      $passageiros = $result_passageiros->fetch_assoc()['passageiros'];
              
                      if ($total > 0) {
                          $percent_condutores = ($condutores / $total) * 100;
                          $percent_passageiros = ($passageiros / $total) * 100;
                          echo '<!-- gráfico -->
                <canvas id="userChart"></canvas>';  
                      }
                  } else {
                      echo "Erro ao obter dados.";
                  }
              
                  $stmt->close();
                }
                ?>

        


                <?php
                  
                  
                           
                  $conn->close();
              
              ?>
            </div>
          </div>
          <div id="btnsResponsivos" class="d-lg-none col-12">
            <div class="row g-2 p-3">
              <div class="col-6">
                <form method="POST">
                      <button class="btn w-100" type="submit" name="mostrar_utilizadores">Utilizadores</button>
                  </form>
              </div>
              <div class="col-6">
                <form method="POST">
                    <button class="btn w-100" type="submit" name="mostrar_condutores">Condutores</button>
                </form>
              </div>
              <div class="col-6">
                <form method="POST">
                    <button class="btn w-100" type="submit" name="mostrar_viagens">Viagens</button>
                </form>
              </div>
              <div class="col-6">
                <form method="POST">
                    <button class="btn w-100" type="submit" name="mostrar_carros">Veículos</button>
                </form>
              </div>
              <div class="col-6">
                <form method="POST">
                    <button class="btn w-100" type="submit" name="mostrar_passgeiros">Passageiros</button>
                </form>
              </div>
              <div class="col-6">
                <form method="POST">
                    <button class="btn w-100" type="submit" name="mostrar_percentagem_users">Percentagem de utilizadores</button>
                </form>
              </div>
              <div class="col-6">
                <form method="POST">
                    <button class="btn w-100" type="submit" name="mostrar_média_notas">Estatísticas das notas</button>
                </form>
              </div>
              <div class="col-6">
                <form method="POST">
                    <button class="btn w-100" type="submit" name="mostrar_nr_viagens">Nº de viagens por utilizador</button>
                </form>
              </div>
              <div class="col-6">
                <form method="POST">
                    <button class="btn w-100" type="submit" name="mostrar_contactos">Contactos por utilizadores</button>
                </form>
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

    <script>
        var ctx = document.getElementById('userChart').getContext('2d');
        var userChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Utilizadores'],
                datasets: [
                    {
                        label: 'Percentagem de Condutores',
                        data: [<?php echo htmlspecialchars($percent_condutores); ?>],
                        backgroundColor: 'rgba(127, 255, 212, 0.7)', 
                        borderColor: 'grey',
                        borderWidth: 1
                    },
                    {
                        label: 'Percentagem de Passageiros',
                        data: [<?php echo htmlspecialchars($percent_passageiros); ?>],
                        backgroundColor: 'rgba(2, 48, 32, 0.7)', 
                        borderColor: 'grey',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true
                    },
                    datalabels: {
                        anchor: 'end',
                        align: 'top',
                        formatter: function(value) {
                            return value.toFixed(2) + "%"; 
                        },
                        color: 'black',
                        font: {
                            weight: 'bold',
                            size: 14
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            },
            plugins: [ChartDataLabels]
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>