<?php
require_once __DIR__ . "/app/config.php";

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
   

    $nombre   = trim($_POST["nombre"]   ?? "");
    $email    = trim($_POST["email"]    ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $mensaje  = trim($_POST["mensaje"]  ?? "");

    if (empty($nombre) || empty($email) || empty($mensaje)) {
        echo json_encode(["success" => false, "msg" => "Faltan campos obligatorios."]);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["success" => false, "msg" => "Email inválido."]);
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO contacto (nombre, email, telefono, mensaje) VALUES (:nombre, :email, :telefono, :mensaje)");
        $stmt->execute([
            ":nombre"   => $nombre,
            ":email"    => $email,
            ":telefono" => $telefono,
            ":mensaje"  => $mensaje
        ]);

        echo json_encode(["success" => true, "msg" => "Mensaje enviado correctamente. Filas: " . $stmt->rowCount()]);

    } catch (PDOException $e) {
        echo json_encode(["success" => false, "msg" => "Error SQL: " . $e->getMessage()]);
    }

} else {
    echo json_encode(["success" => false, "msg" => "Método no permitido."]);
}
?>