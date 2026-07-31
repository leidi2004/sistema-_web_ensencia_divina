<?php
include('../../../app/config.php');
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR'], true);


$nombres = $_GET['nombres'];
$email = $_GET['email'];
$password_user = $_GET['password_user'];
$password_repeat = $_GET['password_repeat'];
$id_rol = $_GET['id_rol'];

if ($password_user == $password_repeat) {
    $password_user = password_hash($password_user, PASSWORD_DEFAULT);
    $fechaHora = date('Y-m-d H:i:s');

    $sql = "INSERT INTO usuarios(nombres, email, password_user, id_rol, fyh_creacion)
            VALUES (:nombres, :email, :password_user, :id_rol, :fyh_creacion)";
    
    $sql_inserta = $pdo->prepare($sql);

    $sql_inserta->bindParam(':nombres', $nombres);
    $sql_inserta->bindParam(':email', $email);
    $sql_inserta->bindParam(':password_user', $password_user);
    $sql_inserta->bindParam(':id_rol', $id_rol);
    $sql_inserta->bindParam(':fyh_creacion', $fechaHora);

    if ($sql_inserta->execute()) {
    ?>
    <script>
        location.href = "<?php echo $URL ?>/app/views/usuarios";
    </script>
    <?php
} else {
        echo "Ocurrió un error al guardar el usuario.";
    }
} else {
    echo "Error: las contraseñas no son iguales.";
}
?>
