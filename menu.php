#!/usr/bin/php-cgi
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional">
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8; image/png"> 
  <title>Menú</title>
  <link rel="stylesheet" href="exemple.css" type="text/css"> 
</head>
<body>
<?php
  include 'funcions.php';
  iniciaSessio();
  // emmagatzem usuari i password en una sessió per tenir-los disponibles 
  if (!empty($_POST['username'])) { // Hem arribat des de index.html
    $_SESSION['usuari'] = $_POST['username'];
    $_SESSION['password'] = $_POST['password'];
    // ara comprovem usuari i password intentant establir connexió amb Oracle    
    connecta($conn);
   }

?>
  <h1>Kario Mart</h1>
<img src="kariomart.png" alt="Kario Mart">

        <h2>Operaciones disponibles</h2>
        <p> <a class="menu" href="altaVehicle.php">a) Donar d'alta un vehicle</a></p>
        <p> <a class="menu" href="mostraVehicles.php">b) Mostrar vehicles</a></p>       
        <p> <a class="menu" href="InscripcioCursa.php">c) Incripcion en una cursa</a></p> 
        <p> <a class="menu" href="entraTemps.php">d) Entrar temps de tots el participants </a></p>
        <p> <a class="menu" href="consultaParticipants.php">e) Consultar els participants d'una cursa</a></p>
        <p> <a class="menu" href="Revisadata.php">f1) Revision entre dues datas</a></p>
        <p> <a class="menu" href="RevisaUsuari.php">f2) Revision Usuari </a></p> 
        <?php peu("Tornar a la pàgina de login","practicaPHP.html");?>
</body>
</html>
