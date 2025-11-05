<?php
require '../config.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $usuario = $_POST['usuario'];
    $password = md5($_POST['password']); // laboratorio, para producción usar password_hash
    $email = $_POST['email'];
    $role = $_POST['role'];

    $stmt = $pdo->prepare("INSERT INTO usuarios(usuario,password,email,role) VALUES(?,?,?,?)");
    $stmt->execute([$usuario,$password,$email,$role]);
    header('Location:list.php'); exit;
}
?>

<?php include '../header.php'; ?>

<h2>Nuevo Usuario</h2>
<form method="post">
  <div class="mb-3">
    <label>Usuario</label>
    <input type="text" name="usuario" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Contraseña</label>
    <input type="password" name="password" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Role</label>
    <select name="role" class="form-select">
      <option value="user">User</option>
      <option value="admin">Admin</option>
    </select>
  </div>
  <button class="btn btn-success">Guardar</button>
  <a href="list.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php include '../footer.php'; ?>
