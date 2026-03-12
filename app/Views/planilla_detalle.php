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
                        <small class="text-muted">planillas con detalle totales</small>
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
                        <small class="text-muted">planillas con detalle eliminadas</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-datatable table-responsive pt-0">
        <h4 class="fw-bold mt-4 text-center">Administración de planillas con detalle</h4>
        <table class="datatables-basic table table-bordered" id="dt-planilla_detalle">
            <thead>
                <tr>
                     <th></th>
                    <th>ID</th>
                    <th>Liquidación</th>
                    <th>Empleado</th>
                    <th>Centro</th>
                    <th>Sueldo Devengado</th>
                    <th>Deducciones</th>
                    <th>Tipo Salario</th>
                    <th>Días Laborados</th>
                    <th>Horas Laboradas</th>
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

<form action="<?= base_url('tablero/planilla_detalle/guardar') ?>" method="POST" id="planillaDetalleForm" class="row g-4">

    <input type="hidden" id="id_planilla_detalle_hidden" name="id_planilla_detalle" value="">

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <select id="liquidacion" name="liquidacion" class="form-control">
            </select>
            <label for="liquidacion">Liquidación</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <select id="empleado" name="empleado" class="form-control">
            </select>
            <label for="empleado">Empleado</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <select id="centro" name="centro" class="form-control">
            </select>
            <label for="centro">Centro</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input 
                type="number" 
                step="0.01" 
                id="sueldo_devengado" 
                name="sueldo_devengado" 
                class="form-control"
                placeholder="Sueldo Devengado">
            <label for="sueldo_devengado">Sueldo Devengado</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input 
                type="date" 
                id="fecha_alta" 
                name="fecha_alta" 
                class="form-control"
                placeholder="Fecha de Alta">
            <label for="fecha_alta">Fecha de Alta</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input 
                type="date" 
                id="fecha_baja" 
                name="fecha_baja" 
                class="form-control"
                placeholder="Fecha de Baja">
            <label for="fecha_baja">Fecha de Baja</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input 
                type="number" 
                step="0.01" 
                id="deducciones" 
                name="deducciones" 
                class="form-control"
                placeholder="Deducciones">
            <label for="deducciones">Deducciones</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <select id="tipo_salario" name="tipo_salario" class="form-control">
                <option value="">Seleccione tipo de salario</option>
                <option value="1">Mensual</option>
                <option value="2">Diario</option>
            </select>
            <label for="tipo_salario">Tipo de Salario</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input 
                type="number" 
                step="0.01" 
                id="horas_laboradas" 
                name="horas_laboradas" 
                class="form-control"
                placeholder="Horas Laboradas">
            <label for="horas_laboradas">Horas Laboradas</label>
        </div>
    </div>

    <div class="col-12">
        <div class="form-floating form-floating-outline">
            <input 
                type="number" 
                id="dias_laborados" 
                name="dias_laborados" 
                class="form-control"
                placeholder="Días Laborados">
            <label for="dias_laborados">Días Laborados</label>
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