<?php
include('../../../app/config.php');
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR'], true);


if (!isset($_GET['id'])) {
    echo "ID de rol no especificado.";
    exit;
}

$id_rol = filter_var($_GET['id'], FILTER_VALIDATE_INT);

$stmt = $pdo->prepare("SELECT * FROM roles WHERE id_rol = :id_rol");
$stmt->bindParam(':id_rol', $id_rol, PDO::PARAM_INT);
$stmt->execute();
$rol = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$rol) {
    echo "Rol no encontrado.";
    exit;
}
?>

<form action="update_rol.php" method="POST">
  <input type="hidden" name="id_rol" value="<?= $rol['id_rol'] ?>">
  <div class="mb-3">
    <label for="rol" class="form-label">Nombre del Rol</label>
    <input type="text" class="form-control" id="rol" name="rol" value="<?= $rol['rol'] ?>" required>
  </div>
  <button type="submit" class="btn btn-primary">Actualizar</button>
</form>
