#!/usr/bin/php-cgi
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional">
<html>
 <head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"> 
  <title>Inscripció de Parella</title>
  <link rel="stylesheet" href="exemple.css" type="text/css"> 
</head>
<body>
<?php 
    include 'funcions.php';     
    iniciaSessio();
    connecta($conn);
    capcalera("Inscripció de Parella per la Cursa"); 

    // Obtener el codi de la cursa y el nom de l'usuari de la sessió
    $usuari = $_POST['usuari'];  // El usuari ya fue enviado desde el formulario anterior
    $codiCursa = $_POST['codiCursa'];  // El codi de la cursa seleccionada
	$iniciReal = $_POST['iniciReal'];
	
	$comprobarSaldo = "SELECT saldo FROM usuaris WHERE alias = :usuari";
    $comandoSaldo = oci_parse($conn, $comprobarSaldo);
    oci_bind_by_name($comandoSaldo, ":usuari", $usuari);
    oci_execute($comandoSaldo);
	
	$filaSaldo = oci_fetch_assoc($comandoSaldo);
    $saldoUsuari = $filaSaldo['SALDO'];
   
	
	$comprobarPrecio = "SELECT inscripcio FROM Curses WHERE codi = :codiCursa";
    $comandoPrecio = oci_parse($conn, $comprobarPrecio);
    oci_bind_by_name($comandoPrecio, ":codiCursa", $codiCursa);
    oci_execute($comandoPrecio);
	
	
	$filaPrecio = oci_fetch_assoc($comandoPrecio);
    $precioInscripcion = $filaPrecio['INSCRIPCIO'];
	
	 // Comprobar si el saldo es suficiente para la inscripción
    if ($saldoUsuari < $precioInscripcion) {
        echo "No tienes suficiente saldo para realizar la inscripción.";
    }
	
	// Restar el precio de inscripción al saldo del usuario
    $nuevoSaldo = $saldoUsuari- $precioInscripcion;

    // Actualizar el saldo en la base de datos
    $actualizarSaldo = "UPDATE Usuaris SET saldo = :nuevoSaldo WHERE alias = :usuari";
    $comandoActualizarSaldo = oci_parse($conn, $actualizarSaldo);
    oci_bind_by_name($comandoActualizarSaldo, ":nuevoSaldo", $nuevoSaldo);
    oci_bind_by_name($comandoActualizarSaldo, ":usuari", $usuari);
    oci_execute($comandoActualizarSaldo);



    // Comprobar si el usuario ya tiene una pareja en la cursa
    $comprobarPareja = " SELECT * 
    FROM ParticipantsCurses pc
    JOIN Personatges p ON pc.personatge = p.alias
    WHERE p.usuari = :usuari AND pc.cursa = :codiCursa ";
	
    $comandoPareja = oci_parse($conn, $comprobarPareja);
    oci_bind_by_name($comandoPareja, ":usuari", $usuari);
    oci_bind_by_name($comandoPareja, ":codiCursa", $codiCursa);
    oci_execute($comandoPareja);

    // Si el usuario ya tiene una pareja, mostrar un mensaje
    if (oci_fetch_assoc($comandoPareja) !== false) {
        echo "Ya tienes una pareja registrada en esta cursa.";
        exit;
    }
?>

<!-- Formulario para seleccionar personaje y vehículo -->
<form action="insercioPareja.php" method="post">
    <p><label>Selecciona Personatge:</label>
    <select name="personatge">
        <option value="">--Selecciona un Personatge--</option>
        <!-- Aquí añadirías los personajes disponibles del usuario -->
        <?php
        $personatges = "SELECT alias FROM personatges WHERE usuari = :usuari";
        $comandoPersonatges = oci_parse($conn, $personatges);
        oci_bind_by_name($comandoPersonatges, ":usuari", $usuari);
        oci_execute($comandoPersonatges);

        while (($fila = oci_fetch_assoc($comandoPersonatges)) != false) {
            echo "<option value=\"" . $fila['ALIAS'] . "\">" . $fila['ALIAS'] . "</option>";
        }
        ?>
    </select></p>

    <p><label>Selecciona Vehicle:</label>
    <select name="vehicle">
        <option value="">--Selecciona un Vehicle--</option>
        <!-- Aquí añadirías los vehículos disponibles del usuario -->
        <?php
        $vehicles = "SELECT codi FROM vehicles WHERE propietari= :usuari";
        $comandoVehicles = oci_parse($conn, $vehicles);
        oci_bind_by_name($comandoVehicles, ":usuari", $usuari);
        oci_execute($comandoVehicles);

        while (($fila = oci_fetch_assoc($comandoVehicles)) != false) {
            echo "<option value=\"" . $fila['CODI'] . "\">" . $fila['CODI'] . "</option>";
        }
        ?>
    </select></p>

    <p><label>&nbsp;</label><input type="submit" value="Inscribir Pareja"></p>
    <input type="hidden" name="usuari" value="<?php echo $usuari; ?>">
    <input type="hidden" name="codiCursa" value="<?php echo $codiCursa; ?>">
	  <input type="hidden" name="codivehiculo" value="<?php echo $vehicle; ?>">
    <input type="hidden" name="codiPersonaje" value="<?php echo $personatge; ?>">
</form>
<form action="IncripcioCursa_BD.php" method="post">
	<input type="hidden" name="usuari" value="<?php echo $usuari; ?>">
    <input type="hidden" name="codiCursa" value="<?php echo $codiCursa; ?>">
</form>
<?php peu("Tornar per seleccionar un altre usuari","InscripcioCursa_BD.php");?>
<?php peu("Tornar al menú principal", "menu.php"); ?>
</body>
</html>