<?= $this->extend('Layouts/master') ?>
<?= $this->section('content') ?>
<meta name="csrf-token-name" content="<?= csrf_token() ?>">
<meta name="csrf-token-hash" content="<?= csrf_hash() ?>">
<meta name="base-url" content="<?= base_url() ?>">

<div class="row g-4 py-3 mb-4">
    <div class="col-sm-6 col-xl-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="avatar">
              <div class="avatar-initial bg-label-primary rounded">
                <div class="mdi mdi-account-outline mdi-24px"></div>
              </div>
            </div>
            <div class="ms-3">
              <div class="d-flex align-items-center">
                <h5 class="mb-0 total-usuarios-count"></h5>
              </div>
              <small class="text-muted">Usuarios totales</small>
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
                <div class="mdi mdi-account-circle-outline mdi-24px"></div>
              </div>
            </div>
            <div class="ms-3">
              <div class="d-flex align-items-center">
                <h5 class="mb-0 total-activos-count"></h5>
              </div>
              <small class="text-muted">Usuarios activos</small>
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
                <div class="mdi mdi-account-off-outline mdi-24px"></div>
              </div>
            </div>
            <div class="ms-3">
              <div class="d-flex align-items-center">
                <h5 class="mb-0 total-inactivos-count"></h5>
              </div>
              <small class="text-muted">Usuarios inactivos</small>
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
                <div class="mdi mdi-account-remove-outline mdi-24px"></div>
              </div>
            </div>
            <div class="ms-3">
              <div class="d-flex align-items-center">
                <h5 class="mb-0 total-eliminados-count"></h5>
              </div>
              <small class="text-muted">Usuarios eliminados</small>
            </div>
          </div>
        </div>
      </div>
    </div>

</div>

<div class="card">
  <div class="card-datatable table-responsive pt-0">
    <h4 class="fw-bold  mt-4 text-center"> Administración de usuarios</h4>
    <table class="datatables-basic table table-bordered" id="dt-usuarios">
      <thead>
        <tr>
          <th></th>
          <th class="">Id usuario</th>
          <th scope="col">Nombre</th>
          <th scope="col">Correo Electrónico</th>
          <th scope="col">Estatus</th>
          <th scope="col">Rol</th>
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
          <h3 class="mb-2" id="registroModalLabel">Registrar nuevo usuario</h3>
          <p class="pt-1">Una vez guardado el cambio no podrá recuperar la información</p>
        </div>

        <?php if (session()->getFlashdata('errors')): ?>
          <div class="alert alert-danger" role="alert">
            <h4 class="alert-heading">Error de Validación</h4>
            <p>Por favor, corrige los siguientes campos:</p>
            <?= service('validation')->listErrors() ?>
          </div>
          <script>
            var registroModal = new bootstrap.Modal(document.getElementById('registroModal'));
            registroModal.show();
          </script>
        <?php endif; ?>

        <form action="<?= base_url('usuarios/guardar') ?>" method="POST" id="userForm" class="row g-4">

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
                required />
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
            <button type="submit" class="btn btn-primary me-sm-3 me-1" id="submitButton">Registrar Usuario</button>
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

<script>
  <?php if (session()->getFlashdata('errors')): ?>
    var myModal = new bootstrap.Modal(document.getElementById('registroModal'));
    myModal.show();
  <?php endif; ?>
</script>
<?= $this->endSection() ?>