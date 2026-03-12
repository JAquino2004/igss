
    let TOTAL_BODEGAS = 0;
    let BODEGAS_ELIMINADAS = 0;
    let USUARIO_ID = "Admin";

function abrirModalRegistro() {
    var modalElement = document.getElementById('registroModal');
    var registroModal = new bootstrap.Modal(modalElement);
    
    $('#registroModalLabel').text('Registrar nueva bodega');
    $('#bodegaForm').attr('action', 'bodega/guardar').trigger('reset');
    $('#id_bodega_hidden').val('');
    $('#esWhatsApp').prop('checked', false); 
    $('#submitButton').text('Registrar Bodega');

    // Limpiar validaciones previas
    $('#bodegaForm .is-invalid').removeClass('is-invalid');
    $('.invalid-feedback').remove();

    registroModal.show();
}

function inicializarDataTable() {
    var dt_basic_table = $('#dt-bodegas');
    var dt_basic;

    if (dt_basic_table.length) {
        dt_basic = dt_basic_table.DataTable({
            ajax: {
                url: `bodega/obtener_datos_dt`,
                type: 'GET'
            },
            "language": {
                "url": "https://cdn.datatables.net/plug-ins/2.0.8/i18n/es-ES.json",
                "lengthMenu": "Mostrar _MENU_ registros",
            },
            columns: [
                { data: '' },
                { data: 'id_bodega' },
                { data: 'bodega' },
                { data: 'direccion' },
                { data: 'noTelefono' },
                { data: 'acciones' }
            ],
            columnDefs: [
                {
                    className: 'control',
                    orderable: false,
                    searchable: false,
                    responsivePriority: 2,
                    targets: 0,
                    render: function() { return ''; }
                },
                {
                    targets: 1,
                    visible: false,
                    searchable: false,
                    orderable: true,
                    responsivePriority: 3,
                    render: function(data, type, full) { return full['id_bodega']; }
                },
                {
                    targets: 2,
                    responsivePriority: 4,
                    render: function(data, type, full) {
                        var $name = full['bodega'];
                        return `<div class="d-flex justify-content-start align-items-center">
                                    <div class="avatar-wrapper"><div class="avatar avatar-sm me-2"><span class="avatar-initial rounded-circle bg-label-primary"><i class="mdi mdi-warehouse"></i></span></div></div>
                                    <div class="d-flex flex-column"><span class="emp_name text-truncate fw-medium text-heading">${$name}</span></div>
                                </div>`;
                    }
                },
                {
                    targets: 3,
                    render: function(data, type, full) {
                        return '<span><i class="mdi mdi-map-marker-outline me-1 text-secondary"></i>' + full['direccion'] + '</span>';
                    }
                },
                {
                    targets: 4,
                    render: function (data, type, full) {
                        let tel = full['noTelefono'] ? full['noTelefono'].toString().trim() : 'N/A';
                        let esWA = (full['esWhatsApp'] == 1);

                        let telefonoMarkup = '';

                        if (tel === 'N/A' || tel === '') {
                            telefonoMarkup = `<span><i class="mdi mdi-phone-off-outline me-2"></i>N/A</span>`;
                        } else {
                            if (esWA) {
                                let telLimpio = tel.replace(/\D/g, '');
                                telefonoMarkup = `<span><i class="mdi mdi-whatsapp me-2"></i><a href="https://wa.me/${telLimpio}" target="_blank" class="text-body">${tel}</a></span>`;
                            } else {
                                telefonoMarkup = `<span><i class="mdi mdi-phone-outline me-2"></i>${tel}</span>`;
                            }
                        }

                        // Retornamos el contenedor con la misma lógica visual de gaps y flex-column
                        return `
                            <div class="d-flex flex-column gap-1">
                                <div class="d-flex flex-column mb-1">
                                    <div class="d-flex align-items-center">${telefonoMarkup}</div>
                                </div>
                            </div>`;
                    }
                },
                {
                    targets: -1,
                    title: 'Acciones',
                    orderable: false,
                    searchable: false,
                    render: function(data, type, full) { return full['acciones']; }
                }
            ],
            order: [[1, 'desc']],
            dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
            displayLength: 5,
            drawCallback: function(settings) {
                    // Cada vez que la tabla se redibuja (borrado, editado, carga), refrescamos contadores
                    totalBodegas();
                    totalBodegasEliminadas();
                },
            lengthMenu: [5, 10, 25, 50, 75, 100],
            buttons: [
                ...(can('bodega', 'exportar') ? [{
                    extend: 'collection',
                    className: 'btn btn-label-primary dropdown-toggle me-2',
                    text: '<i class="mdi mdi-export-variant me-sm-1"></i> <span class="d-none d-sm-inline-block">Exportar</span>',
                    buttons: [
                        { 
                            extend: 'excel', 
                            text: '<i class="mdi mdi-file-excel-outline me-1"></i>Excel', 
                            className: 'dropdown-item', 
                            exportOptions: { columns: [2, 3, 4] }
                        },
                        { 
                            extend: 'pdf', 
                            text: '<i class="mdi mdi-file-pdf-box me-1"></i>Pdf', 
                            className: 'dropdown-item', 
                            exportOptions: { columns: [2, 3, 4] },
                            customize: window.REPORTE_BODEGAS_PDF 
                        }
                    ]
                }] : []),
                ...(can('bodega', 'crear') ? [{
                    text: '<i class="mdi mdi-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">Nuevo registro</span>',
                    className: 'create-new btn btn-primary btn-abrir-modal'
                }] : [])
            ]
        });
    }
    return dt_basic;
}

function totalBodegas() {
        $.ajax({
            url: BASE_URL + '/bodega/obtener_total_bodegas',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response && response.total_bodegas !== undefined) {
                    window.TOTAL_BODEGAS = response.total_bodegas; 
                    $('.total-bodegas-count').text(response.total_bodegas);
                }
            }
        });
    }

    function totalBodegasEliminadas() {
        $.ajax({
            url: BASE_URL + '/bodega/obtener_total_bodegas_eliminadas',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response && response.total_eliminados !== undefined) {
                    window.BODEGAS_ELIMINADAS = response.total_eliminados; 
                    $('.total-bodegas-eliminados').text(response.total_eliminados);
                }
            }
        });
    }

$(function() {

        totalBodegas();
        totalBodegasEliminadas();
        
        var dt_bodegas = inicializarDataTable(); 

        $(document).on('click', '.btn-abrir-modal', function() {
            abrirModalRegistro();
        });

        $('#bodegaForm').on('submit', function (e) {
            e.preventDefault();

            const form = $(this);
            const submitBtn = form.find('#submitButton');
            const url = form.attr('action');
            
            // Manejo de checkbox WhatsApp (se limpia antes de agregar para evitar duplicados)
            form.find('input[name="esWhatsApp"][type="hidden"]').remove();
            if (!$('#esWhatsApp').is(':checked')) {
                $(this).append('<input type="hidden" name="esWhatsApp" value="0">');
            }

            // AJUSTE: Capturar datos justo antes del envío para incluir cambios de reactivación
            const formData = form.serialize();

            // bloquear botón
            submitBtn.prop('disabled', true);

            // limpiar errores
            form.find('.is-invalid').removeClass('is-invalid');
            form.find('.invalid-feedback').remove();

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                dataType: 'json',

                success: function (response) {

                    /*
                    |--------------------------------------------------------------------------
                    | 🔁 EXISTE PERO ESTÁ ELIMINADO
                    |--------------------------------------------------------------------------
                    */
                    if (response.restore === true) {

                        Swal.fire({
                            title: 'Registro existente',
                            text: response.message,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Sí, restaurar y actualizar',
                            cancelButtonText: 'Cancelar',
                            customClass: {
                                confirmButton: 'btn btn-primary me-2',
                                cancelButton: 'btn btn-outline-secondary'
                            },
                            buttonsStyling: false
                        }).then((result) => {

                            if (!result.isConfirmed) {
                                submitBtn.prop('disabled', false);
                                return;
                            }

                            // cambiar acción → actualizar
                            form.attr('action', 'bodega/actualizar/' + response.id_bodega);

                            // flag reactivar
                            form.find('input[name="reactivar"]').remove();
                            $('<input>', {
                                type: 'hidden',
                                name: 'reactivar',
                                value: 1
                            }).appendTo(form);

                            // AJUSTE: Habilitar botón antes del trigger, sino el submit no se dispara
                            submitBtn.prop('disabled', false);
                            
                            // reenviar
                            form.trigger('submit');
                        });

                        return;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | ✅ ÉXITO
                    |--------------------------------------------------------------------------
                    */
                    if (response.success === true) {

                        const modal = bootstrap.Modal.getInstance(
                            document.getElementById('registroModal')
                        );
                        if (modal) modal.hide();

                        form.trigger('reset');
                        form.attr('action', 'bodega/guardar');
                        form.find('input[name="reactivar"]').remove();

                        if ($.fn.dataTable.isDataTable('#dt-bodegas')) {
                            $('#dt-bodegas').DataTable().ajax.reload(null, false);
                        }

                        totalBodegas();
                        totalBodegasEliminadas();

                        Swal.fire({
                            icon: 'success',
                            title: '¡Operación Exitosa!',
                            text: response.message,
                            confirmButtonText: 'Cerrar',
                            customClass: {
                                confirmButton: 'btn btn-primary'
                            }
                        });

                        submitBtn.prop('disabled', false);
                        return;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | ❌ VALIDACIONES
                    |--------------------------------------------------------------------------
                    */
                    if (response.errors) {
                        for (const field in response.errors) {
                            const input = form.find('[name="' + field + '"]');
                            if (!input.length) continue;

                            input.addClass('is-invalid');
                            const feedback = `<div class="invalid-feedback">${response.errors[field]}</div>`;
                            const parent = input.closest('.form-floating-outline');
                            parent.length ? parent.append(feedback) : input.after(feedback);
                        }
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message || 'Ocurrió un error inesperado'
                        });
                    }

                    submitBtn.prop('disabled', false);
                },

                error: function () {
                    submitBtn.prop('disabled', false);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de conexión',
                        text: 'El servidor no respondió o hubo un fallo de red.'
                    });
                }
            }).always(function () {
                submitBtn.prop('disabled', false);
            });
        });


            $('#dt-bodegas tbody').on('click', '.item-edit', function(e) {
            const btn = $(this);
            
            const id = btn.data('id');        
            const nombre = btn.data('nombre'); 
            const direccion = btn.data('direccion'); 
            const telefono = btn.data('telefono'); 
            const esWhatsApp = btn.data('eswhatsapp');

            var registroModal = new bootstrap.Modal(document.getElementById('registroModal'));
            registroModal.show();

            $('#registroModalLabel').text('Editar Bodega: ' + nombre);
            $('#submitButton').text('Guardar Cambios');
            const updateUrl = 'bodega/actualizar/' + id; 
            $('#bodegaForm').attr('action', updateUrl); 
            $('#id_bodega_hidden').val(id); 
            $('#bodega').val(nombre); 
            $('#direccion').val(direccion); 
            $('#noTelefono').val(telefono); 

            $('#esWhatsApp').prop('checked', false); 
            if (esWhatsApp == 1 || esWhatsApp == "1") {
                $('#esWhatsApp').prop('checked', true);
            }
        });
        

        $('#dt-bodegas tbody').on('click', '.btn-delete-record', function(e) {
            e.preventDefault(); 
            const idBodega = $(this).data('id'); 
            const name = $(this).data('name'); 

            Swal.fire({
                title: '<span class="h4">¿Estás seguro de eliminar la bodega ' + name + ' ?</span>',
                text: "No podrás revertir la operación",
                icon: 'warning',
                showCancelButton: true,
                cancelButtonText: 'No',
                confirmButtonText: 'SI',
                customClass: {
                    confirmButton: 'btn btn-primary me-3 waves-effect waves-light',
                    cancelButton: 'btn btn-label-secondary waves-effect',
                },
                buttonsStyling: false
            }).then(function (result) {
                if (result.isConfirmed) {
                    Swal.showLoading(); 
                    $.ajax({
                        url: 'bodega/eliminar/' + idBodega,
                        type: 'POST', 
                        dataType: 'json', 

                        success: function(response) {
                            Swal.close();

                            if (response.success) {
                                $('#dt-bodegas').DataTable().ajax.reload(null, false); 
                                totalBodegas();
                                totalBodegasEliminadas();

                                Swal.fire({
                                    icon: 'success',
                                    title: '¡Eliminado!',
                                    text: response.message,
                                    confirmButtonText: 'Cerrar',
                                    customClass: {
                                        confirmButton: 'btn btn-primary me-sm-3 me-1 waves-effect waves-light'
                                    }
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    text: response.message || 'No se pudo completar la eliminación.',
                                    customClass: {
                                        confirmButton: 'btn btn-primary waves-effect waves-light'
                                    }
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.close();
                            Swal.fire({
                                icon: 'error',
                                title: 'Error de conexión!',
                                text: 'El servidor no respondió o hubo un fallo de red.',
                                customClass: {
                                    confirmButton: 'btn btn-primary waves-effect waves-light'
                                }
                            });
                        }
                    });
                }
            });
        });
    });

// Limpieza del modal al cerrarse
document.getElementById('registroModal').addEventListener('hidden.bs.modal', function () {
    const form = $('#bodegaForm');
    form.trigger('reset');
    form.attr('action', 'bodega/guardar');
    form.find('input[name="reactivar"]').remove();
    $('#id_bodega_hidden').val('');
    $('#esWhatsApp').prop('checked', false);
    form.find('.is-invalid').removeClass('is-invalid');
    form.find('.invalid-feedback').remove();
    $('#registroModalLabel').text('Registrar nueva bodega');
    $('#submitButton').text('Registrar Bodega').prop('disabled', false);
});