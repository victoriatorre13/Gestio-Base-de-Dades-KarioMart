#!/usr/bin/php-cgi
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional">
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"> 
  <title>Desa Temps</title>
  <link rel="stylesheet" href="exemple.css" type="text/css"> 
</head>
<body>

<?php
include 'funcions.php';
iniciaSessio();
connecta($conn);

if (isset($_POST['temps'], $_POST['codiCursa'])) {
    $codiCursa = $_POST['codiCursa'];
    $temps = $_POST['temps'];

    // Validamos los tiempos y actualizamos la tabla
    foreach ($temps as $vehicle => $time) {
        // Si el tiempo está vacío, lo dejamos como NULL
        $consulta = "UPDATE participantsCurses
                     SET temps = :temps
                     WHERE vehicle = :vehicle AND cursa = :codiCursa";
        $comanda = oci_parse($conn, $consulta);

        $time = empty($time) ? null : $time; // Convertimos el tiempo vacío a NULL
        oci_bind_by_name($comanda, ":temps", $time);
        oci_bind_by_name($comanda, ":vehicle", $vehicle);
        oci_bind_by_name($comanda, ":codiCursa", $codiCursa);

        if (!oci_execute($comanda)) {
            mostraErrorExecucio($comanda); // Mostramos el error si ocurre
        }
        oci_free_statement($comanda);
    }

    // Actualizamos el mejor tiempo en la tabla Curses
    $consultaMillorTempsCursa = "UPDATE Curses
                                 SET millorTemps = (
                                    SELECT MIN(temps) 
                                    FROM participantsCurses 
                                    WHERE cursa = :codiCursa 
                                    AND temps IS NOT NULL
                                 )
                                 WHERE codi = :codiCursa";

    $comandaCursa = oci_parse($conn, $consultaMillorTempsCursa);
    oci_bind_by_name($comandaCursa, ":codiCursa", $codiCursa);

    if (!oci_execute($comandaCursa)) {
        mostraErrorExecucio($comandaCursa); // Mostramos el error si ocurre
    }

    oci_free_statement($comandaCursa);
	// Mostrar la tabla participantsCurses
    $consultaParticipants = "SELECT * FROM participantsCurses WHERE cursa = :codiCursa";
    $comandaParticipants = oci_parse($conn, $consultaParticipants);
    oci_bind_by_name($comandaParticipants, ":codiCursa", $codiCursa);
    oci_execute($comandaParticipants);

    echo "<h3>Tabla participantsCurses Temps Actulitzat:</h3>";
    echo "<table border='1'>";
    echo "<tr>";
    $numColsParticipants = oci_num_fields($comandaParticipants);
    for ($i = 1; $i <= $numColsParticipants; $i++) {
        echo "<th>" . htmlentities(oci_field_name($comandaParticipants, $i), ENT_QUOTES) . "</th>";
    }
    echo "</tr>";

    while (($row = oci_fetch_array($comandaParticipants, OCI_ASSOC + OCI_RETURN_NULLS)) != false) {
        echo "<tr>";
        foreach ($row as $element) {
            echo "<td>" . ($element !== null ? htmlentities($element, ENT_QUOTES) : "&nbsp;") . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";

    oci_free_statement($comandaParticipants);

    // Mostrar la tabla Curses
    $consultaCurses = "SELECT millorTemps AS Temps FROM Curses WHERE codi = :codiCursa";
    $comandaCurses = oci_parse($conn, $consultaCurses);
    oci_bind_by_name($comandaCurses, ":codiCursa", $codiCursa);
    oci_execute($comandaCurses);

    echo "<h3>Millor temps de la Cursa:</h3>";
    echo "<table border='1'>";
    echo "<tr>";
    $numColsCurses = oci_num_fields($comandaCurses);
    for ($i = 1; $i <= $numColsCurses; $i++) {
        echo "<th>" . htmlentities(oci_field_name($comandaCurses, $i), ENT_QUOTES) . "</th>";
    }
    echo "</tr>";

    while (($row = oci_fetch_array($comandaCurses, OCI_ASSOC + OCI_RETURN_NULLS)) != false) {
        echo "<tr>";
        foreach ($row as $element) {
            echo "<td>" . ($element !== null ? htmlentities($element, ENT_QUOTES) : "&nbsp;") . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";

    oci_free_statement($comandaCurses);

    oci_close($conn);


    echo "<p><h2>Temps actualitzats correctament.</h2></p>";
	peu("Entrar temps d'una altra cursa","entraTemps.php");
	peu("Tornar al menú principal","menu.php");
} 

else {
    echo "<p>No se han rebut dadas correctament.</p>";
	peu("Entrar temps d'una altra cursa","entraTemps.php");
	peu("Tornar al menú principal","menu.php");
}
?>

</body>
</html>

