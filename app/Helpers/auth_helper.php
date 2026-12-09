<?php

if (! function_exists('can')) {
    function can(string $permission): bool
    {
        $roles = session()->get('roles') ?? [];
        if (in_array('super-admin', $roles, true)) {
            return true;
        }

        return in_array($permission, session()->get('permissions') ?? [], true);
    }
}