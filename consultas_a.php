<meta charset="UTF-8">
<?php
include "conexion.php";
$res = $conn->query("SELECT * FROM Producto");
?>
<h2>Consulta a: SELECT * FROM Producto</h2>
<table border="1" cellpadding="5">
<tr><th>idProd</th><th>nombre</th><th>punitario</th><th>stock</th><th>descripcion</th><th>foto</th><th>idcat</th></tr>
<?php while ($f = $res->fetch_assoc()) { ?>
<tr>
    <td><?= $f['idProd'] ?></td>
    <td><?= $f['nombre'] ?></td>
    <td><?= $f['punitario'] ?></td>
    <td><?= $f['stock'] ?></td>
    <td><?= $f['descripcion'] ?></td>
    <td><?= $f['foto'] ?></td>
    <td><?= $f['idcat'] ?></td>
</tr>
<?php } ?>
</table>