<?= $this->extend('Layouts/master') ?>
<?= $this->section('content') ?>

<div class="row g-4 py-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar">
                        <div class="avatar-initial bg-label-primary rounded">
                            <div class="mdi mdi-shield-account-outline mdi-24px"></div>
                        </div>
                    </div>
                    <div class="ms-3">
                        <div class="d-flex align-items-center">
                            <h5 class="mb-0 total-roles-count"></h5>
                        </div>
                        <small class="text-muted">Roles totales</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-datatable table-responsive pt-0">
        <h4 class="fw-bold  mt-4 text-center"> Administración de roles</h4>
        <table class="datatables-basic table table-bordered" id="dt-roles">
            <thead>
                <tr>
                    <th></th>
                    <th class="">Id rol</th>
                    <th scope="col">rol</th>
                    <th scope="col">Acciones</th>
                </tr>
            </thead>
        </table>
    </div>
</div>


<div class="modal fade" id="registroModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-simple modal-edit-user">
        <div class="modal-content p-3 p-md-5">
            <div class="modal-body py-3 py-md-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="text-center mb-4">
                    <h3 class="mb-2" id="registroModalLabel">Registrar Nuevo Rol</h3>
                    <p class="pt-1">Asegúrate de que el nombre del rol sea único y descriptivo.</p>
                </div>

                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger" role="alert">
                        <h4 class="alert-heading">⚠️ Error de Validación</h4>
                        <p>Por favor, corrige los siguientes campos:</p>
                        <?= service('validation')->listErrors() ?>
                    </div>
                    <script>
                        var registroModal = new bootstrap.Modal(document.getElementById('registroModal'));
                        registroModal.show();
                    </script>
                <?php endif; ?>

                <form action="<?= base_url('roles/guardar') ?>" method="POST" id="rolForm" class="row g-4">

                    <input type="hidden" id="id_rol_hidden" name="id_rol" value="">

                    <div class="col-12">
                        <div class="form-floating form-floating-outline">
                            <input
                                type="text"
                                id="nombre_rol"
                                name="nombre_rol"
                                class="form-control <?= session('errors.nombre_rol') ? 'is-invalid' : '' ?>"
                                placeholder="Ej: Administrador, Cliente"
                                maxlength="50"
                                value="<?= old('nombre_rol') ?>"
                                required />
                            <label for="nombre_rol">Nombre del Rol</label>
                            <?php if (session('errors.nombre_rol')): ?>
                                <div class="invalid-feedback"><?= session('errors.nombre_rol') ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="col-12 text-center">
                        <button type="submit" class="btn btn-primary me-sm-3 me-1" id="submitButton">Registrar Rol</button>
                        <button
                            type="reset"
                            class="btn btn-outline-secondary"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<?= $this->endSection() ?>