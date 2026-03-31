#!/usr/bin/php-cgi
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional">
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"> 
  <title>Entra Temps</title>
  <link rel="stylesheet" href="exemple.css" type="text/css"> 
</head>
<body>
<?php 
  include 'funcions.php';
  iniciaSessio();
  connecta($conn);
  $codiCursa=$_POST['codiCursa'];
  
  echo "<h2>Entra Temps</h2>";
		
  $consulta = "SELECT v.propietari AS Usuari, p.personatge AS Personatge, v.codi AS Vehicle
              FROM participantsCurses p
              JOIN vehicles v ON p.vehicle = v.codi
              WHERE p.cursa='".$_POST['codiCursa']."'";

  $comanda = oci_parse($conn, $consulta);
  if (!$comanda) { 
    mostraErrorParser($comanda); 
  } // mostrem error i avortem
  
  $exit = oci_execute($comanda);
  if (!$exit) { 
    mostraErrorExecucio($comanda); 
  } // mostrem error i avortem
  
  $numColumnes = oci_num_fields($comanda);
  
  // mostrem les capceleres
  echo "<form action='desaTemps.php' method='post'>"; // Formulario para guardar los tiempos
  echo "<table>\n";
  echo "  <tr>";
  for ($i = 1; $i <= $numColumnes; $i++) {
    echo "<th>" . htmlentities(oci_field_name($comanda, $i), ENT_QUOTES) . "</th>"; 
  }
  echo "<th>Temps</th>"; // Añadimos una columna para el tiempo
  echo "</tr>\n";
  
  // recorrem les files
  while (($row = oci_fetch_array($comanda, OCI_ASSOC + OCI_RETURN_NULLS)) != false) {
    echo "  <tr>";
    foreach ($row as $column => $element) {
      echo "<td>" . ($element !== null ? htmlentities($element, ENT_QUOTES) : "&nbsp;") . "</td>";
    }
    // Campo de entrada para el tiempo
    echo "<td><input type='text' name='temps[" . $row['VEHICLE'] . "]' /></td>"; 
    echo "</tr>\n";
  }

  echo "</table>\n";
  echo "<input type='hidden' name='codiCursa' value='" . $codiCursa . "' />"; // Añadimos el código de la carrera
  echo "<input type='submit' value='Guardar Temps' />"; // Botón para enviar el formulario
  echo "</form>\n";

  oci_free_statement($comanda);
  oci_close($conn);
  peu("Tornar al menú principal","menu.php");
?>
</body>
</html>
