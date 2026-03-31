#!/usr/bin/php-cgi
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional">
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"> 
  <title>Consultar Revisió entre dues dates</title>
  <link rel="stylesheet" href="exemple.css" type="text/css"> 
</head>
<body>
<?php 
    include 'funcions.php';     
    iniciaSessio();
    connecta($conn);
    capcalera("Consulta Revisió entre dues dates");
?>

<form action="Revisadata_BD.php" method="post">
   <p><label>Primera data: </label><input type="date" name="data1" required></p>
   <p><label>Segona data: </label><input type="date" name="data2" required></p>
   <p><label>&nbsp;</label><input type="submit" value="Consultar Revisió"></p>
</form>

<?php 
    peu("Tornar al menú principal", "menu.php");
?>

</body>
</html>
