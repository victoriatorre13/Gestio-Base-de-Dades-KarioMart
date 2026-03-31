#!/usr/bin/php-cgi
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional">
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"> 
  <title>Resultados de la consulta de Revisió Usuari</title>
  <link rel="stylesheet" href="exemple.css" type="text/css"> 
</head>
<body>
<?php 
    include 'funcions.php';     
    iniciaSessio();
    connecta($conn);
    capcalera("Resultats de la consulta de Revisió Usuari");
?>

<?php 
// Procesamos el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtenemos el nombre de usuario
    $usuari = $_POST['usuari'];

    // Consulta SQL para obtener las revisiones por usuario
    $consultaSQL = "
    SELECT V.codi AS vehicle_codi, V.descripcio AS vehicle_descripcio, 
           COUNT(R.vehicle) AS num_revisions, MAX(R.dataRevisio) AS data_mostra 
    FROM Vehicles V 
    JOIN Revisions R ON V.codi = R.vehicle
    JOIN Usuaris U ON U.id = R.idUsuari
    WHERE U.nom = :usuari
    GROUP BY V.codi, V.descripcio
    ORDER BY num_revisions DESC, V.descripcio
    ";

    // Preparamos y ejecutamos la consulta
    $comanda = oci_parse($conn, $consultaSQL);
    oci_bind_by_name($comanda, ":usuari", $usuari);
    oci_execute($comanda);

    // Verificar si hay resultados
    if (oci_num_rows($comanda) > 0) {
        echo "<h3>Revisions per a l'usuari '$usuari'</h3>";
        echo "<table border='1'>
                <tr>
                    <th>Codi Vehicle</th>
                    <th>Descripció Vehicle</th>
                    <th>Nombre de Revisions</th>
                    <th>Data de la Revisió Més Recent</th>
                </tr>";
        
        // Mostrar las filas con los resultados
        while ($fila = oci_fetch_array($comanda, OCI_ASSOC + OCI_RETURN_NULLS)) {
            echo "<tr>
                    <td>" . $fila['VEHICLE_CODI'] . "</td>
                    <td>" . $fila['VEHICLE_DESCRIPCIO'] . "</td>
                    <td>" . $fila['NUM_REVISIONS'] . "</td>
                    <td>" . $fila['DATA_MOSTRA'] . "</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No s'han trobat revisions per aquest usuari.</p>";
    }
}

?>

<?php 
    peu("Tornar al menú principal", "menu.php");
?>

</body>
</html>
