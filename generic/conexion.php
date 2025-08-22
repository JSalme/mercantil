<?php
   $host_name = 'db5017315913.hosting-data.io';
   $database = 'dbs1289745';
   $user_name = 'dbu1599542';
	$password = 'Salmero20Italia90!';
  
 $mysqli = new mysqli($host_name, $user_name,  $password, $database);
  if (mysqli_connect_errno()) {
    die('<p>Error al conectar con servidor MySQL: '.mysqli_connect_error().'</p>');
  } else {
   // echo '<p>Se ha establecido la conexión al servidor MySQL con éxito.</p >';
  }
?>

