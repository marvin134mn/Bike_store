<?php
require '../config.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $descripcion = $_POST['descripcion'];
    $stmt = $pdo->prepare("INSERT INTO categorias(descripcion) VALUES(?)");
    $stmt->execute([$descripcion]);
    header('Location:list.php'); exit;
}
?>

<?php include '../header.php'; ?>

<h2>Nueva Categoría</h2>
<form method="post">
  <div class="mb-3">
    <label>Descripción</label>
    <input type="text" name="descripcion" class="form-control" required>
  </div>
  <button class="btn btn-success">Guardar</button>
  <a href="list.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php include '../footer.php'; ?>
