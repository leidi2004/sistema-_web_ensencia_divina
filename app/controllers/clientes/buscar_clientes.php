<?php
// ARCHIVO: ../../../app/controllers/clientes/buscar_clientes.php

include('../../config.php');
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR', 'VENDEDOR'], true);


header('Content-Type: application/json');

if (isset($_POST['action']) && $_POST['action'] == 'buscar_clientes') {
    $nombre_cliente = trim($_POST['nombre_cliente']);
    
    try {
        $sql = "SELECT id_cliente, nombre_cliente, dni_ruc_cliente, celular_cliente, email_cliente, estado 
                FROM clientes 
                WHERE (nombre_cliente LIKE :nombre OR dni_ruc_cliente LIKE :dni) 
                AND estado = '1'
                ORDER BY nombre_cliente 
                LIMIT 15";
        
        $query = $pdo->prepare($sql);
        $query->bindValue(':nombre', '%' . $nombre_cliente . '%');
        $query->bindValue(':dni', '%' . $nombre_cliente . '%');
        $query->execute();
        
        $clientes = $query->fetchAll(PDO::FETCH_ASSOC);
        
        // Devolver array directo (sin wrapper)
        echo json_encode($clientes);
        
    } catch (Exception $e) {
        echo json_encode([]);
        error_log("Error en búsqueda de clientes: " . $e->getMessage());
    }
} else {
    echo json_encode([]);
}
?>