<meta charset="UTF-8">
<?php
include "conexion.php";
$res = $conn->query("SELECT idProd AS codigo, nombre, (punitario * stock) AS stock_valorado FROM Producto");
?>
<h2>Consulta b: código, nombre y stock valorado</h2>
<table border="1" cellpadding="5">
<tr><th>Código</th><th>Nombre</th><th>Stock valorado</th></tr>
<?php while ($f = $res->fetch_assoc()) { ?>
<tr>
    <td><?= $f['codigo'] ?></td>
    <td><?= $f['nombre'] ?></td>
    <td><?= number_format($f['stock_valorado'], 2) ?></td>
</tr>
<?php } ?>
</table>