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
                        <small class="text-muted">tipos de planilla totales</small>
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
                        <small class="text-muted">tipos de planillas eliminadas</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-datatable table-responsive pt-0">
        <h4 class="fw-bold mt-4 text-center">Administración de Bodegas</h4>
        <table class="datatables-basic table table-bordered" id="dt-tipos-planilla">
            <thead>
                <tr>
                   <th></th>
                    <th>ID</th>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Tipo Afiliado</th>
                    <th>Periodicidad</th>
                    <th>Departamento</th>
                    <th>Actividad Económica</th>
                    <th>Clase</th>
                    <th>Tiempo Contrato</th>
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

 <form action="<?= base_url('tablero/tipos_planilla/guardar') ?>" method="POST" id="tiposPlanillaForm" class="row g-4">

    <input type="hidden" id="id_tipo_planilla_hidden" name="id_tipo_planilla" value="">

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input 
                type="text"
                id="codigo"
                name="codigo"
                class="form-control"
                placeholder="Código">
            <label for="codigo">Código</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input 
                type="text"
                id="nombre"
                name="nombre"
                class="form-control"
                placeholder="Nombre">
            <label for="nombre">Nombre</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <select id="tipo_afiliado" name="tipo_afiliado" class="form-control">
                <option value="">Seleccione</option>
                <option value="S">Salarial</option>
                <option value="C">Contribuyente</option>
            </select>
            <label for="tipo_afiliado">Tipo Afiliado</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <select id="periodicidad" name="periodicidad" class="form-control">
                <option value="">Seleccione</option>
                <option value="M">Mensual</option>
                <option value="C">Catorcenal</option>
                <option value="S">Semanal</option>
            </select>
            <label for="periodicidad">Periodicidad</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <select id="departamento" name="departamento" class="form-control">
            </select>
            <label for="departamento">Departamento</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <select id="actividad_economica" name="actividad_economica" class="form-control">
            </select>
            <label for="actividad_economica">Actividad Económica</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <select id="clase" name="clase" class="form-control">
                <option value="">Seleccione</option>
                <option value="N">Normal</option>
                <option value="V">Variable</option>
            </select>
            <label for="clase">Clase</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <select id="tiempo_contrato" name="tiempo_contrato" class="form-control">
                <option value="">Seleccione</option>
                <option value="TP">Tiempo Parcial</option>
                <option value="TC">Tiempo Completo</option>
            </select>
            <label for="tiempo_contrato">Tiempo de Contrato</label>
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