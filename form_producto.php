<meta charset="UTF-8">
<?php include "conexion.php";
$cats = $conn->query("SELECT idcat, nombcat FROM Categoria"); ?>
<h2>Registrar Producto</h2>
<form action="insertar_producto.php" method="POST">
    Nombre: <input type="text" name="nombre" required><br><br>
    Precio unitario: <input type="number" step="0.01" name="punitario" required><br><br>
    Stock: <input type="number" name="stock" required><br><br>
    Descripción: <textarea name="descripcion"></textarea><br><br>
    Foto: <input type="text" name="foto" placeholder="imagen.jpg"><br><br>
    Categoría:
    <select name="idcat" required>
        <?php while ($c = $cats->fetch_assoc()) { ?>
            <option value="<?= $c['idcat'] ?>"><?= $c['nombcat'] ?></option>
        <?php } ?>
    </select><br><br>
    <input type="submit" value="Registrar">
</form>
