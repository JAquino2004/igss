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
                        <small class="text-muted">planillas del igss totales</small>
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
                        <small class="text-muted">planillas del igss eliminadas</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-datatable table-responsive pt-0">
        <h4 class="fw-bold mt-4 text-center">Administración de planillas del igss</h4>
        <table class="datatables-basic table table-bordered" id="dt-planillas_igss">
            <thead>
                <tr>
                   <th></th>
                    <th>ID</th>
                    <th>Patrono</th>
                    <th>Versión Layout</th>
                    <th>Periodo</th>
                    <th>Planilla Producción</th>
                    <th>Estado</th>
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

                <form action="<?= base_url('tablero/planillas_igss/guardar') ?>" method="POST" id="planillasIgssForm" class="row g-4">

    <input type="hidden" id="id_planilla_hidden" name="id_planilla" value="">

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <select id="patrono" name="patrono" class="form-control" required>
            </select>
            <label for="patrono">Patrono</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input 
                type="text"
                id="version_layout"
                name="version_layout"
                class="form-control"
                value="2.2.0"
                placeholder="Versión Layout">
            <label for="version_layout">Versión Layout</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input 
                type="date"
                id="periodo"
                name="periodo"
                class="form-control"
                placeholder="Periodo"
                required>
            <label for="periodo">Periodo</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <select id="planilla_produccion" name="planilla_produccion" class="form-control">
                <option value="0">No</option>
                <option value="1">Sí</option>
            </select>
            <label for="planilla_produccion">Planilla de Producción</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <select id="estado" name="estado" class="form-control">
                <option value="BORRADOR">Borrador</option>
                <option value="GENERADA">Generada</option>
                <option value="ENVIADA">Enviada</option>
                <option value="PAGADA">Pagada</option>
            </select>
            <label for="estado">Estado</label>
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