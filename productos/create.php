<?php
require '../config.php';
$cats = $pdo->query("SELECT * FROM categorias")->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){
$name = $_POST['product_name'];
$year = $_POST['model_year'];
$price = $_POST['price'];
$category = $_POST['category_id']?:null;
$fotoPath = null;


if(!empty($_FILES['foto']['name'])){
$ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
$allowed = ['jpg','jpeg','png'];
if(in_array(strtolower($ext),$allowed)){
$newName = time().'_'.bin2hex(random_bytes(4)).'.'.$ext;
$dest = __DIR__.'/../assets/uploads/'.$newName;
if(move_uploaded_file($_FILES['foto']['tmp_name'],$dest)){
$fotoPath='assets/uploads/'.$newName;
}
}
}


$stmt=$pdo->prepare("INSERT INTO productos(product_name,foto,model_year,price,category_id) VALUES(?,?,?,?,?)");
$stmt->execute([$name,$fotoPath,$year,$price,$category]);
header('Location:list.php'); exit;
}
?>
<?php include '../header.php'; ?>
<h2>Nuevo Producto</h2>
<form method="post" enctype="multipart/form-data">
<div class="mb-3">
<label>Nombre</label>
<input type="text" name="product_name" class="form-control" required>
</div>
<div class="mb-3">
<label>Foto</label>
<input type="file" name="foto" class="form-control">
</div>
<div class="mb-3">
<label>Año</label>
<input type="number" name="model_year" class="form-control" min="1900" max="2100">
</div>
<div class="mb-3">
<label>Precio</label>
<input type="number" step="0.01" name="price" class="form-control">
</div>
<div class="mb-3">
<label>Categoría</label>
<select name="category_id" class="form-select">
<option value="">Seleccione</option>
<?php foreach($cats as $c): ?>
<option value="<?= $c['category_id'] ?>"><?= $c['descripcion'] ?></option>
<?php endforeach; ?>
</select>
</div>
<button class="btn btn-success">Guardar</button>
<a href="list.php" class="btn btn-secondary">Cancelar</a>
</form>
<?php include '../footer.php'; ?>