<?php
//$niveles_para_subir = '../../';
$niveles_para_subir = '';//como este fichero está directamente en carpeta 'php', no hay quew subir niveles arriba

include($niveles_para_subir . 'includes/config.php');
session_start();//importante para ver al usuario logueado
include($niveles_para_subir . 'functions.php');
include($niveles_para_subir . 'includes/connect_db.php');


//test
$message = '2. lalala test log desde test.php';
writeLog($message);

echo "<p>Hasta aquí</p>";
echo "<p>Hora: <b>" . date('Y-m-d H:i:s') . "</b></p>";

/*
echo '<pre>';
echo 'Directorio actual: ' . getcwd() . "\n";
echo 'Directorio de functions.php: ' . realpath('../../functions.php') . "\n";
echo '</pre>';
*/


