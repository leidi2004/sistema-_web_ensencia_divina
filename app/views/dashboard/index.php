<?php

require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../helpers/permisos.php';

exigirRoles(['ADMINISTRADOR', 'VENDEDOR']);

$esAdministrador = esAdministrador();
$idUsuarioSesion = (int) $_SESSION['sesion_id'];

$totalProductos = (int) $pdo->query('SELECT COUNT(*) FROM productos')->fetchColumn();
$totalProductosActivos = (int) $pdo->query('SELECT COUNT(*) FROM productos WHERE stock > 0')->fetchColumn();
$totalClientes = (int) $pdo->query('SELECT COUNT(*) FROM clientes')->fetchColumn();

if ($esAdministrador) {
    $totalVentas = (float) $pdo->query('SELECT COALESCE(SUM(total), 0) FROM ventas')->fetchColumn();
    $cantidadVentas = (int) $pdo->query('SELECT COUNT(*) FROM ventas')->fetchColumn();
    $totalUsuarios = (int) $pdo->query('SELECT COUNT(*) FROM usuarios')->fetchColumn();
} else {
    $stmtResumen = $pdo->prepare('SELECT COALESCE(SUM(total), 0) AS total, COUNT(*) AS cantidad FROM ventas WHERE id_usuario = :id_usuario');
    $stmtResumen->execute([':id_usuario' => $idUsuarioSesion]);
    $resumen = $stmtResumen->fetch(PDO::FETCH_ASSOC) ?: ['total' => 0, 'cantidad' => 0];
    $totalVentas = (float) $resumen['total'];
    $cantidadVentas = (int) $resumen['cantidad'];
    $totalUsuarios = 0;
}

$filtroUsuario = $esAdministrador ? '' : ' AND v.id_usuario = :id_usuario';
$paramsUsuario = $esAdministrador ? [] : [':id_usuario' => $idUsuarioSesion];

$stmt1 = $pdo->prepare("SELECT p.nombre_producto, SUM(dv.cantidad) AS cantidad
    FROM detalle_ventas dv
    INNER JOIN productos p ON dv.id_producto = p.id_producto
    INNER JOIN ventas v ON dv.id_venta = v.id_venta
    WHERE 1=1 $filtroUsuario
    GROUP BY p.id_producto, p.nombre_producto
    ORDER BY cantidad DESC LIMIT 5");
$stmt1->execute($paramsUsuario);
$productosVendidos = $stmt1->fetchAll(PDO::FETCH_ASSOC);

$stmt2 = $pdo->prepare("SELECT DATE(v.fecha_venta) AS fecha, SUM(v.total) AS total
    FROM ventas v
    WHERE v.fecha_venta >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) $filtroUsuario
    GROUP BY DATE(v.fecha_venta)
    ORDER BY fecha ASC");
$stmt2->execute($paramsUsuario);
$ventasDias = $stmt2->fetchAll(PDO::FETCH_ASSOC);

$stmt3 = $pdo->prepare("SELECT c.nombre_cliente, SUM(v.total) AS total
    FROM ventas v
    INNER JOIN clientes c ON v.id_cliente = c.id_cliente
    WHERE 1=1 $filtroUsuario
    GROUP BY c.id_cliente, c.nombre_cliente
    ORDER BY total DESC LIMIT 5");
$stmt3->execute($paramsUsuario);
$ventasCliente = $stmt3->fetchAll(PDO::FETCH_ASSOC);

$ventasUsuario = [];
if ($esAdministrador) {
    $stmt4 = $pdo->query("SELECT u.nombres, SUM(v.total) AS total
        FROM ventas v
        INNER JOIN usuarios u ON v.id_usuario = u.id_usuario
        GROUP BY u.id_usuario, u.nombres
        ORDER BY total DESC LIMIT 5");
    $ventasUsuario = $stmt4->fetchAll(PDO::FETCH_ASSOC);
}

require_once __DIR__ . '/../../../layout/panel.admin.php';
?>

<style>
body, .content-wrapper { background-color:#f8f9fa; font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif; }
.dashboard-header { background:linear-gradient(135deg,#0056b3,#007bff); color:white; padding:25px; border-radius:15px; margin-bottom:25px; box-shadow:0 4px 20px rgba(0,123,255,.3); }
.dashboard-title { font-size:1.8rem; font-weight:bold; margin-bottom:5px; }
.dashboard-subtitle { opacity:.9; font-size:.95rem; }
.metric-card { background:white; border-radius:15px; padding:25px; box-shadow:0 2px 10px rgba(0,0,0,.08); border:none; transition:.3s ease; position:relative; overflow:hidden; min-height:185px; }
.metric-card:hover { transform:translateY(-5px); box-shadow:0 8px 25px rgba(0,123,255,.15); }
.metric-number { font-size:2.5rem; font-weight:bold; margin-bottom:5px; color:#2c3e50; }
.metric-label { font-size:.95rem; color:#7f8c8d; margin-bottom:5px; }
.metric-sublabel { font-size:.85rem; color:#95a5a6; }
.metric-icon { position:absolute; top:20px; right:20px; font-size:2.5rem; opacity:.1; }
.percentage-indicator { width:80px; height:80px; position:relative; margin:10px auto; }
.percentage-text { position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); font-size:1.2rem; font-weight:bold; color:#007bff; }
.chart-card { background:white; border-radius:15px; box-shadow:0 2px 10px rgba(0,0,0,.08); border:none; margin-bottom:25px; overflow:hidden; }
.chart-header,.chart-header-secondary,.chart-header-tertiary,.chart-header-quaternary { color:white; padding:15px 20px; font-weight:600; font-size:1rem; }
.chart-header { background:linear-gradient(135deg,#0056b3,#007bff); }
.chart-header-secondary { background:linear-gradient(135deg,#0069d9,#4a90e2); }
.chart-header-tertiary { background:linear-gradient(135deg,#3a7bd5,#5a9fd4); }
.chart-header-quaternary { background:linear-gradient(135deg,#004085,#0056b3); }
.chart-body { padding:20px; min-height:290px; }
.sidebar-metrics { background:#1e3a5f; border-radius:15px; padding:20px; color:white; margin-bottom:20px; }
.sidebar-item { background:#007bff; border-radius:8px; padding:15px; margin-bottom:15px; text-align:center; }
.sidebar-number { font-size:1.5rem; font-weight:bold; margin-bottom:5px; }
.sidebar-label { font-size:.9rem; opacity:.9; }
</style>

<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="dashboard-header">
        <div class="dashboard-title"><i class="fas fa-chart-line mr-2"></i>Dashboard</div>
        <div class="dashboard-subtitle">
          <?php echo $esAdministrador ? 'Resumen general del sistema' : 'Resumen de tus ventas y operaciones'; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="content">
    <div class="container-fluid">
      <div class="row mb-4">
        <div class="<?php echo $esAdministrador ? 'col-lg-3' : 'col-lg-4'; ?> col-md-6 mb-3">
          <div class="metric-card">
            <i class="fas fa-chart-line metric-icon"></i>
            <div class="metric-number">S/. <?php echo number_format($totalVentas, 0); ?></div>
            <div class="metric-label"><?php echo $esAdministrador ? 'Ventas Totales' : 'Mis Ventas'; ?></div>
            <div class="metric-sublabel"><?php echo $esAdministrador ? 'Ingresos acumulados' : $cantidadVentas . ' ventas registradas'; ?></div>
          </div>
        </div>

        <div class="<?php echo $esAdministrador ? 'col-lg-3' : 'col-lg-4'; ?> col-md-6 mb-3">
          <div class="metric-card">
            <i class="fas fa-boxes metric-icon"></i>
            <div class="metric-number"><?php echo $totalProductos; ?></div>
            <div class="metric-label">Productos</div>
            <div class="metric-sublabel"><?php echo $totalProductosActivos; ?> con stock disponible</div>
            <div class="percentage-indicator">
              <svg width="80" height="80"><circle cx="40" cy="40" r="35" stroke="#b3d9ff" stroke-width="8" fill="none"/><circle cx="40" cy="40" r="35" stroke="#007bff" stroke-width="8" fill="none" stroke-dasharray="220" stroke-dashoffset="66" transform="rotate(-90 40 40)"/></svg>
              <div class="percentage-text"><?php echo $totalProductos > 0 ? round(($totalProductosActivos / $totalProductos) * 100) : 0; ?>%</div>
            </div>
          </div>
        </div>

        <div class="<?php echo $esAdministrador ? 'col-lg-3' : 'col-lg-4'; ?> col-md-6 mb-3">
          <div class="metric-card">
            <i class="fas fa-users metric-icon"></i>
            <div class="metric-number"><?php echo $totalClientes; ?></div>
            <div class="metric-label">Clientes</div>
            <div class="metric-sublabel">Base de clientes registrada</div>
          </div>
        </div>

        <?php if ($esAdministrador): ?>
        <div class="col-lg-3 col-md-6 mb-3">
          <div class="metric-card">
            <i class="fas fa-user-shield metric-icon"></i>
            <div class="metric-number"><?php echo $totalUsuarios; ?></div>
            <div class="metric-label">Usuarios Sistema</div>
            <div class="metric-sublabel">Personal y clientes registrados</div>
          </div>
        </div>
        <?php endif; ?>
      </div>

      <div class="row">
        <?php if ($esAdministrador): ?>
        <div class="col-md-3">
          <div class="sidebar-metrics">
            <div class="sidebar-item"><div class="sidebar-number"><?php echo number_format($totalVentas * .15, 0); ?></div><div class="sidebar-label">Ganancia Estimada</div></div>
            <div class="sidebar-item" style="background:#0056b3;"><div class="sidebar-number"><?php echo $totalProductosActivos; ?></div><div class="sidebar-label">Productos Activos</div></div>
            <div class="sidebar-item" style="background:#4a90e2;"><div class="sidebar-number"><?php echo number_format($totalVentas / max($totalClientes, 1), 0); ?></div><div class="sidebar-label">Promedio por Cliente</div></div>
          </div>
        </div>
        <?php endif; ?>

        <div class="<?php echo $esAdministrador ? 'col-md-9' : 'col-md-12'; ?>">
          <div class="row">
            <div class="col-md-6 mb-4"><div class="chart-card"><div class="chart-header"><i class="fas fa-chart-pie mr-2"></i>Productos más Vendidos</div><div class="chart-body"><canvas id="graficoProductos"></canvas></div></div></div>
            <div class="col-md-6 mb-4"><div class="chart-card"><div class="chart-header-secondary"><i class="fas fa-chart-bar mr-2"></i>Ventas por Día (Últimos 7 días)</div><div class="chart-body"><canvas id="graficoVentasDias"></canvas></div></div></div>
          </div>
          <div class="row">
            <div class="<?php echo $esAdministrador ? 'col-md-6' : 'col-md-12'; ?> mb-4"><div class="chart-card"><div class="chart-header-tertiary"><i class="fas fa-user-tag mr-2"></i>Ventas por Cliente</div><div class="chart-body"><canvas id="graficoClientes"></canvas></div></div></div>
            <?php if ($esAdministrador): ?>
            <div class="col-md-6 mb-4"><div class="chart-card"><div class="chart-header-quaternary"><i class="fas fa-user-check mr-2"></i>Ventas por Usuario</div><div class="chart-body"><canvas id="graficoUsuarios"></canvas></div></div></div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../../../layout/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const colores = ['#007bff','#0056b3','#4a90e2','#5a9fd4','#b3d9ff'];
  const crearMensaje = (id) => { const el=document.getElementById(id); if(el){el.parentElement.innerHTML='<p class="text-center text-muted mt-5">No hay datos disponibles</p>';} };

  const productos = <?php echo json_encode($productosVendidos, JSON_UNESCAPED_UNICODE); ?>;
  if (productos.length) {
    new Chart(document.getElementById('graficoProductos'), {type:'doughnut',data:{labels:productos.map(x=>x.nombre_producto),datasets:[{data:productos.map(x=>Number(x.cantidad)),backgroundColor:colores,borderWidth:3,borderColor:'#fff'}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'bottom'}},cutout:'60%'}});
  } else crearMensaje('graficoProductos');

  const dias = <?php echo json_encode($ventasDias, JSON_UNESCAPED_UNICODE); ?>;
  if (dias.length) {
    new Chart(document.getElementById('graficoVentasDias'), {type:'bar',data:{labels:dias.map(x=>x.fecha),datasets:[{data:dias.map(x=>Number(x.total)),backgroundColor:'#4a90e2',borderColor:'#007bff',borderWidth:2,borderRadius:6}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,ticks:{callback:v=>'S/. '+v}},x:{grid:{display:false}}}}});
  } else crearMensaje('graficoVentasDias');

  const clientes = <?php echo json_encode($ventasCliente, JSON_UNESCAPED_UNICODE); ?>;
  if (clientes.length) {
    new Chart(document.getElementById('graficoClientes'), {type:'doughnut',data:{labels:clientes.map(x=>x.nombre_cliente),datasets:[{data:clientes.map(x=>Number(x.total)),backgroundColor:colores,borderWidth:3,borderColor:'#fff'}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{position:'bottom'}},cutout:'60%'}});
  } else crearMensaje('graficoClientes');

  <?php if ($esAdministrador): ?>
  const usuarios = <?php echo json_encode($ventasUsuario, JSON_UNESCAPED_UNICODE); ?>;
  if (usuarios.length) {
    new Chart(document.getElementById('graficoUsuarios'), {type:'bar',data:{labels:usuarios.map(x=>x.nombres),datasets:[{data:usuarios.map(x=>Number(x.total)),backgroundColor:'#0056b3',borderColor:'#007bff',borderWidth:2,borderRadius:6}]},options:{responsive:true,maintainAspectRatio:false,indexAxis:'y',plugins:{legend:{display:false}},scales:{x:{beginAtZero:true,ticks:{callback:v=>'S/. '+v}},y:{grid:{display:false}}}}});
  } else crearMensaje('graficoUsuarios');
  <?php endif; ?>
});
</script>
