<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/helpers/permisos.php';

// Mostrar alerta de bienvenida solo una vez después del login
if (isset($_SESSION['sesion_nombres']) && !isset($_SESSION['bienvenida_mostrada'])) {
    $_SESSION['bienvenida_mostrada'] = true;
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  Swal.fire({
    icon: 'success',
    title: 'Bienvenido',
    text: '<?php echo $_SESSION['sesion_nombres']; ?>',
    showConfirmButton: false,
    timer: 3000
  });
</script>
<?php
}

$siteName = "Esencia Divina";
$currentPage = 'inicio';

$sql_productos = "SELECT p.*, c.nombre_categoria 
                  FROM productos p 
                  LEFT JOIN categorias c ON p.id_categoria = c.id_categoria 
                  WHERE p.stock > 0 
                  ORDER BY p.fyh_creacion DESC";
$query_productos = $pdo->prepare($sql_productos);
$query_productos->execute();
$productos_db = $query_productos->fetchAll(PDO::FETCH_ASSOC);

$productos = [];
foreach ($productos_db as $prod) {
    $imagen_ruta = './public/images/productos/default.png';
    if (!empty($prod['imagen_producto'])) {
        $posibles_rutas = [
            './public/images/productos/' . $prod['imagen_producto'],
            'public/images/productos/' . $prod['imagen_producto'],
            '../public/images/productos/' . $prod['imagen_producto']
        ];
        foreach ($posibles_rutas as $ruta) {
            if (file_exists($ruta)) {
                $imagen_ruta = $ruta;
                break;
            }
        }
    }
    $productos[] = [
        'id' => $prod['id_producto'],
        'nombre' => $prod['nombre_producto'],
        'descripcion' => $prod['descripcion_producto'] ?? 'Producto de calidad premium',
        'precio' => floatval($prod['precio_venta']),
        'imagen' => $imagen_ruta,
        'stock' => intval($prod['stock']),
        'categoria' => $prod['nombre_categoria'] ?? 'Sin categoría'
    ];
}

if (empty($productos)) {
    $productos = [
        ['id' => 1, 'nombre' => 'Chanel N°5', 'descripcion' => 'Fragancia floral clásica y elegante', 'precio' => 350, 'imagen' => './img/chanel.webp', 'stock' => 10],
        ['id' => 2, 'nombre' => 'Dior Sauvage', 'descripcion' => 'Aroma fresco y amaderado', 'precio' => 280, 'imagen' => './img/diorsavage.jpg', 'stock' => 10],
        ['id' => 3, 'nombre' => 'Versace Eros', 'descripcion' => 'Fragancia masculina intensa', 'precio' => 250, 'imagen' => './img/versaceeros.jpg', 'stock' => 10],
        ['id' => 4, 'nombre' => 'YSL Black Opium', 'descripcion' => 'Dulce y sofisticado', 'precio' => 320, 'imagen' => './img/tomfordblack.webp', 'stock' => 10],
        ['id' => 5, 'nombre' => 'Paco Rabanne', 'descripcion' => 'Fragancia única unisex', 'precio' => 290, 'imagen' => './img/onemillion.webp', 'stock' => 10],
        ['id' => 6, 'nombre' => 'Tom Ford', 'descripcion' => 'Lujo y exclusividad', 'precio' => 450, 'imagen' => './img/erbapura.jpg', 'stock' => 10]
    ];
}

if (isset($_POST['agregar_carrito'])) {
    if (!usuarioAutenticado() || !esCliente()) {
        if (isset($_POST['ajax'])) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'requiere_login' => true,
                'mensaje' => 'Debes iniciar sesión como cliente para agregar productos al carrito.',
                'login_url' => $URL . '/app/views/login/'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }
        header('Location: ' . $URL . '/app/views/login/');
        exit;
    }
    $producto_id = intval($_POST['producto_id']);
    $cantidad = isset($_POST['cantidad']) ? intval($_POST['cantidad']) : 1;
    if ($cantidad < 1) $cantidad = 1;
    if (!isset($_SESSION['carrito'])) $_SESSION['carrito'] = array();

    $producto_encontrado = null;
    foreach ($productos as $prod) {
        if ($prod['id'] == $producto_id) { $producto_encontrado = $prod; break; }
    }

    if ($producto_encontrado) {
        $cantidad_en_carrito = isset($_SESSION['carrito'][$producto_id]) ? $_SESSION['carrito'][$producto_id]['cantidad'] : 0;
        $nueva_cantidad = $cantidad_en_carrito + $cantidad;
        if ($nueva_cantidad > $producto_encontrado['stock']) {
            if (isset($_POST['ajax'])) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'mensaje' => 'Stock insuficiente. Solo hay ' . $producto_encontrado['stock'] . ' unidades disponibles.']);
                exit;
            }
            $_SESSION['mensaje_carrito_error'] = 'Stock insuficiente';
        } else {
            if (isset($_SESSION['carrito'][$producto_id])) {
                $_SESSION['carrito'][$producto_id]['cantidad'] += $cantidad;
            } else {
                $_SESSION['carrito'][$producto_id] = [
                    'id' => $producto_encontrado['id'],
                    'nombre' => $producto_encontrado['nombre'],
                    'descripcion' => $producto_encontrado['descripcion'],
                    'precio' => $producto_encontrado['precio'],
                    'imagen' => $producto_encontrado['imagen'],
                    'cantidad' => $cantidad,
                    'stock_disponible' => $producto_encontrado['stock']
                ];
            }
            if (isset($_POST['ajax'])) {
                header('Content-Type: application/json');
                echo json_encode(['success' => true, 'mensaje' => 'Producto agregado al carrito', 'total_items' => count($_SESSION['carrito'])]);
                exit;
            }
            $_SESSION['mensaje_carrito'] = 'Producto agregado exitosamente';
        }
    } else {
        if (isset($_POST['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'mensaje' => 'Producto no encontrado']);
            exit;
        }
        $_SESSION['mensaje_carrito_error'] = 'Producto no encontrado';
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

$mostrar_bienvenida = false;
if (isset($_SESSION['sesion_nombres']) && !isset($_SESSION['bienvenida_mostrada'])) {
    $_SESSION['bienvenida_mostrada'] = true;
    $mostrar_bienvenida = true;
}

$servicios = [
    ['titulo' => 'Envío Gratis', 'descripcion' => 'En compras superiores a S/. 100', 'icono' => '🚚'],
    ['titulo' => 'Asesoría Personalizada', 'descripcion' => 'Te ayudamos a elegir tu fragancia ideal', 'icono' => '💎'],
    ['titulo' => 'Sets de Regalo', 'descripcion' => 'Presentaciones especiales y elegantes', 'icono' => '🎁'],
    ['titulo' => '100% Originales', 'descripcion' => 'Garantía de autenticidad', 'icono' => '✨']
];

$totalItemsCarrito = isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $siteName; ?> - Perfumes de Lujo Importados</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;1,300;1,400&family=Jost:wght@300;400;500&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'Jost', sans-serif;
            background: #060e1c;
            color: #e8f4ff;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* ── Top Banner ── */
        .top-banner {
            background: #0d1f3c;
            border-bottom: 0.5px solid #1e3a5f;
            color: #60a5fa;
            text-align: center;
            padding: 10px;
            font-size: 13px;
            font-weight: 400;
            letter-spacing: 0.5px;
        }

        /* ── Header ── */
        header {
            background: #0a1628;
            border-bottom: 0.5px solid #1e3a5f;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 40px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            transition: opacity 0.2s;
        }

        .logo:hover { opacity: 0.8; }

        .logo-img {
            width: 44px;
            height: 44px;
            border-radius: 8px;
            object-fit: contain;
            border: 0.5px solid #1e3a5f;
        }

        .logo-text {
            font-family: 'Cormorant Garamond', serif;
            font-size: 26px;
            font-weight: 300;
            color: #e8f4ff;
            letter-spacing: 0.03em;
        }

        .logo-text em { font-style: italic; color: #60a5fa; }

        nav ul { display: flex; list-style: none; gap: 28px; }

        nav a {
            color: #4a7ab5;
            text-decoration: none;
            font-weight: 400;
            font-size: 12px;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            transition: color 0.2s;
        }

        nav a:hover, nav a.active { color: #60a5fa; }

        .nav-icons { display: flex; gap: 18px; align-items: center; }

        .nav-icon-link {
            position: relative;
            text-decoration: none;
            color: #4a7ab5;
            transition: color 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 22px;
        }

        .nav-icon-link:hover { color: #60a5fa; }

        .badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #1d4ed8;
            color: #e8f4ff;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 10px;
            font-weight: 500;
            min-width: 17px;
            text-align: center;
        }

        .user-info {
            background: #0d1f3c;
            border: 0.5px solid #1e3a5f;
            padding: 7px 14px;
            border-radius: 20px;
            font-size: 13px;
            color: #60a5fa;
            font-weight: 400;
        }

        .user-info a { color: #4a7ab5; margin-left: 8px; text-decoration: none; transition: color 0.2s; }
        .user-info a:hover { color: #60a5fa; }

        /* ── Carrusel ── */
        .carousel {
            position: relative;
            width: 100%;
            height: 480px;
            overflow: hidden;
            border-radius: 14px;
            margin: 28px 0;
            border: 0.5px solid #1e3a5f;
        }

        .carousel-inner {
            display: flex;
            transition: transform 0.5s ease-in-out;
            height: 100%;
        }

        .carousel-item {
            min-width: 100%;
            height: 100%;
            position: relative;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .carousel-item::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(6,14,28,0.3), rgba(6,14,28,0.75));
        }

        .carousel-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            color: #e8f4ff;
            padding: 60px 40px 40px;
            z-index: 5;
        }

        .carousel-caption h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 48px;
            font-weight: 300;
            margin-bottom: 12px;
            letter-spacing: 0.02em;
        }

        .carousel-caption p { font-size: 16px; color: #93c5fd; font-weight: 300; }

        .carousel-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(10,22,40,0.8);
            border: 0.5px solid #1e3a5f;
            font-size: 26px;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.2s;
            z-index: 10;
            color: #60a5fa;
            font-weight: 300;
        }

        .carousel-btn:hover { background: #0d1f3c; border-color: #2563eb; }
        .carousel-btn.prev { left: 18px; }
        .carousel-btn.next { right: 18px; }

        .carousel-indicators {
            position: absolute;
            bottom: 18px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 8px;
            z-index: 10;
        }

        .indicator {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(96,165,250,0.3);
            border: 0.5px solid #1e3a5f;
            cursor: pointer;
            transition: all 0.3s;
        }

        .indicator.active {
            background: #60a5fa;
            width: 28px;
            border-radius: 5px;
        }

        /* ── Secciones ── */
        .section { padding: 60px 0; }

        .page-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 40px;
            font-weight: 300;
            color: #e8f4ff;
            text-align: center;
            margin-bottom: 10px;
            letter-spacing: 0.02em;
        }

        .page-title em { font-style: italic; color: #60a5fa; }

        .section-subtitle {
            text-align: center;
            font-size: 14px;
            color: #4a7ab5;
            margin-bottom: 48px;
            font-weight: 300;
        }

        /* ── Productos Grid ── */
        .productos-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }

        @media (max-width: 1400px) { .productos-grid { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 1024px) { .productos-grid { grid-template-columns: repeat(2, 1fr); } }

        .producto-card {
            background: #0a1628;
            border: 0.5px solid #1e3a5f;
            border-radius: 14px;
            overflow: hidden;
            transition: all 0.3s;
            position: relative;
        }

        .producto-card:hover {
            transform: translateY(-6px);
            border-color: #2563eb;
            box-shadow: 0 12px 36px rgba(37,99,235,0.18);
        }

        .badge-stock {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #0d2a1f;
            border: 0.5px solid #1e5a40;
            color: #4ade80;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
            z-index: 10;
        }

        .badge-stock.bajo {
            background: #2a1f0d;
            border-color: #5a4a1e;
            color: #fbbf24;
        }

        .badge-stock.agotado {
            background: #2a0d0d;
            border-color: #5a1e1e;
            color: #f87171;
        }

        .producto-imagen {
            width: 100%;
            height: 240px;
            object-fit: cover;
            background: #0d1f3c;
            display: block;
        }

        .producto-content {
            padding: 22px;
            text-align: center;
            border-top: 0.5px solid #1e3a5f;
        }

        .producto-nombre {
            font-family: 'Cormorant Garamond', serif;
            font-size: 20px;
            font-weight: 300;
            margin-bottom: 8px;
            color: #e8f4ff;
            letter-spacing: 0.02em;
        }

        .producto-descripcion {
            color: #4a7ab5;
            margin-bottom: 14px;
            line-height: 1.5;
            font-size: 13px;
            font-weight: 300;
            min-height: 38px;
        }

        .producto-precio {
            font-size: 24px;
            font-weight: 400;
            color: #60a5fa;
            margin-bottom: 16px;
            letter-spacing: 0.01em;
        }

        .btn-comprar {
            background: #1d4ed8;
            color: #e8f4ff;
            padding: 11px 30px;
            border: none;
            border-radius: 24px;
            cursor: pointer;
            font-family: 'Jost', sans-serif;
            font-weight: 400;
            font-size: 12px;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            transition: all 0.2s;
            width: 100%;
        }

        .btn-comprar:hover:not(:disabled) {
            background: #2563eb;
            box-shadow: 0 4px 16px rgba(37,99,235,0.3);
        }

        .btn-comprar:disabled {
            opacity: 0.4;
            cursor: not-allowed;
            background: #0d1f3c;
            border: 0.5px solid #1e3a5f;
        }

        .no-productos {
            text-align: center;
            padding: 60px 20px;
            background: #0a1628;
            border: 0.5px solid #1e3a5f;
            border-radius: 14px;
            color: #4a7ab5;
        }

        .no-productos i { font-size: 56px; color: #1e3a5f; margin-bottom: 20px; }

        /* ── Servicios ── */
        .servicios-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 24px;
        }

        .servicio-card {
            background: #0a1628;
            border: 0.5px solid #1e3a5f;
            padding: 36px 28px;
            border-radius: 14px;
            text-align: center;
            transition: all 0.3s;
        }

        .servicio-card:hover {
            border-color: #2563eb;
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(37,99,235,0.15);
        }

        .servicio-icon { font-size: 40px; margin-bottom: 18px; }

        .servicio-titulo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 20px;
            font-weight: 300;
            margin-bottom: 12px;
            color: #e8f4ff;
        }

        .servicio-card p { color: #4a7ab5; line-height: 1.6; font-size: 14px; font-weight: 300; }

        /* ── Contacto ── */
        .contacto-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            background: #0a1628;
            border: 0.5px solid #1e3a5f;
            padding: 48px;
            border-radius: 18px;
        }

        .form-group { margin-bottom: 18px; }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 10px;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: #4a7ab5;
            font-weight: 500;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            background: #0d1f3c;
            border: 0.5px solid #1e3a5f;
            border-radius: 10px;
            padding: 11px 14px;
            font-family: 'Jost', sans-serif;
            font-size: 14px;
            font-weight: 300;
            color: #e8f4ff;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder { color: #2a4a6e; }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.12);
            background: #0f2545;
        }

        .form-group textarea { resize: vertical; min-height: 110px; }

        .btn-submit {
            background: #1d4ed8;
            color: #e8f4ff;
            padding: 13px;
            border: none;
            border-radius: 10px;
            font-family: 'Jost', sans-serif;
            font-size: 12px;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
            width: 100%;
        }

        .btn-submit:hover { background: #2563eb; }

        .contacto-info { display: flex; flex-direction: column; gap: 22px; }

        .info-item { display: flex; align-items: flex-start; gap: 14px; }

        .info-icon { font-size: 24px; min-width: 36px; }

        .info-text h4 {
            color: #e8f4ff;
            margin-bottom: 4px;
            font-size: 15px;
            font-weight: 500;
        }

        .info-text p { color: #4a7ab5; font-size: 14px; font-weight: 300; }

        .social-icons { display: flex; gap: 18px; margin-top: 18px; }
        .social-icons a { color: #4a7ab5; font-size: 22px; transition: color 0.2s; }
        .social-icons a:hover { color: #60a5fa; }

        /* ── Footer ── */
        footer {
            background: #0a1628;
            border-top: 0.5px solid #1e3a5f;
            color: #4a7ab5;
            text-align: center;
            padding: 40px 20px;
            margin-top: 60px;
        }

        footer h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 26px;
            font-weight: 300;
            color: #e8f4ff;
            margin-bottom: 8px;
        }

        footer p { margin: 4px 0; font-size: 13px; font-weight: 300; }

        footer .social-icons { justify-content: center; margin-top: 20px; }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            nav ul { display: none; }
            .header-content { padding: 14px 20px; }
            .carousel { height: 320px; }
            .carousel-caption h2 { font-size: 30px; }
            .contacto-container { grid-template-columns: 1fr; padding: 28px; }
            .productos-grid, .servicios-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="top-banner">
    ✦ Envío gratis en todos los pedidos superiores a S/100 - Todo el Perú ✦
</div>

<header>
    <div class="header-content">
        <a href="#inicio" class="logo">
            <img src="./public/images/logo-redondo_esenciadivina.png" alt="<?php echo $siteName; ?>" class="logo-img" onerror="this.style.display='none'">
            <span class="logo-text"><em>Esencia</em>Divina</span>
        </a>
        <nav>
            <ul>
                <li><a href="#inicio" class="active">Inicio</a></li>
                <li><a href="#productos">Productos</a></li>
                <li><a href="#servicios">Servicios</a></li>
                <li><a href="#contacto">Contacto</a></li>
            </ul>
        </nav>
        <div class="nav-icons">
            <a href="./app/views/carrito/carrito.php" class="nav-icon-link" title="Carrito de compras">
                🛒
                <?php if($totalItemsCarrito > 0): ?>
                <span class="badge" id="carrito-badge"><?php echo $totalItemsCarrito; ?></span>
                <?php else: ?>
                <span class="badge" id="carrito-badge" style="display:none;">0</span>
                <?php endif; ?>
            </a>

            <?php if(isset($_SESSION['sesion_nombres'])): ?>
                <div class="user-info">
                    👤 <?php echo htmlspecialchars($_SESSION['sesion_nombres']); ?>
                    <a href="?logout=1">(Salir)</a>
                </div>
            <?php else: ?>
                <a href="./app/views/login/index.php" class="nav-icon-link" title="Iniciar sesión">👤</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<div class="container">

    <section id="inicio">
        <div class="carousel">
            <div class="carousel-inner">
                <div class="carousel-item" style="background-image: url('./img/CARRUSEL1.jpg');">
                    <div class="carousel-caption">
                        <h2>Fragancias Exclusivas</h2>
                        <p>Descubre nuestra colección de perfumes importados</p>
                    </div>
                </div>
                <div class="carousel-item" style="background-image: url('./img/CARRUSEL2.jpg');">
                    <div class="carousel-caption">
                        <h2>Elegancia y Sofisticación</h2>
                        <p>Las mejores marcas del mundo a tu alcance</p>
                    </div>
                </div>
                <div class="carousel-item" style="background-image: url('./img/CARRUSEL3.avif');">
                    <div class="carousel-caption">
                        <h2>Calidad Garantizada</h2>
                        <p>100% originales con certificado de autenticidad</p>
                    </div>
                </div>
            </div>
            <button class="carousel-btn prev" onclick="moveCarousel(-1)">‹</button>
            <button class="carousel-btn next" onclick="moveCarousel(1)">›</button>
            <div class="carousel-indicators">
                <button class="indicator active" onclick="goToSlide(0)"></button>
                <button class="indicator" onclick="goToSlide(1)"></button>
                <button class="indicator" onclick="goToSlide(2)"></button>
            </div>
        </div>
    </section>

    <section id="productos" class="section">
        <h2 class="page-title">Nuestros Productos</h2>
        <p class="section-subtitle">Descubre nuestra exclusiva selección de perfumes importados de lujo</p>

        <?php if (!empty($productos)): ?>
        <div class="productos-grid">
            <?php foreach ($productos as $producto): ?>
            <div class="producto-card">
                <?php
                $badge_class = '';
                if ($producto['stock'] <= 5 && $producto['stock'] > 0) $badge_class = 'bajo';
                elseif ($producto['stock'] == 0) $badge_class = 'agotado';
                ?>
                <div class="badge-stock <?php echo $badge_class; ?>">
                    <?php echo ($producto['stock'] > 0) ? $producto['stock'] . ' en stock' : 'Agotado'; ?>
                </div>
                <img src="<?php echo htmlspecialchars($producto['imagen']); ?>"
                     alt="<?php echo htmlspecialchars($producto['nombre']); ?>"
                     class="producto-imagen"
                     onerror="this.src='./public/images/productos/default.png';">
                <div class="producto-content">
                    <div class="producto-nombre"><?php echo htmlspecialchars($producto['nombre']); ?></div>
                    <div class="producto-descripcion"><?php echo htmlspecialchars($producto['descripcion']); ?></div>
                    <div class="producto-precio">S/. <?php echo number_format($producto['precio'], 2); ?></div>
                    <button class="btn-comprar" onclick="agregarAlCarrito(<?php echo $producto['id']; ?>)" <?php echo ($producto['stock'] == 0) ? 'disabled' : ''; ?>>
                        <?php echo ($producto['stock'] == 0) ? 'Agotado' : 'Añadir al Carrito'; ?>
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="no-productos">
            <i class="fas fa-box-open"></i>
            <h3>No hay productos disponibles en este momento.</h3>
            <p>Por favor, vuelve más tarde.</p>
        </div>
        <?php endif; ?>
    </section>

    <section id="servicios" class="section">
        <h2 class="page-title">Nuestros Servicios</h2>
        <p class="section-subtitle">Te ofrecemos más que solo perfumes</p>
        <div class="servicios-grid">
            <?php foreach ($servicios as $servicio): ?>
            <div class="servicio-card">
                <div class="servicio-icon"><?php echo $servicio['icono']; ?></div>
                <div class="servicio-titulo"><?php echo htmlspecialchars($servicio['titulo']); ?></div>
                <p><?php echo htmlspecialchars($servicio['descripcion']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="contacto" class="section">
        <h2 class="page-title">Contáctanos</h2>
        <p class="section-subtitle">¿Tienes alguna pregunta? Estamos aquí para ayudarte</p>
        <div class="contacto-container">
            <div class="contacto-info">
                <div class="info-item">
                    <div class="info-icon">📍</div>
                    <div class="info-text">
                        <h4>Ubicación</h4>
                        <p>Jr. Galvez-Barranca<br>Lima, Perú</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">📞</div>
                    <div class="info-text">
                        <h4>Celular</h4>
                        <p>+51 926594119</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">📧</div>
                    <div class="info-text">
                        <h4>Correo</h4>
                        <p>esenciadivina@gmail.com</p>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">🕐</div>
                    <div class="info-text">
                        <h4>Horario</h4>
                        <p>Lunes a Sábado<br>9:00 AM - 5:00 PM</p>
                    </div>
                </div>
                <div class="social-icons">
                    <a href="https://facebook.com" target="_blank"><i class="fa-brands fa-facebook"></i></a>
                    <a href="https://wa.me/51937316911" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
                    <a href="https://instagram.com" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://tiktok.com" target="_blank"><i class="fa-brands fa-tiktok"></i></a>
                </div>
            </div>

            <form method="POST" action="guardar_contacto.php" onsubmit="return enviarFormulario(event);">
                <h3 style="font-family:'Cormorant Garamond',serif; font-weight:300; font-size:22px; margin-bottom:20px; color:#e8f4ff;">Envíanos un mensaje</h3>
                <div class="form-group">
                    <label>Nombre Completo *</label>
                    <input type="text" name="nombre" id="nombre" required placeholder="Tu nombre">
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" id="email" required placeholder="tu@email.com">
                </div>
                <div class="form-group">
                    <label>Teléfono</label>
                    <input type="tel" name="telefono" id="telefono" placeholder="+51 999 999 999">
                </div>
                <div class="form-group">
                    <label>Mensaje *</label>
                    <textarea name="mensaje" id="mensaje" required placeholder="¿En qué podemos ayudarte?"></textarea>
                </div>
                <button type="submit" name="contacto" class="btn-submit">Enviar Mensaje</button>
            </form>
        </div>
    </section>

</div>

<footer>
    <h3><?php echo $siteName; ?></h3>
    <p>Perfumes de Lujo Importados</p>
    <p>© 2025 Esencia Divina. Todos los derechos reservados.</p>
    <p style="margin-top:8px;">Lima, Perú &nbsp;|&nbsp; Teléfono: +51 937 316 911 &nbsp;|&nbsp; Email: esenciadivina@gmail.com</p>
    <div class="social-icons" style="justify-content:center; margin-top:18px;">
        <a href="https://facebook.com" target="_blank"><i class="fa-brands fa-facebook"></i></a>
        <a href="https://wa.me/51937316911" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
        <a href="https://instagram.com" target="_blank"><i class="fa-brands fa-instagram"></i></a>
        <a href="https://tiktok.com" target="_blank"><i class="fa-brands fa-tiktok"></i></a>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    <?php if($mostrar_bienvenida): ?>
    Swal.fire({
        icon: 'success',
        title: 'Bienvenido',
        text: '<?php echo $_SESSION['sesion_nombres']; ?>',
        showConfirmButton: false,
        timer: 3000
    });
    <?php endif; ?>

    let currentSlide = 0;
    const slides = document.querySelectorAll('.carousel-item');
    const indicators = document.querySelectorAll('.indicator');

    function updateCarousel() {
        document.querySelector('.carousel-inner').style.transform = `translateX(-${currentSlide * 100}%)`;
        indicators.forEach((ind, i) => ind.classList.toggle('active', i === currentSlide));
    }

    function moveCarousel(direction) {
        currentSlide += direction;
        if (currentSlide < 0) currentSlide = slides.length - 1;
        else if (currentSlide >= slides.length) currentSlide = 0;
        updateCarousel();
    }

    function goToSlide(index) { currentSlide = index; updateCarousel(); }

    setInterval(() => moveCarousel(1), 5000);

    function agregarAlCarrito(productoId) {
        const btn = event.target;
        const originalText = btn.textContent;
        btn.disabled = true;
        btn.textContent = 'Agregando...';

        const formData = new FormData();
        formData.append('agregar_carrito', '1');
        formData.append('producto_id', productoId);
        formData.append('cantidad', '1');
        formData.append('ajax', '1');

        fetch(window.location.href, { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const badge = document.getElementById('carrito-badge');
                badge.textContent = data.total_items;
                badge.style.display = 'block';
                Swal.fire({ icon: 'success', title: '¡Producto agregado!', text: data.mensaje, showConfirmButton: false, timer: 1500, toast: true, position: 'top-end' });
                btn.textContent = '✓ Agregado';
                setTimeout(() => { btn.textContent = originalText; btn.disabled = false; }, 2000);
            } else if (data.requiere_login) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Inicia sesión para comprar',
                    text: data.mensaje,
                    showCancelButton: true,
                    confirmButtonText: 'Iniciar sesión',
                    cancelButtonText: 'Seguir viendo',
                    confirmButtonColor: '#1d4ed8'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = data.login_url;
                    }
                });
                btn.textContent = originalText;
                btn.disabled = false;
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: data.mensaje, confirmButtonColor: '#1d4ed8' });
                btn.textContent = originalText;
                btn.disabled = false;
            }
        })
        .catch(() => {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Hubo un problema al agregar el producto. Por favor intenta nuevamente.', confirmButtonColor: '#1d4ed8' });
            btn.textContent = originalText;
            btn.disabled = false;
        });
    }

    async function enviarFormulario(event) {
        event.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Inicia sesión para continuar',
            html: `
                <p style="margin-bottom:15px;">Debes tener una cuenta para enviarnos un mensaje.</p>
                <a href="./app/views/login/index.php" style="display:inline-block;background:#1d4ed8;color:#e8f4ff;padding:10px 22px;border-radius:8px;text-decoration:none;margin-right:8px;font-weight:500;">Iniciar Sesión</a>
                <a href="./app/controllers/registrarse/registrar.php" style="display:inline-block;background:#0d2a1f;border:0.5px solid #1e5a40;color:#4ade80;padding:10px 22px;border-radius:8px;text-decoration:none;font-weight:500;">Registrarse</a>
            `,
            showConfirmButton: false,
            showCloseButton: true
        });
        return false;
    }

    document.querySelectorAll('nav a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
</script>
</body>
</html>