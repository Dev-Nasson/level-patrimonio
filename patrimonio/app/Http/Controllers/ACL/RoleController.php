<?php

namespace App\Http\Controllers\ACL;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleController extends Controller {

    public function __construct(){

        $this->middleware('permission:role.view')->only(['index', 'show']);
        $this->middleware('permission:role.create')->only(['store']);
        $this->middleware('permission:role.edit')->only(['update']);
        $this->middleware('permission:role.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        // JSON para List.js
        if ($request->expectsJson()) {
            $roles = Role::with('permissions')
                ->orderBy('name')
                ->get()
                ->map(function (Role $r) {
                    return [
                        'id' => $r->id,
                        'name' => $r->name,
                        'permissions' => $r->permissions->pluck('name')->values(),
                    ];
                });

            return response()->json([
                'roles' => $roles,
            ]);
        }

        // View
        $permissions = Permission::orderBy('name')->get()->pluck('name');

        // Agrupa por módulo (antes do ponto)
        $permissionsByModule = [];
        foreach ($permissions as $perm) {
            $module = explode('.', $perm, 2)[0] ?? 'outros';
            $permissionsByModule[$module][] = $perm;
        }
        ksort($permissionsByModule);

        return view('pages.acl.role.index', compact('permissionsByModule'));
    }

    public function show(Role $role): JsonResponse
    {
        $role->load('permissions');

        return response()->json([
            'id' => $role->id,
            'name' => $role->name,
            'permissions' => $role->permissions->pluck('name')->values(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::exists('permissions', 'name')],
        ]);

        $role = Role::create([
            'name' => $validated['name'],
            'guard_name' => 'web',
        ]);

        $role->syncPermissions($validated['permissions'] ?? []);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return response()->json([
            'message' => 'Papel criado com sucesso.',
            'data' => [
                'id' => $role->id,
                'name' => $role->name,
                'permissions' => $role->permissions->pluck('name')->values(),
            ],
        ], 201);
    }

    public function update(Request $request, Role $role): JsonResponse
    {
        if (strtolower($role->name) === 'admin') {
            return response()->json([
                'message' => 'O papel admin é protegido e não pode ser editado.'
            ], 403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('roles', 'name')->ignore($role->id)],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::exists('permissions', 'name')],
        ]);

        $role->update([
            'name' => $validated['name'],
        ]);

        $role->syncPermissions($validated['permissions'] ?? []);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $role->load('permissions');

        return response()->json([
            'message' => 'Papel atualizado com sucesso.',
            'data' => [
                'id' => $role->id,
                'name' => $role->name,
                'permissions' => $role->permissions->pluck('name')->values(),
            ],
        ]);
    }

    public function destroy(Role $role): JsonResponse
    {
        if (strtolower($role->name) === 'admin') {
            return response()->json([
                'message' => 'Não é permitido eliminar o papel admin.'
            ], 403);
        }

        $role->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return response()->json([
            'message' => 'Papel eliminado com sucesso.'
        ]);
    }

    
}
