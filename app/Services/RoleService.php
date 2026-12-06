<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleService
{
    /**
     * Buat role baru dan assign permissions.
     */
    public function store(array $data): Role
    {
        $role = Role::create(['name' => $data['name'], 'guard_name' => 'web']);

        if (!empty($data['permissions'])) {
            $role->syncPermissions($data['permissions']);
        }

        ActivityLogger::log(
            'CREATE',
            'Hak Akses',
            (auth()->user()?->name ?? 'Sistem') . " membuat role baru '{$role->name}' dengan " . count($data['permissions'] ?? []) . ' permission.',
            [
                'subject_type' => Role::class,
                'subject_id'   => $role->id,
                'new_values'   => [
                    'name'        => $role->name,
                    'permissions' => array_values($data['permissions'] ?? []),
                ],
            ]
        );

        Cache::forget('spatie.permission.cache');
        return $role;
    }

    /**
     * Update role dan sync permissions.
     */
    public function update(Role $role, array $data): Role
    {
        $oldName = $role->name;
        $oldPermissions = $role->permissions()->pluck('name')->sort()->values()->all();

        // Guard: Jangan izinkan rename role Super Admin
        if ($role->name !== 'Super Admin') {
            $role->update(['name' => $data['name']]);
        }

        if (isset($data['permissions'])) {
            // Super Admin selalu punya semua permission
            if ($role->name === 'Super Admin') {
                $role->syncPermissions(Permission::all());
            } else {
                $role->syncPermissions($data['permissions']);
            }
        }

        $newPermissions = $role->permissions()->pluck('name')->sort()->values()->all();
        $added = array_values(array_diff($newPermissions, $oldPermissions));
        $removed = array_values(array_diff($oldPermissions, $newPermissions));

        if ($oldName !== $role->name || !empty($added) || !empty($removed)) {
            ActivityLogger::log(
                'PERMISSION_CHANGE',
                'Hak Akses',
                (auth()->user()?->name ?? 'Sistem') . " memperbarui role '{$role->name}' (+" . count($added) . ' / -' . count($removed) . ' permission).',
                [
                    'subject_type' => Role::class,
                    'subject_id'   => $role->id,
                    'old_values'   => [
                        'name'        => $oldName,
                        'permissions' => $oldPermissions,
                    ],
                    'new_values'   => [
                        'name'        => $role->name,
                        'permissions' => $newPermissions,
                    ],
                ]
            );
        }

        Cache::forget('spatie.permission.cache');
        return $role;
    }

    /**
     * Hapus role (kecuali Super Admin).
     */
    public function delete(Role $role): bool
    {
        if ($role->name === 'Super Admin') {
            return false;
        }

        $oldValues = [
            'name'        => $role->name,
            'permissions' => $role->permissions()->pluck('name')->values()->all(),
        ];
        $roleId = $role->id;
        $roleName = $role->name;

        $role->delete();

        ActivityLogger::log(
            'DELETE',
            'Hak Akses',
            (auth()->user()?->name ?? 'Sistem') . " menghapus role '{$roleName}'.",
            [
                'subject_type' => Role::class,
                'subject_id'   => $roleId,
                'old_values'   => $oldValues,
            ]
        );

        Cache::forget('spatie.permission.cache');
        return true;
    }
}
