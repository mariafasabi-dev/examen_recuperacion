<?php
$conn = new mysqli("localhost", "root", "");
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
$sql = "CREATE DATABASE IF NOT EXISTS RecupData";
if ($conn->query($sql) === TRUE) {
    echo "Base de datos RecupData creada correctamente";
} else {
    echo "Error al crear la base de datos: " . $conn->error;
}
$conn->close();
?>