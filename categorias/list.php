<?php
require '../config.php';
$cats = $pdo->query("SELECT * FROM categorias ORDER BY category_id DESC")->fetchAll();
?>

<?php include '../header.php'; ?>

<h2>Categorías <a href="create.php" class="btn btn-success float-end">Nueva Categoría</a></h2>

<table class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>ID</th>
      <th>Descripción</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($cats as $c): ?>
    <tr>
      <td><?= $c['category_id'] ?></td>
      <td><?= htmlspecialchars($c['descripcion']) ?></td>
      <td>
        <a href="edit.php?id=<?= $c['category_id'] ?>" class="btn btn-primary btn-sm">Editar</a>
        <a href="delete.php?id=<?= $c['category_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar categoría?');">Borrar</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include '../footer.php'; ?>
