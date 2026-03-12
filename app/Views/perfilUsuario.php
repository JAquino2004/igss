<?= $this->extend('Layouts/master') ?>
<?= $this->section('content') ?>
<div class="container-xxl flex-grow-1 container-p-y">

    <div class="row">
        <!-- User Content -->
        <div class="col-xl-12 col-lg-12 col-md-12 order-0 order-md-1">
            <!-- User Tabs -->
            <ul class="nav nav-tabs mb-3">
                <li class="nav-item">
                    <a class="nav-link active" href="javascript:void(0);"><i class="mdi mdi-account-outline mdi-20px me-1"></i>Datos del usuario</a>
                </li>
            </ul>
            <!--/ User Tabs -->

            <!-- Activity Timeline -->
            <div class="card mb-4">
                <div class="card-body pb-0 pt-1">

                    <div class="user-avatar-section">
                        <div class="d-flex align-items-center flex-column">
                            <?php if ((session()->get('usuario')['sexo']) == 0): ?>
                                <img
                                    class="img-fluid rounded mb-3 mt-4"
                                    src="<?= base_url('img/avatars/1.png') ?>"
                                    height="120"
                                    width="120"
                                    alt="User avatar" />
                            <?php else: ?>
                                <img
                                    class="img-fluid rounded mb-3 mt-4"
                                    src="<?= base_url('img/avatars/12.png') ?>"
                                    height="120"
                                    width="120"
                                    alt="User avatar" />
                            <?php endif; ?>


                            <div class="user-info text-center">
                                <h4><?= session()->get('usuario')['nombre']; ?></h4>
                                <span class="badge bg-label-danger" id="headerRolBadge"><?= session()->get('rol')['nombre_rol'] ?></span>
                            </div>
                        </div>
                    </div>

                    <h5 class="pb-3 border-bottom mb-3"></h5>
                    <div class="info-container">
                        <div class="card-body">

                            <!-- Placeholder para el ID de Usuario (Oculto) -->
                            <p id="perfilIdUsuario" style="display:none;"></p>

                            <p>
                                <strong>Nombre:</strong>
                                <span id="perfilNombre">Cargando...</span>
                            </p>

                            <p>
                                <strong>Correo:</strong>
                                <span id="perfilCorreo">Cargando...</span>
                            </p>

                            <p>
                                <strong>Sexo:</strong>
                                <span id="perfilSexo">Cargando...</span>
                            </p>

                            <p>
                                <strong>Rol:</strong>
                                <span id="perfilRol">Cargando...</span>
                            </p>

                            <div class="d-flex justify-content-center">
                                <a
                                    href="javascript:;"
                                    class="btn btn-primary me-3"
                                    data-bs-target="#editUser"
                                    data-bs-toggle="modal">Editar</a>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
            <!-- /Activity Timeline -->
        </div>
        <!--/ User Content -->
    </div>


    <!-- Edit User Modal -->
    <div class="modal fade" id="editUser" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-simple modal-edit-user">
            <div class="modal-content p-3 p-md-5">
                <div class="modal-body py-3 py-md-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="text-center mb-4">
                        <h3 class="mb-2">Editar perfil</h3>
                    </div>
                    <!-- La URL del action se actualizará completamente por JavaScript -->
                    <form action="" method="POST" id="userForm" class="row g-4"> 

                        <input type="hidden" id="id_usuario_hidden" name="id_usuario" value="">
                        <div class="col-12 col-md-6">
                            <div class="form-floating form-floating-outline">
                                <input
                                    type="text"
                                    id="nombre"
                                    maxlength="255"
                                    name="nombre"
                                    class="form-control <?= session('errors.nombre') ? 'is-invalid' : '' ?>"
                                    placeholder="Nombre Completo"
                                    value="<?= old('nombre') ?>"
                                    required />
                                <label for="modalEditUserFirstName">Nombre Completo</label>
                                <?php if (session('errors.nombre')): ?>
                                    <div class="invalid-feedback"><?= session('errors.nombre') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="form-floating form-floating-outline">
                                <input
                                    type="text"
                                    id="correo_electronico"
                                    name="correo_electronico"
                                    class="form-control <?= session('errors.correo_electronico') ? 'is-invalid' : '' ?>"
                                    placeholder="usuario@ejemplo.com"
                                    maxlength="100"
                                    value="<?= old('correo_electronico') ?>"
                                    required />
                                <label for="modalEditUserLastName">Correo Electrónico</label>
                                <?php if (session('errors.correo_electronico')): ?>
                                    <div class="invalid-feedback"><?= session('errors.correo_electronico') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="form-floating form-floating-outline">
                                <select
                                    id="sexo"
                                    name="sexo"
                                    class="form-select <?= session('errors.sexo') ? 'is-invalid' : '' ?>"
                                    required>
                                    <option value="" disabled <?= !old('sexo') ? 'selected' : '' ?>>Seleccione el Sexo</option>
                                    <option value="0" <?= old('sexo') === '0' ? 'selected' : '' ?>>Masculino</option>
                                    <option value="1" <?= old('sexo') === '1' ? 'selected' : '' ?>>Femenino</option>
                                </select>

                                <label for="sexo">Sexo</label>

                                <?php if (session('errors.sexo')): ?>
                                    <div class="invalid-feedback"><?= session('errors.sexo') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="form-floating form-floating-outline">
                                <input
                                    type="password"
                                    id="contrasena"
                                    name="contrasena"
                                    class="form-control <?= session('errors.contrasena') ? 'is-invalid' : '' ?>"
                                    placeholder="contraseña"
                                    maxlength="45"
                                    /> <!-- Atributo required eliminado -->
                                <label for="modalEditUserName">Contraseña</label>
                                <?php if (session('errors.contrasena')): ?>
                                    <div class="invalid-feedback"><?= session('errors.contrasena') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-12 col-md-12">
                            <div class="form-floating form-floating-outline">
                                <select
                                    id="id_rol"
                                    name="id_rol"
                                    class="form-select <?= session('errors.id_rol') ? 'is-invalid' : '' ?>"
                                    aria-label="Default select example">
                                    <!-- Opciones de Rol cargadas desde el Controller (datos estáticos) -->
                                    <?php
                                    if (isset($roles) && is_array($roles)): ?>
                                        <?php foreach ($roles as $rol): ?>
                                            <option value="<?= $rol['id_rol'] ?>" <?= (old('id_rol') == $rol['id_rol']) ? 'selected' : '' ?>>
                                                <?= $rol['nombre_rol'] ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                                <label for="modalEditUserStatus">Rol</label>
                                <?php if (session('errors.id_rol')): ?>
                                    <div class="invalid-feedback"><?= session('errors.id_rol') ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-12 text-center">
                            <button type="submit" class="btn btn-primary me-sm-3 me-1" id="submitButton">Actualizar Usuario</button>
                            <button
                                type="reset"
                                class="btn btn-outline-secondary"
                                data-bs-dismiss="modal"
                                aria-label="Close">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <!-- /Modal -->
</div>
<script>
    // **********************************************
    // CORRECCIÓN DE URL AJAX (Se usa 'perfil_usuario' con guion bajo)
    // **********************************************
    // La URL debe coincidir exactamente con el grupo de rutas: 'tablero/perfil_usuario'
    const AJAX_DATA_URL = '<?= base_url('tablero/perfil_usuario/obtenerDatosUsuarioAjax') ?>';
    const AJAX_UPDATE_BASE_URL = '<?= base_url('tablero/usuarios/actualizar') ?>'; // URL base para la acción del formulario

    /**
     * Rellena la información del perfil de usuario en la vista y en el modal.
     * @param {object} data - Datos del usuario en formato JSON.
     */
    function populateUserData(data) {
        // 1. Rellenar la vista de perfil
        document.getElementById('perfilNombre').textContent = data.nombre_usuario || 'N/A';
        document.getElementById('perfilCorreo').textContent = data.correo || 'N/A';
        document.getElementById('perfilSexo').textContent = data.sexo == 0 ? 'Masculino' : 'Femenino';
        document.getElementById('perfilRol').textContent = data.nombre_rol || 'N/A';
        
        // Almacenar el ID de usuario (oculto, principalmente para referencia)
        document.getElementById('perfilIdUsuario').textContent = data.id_usuario; 
        
        // 2. Rellenar el modal de edición
        const userForm = document.getElementById('userForm');
        if (userForm) {
            
            // a) Setear el ID del usuario
            document.getElementById("id_usuario_hidden").value = data.id_usuario;
            
            // b) Setear los valores
            document.getElementById("nombre").value = data.nombre_usuario;
            document.getElementById("correo_electronico").value = data.correo;
            document.getElementById("sexo").value = data.sexo; // El valor 0 o 1 coincidirá con las options.
            
            // c) Setear la URL de acción del formulario
            const updateUrl = `${AJAX_UPDATE_BASE_URL}/${data.id_usuario}`;
            userForm.setAttribute('action', updateUrl);

            // d) Setear el Rol
            let rolSelect = document.getElementById("id_rol");
            if (rolSelect) {
                // Selecciona el rol usando el ID del rol (más seguro que por id_rol)
                rolSelect.value = data.id_rol; 
            }
        }
        
        // 3. Quitar 'required' al campo de contraseña (para que sea opcional en edición)
        const contrasenaInput = document.getElementById('contrasena');
        if (contrasenaInput) {
            contrasenaInput.removeAttribute('required');
        }
    }

    /**
     * Llama al controlador para obtener los datos del perfil y poblar la vista.
     */
    function cargarDatosPerfilAjax() {
        fetch(AJAX_DATA_URL)
            .then(response => {
                if (!response.ok) {
                    // *** MODIFICACIÓN CLAVE: Muestra el estado HTTP y el texto del error. ***
                    console.error(`Error HTTP: ${response.status} (${response.statusText})`);
                    
                    // Si el servidor devolvió JSON (como el 401 o 404 en el controlador), 
                    // intentamos leerlo para obtener el mensaje de error del servidor.
                    return response.json().then(errorData => {
                        const serverMessage = errorData.error || 'Mensaje de error del servidor no disponible.';
                        throw new Error(`Error al cargar los datos del perfil. Código: ${response.status}. Detalle: ${serverMessage}`);
                    }).catch(() => {
                        // Si falla al leer el JSON (ej. si es un 500), lanzamos el error genérico.
                        throw new Error(`Error al cargar los datos del perfil. Código: ${response.status}. El servidor no devolvió JSON válido.`);
                    });
                }
                return response.json();
            })
            .then(data => {
                // Este bloque solo se ejecuta si la respuesta es 200 OK.
                if (data.error) {
                    // Esto maneja errores si el servidor devuelve 200 pero con un objeto {error: 'mensaje'}
                    console.error('Error del servidor (200 OK, pero JSON con error):', data.error);
                    return; 
                }
                populateUserData(data);
            })
            .catch(error => {
                // Este catch recibe el error que fue lanzado arriba (ej. si era 401, 404, o 500)
                console.error('Fallo en la solicitud AJAX:', error.message);
                document.getElementById('perfilNombre').textContent = 'Error de carga';
                document.getElementById('perfilCorreo').textContent = 'Error de carga';
            });
    }

    // Ejecutar la carga de datos al cargar la página
    document.addEventListener('DOMContentLoaded', cargarDatosPerfilAjax);

    /**
     * Función global para cerrar el modal de edición de usuario.
     * Esta función debe ser llamada después de un envío AJAX exitoso.
     */
    window.closeEditModal = function() {
        if (typeof bootstrap === 'undefined' || typeof bootstrap.Modal === 'undefined') {
            console.error('Bootstrap Modal no está disponible.');
            return;
        }

        const editUserModalElement = document.getElementById('editUser');
        if (editUserModalElement) {
            let editUser = bootstrap.Modal.getInstance(editUserModalElement);

            if (!editUser) {
                editUser = new bootstrap.Modal(editUserModalElement);
            }
            
            // hide() es el método correcto para cerrar el modal en Bootstrap
            editUser.hide();
        }
    };
</script>
<script>
    // Lógica para recarga de DataTables y contadores (Asume que se ejecuta después de un AJAX exitoso)
    // NOTA: dt_usuarios no existe en esta vista, se mantiene por si se incluye desde el master.
    if (typeof dt_usuarios !== 'undefined' && dt_usuarios !== null && typeof dt_usuarios.ajax !== 'undefined') {
        // Recarga la tabla y los contadores si existen
        dt_usuarios.ajax.reload(null, false); 
        if (typeof totalUsuarios === 'function') totalUsuarios(); 
        if (typeof totalUsuariosActivos === 'function') totalUsuariosActivos();
        if (typeof totalUsuariosInactivos === 'function') totalUsuariosInactivos();
        if (typeof totalUsuariosEliminado === 'function') totalUsuariosEliminado();
    }


    <?php if (session()->getFlashdata('errors')): ?>
        // Si hay errores de validación, se muestra el modal
        var myModal = new bootstrap.Modal(document.getElementById('editUser')); 
        myModal.show();
    <?php endif; ?>
</script>
<?= $this->endSection() ?>