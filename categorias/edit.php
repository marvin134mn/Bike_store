<?php
require '../config.php';
$id = $_GET['id'] ?? null;
$stmt = $pdo->prepare("SELECT * FROM categorias WHERE category_id=?");
$stmt->execute([$id]);
$c = $stmt->fetch();
if(!$c) die('Categoría no encontrada');

if($_SERVER['REQUEST_METHOD']==='POST'){
    $descripcion = $_POST['descripcion'];
    $stmt = $pdo->prepare("UPDATE categorias SET descripcion=? WHERE category_id=?");
    $stmt->execute([$descripcion,$id]);
    header('Location:list.php'); exit;
}
?>

<?php include '../header.php'; ?>

<h2>Editar Categoría</h2>
<form method="post">
  <div class="mb-3">
    <label>Descripción</label>
    <input type="text" name="descripcion" class="form-control" value="<?= htmlspecialchars($c['descripcion']) ?>" required>
  </div>
  <button class="btn btn-primary">Actualizar</button>
  <a href="list.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php include '../footer.php'; ?>
