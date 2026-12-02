<meta charset="UTF-8">
<?php
include "conexion.php";

$stmt = $conn->prepare("INSERT INTO Producto (nombre, punitario, stock, descripcion, foto, idcat)
                        VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sdissi",
    $_POST['nombre'], $_POST['punitario'], $_POST['stock'],
    $_POST['descripcion'], $_POST['foto'], $_POST['idcat']);

if ($stmt->execute()) {
    echo "<br>Producto registrado correctamente";
} else {
    echo "Error: " . $stmt->error;
}
$stmt->close();
$conn->close();
?>