#!/usr/bin/php-cgi
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional">
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"> 
  <title>Afegir Cursa, inserció a la base de dades</title>
  <link rel="stylesheet" href="exemple.css" type="text/css"> 
</head>
<body>
<?php
include 'funcions.php';  // Asegúrate de incluir el archivo de funciones necesarias

// Iniciar sesión y conectar con la base de datos
iniciaSessio();
connecta($conn);

// Obtener los datos del formulario
$codiCursa = $_POST['codiCursa'];
$iniciReal = $_POST['iniciReal'];

// Comprobar que los datos no están vacíos
if ($codiCursa == "" || $iniciReal == "") {
    echo "Error: Debes seleccionar una cursa y una fecha/hora de inicio real.";
    exit;
}

// Convertir el formato de la fecha a 'DD-MON-YY' para que coincida con el formato de Oracle
$iniciReal = str_replace("T", " ", $iniciReal); // Reemplazar la 'T' con un espacio
$fecha = new DateTime($iniciReal);
$iniciRealOracle = $fecha->format('d-M-y'); // Formato 'DD-MON-YY'

// Preparar la consulta SQL para actualizar la tabla curses
$actualizar = "UPDATE curses
        SET iniciReal = TO_DATE(:iniciReal, 'DD-MON-YY')
        WHERE codi = :codiCursa";

// Preparar la sentencia SQL
$comanda = oci_parse($conn, $actualizar);

// Vincular los parámetros
oci_bind_by_name($comanda, ":iniciReal", $iniciRealOracle);
oci_bind_by_name($comanda, ":codiCursa", $codiCursa);

// Ejecutar la consulta
$exit = oci_execute($comanda);

// Comprobar si la consulta se ejecutó correctamente
if (!$exit) {
    mostraErrorExecucio($comanda);
} else {
    echo "S'ha actualitzat la data d'inici real.";
}
?>

<form action="parella.php" method="post">

  <p><label>Nom d'usuari:</label><input type="text" name="usuari" required></p>
   <p><label>&nbsp;</label><input type = "submit" value="Confirmar"></p>
   
   <input type="hidden" name="codiCursa" value="<?php echo $codiCursa; ?>">
   <input type="hidden" name="iniciReal" value="<?php echo $iniciReal; ?>">

 
	
	</form>
<?php peu("Tornar per seleccionar cursa","InscripcioCursa.php");?>
<?php peu("Tornar al menú principal","menu.php");?>
</body>
</html>
