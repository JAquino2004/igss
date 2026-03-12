    function abrirModalRegistro() {
        var modalElement = document.getElementById('registroModal');
        var registroModal = new bootstrap.Modal(modalElement);
        
        $('#modalTitle').text('Registrar Nuevo Usuario');
        $('#userForm').attr('action', 'usuarios/guardar').trigger('reset');
        $('#id_usuario_hidden').val('');
        $('#submitButton').text('Registrar Usuario');

        $('#userForm .is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();

        registroModal.show();
    }

    function inicializarDataTable() {
        var dt_basic_table = $('.datatables-basic');
        var dt_basic;

        if (dt_basic_table.length) {
            dt_basic = dt_basic_table.DataTable({
                ajax: {
                    url: `usuarios/obtener_datos_dt`,
                    type: 'GET'
                },
                "language": {
                    "url": "https://cdn.datatables.net/plug-ins/2.0.8/i18n/es-ES.json",
                    "lengthMenu": "Mostrar _MENU_ registros",
                },
                columns: [
                    { data: '' },
                    { data: 'id_usuario' },
                    { data: 'nombre' },
                    { data: 'correo_electronico' },
                    { data: 'is_active' }, 
                    { data: 'rol' },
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
                            return full['id_usuario'];
                        }
                    },
                    {
                        targets: 2,
                        responsivePriority: 4,
                        render: function(data, type, full, meta) {
                            var $name = full['nombre'];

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
                        responsivePriority: 5,
                        render: function(data, type, full, meta) {
                            var email = full['correo_electronico'];
                            return '<a href="javascript:void(0)" data-email="' + email + '" class="text-truncate btn-elegir-email">' + email + '</a>';
                        }
                    },
                    {
                        targets: 4,
                        responsivePriority: 3,
                        title: 'Estatus',
                        orderable: true,
                        render: function(data, type, full, meta) {
                            const isActive = full['is_active'] === 1 || full['is_active'] === '1';
                            const id = full['id_usuario'];
                            
                            const switchHtml = `
                                <div class="d-flex justify-content-start align-items-center">
                                    <label class="switch switch-primary me-5">
                                        <input type="checkbox" class="switch-input switch-is-active" 
                                            id="switch-${id}" data-id="${id}" ${isActive ? 'checked' : ''} />
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on"></span>
                                            <span class="switch-off"></span>
                                        </span>
                                    </label>
                                    <!-- La etiqueta ya está bien ubicada -->
                                    <span class="badge ${isActive ? 'bg-label-success' : 'bg-label-secondary'}" id="label-status-${id}">
                                        ${isActive ? 'Activo' : 'Inactivo'}
                                    </span>
                                </div>
                            `;
                            return switchHtml;
                        }
                    },
                    {
                        targets: 5,
                        title: 'Rol',
                        orderable: true,
                        responsivePriority: 5,
                        data: 'nombre_del_rol',
                        render: function(data, type, full, meta) {
                            return data;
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
                    ...(can('usuarios', 'exportar') ? [{
                        extend: 'collection',
                                    className: 'btn btn-label-primary dropdown-toggle me-2',
                                    text: '<i class="mdi mdi-export-variant me-sm-1"></i> <span class="d-none d-sm-inline-block">Exportar</span>',
                                    buttons: [
                                        { extend: 'excel', text: '<i class="mdi mdi-file-excel-outline me-1"></i>Excel', className: 'dropdown-item', exportOptions: { columns: [1, 2, 3, 5,4] , modifier: { data: 'data'} }},
                                        { extend: 'pdf', 
                                            text: '<i class="mdi mdi-file-pdf-box me-1"></i>Pdf', 
                                            className: 'dropdown-item', 
                                            exportOptions: { 
                                                columns: [1, 2, 3, 5, 4], 
                                                modifier: { data: 'data'}
                                            },
                                            customize: function (doc) {
                                                doc.pageMargins = [ 40, 60, 40, 40 ]; 

                                                if (doc.content[0].text) {
                                                    doc.content[0].text = 'Reporte de Usuarios';
                                                    doc.content[0].fontSize = 14;
                                                    doc.content[0].alignment = 'center';
                                                    doc.content[0].margin = [0, 0, 0, 20];
                                                }

                                                if (doc.content[1] && doc.content[1].table) {
                                                    var table = doc.content[1].table;

                                                    table.headerRows = 1;

                                                    for (var i = 0; i < table.body[0].length; i++) {
                                                        table.body[0][i].alignment = 'center'; // Centrar texto
                                                        table.body[0][i].bold = true;
                                                        table.body[0][i].margin = [5, 5, 5, 5]; 
                                                    }

                                                    for (var i = 1; i < table.body.length; i++) {
                                                        table.body[i][1].alignment = 'left';
                                                        table.body[i][2].alignment = 'left';
                                                        table.body[i][3].alignment = 'left';
                                                        table.body[i][4].alignment = 'left';
                                                    }

                                                    doc.content[1].layout = 'lightHorizontalLines';
                                                    doc.content[1].alignment = 'center';
                                                }
                                            }
                                        }
                                        
                                    ]
                        
                    }] : []),

                    ...(can('usuarios', 'crear') ? [{
                        text: '<i class="mdi mdi-plus me-sm-1"></i> <span class="d-none d-sm-inline-block">Nuevo registro</span>',
                        className: 'create-new btn btn-primary btn-abrir-modal'
                    }] : [])
                    
                ]

                
            });


            const BASE_PROJECT_URL = $('meta[name="base-url"]').attr('content') || '';
            const API_ENDPOINT = 'tablero/usuarios/actualizar_estado_usuario';
        

            function getCsrfData() {

                const csrfName = $('meta[name="csrf-token-name"]').attr('content') || 'csrf_token_name'; 
                const csrfHash = $('meta[name="csrf-token-hash"]').attr('content') || $(`input[name="${csrfName}"]`).val() || '';                                                 
                
                return { csrfName, csrfHash };
            }

            $('#dt-usuarios tbody').on('change', '.switch-is-active', function() {

                const switchElement = $(this);
                const id = switchElement.data('id');
                const isChecked = switchElement.is(':checked');
                const newStatus = isChecked ? 1 : 0;
                const csrfData = getCsrfData();
                const csrfName = csrfData.csrfName;
                const csrfHash = csrfData.csrfHash;
                const initialCheckedState = !isChecked; 

                if (!csrfHash) {
                    console.error("Error CSRF: No se encontró el valor del token hash.");
                    Swal.fire({ icon: 'error', title: 'Error de Seguridad', text: 'Token CSRF no encontrado. Recargue la página.' });
                    switchElement.prop('checked', initialCheckedState); 
                    return; 
                }

                let postData = {
                    is_active: newStatus
                };

                postData[csrfName] = csrfHash; 

                switchElement.prop('disabled', true);

                const url = BASE_PROJECT_URL + API_ENDPOINT + '/' + id; 

                $.ajax({
                    url: url, 
                    method: 'POST',
                    data: postData,
                    dataType: 'json',
                    success: function(response) {
                        console.log("Punto 2: AJAX exitoso. Respuesta del servidor:", response);
                        
                        if (response && response.success === true) {
                            if (response.csrfHash && response.csrfName) {
                                $('meta[name="csrf-token-hash"]').attr('content', response.csrfHash);
                                $(`input[name="${response.csrfName}"]`).val(response.csrfHash); 
                            }

                            const newLabel = newStatus === 1 ? 'Activo' : 'Inactivo';
                            const newClass = newStatus === 1 ? 'bg-label-success' : 'bg-label-secondary';
                            $(`#label-status-${id}`)
                                .text(newLabel)
                                .removeClass('bg-label-success bg-label-secondary')
                                .addClass(newClass);

                            totalUsuarios();
                            totalUsuariosActivos();
                            totalUsuariosInactivos();
                            totalUsuariosEliminado();
                            dt_basic.ajax.reload(null, false);

                            Swal.fire({
                                icon: 'success',
                                title: '¡Actualizado!',
                                text: response.message || `Estado del usuario ${id} actualizado.`,
                                showConfirmButton: false,
                                timer: 1500
                            });
                        } else {
                            console.error("Error lógico del servidor. Mensaje:", response.message);
                            switchElement.prop('checked', initialCheckedState);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error al actualizar',
                                text: response.message || "Error desconocido del servidor."
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        const errorResponse = xhr.responseJSON || xhr.responseText;
                        console.error("Punto 2: Error HTTP en AJAX. Código:", xhr.status, errorResponse);
                        
                        switchElement.prop('checked', initialCheckedState); 
                        
                        let errorMsg = `Error de conexión al servidor (${xhr.status}).`;
                        if (xhr.status === 405) {
                            errorMsg = 'Error 405 (Método No Permitido). Esto puede ser un error de CSRF o que un filtro está bloqueando la solicitud.';
                        } else if (xhr.status === 403) {
                            errorMsg = 'Error 403 (Prohibido). ¡El token CSRF ha fallado la validación!';
                        } else if (xhr.status === 404) {
                            errorMsg = `Error 404 (No Encontrado). URL Intentada: ${url}`; 
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Error de Conexión!',
                            text: errorMsg
                        });
                    },
                    complete: function() {
                        switchElement.prop('disabled', false);
                    }
                });
            });

        }

        return dt_basic;
    }

    function totalUsuarios() {
            const urlTotal = 'usuarios/obtener_total_usuarios';

            $.ajax({
                url: urlTotal,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response && response.total_usuarios !== undefined) {
                        $('.total-usuarios-count').text(response.total_usuarios);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error AJAX al obtener total:", xhr.responseText);
                }
            });
    }

    function totalUsuariosActivos() {
        const urlTotalActivos = 'usuarios/obtener_total_usuarios_activos';

        $.ajax({
            url: urlTotalActivos,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response && response.total_activos !== undefined) {
                    $('.total-activos-count').text(response.total_activos);
                }
            },
            error: function(xhr, status, error) {
                console.error("Error AJAX al obtener total de activos:", xhr.responseText);
            }
        });
    }

    function totalUsuariosInactivos() {
        const urlTotalInactivos = 'usuarios/obtener_total_usuarios_inactivos';

        $.ajax({
            url: urlTotalInactivos,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response && response.total_inactivos !== undefined) {
                    $('.total-inactivos-count').text(response.total_inactivos);
                }
            },
            error: function(xhr, status, error) {
                console.error("Error AJAX al obtener total de activos:", xhr.responseText);
            }
        });
    }

    function totalUsuariosEliminado() {
        const urlTotalEliminados = 'usuarios/obtener_total_usuarios_eliminados';

        $.ajax({
            url: urlTotalEliminados,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response && response.total_eliminados !== undefined) {
                    $('.total-eliminados-count').text(response.total_eliminados);
                }
            },
            error: function(xhr, status, error) {
                console.error("Error AJAX al obtener total de activos:", xhr.responseText);
            }
        });
    }

    $(function() {

        totalUsuarios();
        totalUsuariosActivos();
        totalUsuariosInactivos()
        totalUsuariosEliminado()
        
        var dt_usuarios = inicializarDataTable(); 

        $(document).on('click', '.btn-abrir-modal', function() {
            abrirModalRegistro();
        });

        $('#dt-usuarios tbody').on('click', '.item-edit', function(e) {
            const btn = $(this);
            const id = btn.data('id');
            const nombre = btn.data('nombre');
            const correo = btn.data('correo');
            const sexo = btn.data('sexo');
            const idRol = btn.data('idrol'); 
            
            var registroModal = new bootstrap.Modal(document.getElementById('registroModal'));
            registroModal.show();

            $('#contrasena').removeAttr('required');
            $('#contrasena').attr('placeholder', 'LLenar solo si quieres actualizar la contraseña');

            $('#registroModalLabel').text('Editar Usuario: ' + nombre);
            $('#submitButton').text('Guardar Cambios');

            const updateUrl = 'usuarios/actualizar/' + id; 
            $('#userForm').attr('action', updateUrl);

            $('#id_usuario_hidden').val(id); 
            $('#nombre').val(nombre);
            $('#correo_electronico').val(correo);
            $('#sexo').val(sexo);
            $('#contrasena').val(''); 
            $('#id_rol').val(idRol); 
        });
        

        $('#dt-usuarios tbody').on('click', '.btn-delete-record', function(e) {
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
                        url: 'usuarios/eliminar/' + idUsuario,
                        type: 'POST', 
                        dataType: 'json', 

                        success: function(response) {
                            Swal.close();

                            if (response.success) {
                                $('#dt-usuarios').DataTable().ajax.reload(null, false); 
                                totalUsuarios(); 
                                totalUsuariosActivos();
                                totalUsuariosInactivos();
                                totalUsuariosEliminado();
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

        $('#userForm').on('submit', function(e) {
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

                        const editUserModal = document.getElementById('editUser');
                        if (editUserModal) {
                            const editUser = bootstrap.Modal.getInstance(editUserModal);
                            if (editUser) {
                                editUser.hide();
                                cargarDatosPerfilAjax(); 
                            }
                        }

                        if ($.fn.dataTable.isDataTable('#dt-usuarios')) {
                            $('#dt-usuarios').DataTable().ajax.reload(null, false);

                            totalUsuarios();
                            totalUsuariosActivos();
                            totalUsuariosInactivos();
                            totalUsuariosEliminado();
                        }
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

        

    });

    $(document).on('click', '.btn-elegir-email', function(e) {
        e.preventDefault();
        const emailDestino = $(this).data('email');

        Swal.fire({
            title: 'Abrir Correo Electrónico',
            text: 'Selecciona la plataforma desde donde enviarás el correo a  ' + emailDestino + ':',
            icon: 'info',
            showCancelButton: true,
            cancelButtonText: 'Cancelar',
            showDenyButton: true,
            showConfirmButton: true,
            confirmButtonText: '<i class="mdi mdi-gmail me-1"></i> Gmail', 
            denyButtonText: '<i class="mdi mdi-microsoft-outlook me-1"></i> Outlook',
            
            customClass: {
                confirmButton: 'btn btn-danger me-3',
                denyButton: 'btn btn-primary me-3',  
                cancelButton: 'btn btn-secondary'
            },
            buttonsStyling: false
            
        }).then((result) => {
            if (result.isConfirmed) {
                window.open('https://mail.google.com/mail/?view=cm&fs=1&to=' + emailDestino, '_blank');
            } else if (result.isDenied) {
                window.open('https://outlook.live.com/mail/0/deeplink/compose?to=' + emailDestino, '_blank');
            }
        });

        

    });