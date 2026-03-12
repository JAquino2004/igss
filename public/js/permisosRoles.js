(() => {
    const API_PERMISSIONS_DATA = '/tablero/permisos_roles/obtener_datos_permisos';
    const API_LOAD_PERMS = '/tablero/permisos_roles/obtener_permisos_rol/'; 
    const API_SAVE = '/tablero/permisos_roles/guardar';

    let MODULES = [];                 
    let PERMISSIONS = [];            
    let CURRENT_PERMISSIONS = {};     

    function getBaseUrl() {
        const meta = document.querySelector('meta[name="base-url"]');
        return meta ? meta.content.replace(/\/$/, '') : '';
    }

    function getCsrfHeaders() {
        const nameMeta = document.querySelector('meta[name="csrf-token-name"]');
        const hashMeta = document.querySelector('meta[name="csrf-token-hash"]');
        if (nameMeta && hashMeta) {
            const o = {};
            o[nameMeta.content] = hashMeta.content;
            return o;
        }
        return {};
    }

    function showMessage(msg, type = 'success') {
        const box = document.getElementById('message-box');
        if (!box) return;
        box.className = ''; 
        box.classList.add('mt-4', 'p-3', 'rounded', 'font-weight-bold', 'alert');
        if (type === 'success') box.classList.add('alert-success');
        else if (type === 'error') box.classList.add('alert-danger');
        else if (type === 'warning') box.classList.add('alert-warning');
        box.innerHTML = msg;
        box.classList.remove('d-none');

        setTimeout(() => box.classList.add('d-none'), 4000);
    }

    function buildTableHeader() {
        const thead = document.createElement('thead');
        const tr = document.createElement('tr');

        const thModule = document.createElement('th');
        thModule.className = 'px-3 py-3 text-start text-muted text-uppercase fw-medium';
        thModule.textContent = 'Módulo / Acción';
        tr.appendChild(thModule);

        PERMISSIONS.forEach(p => {
            const th = document.createElement('th');
            th.className = 'px-3 py-3 text-start text-muted text-uppercase fw-medium';
            th.textContent = p.nombre_permiso;
            tr.appendChild(th);
        });

        thead.appendChild(tr);
        return thead;
    }

    function buildTableBody() {

        const tbody = document.getElementById('permissions-body');
        if (!tbody) return;
        tbody.innerHTML = '';

        if (!MODULES.length) {
            const tr = document.createElement('tr');
            const td = document.createElement('td');
            td.colSpan = PERMISSIONS.length + 1 || 1;
            td.className = 'text-center py-5 text-muted';
            td.textContent = 'No hay módulos registrados.';
            tr.appendChild(td);
            tbody.appendChild(tr);
            return;
        }

        MODULES.forEach(mod => {
            const tr = document.createElement('tr');


            const tdModule = document.createElement('td');
            tdModule.className = 'px-3 py-2 text-start fw-bold align-middle';
            tdModule.textContent = mod.nombre_modulo;
            tr.appendChild(tdModule);


            PERMISSIONS.forEach(p => {
                const td = document.createElement('td');
                td.className = 'text-center align-middle px-3 py-2';

                const wrapper = document.createElement('div');
                wrapper.className = 'form-check form-check-inline d-flex justify-content-center';

                const input = document.createElement('input');
                input.type = 'checkbox';
                input.className = 'form-check-input permission-checkbox';

                input.dataset.moduleId = String(mod.id_modulo);
                input.dataset.permissionId = String(p.id_permiso);

                const assignedForModule = CURRENT_PERMISSIONS[String(mod.id_modulo)] || [];
                const has = assignedForModule.includes(String(p.id_permiso));
                if (has) input.checked = true;

                wrapper.appendChild(input);
                td.appendChild(wrapper);
                tr.appendChild(td);
            });

            tbody.appendChild(tr);
        });

        // attach listeners
        document.querySelectorAll('.permission-checkbox').forEach(cb => {
            cb.removeEventListener('change', onCheckboxChange);
            cb.addEventListener('change', onCheckboxChange);
        });
    }

    function onCheckboxChange(e) {
        const cb = e.target;
        const moduleId = cb.dataset.moduleId;
        const permId = cb.dataset.permissionId;

        if (!moduleId || !permId) return;

        if (!CURRENT_PERMISSIONS[moduleId]) CURRENT_PERMISSIONS[moduleId] = [];

        if (cb.checked) {
            if (!CURRENT_PERMISSIONS[moduleId].includes(permId)) {
                CURRENT_PERMISSIONS[moduleId].push(permId);
            }
        } else {
            const idx = CURRENT_PERMISSIONS[moduleId].indexOf(permId);
            if (idx !== -1) CURRENT_PERMISSIONS[moduleId].splice(idx, 1);
            if (CURRENT_PERMISSIONS[moduleId].length === 0) delete CURRENT_PERMISSIONS[moduleId];
        }
    }

    async function loadStructure() {
        const base = getBaseUrl();
        const url = base + API_PERMISSIONS_DATA;

        try {
            const resp = await fetch(url, { method: 'GET', credentials: 'same-origin' });
            if (!resp.ok) throw new Error('HTTP ' + resp.status);
            const json = await resp.json();

            if (json.status !== 200) {
                showMessage(json.message || 'Error al obtener estructura de permisos', 'error');
                PERMISSIONS = [];
                MODULES = [];
                renderFullTable();
                return;
            }

            // tu controller devuelve: data => { modulos: [...], permisos: [...] }
            MODULES = Array.isArray(json.data.modulos) ? json.data.modulos : [];
            PERMISSIONS = Array.isArray(json.data.permisos) ? json.data.permisos : [];

            // CURRENT_PERMISSIONS inicial vacío hasta seleccionar rol
            CURRENT_PERMISSIONS = {};

            renderFullTable();

        } catch (err) {
            console.error('Error loadStructure:', err);
            showMessage('No se pudo cargar estructura de permisos.', 'error');
            MODULES = [];
            PERMISSIONS = [];
            renderFullTable();
        }
    }

    async function loadPermissionsForRole(rolId) {
        if (!rolId) {
            CURRENT_PERMISSIONS = {};
            renderFullTable();
            return;
        }

        const base = getBaseUrl();
        const url = base + API_LOAD_PERMS + encodeURIComponent(rolId);

        try {
            const resp = await fetch(url, { method: 'GET', credentials: 'same-origin' });
            if (!resp.ok) throw new Error('HTTP ' + resp.status);
            const json = await resp.json();

            if (json.status !== 200) {
                showMessage(json.message || 'No se encontraron permisos para este rol.', 'warning');
                CURRENT_PERMISSIONS = {};
                renderFullTable();
                return;
            }
            const assigned = {};

            if (Array.isArray(json.data)) {
                json.data.forEach(row => {

                    const moduleId = String(row.modulos_id_modulo || row.id_modulo || row.modulo_id);
                    if (!moduleId) return;

                    if (row.id_permiso) {
                        const pid = String(row.id_permiso);
                        if (!assigned[moduleId]) assigned[moduleId] = [];
                        if (!assigned[moduleId].includes(pid)) assigned[moduleId].push(pid);
                        return;
                    }

                    PERMISSIONS.forEach(p => {
                        const key = p.nombre_permiso.toLowerCase().replace(/\s+/g, '_'); // 'Crear' -> 'crear'
                        if (row.hasOwnProperty(key) && (row[key] == 1 || row[key] === true)) {
                            if (!assigned[moduleId]) assigned[moduleId] = [];
                            if (!assigned[moduleId].includes(String(p.id_permiso))) {
                                assigned[moduleId].push(String(p.id_permiso));
                            }
                        }
                    });
                });
            }

            CURRENT_PERMISSIONS = assigned;
            renderFullTable();

        } catch (err) {
            console.error('Error loadPermissionsForRole:', err);
            showMessage('No se pudieron cargar permisos del rol.', 'error');
            CURRENT_PERMISSIONS = {};
            renderFullTable();
        }
    }

    async function guardarPermisos() {
        const rolSelector = document.getElementById('rol-selector');
        if (!rolSelector || !rolSelector.value) {
            showMessage('Seleccione un rol antes de guardar.', 'warning');
            return;
        }

        const rolId = parseInt(rolSelector.value);

        let dataToSend = [];

        for (const modulo of MODULES) {
            const idModulo = modulo.id_modulo.toString();
            const permisosAsignados = CURRENT_PERMISSIONS[idModulo] || [];

            permisosAsignados.forEach(idPermiso => {
                dataToSend.push({
                    id_permiso: parseInt(idPermiso),
                    id_modulo: parseInt(idModulo)
                });
            });
        }

        const payload = {
            id_rol: rolId,
            permisos: dataToSend
        };

        const base = getBaseUrl();
        const url = base + API_SAVE;

        try {

            const resp = await fetch(url, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    ...getCsrfHeaders()
                },
                body: JSON.stringify(payload)
            });

            const json = await resp.json();

            if (resp.ok && json.status === 200) {

                if (json.menu_html) {
                    $('#menu-sidebar').html(json.menu_html);

                    if (typeof $.fn.menu === 'function') {
                        $('.menu-inner').perfectScrollbar('update'); 
                        new Menu($('.layout-menu'));
                    }
                }
                
                Swal.fire({
                    icon: 'success',
                    text: 'Permisos guardados correctamente!',
                    customClass: {
                    confirmButton: 'btn btn-primary waves-effect waves-light'
                    },
                    buttonsStyling: false
                });

                // ajax
            } else {
                console.error('guardarPermisos error', json);
                Swal.fire({
                    icon: 'error',
                    text: 'Debe seleccionar un permiso!',
                    customClass: {
                    confirmButton: 'btn btn-primary waves-effect waves-light'
                    },
                    buttonsStyling: false
                });
            }

        } catch (err) {
            console.error('Error guardarPermisos:', err);
            showMessage('Error al guardar permisos.', 'error');
        }
    }

    function renderFullTable() {
        const table = document.querySelector('.permissions-table');
        if (!table) return;

        const newThead = buildTableHeader();
        const oldThead = table.querySelector('thead');
        if (oldThead) oldThead.replaceWith(newThead);
        else table.insertBefore(newThead, table.firstChild);

        buildTableBody();
    }

    document.addEventListener('DOMContentLoaded', () => {
        const rolSelector = document.getElementById('rol-selector');
        const saveButton = document.getElementById('save-button');

        (async () => {
            await loadStructure();
        })();

        if (rolSelector) {
            rolSelector.addEventListener('change', (e) => {
                const rolId = e.target.value;
                loadPermissionsForRole(rolId);
            });
        }

        if (saveButton) {
            saveButton.addEventListener('click', (e) => {
                e.preventDefault();
                guardarPermisos();
            });
        }
    });

    window.guardarPermisos = guardarPermisos;
})();