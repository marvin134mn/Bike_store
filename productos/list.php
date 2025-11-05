<?php
require '../config.php';
$stmt = $pdo->query("SELECT p.*, c.descripcion AS categoria FROM productos p LEFT JOIN categorias c ON p.category_id=c.category_id ORDER BY product_id DESC");
$productos = $stmt->fetchAll();
?>
<?php include '../header.php'; ?>
<h2>Productos <a href="create.php" class="btn btn-success float-end">Nuevo Producto</a></h2>
<table class="table table-bordered table-striped">
<thead>
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Foto</th>
<th>Año</th>
<th>Precio</th>
<th>Categoría</th>
<th>Acciones</th>
</tr>
</thead>
<tbody>
<?php foreach($productos as $p): ?>
<tr>
<td><?= $p['product_id'] ?></td>
<td><?= $p['product_name'] ?></td>
<td><?php if($p['foto']): ?><img src="../<?= $p['foto'] ?>" width="50" /><?php endif; ?></td>
<td><?= $p['model_year'] ?></td>
<td><?= $p['price'] ?></td>
<td><?= $p['categoria'] ?></td>
<td>
<a href="edit.php?id=<?= $p['product_id'] ?>" class="btn btn-primary btn-sm">Editar</a>
<a href="delete.php?id=<?= $p['product_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar producto?');">Borrar</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php include '../footer.php'; ?>