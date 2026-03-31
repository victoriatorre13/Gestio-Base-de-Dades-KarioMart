#!/usr/bin/php-cgi
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional">
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"> 
  <title>Resultados de la consulta de Revisió</title>
  <link rel="stylesheet" href="exemple.css" type="text/css"> 
</head>
<body>
<?php 
    include 'funcions.php';     
    iniciaSessio();
    connecta($conn);
    capcalera("Resultats de la consulta de Revisió");
?>

<?php 
// Procesamos el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtenemos las fechas
    $data1 = $_POST['data1'];
    $data2 = $_POST['data2'];

    // Consulta SQL para obtener las revisiones entre las dos fechas
    $consultaSQL = "
    SELECT Vehicle, dataRevisio, numUltimaRevisio, Personatge 
    FROM Revisions 
    WHERE dataRevisio BETWEEN TO_DATE('$data1', 'YYYY-MM-DD') AND TO_DATE('$data2', 'YYYY-MM-DD') 
    ORDER BY dataRevisio DESC
    ";

    $comanda = oci_parse($conn, $consultaSQL);
    oci_execute($comanda);

    // Verificar si hay resultados
    if (oci_num_rows($comanda) > 0) {
        echo "<h3>Revisions entre $data1 i $data2</h3>";
        echo "<table border='1'><tr><th>Vehicle</th><th>Data Revisió</th><th>Num. Última Revisió</th><th>Personatge</th></tr>";
        
        // Mostrar las filas con los resultados
        while ($fila = oci_fetch_array($comanda, OCI_ASSOC + OCI_RETURN_NULLS)) {
            echo "<tr><td>" . $fila['VEHICLE'] . "</td><td>" . $fila['DATAREVISIO'] . "</td><td>" . $fila['NUMULTIMAREVISIO'] . "</td><td>" . $fila['PERSONATGE'] . "</td></tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No s'han trobat revisions per aquestes dates.</p>";
    }
}

?>

<?php peu("Tornar al menú principal", "menu.php");?>

</body>
</html>
