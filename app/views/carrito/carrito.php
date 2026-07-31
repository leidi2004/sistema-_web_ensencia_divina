<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['CLIENTE']);

// Configuración
$siteName = "Esencia Divina";

// Procesar acciones del carrito
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Actualizar cantidad
    if (isset($_POST['actualizar_cantidad'])) {
        $producto_id = intval($_POST['producto_id']);
        $cantidad = intval($_POST['cantidad']);
        
        if ($cantidad > 0 && isset($_SESSION['carrito'][$producto_id])) {
            $_SESSION['carrito'][$producto_id]['cantidad'] = $cantidad;
            
            if (isset($_POST['ajax'])) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'mensaje' => 'Cantidad actualizada',
                    'total' => calcularTotal()
                ]);
                exit;
            }
        }
    }
    
    // Eliminar producto
    if (isset($_POST['eliminar_producto'])) {
        $producto_id = intval($_POST['producto_id']);
        
        if (isset($_SESSION['carrito'][$producto_id])) {
            unset($_SESSION['carrito'][$producto_id]);
            
            if (isset($_POST['ajax'])) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'mensaje' => 'Producto eliminado',
                    'total_items' => count($_SESSION['carrito']),
                    'total' => calcularTotal()
                ]);
                exit;
            }
        }
    }
    
    // Vaciar carrito
    if (isset($_POST['vaciar_carrito'])) {
        $_SESSION['carrito'] = array();
        
        if (isset($_POST['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'mensaje' => 'Carrito vaciado'
            ]);
            exit;
        }
    }
}

// Función para calcular el total del carrito
function calcularTotal() {
    $total = 0;
    if (isset($_SESSION['carrito']) && is_array($_SESSION['carrito'])) {
        foreach ($_SESSION['carrito'] as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }
    }
    return $total;
}

// Calcular totales
$subtotal = calcularTotal();
$envio = $subtotal >= 100 ? 0 : 15; // Envío gratis en compras mayores a S/100
$total = $subtotal + $envio;
$totalItems = isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras - <?php echo $siteName; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>

        :root {
            --fondo: #020c1b;
            --fondo-secundario: #07172b;
            --panel: #091a30;
            --panel-claro: #0d223d;
            --borde: #1e4269;
            --azul: #4da3ff;
            --azul-fuerte: #2f80ed;
            --azul-suave: rgba(77, 163, 255, 0.13);
            --texto: #f4f7fb;
            --texto-suave: #9fb2ca;
            --dorado: #c79a3b;
            --verde: #35c781;
            --rojo: #e25555;
            --sombra: 0 18px 45px rgba(0, 0, 0, 0.28);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background:
                radial-gradient(circle at 50% -20%, rgba(47, 128, 237, 0.16), transparent 36%),
                var(--fondo);
            color: var(--texto);
            min-height: 100vh;
        }

        a {
            color: inherit;
        }

        .promo-bar {
            min-height: 42px;
            padding: 10px 20px;
            background: #0d2342;
            border-bottom: 1px solid rgba(77, 163, 255, 0.25);
            color: var(--azul);
            text-align: center;
            font-size: 14px;
            letter-spacing: 0.35px;
        }

        .container {
            width: min(1280px, calc(100% - 40px));
            margin: 0 auto;
            padding: 38px 0 60px;
        }

        /* Encabezado inspirado en la página principal */
        .header {
            background: rgba(7, 23, 43, 0.97);
            border-bottom: 1px solid var(--borde);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.22);
        }

        .header-content {
            width: min(1280px, calc(100% - 40px));
            min-height: 84px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .logo {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        .logo-img {
    display: block;
    width: 46px !important;
    height: 46px !important;
    max-width: 46px !important;
    max-height: 46px !important;
    min-width: 46px;
    object-fit: contain;
    flex-shrink: 0;
    border: 1px solid var(--borde);
    border-radius: 10px;
    background: #ffffff;
}

        .logo-badge {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border: 1px solid var(--borde);
            border-radius: 12px;
            background: linear-gradient(145deg, #0b213d, #061426);
            color: var(--dorado);
            font-size: 21px;
        }

        .logo-text {
            font-family: Georgia, "Times New Roman", serif;
            font-size: 28px;
            font-weight: 500;
            letter-spacing: 0.2px;
            color: var(--texto);
        }

        .logo-text em {
            color: var(--azul);
            font-weight: 400;
        }

        .btn-volver {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 11px 22px;
            border: 1px solid var(--azul-fuerte);
            border-radius: 999px;
            background: var(--azul-fuerte);
            color: #fff;
            text-decoration: none;
            font-weight: 700;
            transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
        }

        .btn-volver:hover {
            transform: translateY(-2px);
            background: var(--azul);
            box-shadow: 0 10px 24px rgba(47, 128, 237, 0.32);
        }

        /* Título */
        .page-header {
            text-align: center;
            margin-bottom: 34px;
        }

        .page-title {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 13px;
            margin-bottom: 8px;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(34px, 4vw, 49px);
            font-weight: 500;
            color: var(--texto);
        }

        .page-title i {
            color: var(--azul);
            font-size: 0.8em;
        }

        .page-subtitle {
            color: var(--texto-suave);
            font-size: 16px;
        }

        /* Distribución */
        .carrito-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 370px;
            gap: 28px;
            align-items: start;
        }

        .carrito-items,
        .carrito-resumen,
        .carrito-vacio {
            background: linear-gradient(145deg, rgba(13, 34, 61, 0.98), rgba(7, 23, 43, 0.98));
            border: 1px solid var(--borde);
            border-radius: 18px;
            box-shadow: var(--sombra);
        }

        /* Productos */
        .carrito-items {
            padding: 8px 28px;
        }

        .carrito-item {
            display: grid;
            grid-template-columns: 122px minmax(0, 1fr) auto;
            gap: 22px;
            padding: 26px 0;
            border-bottom: 1px solid rgba(77, 163, 255, 0.16);
            align-items: center;
        }

        .carrito-item:last-child {
            border-bottom: none;
        }

        .item-imagen {
            width: 122px;
            height: 122px;
            object-fit: cover;
            border: 1px solid var(--borde);
            border-radius: 14px;
            background: var(--panel-claro);
        }

        .item-info {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .item-nombre {
            font-family: Georgia, "Times New Roman", serif;
            font-size: 23px;
            color: var(--texto);
        }

        .item-precio {
            font-size: 17px;
            color: var(--azul);
            font-weight: 700;
        }

        .item-cantidad {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-top: 7px;
        }

        .cantidad-btn {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border: 1px solid var(--borde);
            border-radius: 8px;
            background: var(--azul-fuerte);
            color: #fff;
            cursor: pointer;
            font-size: 18px;
            transition: transform 0.2s ease, background 0.2s ease;
        }

        .cantidad-btn:hover {
            background: var(--azul);
            transform: translateY(-1px);
        }

        .cantidad-input {
            width: 62px;
            padding: 7px 5px;
            border: 1px solid var(--borde);
            border-radius: 8px;
            outline: none;
            background: #061426;
            color: var(--texto);
            text-align: center;
            font-size: 16px;
            font-weight: 700;
        }

        .cantidad-input:focus {
            border-color: var(--azul);
            box-shadow: 0 0 0 3px var(--azul-suave);
        }

        .item-actions {
            display: flex;
            flex-direction: column;
            gap: 15px;
            align-items: flex-end;
        }

        .item-total {
            font-size: 23px;
            font-weight: 800;
            color: var(--azul);
            white-space: nowrap;
        }

        .btn-eliminar {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 15px;
            border: 1px solid rgba(226, 85, 85, 0.7);
            border-radius: 999px;
            background: rgba(226, 85, 85, 0.1);
            color: #ff8b8b;
            cursor: pointer;
            font-size: 14px;
            transition: 0.25s ease;
        }

        .btn-eliminar:hover {
            background: var(--rojo);
            color: white;
            transform: translateY(-1px);
        }

        /* Resumen */
        .carrito-resumen {
            position: sticky;
            top: 20px;
            padding: 28px;
        }

        .resumen-title {
            margin-bottom: 18px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--borde);
            font-family: Georgia, "Times New Roman", serif;
            font-size: 26px;
            font-weight: 500;
            color: var(--texto);
        }

        .resumen-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 11px 0;
            color: var(--texto-suave);
            font-size: 16px;
        }

        .resumen-row .gratis,
        .resumen-row.envio .gratis {
            color: var(--verde);
            font-weight: 800;
        }

        .resumen-row.total {
            margin-top: 9px;
            padding-top: 17px;
            border-top: 1px solid var(--borde);
            color: var(--texto);
            font-size: 24px;
            font-weight: 800;
        }

        .resumen-row.total span:last-child {
            color: var(--azul);
        }

        .envio-info,
        .info-compra {
            margin: 15px 0;
            padding: 12px;
            border-radius: 10px;
            text-align: center;
            font-size: 13px;
            line-height: 1.5;
        }

        .envio-info {
            border: 1px solid rgba(77, 163, 255, 0.34);
            background: var(--azul-suave);
            color: #bcdcff;
        }

        .info-compra {
            border: 1px solid rgba(199, 154, 59, 0.4);
            background: rgba(199, 154, 59, 0.09);
            color: #e8c879;
        }

        .btn-checkout,
        .btn-vaciar,
        .btn-seguir-comprando {
            border-radius: 999px;
            font-weight: 800;
            transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
        }

        .btn-checkout {
            width: 100%;
            margin-top: 9px;
            padding: 15px;
            border: none;
            background: linear-gradient(135deg, var(--azul-fuerte), #1766c4);
            color: white;
            cursor: pointer;
            font-size: 17px;
        }

        .btn-checkout:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(47, 128, 237, 0.32);
        }

        .btn-vaciar {
            width: 100%;
            margin-top: 11px;
            padding: 11px;
            border: 1px solid rgba(226, 85, 85, 0.68);
            background: transparent;
            color: #ff8585;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-vaciar:hover {
            background: var(--rojo);
            color: white;
        }

        /* Carrito vacío */
        .carrito-vacio {
            padding: 68px 30px;
            text-align: center;
        }

        .carrito-vacio-icon {
            margin-bottom: 22px;
            color: var(--azul);
            font-size: 76px;
        }

        .carrito-vacio h2 {
            margin-bottom: 12px;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 34px;
            font-weight: 500;
            color: var(--texto);
        }

        .carrito-vacio p {
            margin-bottom: 30px;
            color: var(--texto-suave);
            font-size: 16px;
        }

        .btn-seguir-comprando {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 14px 34px;
            background: var(--azul-fuerte);
            color: white;
            text-decoration: none;
        }

        .btn-seguir-comprando:hover {
            transform: translateY(-2px);
            background: var(--azul);
            box-shadow: 0 10px 25px rgba(47, 128, 237, 0.32);
        }

        @media (max-width: 968px) {
            .carrito-layout {
                grid-template-columns: 1fr;
            }

            .carrito-resumen {
                position: static;
            }

            .carrito-item {
                grid-template-columns: 105px minmax(0, 1fr);
            }

            .item-actions {
                grid-column: 2;
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
            }

            .item-imagen {
                width: 105px;
                height: 105px;
            }
        }

        @media (max-width: 620px) {
            .promo-bar {
                font-size: 12px;
            }

            .header-content {
                min-height: 76px;
            }

            .logo-text {
                font-size: 22px;
            }

            .logo-badge {
                width: 42px;
                height: 42px;
            }

            .btn-volver {
                padding: 10px 14px;
                font-size: 13px;
            }

            .container,
            .header-content {
                width: min(100% - 24px, 1280px);
            }

            .carrito-items {
                padding: 8px 18px;
            }

            .carrito-item {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .item-imagen {
                margin: 0 auto;
            }

            .item-cantidad {
                justify-content: center;
            }

            .item-actions {
                grid-column: 1;
                justify-content: center;
            }

            .page-title {
                font-size: 34px;
            }
        }

    </style>
</head>
<body>

<!-- Barra promocional -->
<div class="promo-bar">
    ✦ Envío gratis en todos los pedidos superiores a S/100 - Todo el Perú ✦
</div>

<!-- Header -->
<header class="header">
    <div class="header-content">
       <a href="../../../indexx.php" class="logo">
    <img
        src="../../../img/logo-redondo_esenciadivina.png"
        alt="Logo de Esencia Divina"
        class="logo-img"
    >
    <span class="logo-text"><em>Esencia</em>Divina</span>
</a>

        <a href="../../../indexx.php" class="btn-volver">
            <i class="fas fa-arrow-left"></i>
            Seguir comprando
        </a>
    </div>
</header>

<div class="container">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title"><i class="fas fa-cart-shopping"></i> Mi Carrito de Compras</h1>
        <p class="page-subtitle">
            <?php echo $totalItems; ?> <?php echo $totalItems == 1 ? 'producto' : 'productos'; ?> en tu carrito
        </p>
    </div>

    <?php if (isset($_SESSION['carrito']) && count($_SESSION['carrito']) > 0): ?>
    <!-- Carrito con productos -->
    <div class="carrito-layout">
        <!-- Lista de productos -->
        <div class="carrito-items">
            <?php foreach ($_SESSION['carrito'] as $item): ?>
            <div class="carrito-item" data-producto-id="<?php echo $item['id']; ?>">
                <img src="../../../<?php echo htmlspecialchars($item['imagen']); ?>" 
                     alt="<?php echo htmlspecialchars($item['nombre']); ?>" 
                     class="item-imagen"
                     onerror="this.style.background='linear-gradient(135deg, #0d223d 0%, #07172b 100%)';">
                
                <div class="item-info">
                    <div class="item-nombre"><?php echo htmlspecialchars($item['nombre']); ?></div>
                    <div class="item-precio">S/. <?php echo number_format($item['precio'], 2); ?> c/u</div>
                    
                    <div class="item-cantidad">
                        <button class="cantidad-btn" onclick="cambiarCantidad(<?php echo $item['id']; ?>, -1)">-</button>
                        <input type="number" 
                               class="cantidad-input" 
                               value="<?php echo $item['cantidad']; ?>" 
                               min="1" 
                               onchange="actualizarCantidad(<?php echo $item['id']; ?>, this.value)"
                               id="cantidad-<?php echo $item['id']; ?>">
                        <button class="cantidad-btn" onclick="cambiarCantidad(<?php echo $item['id']; ?>, 1)">+</button>
                    </div>
                </div>

                <div class="item-actions">
                    <div class="item-total">
                        S/. <span id="total-<?php echo $item['id']; ?>">
                            <?php echo number_format($item['precio'] * $item['cantidad'], 2); ?>
                        </span>
                    </div>
                    <button class="btn-eliminar" onclick="eliminarProducto(<?php echo $item['id']; ?>)">
                        <i class="fas fa-trash"></i> Eliminar
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Resumen del pedido -->
        <div class="carrito-resumen">
            <h3 class="resumen-title">Resumen del Pedido</h3>
            
            <div class="resumen-row subtotal">
                <span>Subtotal:</span>
                <span id="subtotal-display">S/. <?php echo number_format($subtotal, 2); ?></span>
            </div>
            
            <div class="resumen-row envio">
                <span>Envío:</span>
                <span id="envio-display" class="<?php echo $envio == 0 ? 'gratis' : ''; ?>">
                    <?php echo $envio == 0 ? 'GRATIS' : 'S/. ' . number_format($envio, 2); ?>
                </span>
            </div>

            <?php if ($subtotal < 100 && $subtotal > 0): ?>
            <div class="envio-info">
                💡 Agrega S/. <?php echo number_format(100 - $subtotal, 2); ?> más para envío gratis
            </div>
            <?php else: ?>
            <div class="envio-info">
                ✨ ¡Felicidades! Tienes envío gratis
            </div>
            <?php endif; ?>
            
            <div class="resumen-row total">
                <span>Total:</span>
                <span id="total-display">S/. <?php echo number_format($total, 2); ?></span>
            </div>

            <div class="info-compra">
                <i class="fas fa-info-circle"></i> El stock se actualizará automáticamente al finalizar la compra
            </div>

            <button class="btn-checkout" onclick="procesarCompra()">
                <i class="fas fa-credit-card"></i> Finalizar Compra
            </button>

            <button class="btn-vaciar" onclick="vaciarCarrito()">
                Vaciar Carrito
            </button>
        </div>
    </div>
    <?php else: ?>
    <!-- Carrito vacío -->
    <div class="carrito-vacio">
        <div class="carrito-vacio-icon"><i class="fas fa-cart-shopping"></i></div>
        <h2>Tu carrito está vacío</h2>
        <p>Agrega productos a tu carrito para continuar comprando</p>
        <a href="../../../indexx.php" class="btn-seguir-comprando">
            <i class="fas fa-arrow-left"></i> Explorar productos
        </a>
    </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Cambiar cantidad (incrementar o decrementar)
    function cambiarCantidad(productoId, cambio) {
        const input = document.getElementById('cantidad-' + productoId);
        let nuevaCantidad = parseInt(input.value) + cambio;
        
        if (nuevaCantidad < 1) {
            nuevaCantidad = 1;
        }
        
        input.value = nuevaCantidad;
        actualizarCantidad(productoId, nuevaCantidad);
    }

    // Actualizar cantidad en el servidor
    function actualizarCantidad(productoId, cantidad) {
        const formData = new FormData();
        formData.append('actualizar_cantidad', '1');
        formData.append('producto_id', productoId);
        formData.append('cantidad', cantidad);
        formData.append('ajax', '1');
        
        fetch(window.location.href, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                actualizarResumen();
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }

    // Eliminar producto del carrito
    function eliminarProducto(productoId) {
        Swal.fire({
            title: '¿Eliminar producto?',
            text: '¿Estás seguro de eliminar este producto del carrito?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ff4444',
            cancelButtonColor: '#666',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                const formData = new FormData();
                formData.append('eliminar_producto', '1');
                formData.append('producto_id', productoId);
                formData.append('ajax', '1');
                
                fetch(window.location.href, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const item = document.querySelector(`[data-producto-id="${productoId}"]`);
                        item.style.transition = 'all 0.3s';
                        item.style.opacity = '0';
                        item.style.transform = 'translateX(-20px)';
                        
                        setTimeout(() => {
                            item.remove();
                            
                            if (data.total_items === 0) {
                                location.reload();
                            } else {
                                actualizarResumen();
                            }
                        }, 300);
                        
                        Swal.fire({
                            icon: 'success',
                            title: 'Producto eliminado',
                            showConfirmButton: false,
                            timer: 1500,
                            toast: true,
                            position: 'top-end'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            }
        });
    }

    // Vaciar todo el carrito
    function vaciarCarrito() {
        Swal.fire({
            title: '¿Vaciar carrito?',
            text: '¿Estás seguro de eliminar todos los productos?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ff4444',
            cancelButtonColor: '#666',
            confirmButtonText: 'Sí, vaciar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                const formData = new FormData();
                formData.append('vaciar_carrito', '1');
                formData.append('ajax', '1');
                
                fetch(window.location.href, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            }
        });
    }

    // Actualizar resumen de precios
    function actualizarResumen() {
        let subtotal = 0;
        document.querySelectorAll('.carrito-item').forEach(item => {
            const productoId = item.dataset.productoId;
            const cantidad = parseInt(document.getElementById('cantidad-' + productoId).value);
            const precioTexto = item.querySelector('.item-precio').textContent;
            const precio = parseFloat(precioTexto.replace('S/.', '').replace('c/u', '').trim());
            const totalItem = precio * cantidad;
            
            document.getElementById('total-' + productoId).textContent = totalItem.toFixed(2);
            subtotal += totalItem;
        });
        
        const envio = subtotal >= 100 ? 0 : 15;
        const total = subtotal + envio;
        
        document.getElementById('subtotal-display').textContent = 'S/. ' + subtotal.toFixed(2);
        
        const envioDisplay = document.getElementById('envio-display');
        if (envio === 0) {
            envioDisplay.textContent = 'GRATIS';
            envioDisplay.classList.add('gratis');
        } else {
            envioDisplay.textContent = 'S/. ' + envio.toFixed(2);
            envioDisplay.classList.remove('gratis');
        }
        
        document.getElementById('total-display').textContent = 'S/. ' + total.toFixed(2);
        
        const envioInfo = document.querySelector('.envio-info');
        if (subtotal < 100 && subtotal > 0) {
            const faltante = 100 - subtotal;
            envioInfo.innerHTML = '💡 Agrega S/. ' + faltante.toFixed(2) + ' más para envío gratis';
        } else {
            envioInfo.innerHTML = '✨ ¡Felicidades! Tienes envío gratis';
        }
    }

    // PROCESAR COMPRA - AQUÍ SE REDUCE EL STOCK
    function procesarCompra() {
        Swal.fire({
            title: '¿Confirmar compra?',
            html: `
                <p>Se procesará el pago por un total de <strong>S/. <?php echo number_format($total, 2); ?></strong></p>
                <p style="color: #856404; font-size: 14px; margin-top: 10px;">
                    <i class="fas fa-box"></i> El stock será actualizado automáticamente
                </p>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2f80ed',
            cancelButtonColor: '#d33',
            confirmButtonText: '<i class="fas fa-check"></i> Sí, comprar',
            cancelButtonText: '<i class="fas fa-times"></i> Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Mostrar loading
                Swal.fire({
                    title: 'Procesando compra...',
                    html: 'Por favor espera mientras procesamos tu pedido y actualizamos el stock',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Enviar petición AJAX al controlador
                fetch('../../../app/controllers/ventas/procesar_venta.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Compra exitosa!',
                            html: `
                                <div style="text-align: center;">
                                    <i class="fas fa-check-circle" style="font-size: 48px; color: #00cc00; margin-bottom: 15px;"></i>
                                    <h5 style="margin: 10px 0;">Venta #${data.id_venta}</h5>
                                    <p style="margin: 5px 0;">Total pagado: <strong>S/. ${data.total}</strong></p>
                                    <p style="color: #00cc00; margin: 10px 0;">✓ Stock actualizado correctamente</p>
                                    <p style="color: #666; font-size: 14px;">¡Gracias por tu compra!</p>
                                </div>
                            `,
                            confirmButtonColor: '#2f80ed',
                            confirmButtonText: 'Continuar'
                        }).then(() => {
                            // Redirigir a la página principal
                            window.location.href = '../../../indexx.php';
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error al procesar',
                            text: data.message || 'Hubo un problema al procesar la venta',
                            confirmButtonColor: '#2f80ed'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de conexión',
                        text: 'Hubo un problema al procesar la venta. Por favor, intenta nuevamente.',
                        confirmButtonColor: '#2f80ed'
                    });
                });
            }
        });
    }
</script>

</body>
</html>