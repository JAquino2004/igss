function can(module, permission) {
    if (!window.USER_PERMISSIONS) return false;

    module = module.toLowerCase();
    permission = permission.toLowerCase();

    if (!window.USER_PERMISSIONS[module]) return false;

    return window.USER_PERMISSIONS[module].includes(permission);
}