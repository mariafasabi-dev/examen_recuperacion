<?php
include "conexion.php";

$sql1 = "CREATE TABLE IF NOT EXISTS Categoria (
    idcat   INT(2) NOT NULL AUTO_INCREMENT,
    nombcat VARCHAR(50) NULL,
    PRIMARY KEY (idcat)
)";

$sql2 = "CREATE TABLE IF NOT EXISTS Producto (
    idProd      INT(6) NOT NULL AUTO_INCREMENT,
    nombre      VARCHAR(100) NULL,
    punitario   DECIMAL(7,2) NULL,
    stock       INT(5) NULL,
    descripcion TEXT NULL,
    foto        VARCHAR(60) NULL,
    idcat       INT(2) NULL,
    PRIMARY KEY (idProd),
    FOREIGN KEY (idcat) REFERENCES Categoria(idcat)
)";

echo $conn->query($sql1) ? "Tabla Categoria creada<br>" : "Error: " . $conn->error . "<br>";
echo $conn->query($sql2) ? "Tabla Producto creada<br>"  : "Error: " . $conn->error . "<br>";
$conn->close();
?>