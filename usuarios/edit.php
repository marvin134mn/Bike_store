<?php
require '../config.php';
$id = $_GET['id'] ?? null;
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE user_id=?");
$stmt->execute([$id]);
$u = $stmt->fetch();
if(!$u) die('Usuario no encontrado');

if($_SERVER['REQUEST_METHOD']==='POST'){
    $usuario = $_POST['usuario'];
    $password = $_POST['password'] ? md5($_POST['password']) : $u['password'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    $stmt = $pdo->prepare("UPDATE usuarios SET usuario=?, password=?, email=?, role=? WHERE user_id=?");
    $stmt->execute([$usuario,$password,$email,$role,$id]);
    header('Location:list.php'); exit;
}
?>

<?php include '../header.php'; ?>

<h2>Editar Usuario</h2>
<form method="post">
  <div class="mb-3">
    <label>Usuario</label>
    <input type="text" name="usuario" class="form-control" value="<?= htmlspecialchars($u['usuario']) ?>" required>
  </div>
  <div class="mb-3">
    <label>Contraseña (dejar vacío para no cambiar)</label>
    <input type="password" name="password" class="form-control">
  </div>
  <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($u['email']) ?>" required>
  </div>
  <div class="mb-3">
    <label>Role</label>
    <select name="role" class="form-select">
      <option value="user" <?= $u['role']=='user'?'selected':'' ?>>User</option>
      <option value="admin" <?= $u['role']=='admin'?'selected':'' ?>>Admin</option>
    </select>
  </div>
  <button class="btn btn-primary">Actualizar</button>
  <a href="list.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php include '../footer.php'; ?>
