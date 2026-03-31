#!/usr/bin/php-cgi
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional">
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"> 
  <title>Consultar Revision Usuari</title>
  <link rel="stylesheet" href="exemple.css" type="text/css"> 
</head>
<body>
<?php 
    include 'funcions.php';     
    iniciaSessio();
    connecta($conn);
    capcalera("Consultar Revisió Usuari");
	´
	$comprobarTablaSQL = "SELECT * FROM user_tables WHERE table_name = 'REVISIONS'";
    $comanda = oci_parse($conn, $comprobarTablaSQL);
    oci_execute($comanda);
    $fila = oci_fetch_array($comanda, OCI_ASSOC + OCI_RETURN_NULLS);

    if (!$fila) {
        // Si la tabla no existe, se crea
        $crearTablaSQL = "
        CREATE TABLE Revisions (
            Vehicle NOT NULL VARCHAR2(10),
            dataRevisio DATE,
            numUltimaRevisio INT,
            Personatge VARCHAR(100),
            PRIMARY KEY (Vehicle, dataRevisio),
            FOREIGN KEY (Vehicle) REFERENCES Vehicles(codi)
        )";


?>

<form action="RevisaUsuari_BD.php" method="post">
   <p><label>Nom Usuari: </label><input type="text" name="usuari" required></p>
   <p><label>&nbsp;</label><input type="submit" value="Consultar Revisió"></p>
</form>

<?php 
    peu("Tornar al menú principal", "menu.php");
?>

</body>
</html>
