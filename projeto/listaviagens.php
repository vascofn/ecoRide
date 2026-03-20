
<!DOCTYPE html>
<html>
<head>
    <title>Web Service EcoRide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            padding: 20px;
        }
        img {
            max-width: 150px; 
            height: auto;
            display: block;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <h1>GRUPO 10</h1>
    <img src="imagens/logoFCUL.png">

    <?php
    require_once "../nusoap/lib/nusoap.php";
    $latitudeFCUL = "38.756639";
    $longitudeFCUL = "-9.156338";


    $client = new nusoap_client(
        'http://appserver-01.alunos.di.fc.ul.pt/~asw10/projeto/listaviagensBD.php');
    $error = $client->getError();
    $result = $client->call('listaviagens', array('latFCUL' => $latitudeFCUL, 'lngFCUL' => $longitudeFCUL));	//handle errors
    
    echo "<h2>Pedido</h2>";
    echo "<pre>" . htmlspecialchars($client->request, ENT_QUOTES) . "</pre>";
    echo "<h2>Resposta</h2>";
    echo "<pre>" . htmlspecialchars($client->response, ENT_QUOTES) . "</pre>";
    
    if ($client->fault)
    {   //check faults
    }
    else {    $error = $client->getError();		 //handle errors
                echo "<h2>$result</h2>";
    }
    ?>
    

</body>
</html> 