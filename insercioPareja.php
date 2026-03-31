#!/usr/bin/php-cgi
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional">
<html>
 <head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"> 
  <title>Inscripció de Parella a la Cursa</title>
  <link rel="stylesheet" href="exemple.css" type="text/css"> 
</head>
<body>
<?php 
    include 'funcions.php';     
    iniciaSessio();
    connecta($conn);
    capcalera("Inscripció de Parella per la Cursa");

    // Obtener los valores del formulario
    $usuari = $_POST['usuari'];  // Alias del usuario
    $codiCursa = $_POST['codiCursa'];  // Código de la cursa
    $codiVehiculo = $_POST['vehicle'];  // Código del vehículo
    $codiPersonaje = $_POST['personatge'];  // Código del personaje

    // Registrar la inscripción en la tabla Curses
    $insertarInscripcion = "INSERT INTO ParticipantsCurses (cursa, vehicle, personatge)
                            VALUES (:codiCursa, :codiVehiculo, :codiPersonaje)";
    $comandoInsertar = oci_parse($conn, $insertarInscripcion);
    oci_bind_by_name($comandoInsertar, ":codiCursa", $codiCursa);
    oci_bind_by_name($comandoInsertar, ":codiVehiculo", $codiVehiculo);
    oci_bind_by_name($comandoInsertar, ":codiPersonaje", $codiPersonaje);

    // Ejecutar la consulta para registrar la inscripción
    $ejecucion = oci_execute($comandoInsertar);

    if ($ejecucion) {
        echo "¡Inscripción exitosa! Tu vehículo y personaje han sido inscritos correctamente a la cursa i s'ha actualitzat el teu saldo.";
    } else {
        $error = oci_error($comandoInsertar);
        echo "Error al realizar la inscripción: " . $error['message'];
    }
	
	 peu("Incriure un altre usuari","InscripcioCursa_BD.php");
	 peu("Incriure a una altra cursa","InscripcioCursa.php");
	 peu("Tornar al menú principal","menu.php");
?>
</body>
</html>

