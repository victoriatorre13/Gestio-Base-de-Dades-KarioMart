#!/usr/bin/php-cgi
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional">
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"> 
  <title>Alta Vehicle, inserció a la base de dades</title>
  <link rel="stylesheet" href="exemple.css" type="text/css"> 
</head>
<body>
<?php 
  include 'funcions.php';     
  iniciaSessio();
  connecta($conn);
  capcalera("Inserir vehicle a la base de dades");

  // Crear el trigger per generar codi únic
  $sentenciaSQLTrigger = "
  CREATE OR REPLACE TRIGGER posaCodiVehicle
  BEFORE INSERT ON Vehicles
  FOR EACH ROW
  DECLARE
      nouCodi VARCHAR2(20);
      repetits NUMBER;
      randomNumber NUMBER;
  BEGIN
      -- Generar el codi base
      nouCodi := REPLACE(RPAD(SUBSTR(:NEW.grupVehicle, 1, 2) || SUBSTR(:NEW.descripcio, 1, 5), 7, '_'), ' ', '_');
  
      -- Comprovar si ja existeix i generar codi únic si cal
      LOOP
          SELECT COUNT(*) INTO repetits FROM Vehicles WHERE codi = nouCodi;
          EXIT WHEN repetits = 0;  -- Si el codi no existeix, sortim del loop
  
          -- Afegir número aleatori si ja existeix
          randomNumber := TRUNC(DBMS_RANDOM.VALUE(100, 999)); -- Generar un número aleatori de 3 dígits
          nouCodi := nouCodi || TO_CHAR(randomNumber);
      END LOOP;
  
      -- Assignar el codi únic al vehicle
      :NEW.codi := nouCodi;
  END;
  ";

  // Ejecutamos el trigger
  $comanda = oci_parse($conn, $sentenciaSQLTrigger);
  if (!oci_execute($comanda)) {
      mostraErrorExecucio($comanda);
  }
  oci_free_statement($comanda);

  // Inserir vehicle a la base de dades
  $sentenciaSQL = "INSERT INTO Vehicles (codi,descripcio, color, consum, dataCompra, preu, grupVehicle, combustible, propietari) 
                   VALUES (:codi,:descripcio, :color, :consum, to_date(:dataCompra, 'YYYY-MM-DD'), :preu, :grupVehicle, :combustible, :propietari)";
  $comanda = oci_parse($conn, $sentenciaSQL);
    oci_bind_by_name($comanda, ":codi", $nouCodi);
  oci_bind_by_name($comanda, ":descripcio", $_POST["descripcio"]);
  oci_bind_by_name($comanda, ":color", $_POST["color"]);
  oci_bind_by_name($comanda, ":consum", $_POST["consum"]);
  oci_bind_by_name($comanda, ":dataCompra", $_POST["dataCompra"]);
  oci_bind_by_name($comanda, ":preu", $_POST["preu"]);
  oci_bind_by_name($comanda, ":grupVehicle", $_POST["grupVehicle"]);
  oci_bind_by_name($comanda, ":combustible", $_POST["combustible"]);
  oci_bind_by_name($comanda, ":propietari", $_POST["propietari"]);
  $exit = oci_execute($comanda); 

  if ($exit) {
      echo "<p>Nou vehicle inserit a la base de dades</p>\n";
  } else {
      mostraErrorExecucio($comanda);
  }
  
  // Mostrar la taula Vehicles per comprovar la inserció
  $consultaVehicles = "SELECT codi, descripcio, color, consum, dataCompra, preu, grupVehicle, combustible, propietari FROM Vehicles";
  $comanda = oci_parse($conn, $consultaVehicles);
  oci_execute($comanda);

  // Mostrar els resultats en una taula HTML
  echo "<h2>Tots els vehicles a la base de dades:</h2>";
  echo "<table border='1'>
          <tr>
            <th>Codi</th>
            <th>Descripció</th>
            <th>Color</th>
            <th>Consum</th>
            <th>Data Compra</th>
            <th>Preu</th>
            <th>Grup Vehicle</th>
            <th>Combustible</th>
            <th>Propietari</th>
          </tr>";

  while ($fila = oci_fetch_assoc($comanda)) {
      echo "<tr>
              <td>" . $fila['CODI'] . "</td>
              <td>" . $fila['DESCRIPCIO'] . "</td>
              <td>" . $fila['COLOR'] . "</td>
              <td>" . $fila['CONSUM'] . "</td>
              <td>" . $fila['DATACOMPRA'] . "</td>
              <td>" . $fila['PREU'] . "</td>
              <td>" . $fila['GRUPVEHICLE'] . "</td>
              <td>" . $fila['COMBUSTIBLE'] . "</td>
              <td>" . $fila['PROPIETARI'] . "</td>
            </tr>";
  }
  echo "</table>";


  oci_free_statement($comanda);
  oci_close($conn);

  peu("Inserir nou vehicle", "altaVehicle.php");
  peu("Tornar al menú principal", "menu.php");
?>
</body>
</html>

