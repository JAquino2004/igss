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
                        <small class="text-muted">Centros totales</small>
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
                        <small class="text-muted">Centros eliminadas</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-datatable table-responsive pt-0">
        <h4 class="fw-bold mt-4 text-center">Administración de Centros</h4>
        <table class="datatables-basic table table-bordered" id="dt-centros">
            <thead>
                <tr>
                    <th></th>
                    <th>ID</th>
                    <th>Patrono</th>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>Zona</th>
                    <th>Teléfono</th>
                    <th>Contacto</th>
                    <th>Correo</th>
                    <th>Departamento</th>
                    <th>Municipio</th>
                    <th>Actividad Económica</th>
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

               <form action="<?= base_url('tablero/centro/guardar') ?>" method="POST" id="centroForm" class="row g-4">

    <input type="hidden" id="id_centro_hidden" name="id_centro" value="">

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <select class="form-control" id="patrono" name="patrono" required>
                <option value="">Seleccione un patrono</option>
            </select>
            <label for="patrono">Patrono</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input type="text" id="codigo" name="codigo" class="form-control" placeholder="Código">
            <label for="codigo">Código</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Nombre">
            <label for="nombre">Nombre</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input type="text" id="direccion" name="direccion" class="form-control" placeholder="Dirección">
            <label for="direccion">Dirección</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input type="text" id="zona" name="zona" class="form-control" placeholder="Zona">
            <label for="zona">Zona</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input type="text" id="telefono" name="telefono" class="form-control" placeholder="Teléfono">
            <label for="telefono">Teléfono</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input type="text" id="fax" name="fax" class="form-control" placeholder="Fax">
            <label for="fax">Fax</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input type="text" id="contacto" name="contacto" class="form-control" placeholder="Contacto">
            <label for="contacto">Contacto</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input type="email" id="correo" name="correo" class="form-control" placeholder="Correo">
            <label for="correo">Correo</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <select class="form-control" id="departamento" name="departamento">
            </select>
            <label for="departamento">Departamento</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <select class="form-control" id="municipio" name="municipio">
            </select>
            <label for="municipio">Municipio</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <select class="form-control" id="actividad_economica" name="actividad_economica">
            </select>
            <label for="actividad_economica">Actividad Económica</label>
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