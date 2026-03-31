#!/usr/bin/php-cgi
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional">
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"> 
  <title>Mostrar tots els vehicles</title>
  <link rel="stylesheet" href="exemple.css" type="text/css"> 
</head>
<body>
<?php
  include 'funcions.php';     
  iniciaSessio();
  connecta($conn);
  capcalera("Mostrar tots els vehicles"); 
	$consulta="SELECT v.codi, v.descripcio, v.color, v.combustible, v.consum,(TO_NUMBER(c.preuUnitat)*TO_NUMBER(v.consum))*100 AS Cost100km, u.nom||' '||u.cognoms AS propietari
				FROM vehicles v 
				JOIN usuaris u ON v.propietari=u.alias
				JOIN combustibles c ON v.combustible = c.descripcio";
	$comanda = oci_parse($conn, $consulta);
	if (!$comanda) { mostraErrorParser($comanda);} // mostrem error i avortem
	$exit=oci_execute($comanda);
	if (!$exit) { mostraErrorExecucio($comanda);} // mostrem error i avortem
	$numColumnes=oci_num_fields($comanda);
	// mostrem les capceleres
	 echo "<table>\n";
	  echo "  <tr>";
	  for ($i = 1; $i <= $numColumnes; $i++) {
		echo "<th>" . htmlentities(oci_field_name($comanda, $i), ENT_QUOTES) . "</th>"; 
	  }
	  echo "</tr>\n";
	  
	  // recorrem les files
	  while (($row = oci_fetch_array($comanda, OCI_ASSOC + OCI_RETURN_NULLS)) != false) {
		echo "  <tr>";
		foreach ($row as $column => $element) {
			echo "<td>" . ($element !== null ? htmlentities($element, ENT_QUOTES) : "&nbsp;") . "</td>";
		}
		echo "</tr>\n";
	  }

	  echo "</table>\n";
	  oci_free_statement($comanda);
	  oci_close($conn);
	  
	  peu("Tornar al menú principal", "menu.php");
	?>
	</body>
	</html>
