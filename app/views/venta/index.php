<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../helpers/permisos.php';
exigirRoles(['ADMINISTRADOR', 'VENDEDOR']);
require_once __DIR__ . '/../../controllers/clientes/listado_de_clientes.php';
require_once __DIR__ . '/../../controllers/productos/listado_de_productos.php';
require_once __DIR__ . '/../../../layout/panel.admin.php';
?>
<!-- Content wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Punto de Ventas</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">

                <!-- Panel de productos -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-shopping-cart mr-2"></i>Productos
                            </h5>
                        </div>
                        <div class="card-body">
                            <!-- Buscador de productos con dropdown -->
                            <div class="form-group position-relative">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                                    </div>
                                    <input type="text" id="buscador" class="form-control form-control-lg"
                                        placeholder="Buscar producto por nombre o código... (F1)" autocomplete="off">
                                </div>
                                <div id="resultados" class="dropdown-menu w-100" style="max-height: 300px; overflow-y: auto; display: none;">
                                    <!-- Resultados AJAX aquí -->
                                </div>
                            </div>

                            <!-- Tabla de productos seleccionados -->
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover" id="tabla-productos">
                                    <thead class="thead-light">
                                        <tr>
                                            <th width="10%">Código</th>
                                            <th width="35%">Producto</th>
                                            <th width="15%">Precio</th>
                                            <th width="15%">Cantidad</th>
                                            <th width="15%">Subtotal</th>
                                            <th width="10%">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr id="fila-vacia">
                                            <td colspan="6" class="text-center text-muted py-4">
                                                <i class="fas fa-shopping-basket fa-2x mb-2"></i>
                                                <br>No hay productos agregados
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Panel resumen -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header text-white text-center bg-danger">
                            <h5 class="mb-0"><i class="fas fa-calculator mr-2"></i>RESUMEN DE VENTA</h5>
                        </div>
                        <div class="card-body">
                           <!-- Selector de Cliente -->
                            <div class="form-group position-relative">
                                <label>Cliente:</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" id="buscador-cliente" class="form-control" 
                                           placeholder="Buscar cliente... (F2)" autocomplete="off">
                                    <input type="hidden" id="id_cliente" name="id_cliente">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-outline-secondary" id="btn-nuevo-cliente" title="Nuevo cliente">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                                <div id="resultados-clientes" class="dropdown-menu w-100" style="max-height: 200px; overflow-y: auto; display: none;">
                                    <!-- Resultados AJAX de clientes aquí -->
                                </div>
                                <small id="cliente-seleccionado" class="text-success" style="display: none;"></small>
                            </div>

                            <!-- Total a pagar -->
                            <div class="text-center border-top border-bottom py-3 my-3">
                                <h5 class="text-primary mb-1">TOTAL A PAGAR</h5>
                                <h2 id="display-total" class="font-weight-bold text-success">S/ 0.00</h2>
                            </div>

                            <!-- Desglose de totales -->
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td><strong>Subtotal:</strong></td>
                                    <td class="text-right" id="subtotal"><strong>S/ 0.00</strong></td>
                                </tr>
                                <tr>
                                    <td><strong>IGV (18%):</strong></td>
                                    <td class="text-right" id="igv"><strong>S/ 0.00</strong></td>
                                </tr>
                                <tr class="border-top">
                                    <td><strong>TOTAL:</strong></td>
                                    <td class="text-right text-success" id="total-desglose"><strong>S/ 0.00</strong></td>
                                </tr>
                            </table>

                            <!-- Botones de acción -->
                            <div class="mt-4">
                                <button id="registrar-venta" class="btn btn-success btn-block btn-lg" disabled>
                                    <i class="fas fa-check-circle mr-2"></i> REGISTRAR VENTA (F9)
                                </button>
                                <button id="limpiar-venta" class="btn btn-outline-secondary btn-block mt-2">
                                    <i class="fas fa-trash mr-2"></i> Limpiar Todo
                                </button>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div><!-- /.content -->
</div><!-- /.content-wrapper -->

<!-- Modal para mensajes -->
<div class="modal fade" id="modalMensaje" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modalTitulo">Información</h4>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p id="modalContenido"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-dismiss="modal">Aceptar</button>
            </div>
        </div>
    </div>
</div>

<?php include('../../../layout/footer.php'); ?>

<!-- JavaScript -->
<script>
$(document).ready(function () {
    // Variables globales
    let productosEnTabla = new Set(); // Para evitar duplicados

    // ============================================================
    // BÚSQUEDA DE PRODUCTOS
    // ============================================================
    let timeoutId;
    $('#buscador').on('input', function () {
        const nombreprod = $(this).val().trim();
        const dropdown = $('#resultados');

        clearTimeout(timeoutId);
        
        if (nombreprod.length >= 2) {
            timeoutId = setTimeout(() => {
                $.ajax({
                    url: '../../../app/controllers/productos/productos.php',
                    method: 'GET',
                    data: { action: 'buscar_productos', nombre_producto: nombreprod },
                    success: function (data) {
                        dropdown.html(data || '<a class="dropdown-item">No se encontraron productos</a>');
                        dropdown.show();
                    },
                    error: function() {
                        dropdown.html('<a class="dropdown-item text-danger">Error al buscar productos</a>');
                        dropdown.show();
                    }
                });
            }, 300);
        } else {
            dropdown.empty().hide();
        }
    });

    // ============================================================
    // BÚSQUEDA DE CLIENTES
    // ============================================================
    let timeoutClientes;
    $('#buscador-cliente').on('input', function () {
        const nombreCliente = $(this).val().trim();
        const dropdown = $('#resultados-clientes');

        clearTimeout(timeoutClientes);
        
        if (nombreCliente.length >= 2) {
            timeoutClientes = setTimeout(() => {
                $.ajax({
                    url: '../../../app/controllers/clientes/buscar_clientes.php',
                    method: 'POST',
                    data: { 
                        action: 'buscar_clientes', 
                        nombre_cliente: nombreCliente 
                    },
                    dataType: 'json',
                    success: function (clientes) {
                        if (clientes.length > 0) {
                            let html = '';
                            clientes.forEach(function(cliente) {
                                html += `<a href="#" class="dropdown-item seleccionar-cliente" 
                                    data-id="${cliente.id_cliente}" 
                                    data-nombre="${cliente.nombre_cliente}" 
                                    data-dni="${cliente.dni_ruc_cliente}" 
                                    data-celular="${cliente.celular_cliente}" 
                                    data-email="${cliente.email_cliente}">
                                    <strong>${cliente.nombre_cliente}</strong><br>
                                    <small>DNI/RUC: ${cliente.dni_ruc_cliente} | Tel: ${cliente.celular_cliente}</small>
                                </a>`;
                            });
                            dropdown.html(html);
                        } else {
                            dropdown.html('<a class="dropdown-item">No se encontraron clientes</a>');
                        }
                        dropdown.show();
                    },
                    error: function() {
                        dropdown.html('<a class="dropdown-item text-danger">Error al buscar clientes</a>');
                        dropdown.show();
                    }
                });
            }, 300);
        } else {
            dropdown.empty().hide();
            $('#id_cliente').val('');
            $('#cliente-seleccionado').hide();
        }
    });

    // ============================================================
    // SELECCIONAR CLIENTE
    // ============================================================
    $(document).on('click', '.seleccionar-cliente', function (e) {
        e.preventDefault();
        const id = $(this).data('id');
        const nombre = $(this).data('nombre');
        const dni = $(this).data('dni');
        
        $('#id_cliente').val(id);
        $('#buscador-cliente').val(nombre);
        $('#cliente-seleccionado').text(`✓ Cliente: ${nombre} - ${dni}`).show();
        $('#resultados-clientes').empty().hide();
        
        validarRegistroVenta();
    });

    // ============================================================
    // OCULTAR DROPDOWNS AL HACER CLIC FUERA
    // ============================================================
    $(document).on('click', function(e) {
        if (!$(e.target).closest('#buscador, #resultados').length) {
            $('#resultados').hide();
        }
        if (!$(e.target).closest('#buscador-cliente, #resultados-clientes, #btn-nuevo-cliente').length) {
            $('#resultados-clientes').hide();
        }
    });

    // ============================================================
    // AGREGAR PRODUCTO A LA TABLA
    // ============================================================
    $(document).on('click', '.agregar-producto', function (e) {
        e.preventDefault();
        const codigo = $(this).data('codigo');
        const nombre = $(this).data('nombres');
        const precio = parseFloat($(this).data('precio'));
        const stock = parseInt($(this).data('stock'));
        const idProducto = $(this).data('id');

        // Verificar si el producto ya está en la tabla
        if (productosEnTabla.has(codigo)) {
            mostrarMensaje('Advertencia', 'Este producto ya está agregado a la venta.', 'warning');
            $('#buscador').val('').focus();
            $('#resultados').hide();
            return;
        }

        // Verificar stock
        if (stock <= 0) {
            mostrarMensaje('Error', 'No hay stock disponible para este producto.', 'error');
            return;
        }

        agregarProductoATabla(codigo, nombre, precio.toFixed(2), stock, idProducto);
        $('#resultados').empty().hide();
        $('#buscador').val('').focus();
    });

    // ============================================================
    // ELIMINAR PRODUCTO
    // ============================================================
    $(document).on('click', '.btn-quitar', function () {
        const codigo = $(this).closest('tr').data('codigo');
        productosEnTabla.delete(codigo);
        $(this).closest('tr').remove();
        
        // Mostrar fila vacía si no hay productos
        if ($('#tabla-productos tbody tr').length === 0) {
            $('#tabla-productos tbody').html(`
                <tr id="fila-vacia">
                    <td colspan="6" class="text-center text-muted py-4">
                        <i class="fas fa-shopping-basket fa-2x mb-2"></i>
                        <br>No hay productos agregados
                    </td>
                </tr>
            `);
        }
        
        actualizarTotales();
        validarRegistroVenta();
    });

    // ============================================================
    // CAMBIAR CANTIDAD CON VALIDACIONES
    // ============================================================
    $(document).on('input change', '.cantidad', function () {
        const fila = $(this).closest('tr');
        const precio = parseFloat(fila.find('.precio').text());
        const stockMax = parseInt(fila.data('stock'));
        let cantidad = parseInt($(this).val());
        
        // Validaciones
        if (isNaN(cantidad) || cantidad < 1) {
            cantidad = 1;
            $(this).val(1);
        }
        
        if (cantidad > stockMax) {
            cantidad = stockMax;
            $(this).val(stockMax);
            mostrarMensaje('Advertencia', `Stock máximo disponible: ${stockMax}`, 'warning');
        }
        
        const subtotal = (precio * cantidad).toFixed(2);
        fila.find('.subtotal').text(subtotal);
        actualizarTotales();
    });

    // ============================================================
    // FUNCIÓN: AGREGAR PRODUCTO A LA TABLA
    // ============================================================
    function agregarProductoATabla(codigo, nombre, precio, stock, idProducto) {
        // Remover fila vacía si existe
        $('#fila-vacia').remove();
        
        const fila = `
            <tr data-codigo="${codigo}" data-stock="${stock}" data-id="${idProducto}">
                <td><small><strong>${codigo}</strong></small></td>
                <td><small>${nombre}</small></td>
                <td class="precio text-right"><small>${precio}</small></td>
                <td>
                    <input type="number" class="form-control form-control-sm cantidad text-center" 
                           value="1" min="1" max="${stock}" style="width: 80px;">
                    <small class="text-muted">Stock: ${stock}</small>
                </td>
                <td class="subtotal text-right"><small>${precio}</small></td>
                <td class="text-center">
                    <button class="btn btn-danger btn-sm btn-quitar" title="Eliminar">
                        <i class="fas fa-times"></i>
                    </button>
                </td>
            </tr>`;
        
        $('#tabla-productos tbody').append(fila);
        productosEnTabla.add(codigo);
        actualizarTotales();
        validarRegistroVenta();
    }

    // ============================================================
    // FUNCIÓN: ACTUALIZAR TOTALES
    // ============================================================
    function actualizarTotales() {
        let subtotal = 0;
        
        $('#tabla-productos tbody tr').each(function () {
            if ($(this).attr('id') !== 'fila-vacia') {
                const subtotalProducto = parseFloat($(this).find('.subtotal').text()) || 0;
                subtotal += subtotalProducto;
            }
        });
        
        const igv = subtotal * 0.18;
        const total = subtotal + igv;

        $('#subtotal').text("S/ " + subtotal.toFixed(2));
        $('#igv').text("S/ " + igv.toFixed(2));
        $('#display-total').text("S/ " + total.toFixed(2));
        $('#total-desglose').text("S/ " + total.toFixed(2));
    }

    // ============================================================
    // FUNCIÓN: VALIDAR SI PUEDE REGISTRAR VENTA
    // ============================================================
    function validarRegistroVenta() {
        const hayProductos = $('#tabla-productos tbody tr').length > 0 && $('#fila-vacia').length === 0;
        const hayCliente = $('#id_cliente').val() !== '';
        
        $('#registrar-venta').prop('disabled', !(hayProductos && hayCliente));
    }

    // ============================================================
    // LIMPIAR TODA LA VENTA
    // ============================================================
    $('#limpiar-venta').click(function() {
        if (confirm('¿Está seguro de que desea limpiar toda la venta?')) {
            limpiarVenta();
        }
    });

    function limpiarVenta() {
        $('#tabla-productos tbody').html(`
            <tr id="fila-vacia">
                <td colspan="6" class="text-center text-muted py-4">
                    <i class="fas fa-shopping-basket fa-2x mb-2"></i>
                    <br>No hay productos agregados
                </td>
            </tr>
        `);
        productosEnTabla.clear();
        $('#id_cliente').val('');
        $('#buscador-cliente').val('');
        $('#cliente-seleccionado').hide();
        $('#buscador').val('');
        actualizarTotales();
        validarRegistroVenta();
    }

    // ============================================================
    // REGISTRAR VENTA
    // ============================================================
    $('#registrar-venta').click(function () {
        const cliente = $('#id_cliente').val();
        const productos = [];

        // Validar cliente
        if (!cliente) {
            mostrarMensaje('Error', 'Debe seleccionar un cliente para la venta.', 'error');
            return;
        }

        // Recopilar productos
        $('#tabla-productos tbody tr').each(function () {
            if ($(this).attr('id') !== 'fila-vacia') {
                const codigo = $(this).data('codigo');
                const cantidad = parseInt($(this).find('.cantidad').val());
                const precio = parseFloat($(this).find('.precio').text());
                const idProducto = $(this).data('id');
                
                productos.push({ 
                    codigo: codigo,
                    id_producto: idProducto,
                    cantidad: cantidad,
                    precio: precio
                });
            }
        });

        if (productos.length === 0) {
            mostrarMensaje('Error', 'Debe agregar al menos un producto a la venta.', 'error');
            return;
        }

        // Deshabilitar botón y mostrar loading
        const $btnRegistrar = $('#registrar-venta');
        const textoOriginal = $btnRegistrar.html();
        $btnRegistrar.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i>Procesando...');

        // Enviar datos
        $.ajax({
            url: '../../../app/controllers/ventas/create.php',
            method: 'POST',
            data: {
                cliente: cliente,
                productos: JSON.stringify(productos)
            },
            dataType: 'json',
            success: function (respuesta) {
                console.log('Respuesta del servidor:', respuesta); // DEBUG
                
                if (respuesta.success) {
                    mostrarMensaje('Éxito', respuesta.mensaje, 'success');
                    
                    // Preguntar si desea imprimir ticket
                    setTimeout(() => {
                        if (confirm('¿Desea imprimir el ticket de venta?')) {
                            const urlPDF = `../../../app/controllers/ventas/tiket.php?id_venta=${respuesta.data.id_venta}`;
                            const ventanaPDF = window.open(urlPDF, '_blank', 'width=800,height=600');
                            
                            if (ventanaPDF) {
                                ventanaPDF.onload = function() {
                                    setTimeout(() => {
                                        try {
                                            ventanaPDF.print();
                                        } catch (e) {
                                            console.log('Imprima manualmente el documento');
                                        }
                                    }, 1000);
                                };
                            }
                        }
                        limpiarVenta();
                    }, 1500);
                } else {
                    mostrarMensaje('Error', respuesta.mensaje, 'error');
                }
            },
            error: function(xhr, status, error) {
                console.error('Status:', status);
                console.error('Error:', error);
                console.error('Response:', xhr.responseText); // DEBUG - IMPORTANTE
                
                // Mostrar el error exacto en el modal
                let mensajeError = 'Error de conexión';
                try {
                    const resp = JSON.parse(xhr.responseText);
                    mensajeError = resp.mensaje || xhr.responseText;
                } catch(e) {
                    mensajeError = xhr.responseText || 'Error desconocido';
                }
                
                mostrarMensaje('Error', mensajeError, 'error');
            },
            complete: function() {
                $btnRegistrar.prop('disabled', false).html(textoOriginal);
                validarRegistroVenta();
            }
        });
    });

    // ============================================================
    // FUNCIÓN: MOSTRAR MENSAJES
    // ============================================================
    function mostrarMensaje(titulo, mensaje, tipo = 'info') {
        const colores = {
            'success': 'text-success',
            'error': 'text-danger',
            'warning': 'text-warning',
            'info': 'text-info'
        };

        $('#modalTitulo').text(titulo).removeClass().addClass(`modal-title ${colores[tipo]}`);
        $('#modalContenido').text(mensaje);
        $('#modalMensaje').modal('show');
    }

    // ============================================================
    // ATAJOS DE TECLADO
    // ============================================================
    $(document).keydown(function(e) {
        // F1 - Enfocar buscador de productos
        if (e.which === 112) {
            e.preventDefault();
            $('#buscador').focus();
        }
        
        // F2 - Enfocar buscador de clientes
        if (e.which === 113) {
            e.preventDefault();
            $('#buscador-cliente').focus();
        }
        
        // F9 - Registrar venta (si está habilitado)
        if (e.which === 120) {
            e.preventDefault();
            if (!$('#registrar-venta').prop('disabled')) {
                $('#registrar-venta').click();
            }
        }
        
        // Escape - Limpiar buscadores
        if (e.which === 27) {
            $('#buscador').val('');
            $('#resultados').hide();
            $('#resultados-clientes').hide();
        }
    });
    
    // Auto-enfocar buscador al cargar
    $('#buscador').focus();
});
</script>

<style>
/* Estilos adicionales */
.dropdown-menu {
    border: 1px solid #dee2e6;
    border-radius: 0.25rem;                 
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.175);
    z-index: 1050;
}

.dropdown-item {
    padding: 0.5rem 1rem;
    cursor: pointer;
}

.seleccionar-cliente:hover,
.agregar-producto:hover {
    background-color: #f8f9fa;
}

#cliente-seleccionado {
    font-size: 0.875rem;
    margin-top: 5px;
    display: block;
    font-weight: 500;
}

.cantidad {
    padding: 0.25rem;
}

.table-responsive {
    max-height: 450px;
    overflow-y: auto;
}

.card {
    box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
}

.btn-quitar {
    padding: 0.25rem 0.5rem;
}

/* Mejoras visuales */
#display-total {
    font-size: 2.5rem;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
}

.position-relative {
    position: relative;
}
</style>