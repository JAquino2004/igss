<?= $this->extend('Layouts/master') ?>
<?= $this->section('content') ?>
<meta name="csrf-token-name" content="<?= csrf_token() ?>">
<meta name="csrf-token-hash" content="<?= csrf_hash() ?>">

<div class="row g-4 py-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar">
                        <div class="avatar-initial bg-label-primary rounded">
                            <div class="mdi mdi-warehouse mdi-24px"></div>
                        </div>
                    </div>
                    <div class="ms-3">
                        <div class="d-flex align-items-center">
                            <h5 class="mb-0 total-bodegas-count">0</h5>
                        </div>
                        <small class="text-muted">Empleados totales</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar">
                        <div class="avatar-initial bg-label-primary rounded">
                            <div class="mdi mdi-warehouse mdi-24px"></div>
                        </div>
                    </div>
                    <div class="ms-3">
                        <div class="d-flex align-items-center">
                            <h5 class="mb-0 total-bodegas-eliminados">0</h5>
                        </div>
                        <small class="text-muted">Empleados eliminados</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-datatable table-responsive pt-0">
        <h4 class="fw-bold mt-4 text-center">Administración de Empleados</h4>
        <table class="datatables-basic table table-bordered" id="dt-empleados">
            <thead>
                <tr>
                     <th></th>
                    <th>ID</th>
                    <th>Número Afiliación</th>
                    <th>NIT</th>
                    <th>Primer Nombre</th>
                    <th>Primer Apellido</th>
                    <th>Ocupación</th>
                    <th>País</th>
                    <th>Condición Laboral</th>
                    <th>Acciones</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<div class="modal fade" id="registroModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-simple">
        <div class="modal-content p-3 p-md-5">
            <div class="modal-body py-3 py-md-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="text-center mb-4">
                    <h3 class="mb-2" id="registroModalLabel"></h3>
                    <p class="pt-1"></p>
                </div>

 <form action="<?= base_url('tablero/empleados/guardar') ?>" method="POST" id="empleadoForm" class="row g-4">

    <input type="hidden" id="id_empleado_hidden" name="id_empleado" value="">

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input type="text" id="numero_afiliacion" name="numero_afiliacion" class="form-control" placeholder="Número de Afiliación">
            <label for="numero_afiliacion">Número de Afiliación</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input type="text" id="nit" name="nit" class="form-control" placeholder="NIT">
            <label for="nit">NIT</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input type="text" id="primer_nombre" name="primer_nombre" class="form-control" placeholder="Primer Nombre">
            <label for="primer_nombre">Primer Nombre</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input type="text" id="segundo_nombre" name="segundo_nombre" class="form-control" placeholder="Segundo Nombre">
            <label for="segundo_nombre">Segundo Nombre</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input type="text" id="primer_apellido" name="primer_apellido" class="form-control" placeholder="Primer Apellido">
            <label for="primer_apellido">Primer Apellido</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input type="text" id="segundo_apellido" name="segundo_apellido" class="form-control" placeholder="Segundo Apellido">
            <label for="segundo_apellido">Segundo Apellido</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input type="text" id="apellido_casada" name="apellido_casada" class="form-control" placeholder="Apellido de Casada">
            <label for="apellido_casada">Apellido de Casada</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <select id="ocupacion" name="ocupacion" class="form-control">
            </select>
            <label for="ocupacion">Ocupación</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <select id="pais" name="pais" class="form-control">
            </select>
            <label for="pais">País</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <select id="condicion_laboral" name="condicion_laboral" class="form-control">
                <option value="">Seleccione</option>
                <option value="P">Permanente</option>
                <option value="T">Temporal</option>
            </select>
            <label for="condicion_laboral">Condición Laboral</label>
        </div>
    </div>

    <div class="col-12 text-center">
        <button type="submit" class="btn btn-primary me-sm-3 me-1" id="submitButton">
            Guardar
        </button>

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

<script>
    //Creamos la variable global en el navegador con el valor que viene del servidor (PHP)
    window.USUARIO_ID   = "<?= session()->get('id_usuario') ?: 'Admin' ?>";
   

    <?php if (session()->getFlashdata('errors')): ?>
        var myModal = new bootstrap.Modal(document.getElementById('registroModal'));
        myModal.show();
    <?php endif; ?>
</script>

<?= $this->endSection() ?>