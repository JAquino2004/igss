<!DOCTYPE html>
<html
    lang="en"
    class="light-style layout-navbar-fixed layout-menu-fixed"
    dir="ltr"
    data-assets-path="<?= base_url(); ?>"
    data-bs-theme="dark"
    data-template="vertical-menu-template">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="base-url" content="<?= base_url() ?>">
    <meta name="description" content="" />
    <title><?= $titulo; ?></title>

    <link rel="icon" type="image/x-icon" href="../../../public/img/favicon/favicon.ico" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="<?= base_url('vendor/fonts/materialdesignicons.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('vendor/fonts/fontawesome.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('vendor/css/rtl/core.css') ?>" class="template-customizer-core-css" />
    <link rel="stylesheet" href="<?= base_url('vendor/css/rtl/theme-default.css') ?>" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="<?= base_url('css/demo.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('vendor/libs/perfect-scrollbar/perfect-scrollbar.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('vendor/libs/node-waves/node-waves.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('vendor/libs/typeahead-js/typeahead.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('vendor/libs/formvalidation/dist/css/formValidation.min.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('vendor/css/pages/page-auth.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('vendor/libs/datatables-bs5/datatables.bootstrap5.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('vendor/libs/apex-charts/apex-charts.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('vendor/libs/swiper/swiper.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('vendor/css/pages/cards-statistics.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('vendor/libs/sweetalert2/sweetalert2.css') ?>" />
    <script src="<?= base_url('vendor/js/helpers.js') ?>"></script>
    <script src="<?= base_url('vendor/js/template-customizer.js') ?>"></script>
    <script src="<?= base_url('js/config.js') ?>"></script>
</head>
<script>
    window.USER_PERMISSIONS = <?= json_encode(session('permissions_js')); ?>;
    console.log("USER_PERMISSIONS cargado:", window.USER_PERMISSIONS);

</script>
<body>
    <?php if (!empty($noLayout) && $noLayout === true): ?>
        <!-- login -->
        <?= $this->include('Template/login') ?>
        <!-- / login  -->
    <?php 
    
        else: 
        session();
    ?>        
        <div class="layout-wrapper layout-content-navbar">
            <div class="layout-container">
                <!-- Menu -->
                <?php if (session()->get('logged_in')): ?>
                    <div id="menu-sidebar">
                        <?= $this->include('Template/aside') ?>
                    </div>
                <?php endif; ?>
                
                <!-- / Menu -->

                <div class="layout-page">
                    <!-- Navbar -->
                    <?php if (session()->get('logged_in')): ?>
                        <?= $this->include('Template/nav'); ?>
                    <?php endif; ?>
                    <!-- / Navbar -->

                    <div class="content-wrapper">
                        <!-- Content -->
                        <div class="container-xxl flex-grow-1 container-p-y">
                            <?= $this->renderSection('content') ?>
                        </div>
                        <!-- / Content -->

                        <div class="content-backdrop fade"></div>
                    </div>
                </div>
            </div>

            <div class="layout-overlay layout-menu-toggle"></div>

            <div class="drag-target"></div>
        </div>
    <?php endif; ?>


    <script src="<?= base_url('vendor/libs/jquery/jquery.js'); ?>"></script>
    <script src="<?= base_url('vendor/libs/popper/popper.js'); ?>"></script>
    <script src="<?= base_url('vendor/js/bootstrap.js'); ?>"></script>
    <script src="<?= base_url('vendor/libs/perfect-scrollbar/perfect-scrollbar.js'); ?>"></script>
    <script src="<?= base_url('vendor/libs/node-waves/node-waves.js'); ?>"></script>
    <script src="<?= base_url('vendor/libs/hammer/hammer.js'); ?>"></script>
    <script src="<?= base_url('vendor/libs/i18n/i18n.js'); ?>"></script>
    <script src="<?= base_url('vendor/libs/typeahead-js/typeahead.js'); ?>"></script>
    <script src="<?= base_url('vendor/js/menu.js'); ?>"></script>
    <script src="<?= base_url('vendor/libs/formvalidation/dist/js/FormValidation.min.js'); ?>"></script>
    <script src="<?= base_url('vendor/libs/formvalidation/dist/js/plugins/Bootstrap5.min.js'); ?>"></script>
    <script src="<?= base_url('vendor/libs/formvalidation/dist/js/plugins/AutoFocus.min.js'); ?>"></script>
    <script src="<?= base_url('vendor/libs/datatables-bs5/datatables-bootstrap5.js'); ?>"></script>
    <script src="<?= base_url('vendor/libs/apex-charts/apexcharts.js'); ?>"></script>
    <script src="<?= base_url('vendor/libs/swiper/swiper.js'); ?>"></script>
    <script src="<?= base_url('vendor/libs/sweetalert2/sweetalert2.js'); ?>"></script>
    <script src="<?= base_url('js/main.js'); ?>"></script>
    <script src="<?= base_url('js/pages-auth.js'); ?>"></script>
    <script src="<?= base_url('js/dashboards-ecommerce.js'); ?>"></script>
    <script src="<?= base_url('js/permissions.js'); ?>"></script>
    <script>
        const BASE_URL_API = "<?= base_url('tablero/usuarios/actualizar_estado_usuario') ?>";
        const CSRF_TOKEN_NAME = "<?= csrf_token() ?>";
        const BASE_URL = '<?= base_url('tablero'); ?>'
    </script>
   
    <?php
    
    $uri = service('uri');
    $uri->setSilent();
    $segment = $uri->getSegment(2, '');
    $scripts = [
        'usuarios' => 'usuarios.js', 
        'roles'    => 'roles.js',
        'modulos'  => 'modulos.js',
        'permisos' => 'permisos.js',
        'permisos_roles' => 'permisosRoles.js',
        'perfil_usuario' => 'usuarios.js',
        'bodega' => 'bodega.js',
        'suspensiones' => 'suspensiones.js',
    ];

    if (isset($scripts[$segment])) {
        echo '<script src="' . base_url('js/' . $scripts[$segment]) . '?v=' . date('YmdHis') . '"></script>';
    }
    ?>

    <script>
        <?php if (session()->getFlashdata('errors')): ?>
            var myModal = new bootstrap.Modal(document.getElementById('registroModal'));
            myModal.show();
        <?php endif; ?>
    </script>
</body>

</html>