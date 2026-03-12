    function abrirModalRegistro() {
        var modalElement = document.getElementById('registroModal');
        var registroModal = new bootstrap.Modal(modalElement);
        
        $('#registroModalLabel').text('Registrar nuevo módulo');
        $('#moduloForm').attr('action', 'modulos/guardar').trigger('reset');
        $('#id_modulo_hidden').val('');
        $('#submitButton').text('Registrar Módulo');

        $('#moduloForm .is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();

        registroModal.show();
    }

    function inicializarDataTable() {
        var dt_basic_table = $('.datatables-basic');
        var dt_basic;

        if (dt_basic_table.length) {
            dt_basic = dt_basic_table.DataTable({
                ajax: {
                    url: `modulos/obtener_datos_dt`,
                    type: 'GET'
                },
                "language": {
                    "url": "https://cdn.datatables.net/plug-ins/2.0.8/i18n/es-ES.json",
                    "lengthMenu": "Mostrar _MENU_ registros",
                },
                columns: [
                    { data: '' },
                    { data: 'id_modulo' },
                    { data: 'nombre_modulo' },
                    { data: 'acciones' }
                ],
                columnDefs: [{
                        className: 'control',
                        orderable: false,
                        searchable: false,
                        responsivePriority: 2,
                        targets: 0,
                        render: function(data, type, full, meta) {
                            return '';
                        }
                    },
                    {
                        targets: 1,
                        visible: false,
                        searchable: false,
                        orderable: true,
                        responsivePriority: 3,
                        render: function(data, type, full, meta) {
                            return full['id_modulo'];
                        }
                    },
                    {
                        targets: 2,
                        responsivePriority: 4,
                        render: function(data, type, full, meta) {
                            var $name = full['nombre_modulo'];

                            var $row_output =
                                '<div class="d-flex justify-content-start align-items-center user-name">' +
                                '<div class="d-flex flex-column">' +
                                '<span class="emp_name text-truncate">' + $name + '</span>' +
                                '</div>' +
                                '</div>';
                            return $row_output;
                        }
                    },
                    {
                        targets: -1,
                        title: 'Acciones',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, full, meta) {
                            return full['acciones'];
                        }
                    }
                ],
                order: [
                    [1, 'desc']
                ],
                dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                displayLength: 5,
                lengthMenu: [5, 10, 25, 50, 75, 100],
                buttons: [
                    ...(can('modulos', 'exportar') ? [{
                    extend: 'collection',
                    className: 'btn btn-label-primary dropdown-toggle me-2',
                    text: '<i class="mdi mdi-export-variant me-sm-1"></i> <span class="d-none d-sm-inline-block">Exportar</span>',
                    buttons: [
                        { 
                            extend: 'excel', 
                            text: '<i class="mdi mdi-file-excel-outline me-1"></i>Excel', 
                            className: 'dropdown-item', 
                            exportOptions: { 
                                columns: [1, 2], 
                                modifier: { data: 'data'} 
                            }
                        },
                        { 
                            extend: 'pdf', 
                            text: '<i class="mdi mdi-file-pdf-box me-1"></i>Pdf', 
                            className: 'dropdown-item', 
                            exportOptions: { 
                                columns: [1, 2], 
                                modifier: { data: 'data'}
                            },
                            customize: function (doc) {
                                doc.pageMargins = [ 40, 60, 40, 40 ]; 

                                if (doc.content[0].text) {
                                    doc.content[0].text = 'Reporte de Módulos'; 
                                    doc.content[0].fontSize = 14;
                                    doc.content[0].alignment = 'center';
                                    doc.content[0].margin = [0, 0, 0, 20];
                                }

                                if (doc.content[1] && doc.content[1].table) {
                                    var table = doc.content[1].table;

                                    table.headerRows = 1;

                                    for (var i = 0; i < table.body[0].length; i++) {
                                        table.body[0][i].alignment = 'center'; 
                                        table.body[0][i].bold = true;
                                        table.body[0][i].margin = [5, 5, 5, 5]; 
                                    }


                                    for (var i = 1; i < table.body.length; i++) {

                                        table.body[i][0].alignment = 'left';

                                        table.body[i][1].alignment = 'left';

                                    }

                                    doc.content[1].layout = 'lightHorizontalLines';
                                    doc.content[1].alignment = 'center';
                                }
                            }
                        }
                        
                    ]
                }] : []),
                ...(can('modulos', 'crear') ? [{
                    text: '<i class="mdi mdi-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">Nuevo registro</span>',
                    className: 'create-new btn btn-primary btn-abrir-modal'
                }] : [])
                ]
            });
        }

        return dt_basic;
    }

    function totalmodulos() {
        const urlTotal = 'modulos/obtener_total_modulos';

        $.ajax({
            url: urlTotal,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response && response.total_modulos !== undefined) {
                    $('.total-modelos-count').text(response.total_modulos);
                }
            },
            error: function(xhr, status, error) {
                console.error("Error AJAX al obtener total:", xhr.responseText);
            }
        });
    }

    function totalmodulosEliminados() {
        const urlTotalEliminados = 'modulos/obtener_total_modulos_eliminados';

        $.ajax({
            url: urlTotalEliminados,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response && response.total_eliminados !== undefined) {
                    $('.total-modulos-eliminados').text(response.total_eliminados);
                }
            },
            error: function(xhr, status, error) {
                console.error("Error AJAX al obtener total de activos:", xhr.responseText);
            }
        });
    }

    $(function() {

        totalmodulos();
        totalmodulosEliminados();
        
        var dt_modulos = inicializarDataTable(); 

        $(document).on('click', '.btn-abrir-modal', function() {
            abrirModalRegistro();
        });

        $('#moduloForm').on('submit', function(e) {
            e.preventDefault();
            
            const form = $(this);
            const url = form.attr('action'); 
            const formData = form.serialize();
            form.find('.is-invalid').removeClass('is-invalid');
            form.find('.invalid-feedback').remove();
            console.log(url);
            $.ajax({
                url: url, 
                type: 'POST',
                data: formData,
                dataType: 'json',
                
                success: function(response) {

                    if (response.success) {
                        var registroModal = bootstrap.Modal.getInstance(document.getElementById('registroModal'));
                        if (registroModal) {
                            registroModal.hide();
                        }

                        dt_modulos.ajax.reload(null, false); 
                        totalmodulos();
                        totalmodulosEliminados();

                        Swal.fire({
                            icon: 'success',
                            title: '¡Operación Exitosa!',
                            text: response.message,
                            confirmButtonText: 'Cerrar',
                            customClass: {
                                confirmButton: 'btn btn-primary me-sm-3 me-1 waves-effect waves-light'
                            }
                        });
                        
                    } else {
                        if (response.errors) {
                            for (const field in response.errors) {
                                const input = form.find('[name="' + field + '"]');
                                const message = response.errors[field];

                                if (input.length === 0) {
                                    console.error(`Error: Campo de formulario con name="${field}" no encontrado para mostrar el error.`);
                                    continue; 
                                }
                                
                                input.addClass('is-invalid');

                                const feedbackHtml = '<div class="invalid-feedback">' + message + '</div>'
                                
                                const parent = input.closest('.form-floating-outline');
                                if (parent.length) {
                                    parent.append(feedbackHtml);
                                } else {
                                    input.after(feedbackHtml);
                                }
                            }
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: response.message || 'Ocurrió un error inesperado al guardar el registro.',
                                customClass: {
                                    confirmButton: 'btn btn-primary waves-effect waves-light'
                                }
                            });
                        }
                    }
                },
                error: function(xhr, status, error) {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de Conexión!',
                        text: 'El servidor no respondió o hubo un fallo de red.',
                        customClass: {
                            confirmButton: 'btn btn-primary waves-effect waves-light'
                        }
                    });
                }
            });
        });


        $('#dt-modulos tbody').on('click', '.item-edit', function(e) {
            const btn = $(this);
            const id = btn.data('id');        
            const nombre = btn.data('nombre'); 

            var registroModal = new bootstrap.Modal(document.getElementById('registroModal'));
            registroModal.show();


            $('#registroModalLabel').text('Editar Módulo: ' + nombre);
            $('#submitButton').text('Guardar Cambios');

            const updateUrl = 'modulos/actualizar/' + id; 
            $('#moduloForm').attr('action', updateUrl); 
            $('#id_modulo_hidden').val(id); 
            $('#nombre_modulo').val(nombre); 
        });
        

        $('#dt-modulos tbody').on('click', '.btn-delete-record', function(e) {
            e.preventDefault(); 
            const idModulo = $(this).data('id'); 
            const name = $(this).data('name'); 

            Swal.fire({
                title: '<span class="h4">¿Estás seguro de eliminar el módulo ' + name + ' ?</span>',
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
                        url: 'modulos/eliminar/' + idModulo,
                        type: 'POST', 
                        dataType: 'json', 

                        success: function(response) {
                            Swal.close();

                            if (response.success) {
                                $('#dt-modulos').DataTable().ajax.reload(null, false); 
                                totalmodulos();
                                totalmodulosEliminados();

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
