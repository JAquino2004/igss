    function abrirModalRegistro() {
        var modalElement = document.getElementById('registroModal');
        var registroModal = new bootstrap.Modal(modalElement);

        $('#registroModalLabel').text('Registrar Nuevo Rol'); 
        $('#rolForm').attr('action', 'roles/guardar').trigger('reset');
        $('#id_rol_hidden').val('');
        $('#submitButton').text('Registrar Rol');

        $('#rolForm .is-invalid').removeClass('is-invalid');
        $('#rolForm').find('.invalid-feedback').remove();

        registroModal.show();
    }

    function inicializarDataTable() {
        var dt_basic_table = $('.datatables-basic');
        var dt_basic;

        if (dt_basic_table.length) {
            dt_basic = dt_basic_table.DataTable({
                ajax: {
                    url: 'roles/obtener_datos_dt',
                    type: 'GET'
                },
                "language": {
                    "url": "https://cdn.datatables.net/plug-ins/2.0.8/i18n/es-ES.json",
                    "lengthMenu": "Mostrar _MENU_ registros",
                },
                columns: [
                    { data: null },
                    { data: 'id_rol'}, 
                    { data: 'nombre_rol' }, 
                    { data: 'acciones' } 
                ],
                columnDefs: [
                    {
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
                        render: function (data, type, full, meta) {
                            return full['id_rol']; 
                        }
                    },
                    {
                        targets: 2, 
                        responsivePriority: 4,
                        render: function (data, type, full, meta) {
                            var $name = full['nombre_rol']; 
                            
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
                        targets: 3,
                        title: 'Acciones', 
                        orderable: false,
                        searchable: false,
                        responsivePriority: 5,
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
                    ...(can('roles', 'exportar') ? [{
                        extend: 'collection',
                        className: 'btn btn-label-primary dropdown-toggle me-2',
                        text: '<i class="mdi mdi-export-variant me-sm-1"></i> <span class="d-none d-sm-inline-block">Exportar</span>',
                        buttons: [
                            { extend: 'excel', text: '<i class="mdi mdi-file-excel-outline me-1"></i>Excel', className: 'dropdown-item', exportOptions: { columns: [1, 2] }},
                            { extend: 'pdf', text: '<i class="mdi mdi-file-pdf-box me-1"></i>Pdf', className: 'dropdown-item', exportOptions: { columns: [1, 2] }}
                        ]
                    }] : []),
                    ...(can('roles', 'crear') ? [{
                        text: '<i class="mdi mdi-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">Nuevo registro</span>',
                        className: 'create-new btn btn-primary btn-abrir-modal'
                    }] : [])
                ]
            });
            
            return dt_basic;
        }
    }

    function totalRoles() {
        const urlTotal = 'roles/obtener_total_roles';

        $.ajax({
            url: urlTotal,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response && response.total_roles !== undefined) {
                    $('.total-roles-count').text(response.total_roles);
                }
            },
            error: function(xhr, status, error) {
                console.error("Error AJAX al obtener total:", xhr.responseText);
            }
        });
    }

    $(function() {

        totalRoles();
        
        var dt_roles = inicializarDataTable(); 

        $(document).on('click', '.btn-abrir-modal', function() {
            abrirModalRegistro();
        });

        $('#dt-roles tbody').on('click', '.item-edit', function(e) {
            const btn = $(this);
            const id = btn.data('id');
            const nombre = btn.data('nombre');

            const rolForm = $('#rolForm');
            rolForm.find('.is-invalid').removeClass('is-invalid');
            rolForm.find('.invalid-feedback').remove();
            
            var registroModal = new bootstrap.Modal(document.getElementById('registroModal'));
            registroModal.show();

            $('#nombre_rol').removeAttr('required');

            $('#registroModalLabel').text('Editar Rol: ' + nombre);
            $('#submitButton').text('Guardar Cambios');

            const updateUrl = 'roles/actualizar/' + id; 
            $('#rolForm').attr('action', updateUrl);

            $('#id_rol_hidden').val(id); 
            $('#nombre_rol').val(nombre);
        });
        

        $('#dt-roles tbody').on('click', '.btn-delete-record', function(e) {
            e.preventDefault(); 
            const idUsuario = $(this).data('id'); 
            const name = $(this).data('name'); 

            Swal.fire({
                title: '<span class="h4">¿Estás seguro de eliminar a ' + name + ' ?</span>',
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
                        url: 'roles/eliminar/' + idUsuario,
                        type: 'POST', 
                        dataType: 'json', 

                        success: function(response) {
                            Swal.close();

                            if (response.success) {
                                $('#dt-roles').DataTable().ajax.reload(null, false); 
                                totalRoles(); 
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

        $('#rolForm').on('submit', function(e) {
            e.preventDefault();
            
            const form = $(this);
            const url = form.attr('action'); 
            const formData = form.serialize();
            

            form.find('.is-invalid').removeClass('is-invalid');
            form.find('.invalid-feedback').remove();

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

                        dt_roles.ajax.reload(null, false); 
                        totalRoles(); 

                        Swal.fire({
                            icon: 'success',
                            title: '¡Operación Exitosa!',
                            text: response.message,
                            confirmButtonText: 'Cerrar',
                            customClass: {
                                confirmButton: 'btn btn-primary me-sm-3 me-1 waves-effect waves-light'
                            }
                        });
                        
                    }
                },
                
                error: function(xhr, status, error) {
                    Swal.close();
                    try {
                        const response = JSON.parse(xhr.responseText);

                        if (xhr.status === 400 && response.errors) {
                            
                            form.find('.is-invalid').removeClass('is-invalid');
                            form.find('.invalid-feedback').remove();

                            for (const field in response.errors) {
                                const input = form.find('[name="' + field + '"]');
                                const message = response.errors[field];

                                input.addClass('is-invalid');

                                const parentContainer = input.closest('.form-floating-outline, .form-floating, .input-group');

                                if (parentContainer.length) {
                                    parentContainer.addClass('is-invalid');
                                }

                                const feedbackHtml = '<div class="invalid-feedback">' + message + '</div>';

                                if (parentContainer.length) {
                                    parentContainer.after(feedbackHtml);
                                } else {
                                    input.after(feedbackHtml);
                                }
                            }
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error del Servidor!',
                                text: response.message || 'Ocurrió un error inesperado al procesar la solicitud.',
                                customClass: {
                                    confirmButton: 'btn btn-primary waves-effect waves-light'
                                }
                            });
                        }
                    } catch (e) {
                        console.error("Error no parseable o de conexión:", xhr, status, error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error de Conexión!',
                            text: 'El servidor no respondió o hubo un fallo de red. Intenta de nuevo.',
                            customClass: {
                                confirmButton: 'btn btn-primary waves-effect waves-light'
                            }
                        });
                    }
                }
            });
        });

        

    });
