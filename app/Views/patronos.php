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
                        <small class="text-muted">Patronos totales</small>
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
                        <small class="text-muted">Patronos eliminados</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-datatable table-responsive pt-0">
        <h4 class="fw-bold mt-4 text-center">Administración de Patronos</h4>
        <table class="datatables-basic table table-bordered" id="dt-patronos">
            <thead>
                <tr>
                    <th></th>
                    <th>ID</th>
                    <th>Número Patronal</th>
                    <th>NIT</th>
                    <th>Nombre Comercial</th>
                    <th>Correo</th>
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

        <form action="<?= base_url('tablero/patronos/guardar') ?>" method="POST" id="patronoForm" class="row g-4">

    <input type="hidden" id="id_patrono_hidden" name="id_patrono" value="">
    
    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input 
                type="text" 
                id="numero_patronal" 
                name="numero_patronal" 
                class="form-control" 
                placeholder="Número Patronal"
            />
            <label for="numero_patronal">Número Patronal</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input 
                type="text" 
                id="nit" 
                name="nit" 
                class="form-control" 
                placeholder="NIT"
            />
            <label for="nit">NIT</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input 
                type="text" 
                id="nombre_comercial" 
                name="nombre_comercial" 
                class="form-control" 
                placeholder="Nombre Comercial"
            />
            <label for="nombre_comercial">Nombre Comercial</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input 
                type="email" 
                id="correo" 
                name="correo" 
                class="form-control" 
                placeholder="Correo electrónico"
            />
            <label for="correo">Correo</label>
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