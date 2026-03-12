<?= $this->extend('Layouts/master') ?>
<?= $this->section('content') ?>

<style>
    .table-container {
        max-height: 70vh; 
        overflow: auto;
        position: relative;
    }
    .permissions-table th:first-child, .permissions-table td:first-child {
        position: sticky;
        left: 0;
        z-index: 10;
        box-shadow: 2px 0 5px -2px rgba(0, 0, 0, 0.1);
    }
    .permissions-table th {
        position: sticky;
        top: 0;
        z-index: 20;
    }
    .permissions-table th:first-child {
        z-index: 30; 
    }

    .form-check-input {
        width: 1.25em;
        height: 1.25em;
    }

</style>

<div class="card mb-4">
    <div class="card-body p-4 p-md-5">
        <h1 class="h3 fw-bold text-dark mb-3 pb-2 text-center">Asignación de Permisos (RBAC)</h1>

        <div class="col-12 col-md-6 mb-4">
            <div class="form-floating form-floating-outline">
                <select
                    id="rol-selector"
                    name="selector"
                    class="form-select <?= session('errors.id_rol') ? 'is-invalid' : '' ?>"
                    aria-label="Seleccione un Rol">
                    
                    <option value="" selected disabled>Seleccionar Rol...</option>

                    <?php
                    if (isset($roles) && is_array($roles)): ?>
                    <?php foreach ($roles as $rol): ?>
                        <option 
                            value="<?= $rol['id_rol'] ?>" 
                            <?= (old('id_rol') == $rol['id_rol']) ? 'selected' : '' ?>>
                            <?= $rol['nombre_rol'] ?>
                        </option>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </select>
                <label for="rol-selector">Rol</label>
                <?php if (session('errors.id_rol')): ?>
                    <div class="invalid-feedback"><?= session('errors.id_rol') ?></div>
                <?php endif; ?>
            </div>
        </div>

        <div class="table-container border rounded">
            <table class="table table-hover table-sm permissions-table mb-0">
                <thead>
                    <tr>
                        <th scope="col" class="px-3 py-3 text-start text-muted text-uppercase fw-medium">
                            Módulo / Acción
                        </th>

                    </tr>
                </thead>
                <tbody id="permissions-body">
                </tbody>
            </table>
        </div>

        <div class="mt-4 mt-md-5 d-flex justify-content-end">
            <button id="save-button" onclick="guardarPermisos()" class="btn btn-primary btn-lg shadow-sm">
                Guardar Configuración de Permisos
            </button>
        </div>

        <div id="message-box" class="mt-4 p-3 d-none rounded font-weight-bold" role="alert"></div>
    </div>
</div>
<script>
    <?php if (session()->getFlashdata('errors')): ?>
        var myModal = new bootstrap.Modal(document.getElementById('registroModal'));
        myModal.show();
    <?php endif; ?>
</script>
<?= $this->endSection() ?>