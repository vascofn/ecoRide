<?php
require_once "../nusoap/lib/nusoap.php";

function ListaViagens($latFCUL, $lngFCUL)
{
    $dbhost="appserver-01.alunos.di.fc.ul.pt";
	$dbuser="asw10";	$dbpass="InformaticaUA2324";	$dbname="asw10";
	//Cria a ligação à BD
	$conn=mysqli_connect($dbhost,$dbuser,$dbpass,$dbname);
	//Verifica a ligação à BD
	if(mysqli_connect_error()){die("Database connection failed:".mysqli_connect_error());}

	$sql="SELECT * FROM Viagem WHERE (longitudeOrigem  = '$lngFCUL' AND latitudeOrigem = '$latFCUL')
    OR (longitudeDestino = '$lngFCUL' AND latitudeDestino = '$latFCUL')";
	$result=mysqli_query($conn,$sql);
	while($row=mysqli_fetch_array($result,MYSQLI_NUM))
	{
		$html[]="<tr><td>".implode("</td><td>",$row)."</td></tr>";
	}
	$html="<table>".implode("\n",$html)."</table>";	
	// echo $html;
	mysqli_close($conn);
	return $html;
}

$server = new soap_server();
$server->configureWSDL('ecoridewsdl', 'urn:ecoridewsdl');
$server->register("listaviagens", // nome metodo
array('latFCUL' => 'xsd:string', 'lngFCUL' => 'xsd:string' ), // input
array('return' => 'xsd:string'), // output
	'uri:ecoridewsdl', // namespace
	'urn:ecoridewsdl#listaviagens', // SOAPAction
	'rpc', // estilo
	'encoded' // uso
);

@$server->service(file_get_contents("php://input"));

?>