<?php
$servidor = "localhost";
$usuario  = "root";
$clave    = "";
$bd       = "RecupData";

mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli($servidor, $usuario, $clave, $bd);

if ($conn->connect_errno) {
    die("Error de conexión (" . $conn->connect_errno . "): " . $conn->connect_error);
}
$conn->set_charset("utf8");
echo "Conexión exitosa a RecupData";
?>