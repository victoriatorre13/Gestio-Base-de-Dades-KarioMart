#!/usr/bin/php-cgi
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional">
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"> 
  <title>Inscrpcio en una cursa</title>
  <link rel="stylesheet" href="exemple.css" type="text/css"> 
</head>
<body>
<?php 
    include 'funcions.php';     
    iniciaSessio();
    connecta($conn);
    capcalera("Inscripcio en una cursa"); 
 ?>
 
  <form action="InscripcioCursa_BD.php" method="post">
  <p><label>Cursa oberta:</label>
  <select name="codiCursa">
  <option value="">--sense especificar--</option>
  
  <?php 
    $curses = "SELECT nom, codi FROM curses
	WHERE iniciReal IS NULL";
    $comanda = oci_parse($conn, $curses);
    $exit=oci_execute($comanda);
    if (!$exit){
        mostraErrorExecucio($comanda);
    }
    while (($fila = oci_fetch_array($comanda, OCI_ASSOC + OCI_RETURN_NULLS)) != false) {
        echo "      <option value=\"" . $fila['CODI'] . "\">" . $fila['NOM'] . "</option>\n";
    }
    echo "      </select></p>";
  ?>
  
  <p><label>Data i hora de Inici Real: </label><input type="datetime-local" name="iniciReal"> </p>
   <p><label>&nbsp;</label><input type = "submit" value="Confirmar"></p>
   
  </form>
<?php peu("Tornar al menú principal","menu.php");?>
</body>
</html>