<?php
require '../config.php';

// Obtener listado de categorías
$cats = $pdo->query("SELECT * FROM categorias")->fetchAll();

// Obtener el producto a editar
$id = $_GET['id'] ?? null;
$stmt = $pdo->prepare("SELECT * FROM productos WHERE product_id=?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if(!$p){
    die('Producto no encontrado');
}

// Procesar formulario POST
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_POST['product_name'];
    $year = $_POST['model_year'];
    $price = $_POST['price'];
    $category = $_POST['category_id'] ?: null;
    $fotoPath = $p['foto']; // Inicializamos con la foto actual

    // Subida de nueva foto
    if(!empty($_FILES['foto']['name'])){
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg','jpeg','png'];
        if(in_array(strtolower($ext), $allowed)){
            $newName = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $dest = __DIR__ . '/../assets/uploads/' . $newName;
            if(move_uploaded_file($_FILES['foto']['tmp_name'], $dest)){
                $fotoPath = 'assets/uploads/' . $newName;
            }
        }
    }

    // Actualizar producto
    $stmt = $pdo->prepare("UPDATE productos SET product_name=?, foto=?, model_year=?, price=?, category_id=? WHERE product_id=?");
    $stmt->execute([$name, $fotoPath, $year, $price, $category, $id]);

    header('Location:list.php');
    exit;
}
?>

<?php include '../header.php'; ?>

<h2>Editar Producto</h2>

<form method="post" enctype="multipart/form-data">
  <div class="mb-3">
    <label>Nombre</label>
    <input type="text" name="product_name" class="form-control" value="<?= htmlspecialchars($p['product_name']) ?>" required>
  </div>

  <div class="mb-3">
    <label>Foto Actual</label><br>
    <?php if($p['foto']): ?>
        <img src="../<?= htmlspecialchars($p['foto']) ?>" width="80"><br>
    <?php endif; ?>
    <label>Nueva Foto</label>
    <input type="file" name="foto" class="form-control">
  </div>

  <div class="mb-3">
    <label>Año</label>
    <input type="number" name="model_year" class="form-control" value="<?= htmlspecialchars($p['model_year']) ?>">
  </div>

  <div class="mb-3">
    <label>Precio</label>
    <input type="number" step="0.01" name="price" class="form-control" value="<?= htmlspecialchars($p['price']) ?>">
  </div>

  <div class="mb-3">
    <label>Categoría</label>
    <select name="category_id" class="form-select">
      <option value="">Seleccione</option>
      <?php foreach($cats as $c): ?>
        <option value="<?= $c['category_id'] ?>" <?= $p['category_id']==$c['category_id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($c['descripcion']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <button class="btn btn-primary">Actualizar</button>
  <a href="list.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php include '../footer.php'; ?>
