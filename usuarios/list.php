<?php
require '../config.php';
$users = $pdo->query("SELECT * FROM usuarios ORDER BY user_id DESC")->fetchAll();
?>

<?php include '../header.php'; ?>

<h2>Usuarios <a href="create.php" class="btn btn-success float-end">Nuevo Usuario</a></h2>

<table class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>ID</th>
      <th>Usuario</th>
      <th>Email</th>
      <th>Role</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($users as $u): ?>
    <tr>
      <td><?= $u['user_id'] ?></td>
      <td><?= htmlspecialchars($u['usuario']) ?></td>
      <td><?= htmlspecialchars($u['email']) ?></td>
      <td><?= $u['role'] ?></td>
      <td>
        <a href="edit.php?id=<?= $u['user_id'] ?>" class="btn btn-primary btn-sm">Editar</a>
        <a href="delete.php?id=<?= $u['user_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar usuario?');">Borrar</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php include '../footer.php'; ?>
