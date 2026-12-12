<?php

namespace App\Http\Controllers\ACL;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:role.view')->only(['index', 'show']);
        $this->middleware('permission:role.create')->only(['store']);
        $this->middleware('permission:role.edit')->only(['update']);
        $this->middleware('permission:role.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        if ($request->expectsJson()) {
            $roles = Role::with('permissions')
                ->latest()
                ->get()
                ->map(fn (Role $role) => $this->rolePayload($role, $request));

            return response()->json(['roles' => $roles]);
        }

        $permissions = Permission::orderBy('name')->pluck('name');
        $permissionsByModule = [];

        foreach ($permissions as $permission) {
            $module = explode('.', $permission, 2)[0] ?? 'outros';
            $permissionsByModule[$module][] = $permission;
        }

        ksort($permissionsByModule);

        return view('pages.acl.role.index', compact('permissionsByModule'));
    }

    public function show(Request $request, Role $role): JsonResponse
    {
        $role->load('permissions');

        return response()->json($this->rolePayload($role, $request));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::exists('permissions', 'name')],
        ]);

        $role = Role::create([
            'name' => mb_strtolower(trim($validated['name'])),
            'guard_name' => 'web',
        ]);

        $role->syncPermissions($validated['permissions'] ?? []);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $role->load('permissions');

        return response()->json([
            'message' => 'Papel criado com sucesso.',
            'data' => $this->rolePayload($role, $request),
        ], 201);
    }

    public function update(Request $request, Role $role): JsonResponse
    {
        if ($message = $this->updateProtectionMessage($role, $request)) {
            return response()->json(['message' => $message], 403);
        }

        $nameRules = ['required', 'string', 'max:255', Rule::unique('roles', 'name')->ignore($role->id)];
        if ($this->isSystemRole($role)) {
            $nameRules[] = Rule::in([$role->name]);
        }

        $validated = $request->validate([
            'name' => $nameRules,
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::exists('permissions', 'name')],
        ]);

        if (! $this->isSystemRole($role)) {
            $role->update(['name' => mb_strtolower(trim($validated['name']))]);
        }

        $role->syncPermissions($validated['permissions'] ?? []);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $role->load('permissions');

        return response()->json([
            'message' => 'Papel atualizado com sucesso.',
            'data' => $this->rolePayload($role, $request),
        ]);
    }

    public function destroy(Request $request, Role $role): JsonResponse
    {
        if ($this->isSystemRole($role)) {
            return response()->json([
                'message' => "Não é permitido eliminar o papel {$this->displayName($role)}.",
            ], 403);
        }

        $role->delete();
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return response()->json(['message' => 'Papel eliminado com sucesso.']);
    }

    private function rolePayload(Role $role, Request $request): array
    {
        $message = $this->updateProtectionMessage($role, $request);

        return [
            'id' => $role->id,
            'name' => $role->name,
            'permissions' => $role->permissions->pluck('name')->values(),
            'system' => $this->isSystemRole($role),
            'protected' => $message !== null,
            'protection_message' => $message,
            'deletable' => ! $this->isSystemRole($role),
        ];
    }

    private function updateProtectionMessage(Role $role, Request $request): ?string
    {
        $roleName = mb_strtolower($role->name);

        if ($roleName === User::ROLE_SUPER_ADMIN) {
            return 'O papel SuperAdmin é protegido e não pode ser editado aqui.';
        }

        if ($roleName === User::ROLE_ADMIN && ! $request->user()?->isSuperAdmin()) {
            return 'O papel do Admin é protegido e não pode ser editado aqui.';
        }

        return null;
    }

    private function isSystemRole(Role $role): bool
    {
        return in_array(mb_strtolower($role->name), [User::ROLE_SUPER_ADMIN, User::ROLE_ADMIN], true);
    }

    private function displayName(Role $role): string
    {
        return mb_strtolower($role->name) === User::ROLE_SUPER_ADMIN ? 'SuperAdmin' : 'Admin';
    }
}
