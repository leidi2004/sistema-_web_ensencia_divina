<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../helpers/permisos.php';

exigirRoles(['ADMINISTRADOR']);

$totalVentas = (int) $pdo->query('SELECT COUNT(*) FROM ventas')->fetchColumn();
$montoTotal = (float) $pdo->query('SELECT COALESCE(SUM(total), 0) FROM ventas')->fetchColumn();
$ultimaVenta = $pdo->query('SELECT MAX(fecha_venta) FROM ventas')->fetchColumn();

$anioActual = (int) date('Y');
$fechaInicioPredeterminada = date('Y-m-01');
$fechaFinPredeterminada = date('Y-m-d');

require_once __DIR__ . '/../../../layout/panel.admin.php';
?>

<style>
.reportes-page {
    padding: 22px;
}

.reportes-encabezado {
    background: linear-gradient(135deg, #0b1f3a, #123d70);
    color: #fff;
    padding: 26px 28px;
    border-radius: 15px;
    margin-bottom: 24px;
    box-shadow: 0 8px 24px rgba(11, 31, 58, .18);
}

.reportes-encabezado h1 {
    margin: 0 0 7px;
    font-size: 1.8rem;
    font-weight: 700;
}

.reportes-encabezado p {
    margin: 0;
    color: #d7e5f7;
}

.resumen-reporte {
    background: #fff;
    border: 1px solid #e3e9f2;
    border-radius: 13px;
    padding: 18px;
    height: 100%;
    box-shadow: 0 4px 14px rgba(20, 42, 74, .07);
}

.resumen-reporte .numero {
    color: #0b1f3a;
    font-size: 1.65rem;
    font-weight: 700;
}

.resumen-reporte .etiqueta {
    color: #738197;
    font-size: .92rem;
}

.reporte-card {
    background: #fff;
    border: 1px solid #dfe6ef;
    border-radius: 15px;
    overflow: hidden;
    height: 100%;
    box-shadow: 0 5px 18px rgba(20, 42, 74, .08);
}

.reporte-card-header {
    padding: 18px 20px;
    background: #0b1f3a;
    color: #fff;
    border-bottom: 3px solid #c9a24b;
}

.reporte-card-header h2 {
    margin: 0;
    font-size: 1.18rem;
    font-weight: 700;
}

.reporte-card-body {
    padding: 22px;
}

.reporte-card-body p {
    color: #64748b;
}

.btn-reporte,
.btn-excel {
    border-radius: 24px;
    font-weight: 600;
    padding: 10px 20px;
}

.btn-reporte {
    background: #1769c2;
    border-color: #1769c2;
    color: #fff;
}

.btn-reporte:hover {
    background: #0e4f96;
    border-color: #0e4f96;
    color: #fff;
}

.btn-excel {
    background: #198754;
    border-color: #198754;
    color: #fff;
}

.btn-excel:hover {
    background: #11663e;
    border-color: #11663e;
    color: #fff;
}

.resultado-reporte {
    margin-top: 18px;
    min-height: 50px;
}

.resultado-reporte .table {
    margin-bottom: 0;
}

.reporte-cargando {
    padding: 20px;
    text-align: center;
    color: #64748b;
}

.nota-reportes {
    background: #fff8e8;
    border-left: 4px solid #c9a24b;
    color: #6c582d;
    padding: 14px 16px;
    border-radius: 8px;
    margin-top: 5px;
}

@media (max-width: 575.98px) {
    .reportes-page {
        padding: 14px 8px;
    }

    .botones-exportacion {
        display: grid;
        grid-template-columns: 1fr;
        gap: 8px;
    }

    .botones-exportacion .btn {
        width: 100%;
    }
}
</style>

<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid reportes-page">

            <div class="reportes-encabezado">
                <h1><i class="fas fa-chart-bar mr-2"></i> Reportes de Ventas</h1>
                <p>Consulta y descarga reportes generales, por fecha, mensuales y anuales.</p>
            </div>

            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="resumen-reporte">
                        <div class="numero"><?php echo $totalVentas; ?></div>
                        <div class="etiqueta">Ventas registradas</div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="resumen-reporte">
                        <div class="numero">S/ <?php echo number_format($montoTotal, 2); ?></div>
                        <div class="etiqueta">Monto total acumulado</div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="resumen-reporte">
                        <div class="numero" style="font-size:1.25rem;">
                            <?php
                            echo $ultimaVenta
                                ? date('d/m/Y H:i', strtotime((string) $ultimaVenta))
                                : 'Sin registros';
                            ?>
                        </div>
                        <div class="etiqueta">Última venta registrada</div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="reporte-card">
                        <div class="reporte-card-header">
                            <h2><i class="fas fa-list-alt mr-2"></i> Reporte general</h2>
                        </div>

                        <div class="reporte-card-body">
                            <p>Incluye todas las ventas registradas con cliente, usuario, fecha y total.</p>

                            <a href="reporte_general_pdf.php" class="btn btn-reporte">
                                <i class="fas fa-file-pdf mr-1"></i> Descargar PDF general
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="reporte-card">
                        <div class="reporte-card-header">
                            <h2><i class="fas fa-calendar-day mr-2"></i> Reporte por fecha</h2>
                        </div>

                        <div class="reporte-card-body">
                            <p>Genera un PDF con las ventas que se encuentren dentro del periodo elegido.</p>

                            <form action="reporte_fecha_pdf.php" method="GET" onsubmit="return validarFechasReporte();">
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="fecha_inicio">Fecha inicial</label>
                                        <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control"
                                               value="<?php echo $fechaInicioPredeterminada; ?>" required>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="fecha_fin">Fecha final</label>
                                        <input type="date" id="fecha_fin" name="fecha_fin" class="form-control"
                                               value="<?php echo $fechaFinPredeterminada; ?>" required>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-reporte">
                                    <i class="fas fa-file-pdf mr-1"></i> Descargar PDF por fecha
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12 mb-4">
                    <div class="reporte-card">
                        <div class="reporte-card-header">
                            <h2><i class="fas fa-calendar-alt mr-2"></i> Ventas mensuales</h2>
                        </div>

                        <div class="reporte-card-body">
                            <p>Resumen de los doce meses del año: cantidad de ventas y monto vendido por mes.</p>

                            <form id="form-ventas-mes" class="form-row align-items-end">
                                <div class="form-group col-md-3">
                                    <label for="anio_ventas_mensual">Año</label>
                                    <select id="anio_ventas_mensual" name="anio" class="form-control">
                                        <?php for ($anio = $anioActual; $anio >= $anioActual - 10; $anio--): ?>
                                            <option value="<?php echo $anio; ?>"><?php echo $anio; ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>

                                <div class="form-group col-md-9 botones-exportacion">
                                    <button type="submit" class="btn btn-info mr-2">
                                        <i class="fas fa-search mr-1"></i> Mostrar resumen
                                    </button>

                                    <a id="exportarPdfMes" href="#" class="btn btn-reporte mr-2">
                                        <i class="fas fa-file-pdf mr-1"></i> Descargar PDF
                                    </a>

                                    <a id="exportarExcelMes" href="#" class="btn btn-excel">
                                        <i class="fas fa-file-excel mr-1"></i> Descargar Excel
                                    </a>
                                </div>
                            </form>

                            <div id="contenedor-ventas-mes" class="resultado-reporte"></div>
                        </div>
                    </div>
                </div>

                <div class="col-12 mb-4">
                    <div class="reporte-card">
                        <div class="reporte-card-header">
                            <h2><i class="fas fa-calendar mr-2"></i> Ventas anuales</h2>
                        </div>

                        <div class="reporte-card-body">
                            <p>Detalle de las ventas realizadas durante el año seleccionado, con su resumen anual.</p>

                            <form id="form-ventas-anual" class="form-row align-items-end">
                                <div class="form-group col-md-3">
                                    <label for="anio_ventas_anual">Año</label>
                                    <select id="anio_ventas_anual" name="anio" class="form-control">
                                        <?php for ($anio = $anioActual; $anio >= $anioActual - 10; $anio--): ?>
                                            <option value="<?php echo $anio; ?>"><?php echo $anio; ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>

                                <div class="form-group col-md-9 botones-exportacion">
                                    <button type="submit" class="btn btn-info mr-2">
                                        <i class="fas fa-search mr-1"></i> Mostrar ventas
                                    </button>

                                    <a id="exportarPdfAnio" href="#" class="btn btn-reporte mr-2">
                                        <i class="fas fa-file-pdf mr-1"></i> Descargar PDF
                                    </a>

                                    <a id="exportarExcelAnio" href="#" class="btn btn-excel">
                                        <i class="fas fa-file-excel mr-1"></i> Descargar Excel
                                    </a>
                                </div>
                            </form>

                            <div id="contenedor-ventas-anual" class="resultado-reporte"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="nota-reportes">
                <i class="fas fa-info-circle mr-1"></i>
                Los archivos se descargan automáticamente y solo están disponibles para el administrador.
            </div>

        </div>
    </section>
</div>

<script>
function validarFechasReporte() {
    const inicio = document.getElementById('fecha_inicio').value;
    const fin = document.getElementById('fecha_fin').value;

    if (!inicio || !fin) {
        Swal.fire({
            icon: 'warning',
            title: 'Fechas incompletas',
            text: 'Selecciona la fecha inicial y la fecha final.'
        });
        return false;
    }

    if (inicio > fin) {
        Swal.fire({
            icon: 'warning',
            title: 'Rango incorrecto',
            text: 'La fecha inicial no puede ser mayor que la fecha final.'
        });
        return false;
    }

    return true;
}

function actualizarEnlacesMensuales() {
    const anio = document.getElementById('anio_ventas_mensual').value;
    document.getElementById('exportarPdfMes').href =
        'exportar_reporte_mensual.php?anio=' + encodeURIComponent(anio) + '&tipo=pdf';
    document.getElementById('exportarExcelMes').href =
        'exportar_reporte_mensual.php?anio=' + encodeURIComponent(anio) + '&tipo=excel';
}

function actualizarEnlacesAnuales() {
    const anio = document.getElementById('anio_ventas_anual').value;
    document.getElementById('exportarPdfAnio').href =
        'exportar_reporte_anual.php?anio=' + encodeURIComponent(anio) + '&tipo=pdf';
    document.getElementById('exportarExcelAnio').href =
        'exportar_reporte_anual.php?anio=' + encodeURIComponent(anio) + '&tipo=excel';
}

function cargarVentasMensuales() {
    const anio = document.getElementById('anio_ventas_mensual').value;
    const contenedor = document.getElementById('contenedor-ventas-mes');
    const datos = new FormData();
    datos.append('anio', anio);

    contenedor.innerHTML = '<div class="reporte-cargando"><i class="fas fa-spinner fa-spin mr-1"></i> Cargando resumen mensual...</div>';

    fetch('ajax_tabla_ventas_mes.php', {
        method: 'POST',
        body: datos
    })
    .then(respuesta => {
        if (!respuesta.ok) {
            throw new Error('No se pudo cargar el resumen mensual.');
        }
        return respuesta.text();
    })
    .then(html => {
        contenedor.innerHTML = html;
    })
    .catch(error => {
        contenedor.innerHTML = '<div class="alert alert-danger">' + error.message + '</div>';
    });
}

function cargarVentasAnuales(pagina = 1) {
    const anio = document.getElementById('anio_ventas_anual').value;
    const contenedor = document.getElementById('contenedor-ventas-anual');
    const datos = new FormData();
    datos.append('anio', anio);
    datos.append('pagina', pagina);

    contenedor.innerHTML = '<div class="reporte-cargando"><i class="fas fa-spinner fa-spin mr-1"></i> Cargando ventas anuales...</div>';

    fetch('ajax_tabla_ventas_anual.php', {
        method: 'POST',
        body: datos
    })
    .then(respuesta => {
        if (!respuesta.ok) {
            throw new Error('No se pudieron cargar las ventas anuales.');
        }
        return respuesta.text();
    })
    .then(html => {
        contenedor.innerHTML = html;

        contenedor.querySelectorAll('.paginacion-anual a[data-page]').forEach(enlace => {
            enlace.addEventListener('click', event => {
                event.preventDefault();
                cargarVentasAnuales(Number(enlace.dataset.page));
            });
        });
    })
    .catch(error => {
        contenedor.innerHTML = '<div class="alert alert-danger">' + error.message + '</div>';
    });
}

document.getElementById('form-ventas-mes').addEventListener('submit', function (event) {
    event.preventDefault();
    actualizarEnlacesMensuales();
    cargarVentasMensuales();
});

document.getElementById('form-ventas-anual').addEventListener('submit', function (event) {
    event.preventDefault();
    actualizarEnlacesAnuales();
    cargarVentasAnuales(1);
});

document.getElementById('anio_ventas_mensual').addEventListener('change', function () {
    actualizarEnlacesMensuales();
    cargarVentasMensuales();
});

document.getElementById('anio_ventas_anual').addEventListener('change', function () {
    actualizarEnlacesAnuales();
    cargarVentasAnuales(1);
});

document.addEventListener('DOMContentLoaded', function () {
    actualizarEnlacesMensuales();
    actualizarEnlacesAnuales();
    cargarVentasMensuales();
    cargarVentasAnuales(1);
});
</script>

<?php require_once __DIR__ . '/../../../layout/footer.php'; ?>
