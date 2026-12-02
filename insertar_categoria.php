<meta charset="UTF-8">
<?php
include "conexion.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['nombcat'])) {
    die("<br>Use el formulario para registrar: <a href='form_categoria.html'>form_categoria.html</a>");
}

$stmt = $conn->prepare("INSERT INTO Categoria (nombcat) VALUES (?)");
$stmt->bind_param("s", $_POST['nombcat']);

if ($stmt->execute()) {
    echo "<br>Categoría registrada correctamente";
} else {
    echo "Error: " . $stmt->error;
}
$stmt->close();
$conn->close();
?>