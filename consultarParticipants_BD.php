#!/usr/bin/php-cgi
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional">
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"> 
  <title>Mostrar Participants</title>
  <link rel="stylesheet" href="exemple.css" type="text/css"> 
</head>
<body>
<?php
	include 'funcions.php';     
	iniciaSessio();
	connecta($conn);
	 $codiCursa=$_POST['codiCursa'];
	capcalera("Mostrar tots els Participants i vehicles de la cursa ".$codiCursa."");
	$consultaTemps="SELECT millorTemps FROM curses
					WHERE codi='".$_POST['codiCursa']."'";
	$comanda = oci_parse($conn, $consultaTemps);
	if (!$comanda) { mostraErrorParser($comanda);} // mostrem error i avortem
	$exit=oci_execute($comanda);
	if (!$exit) { mostraErrorExecucio($comanda);}
	$millorTemps=oci_fetch_array($comanda, OCI_RETURN_NULLS);
	
	//Si millorTemps es null la cursa no ha començat
	if(is_null($millorTemps[0])){
		// Mostrar el llistat de participants
		echo "<h2>Llistat de participants</h2>";
		$consulta="SELECT v.codi AS Vehicle, v.descripcio AS Descripcio, p.personatge AS Personatge
			FROM participantsCurses p
			JOIN vehicles v ON p.vehicle = v.codi
			WHERE p.cursa='".$_POST['codiCursa']."'";
	}
	else{
		// Si la cursa ja ha començat, mostrar la classificació
		echo "<h2>Classificació de la cursa</h2>";
		
		$consulta="SELECT v.codi AS Vehicle, v.descripcio AS Descripcio, p.personatge personatge, COALESCE(TO_CHAR(temps), 'Abandonat') AS temps
			FROM participantsCurses p
			JOIN vehicles v ON p.vehicle = v.codi
			WHERE cursa='".$_POST['codiCursa']."'
			ORDER BY p.temps ASC";
	}
	oci_free_statement($comanda);
	$comanda = oci_parse($conn, $consulta);
	if (!$comanda) { mostraErrorParser($comanda);} // mostrem error i avortem
	$exit=oci_execute($comanda);
	if (!$exit) { mostraErrorExecucio($comanda);} // mostrem error i avortem
	$numColumnes=oci_num_fields($comanda);
	// mostrem les capceleres
	echo "<table>\n";
	echo "  <tr>";
	for ($i=1;$i<=$numColumnes; $i++) {
		echo "<th>".htmlentities(oci_field_name($comanda, $i), ENT_QUOTES) . "</th>"; 
	}
	echo "</tr>\n";
	// recorrem les files
	while (($row = oci_fetch_array($comanda, OCI_ASSOC+OCI_RETURN_NULLS)) != false) {
		echo "  <tr>";
		foreach ($row as $element) {
			echo "<td>".($element !== null ? 
			             htmlentities($element, ENT_QUOTES) : 
			             "&nbsp;") . "</td>";
		}
		echo "</tr>\n";
	}
	echo "</table>\n";
	oci_free_statement($comanda);
	oci_close($conn);
  peu("Fer una altra consulta","consultaParticipants.php");
  peu("Tornar al menú principal","menu.php");
?>
</body>
</html>
