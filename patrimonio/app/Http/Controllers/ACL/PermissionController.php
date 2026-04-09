<?php

namespace App\Http\Controllers\ACL;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:permission.view')->only(['index', 'show']);
        $this->middleware('permission:permission.create')->only(['store']);
        $this->middleware('permission:permission.edit')->only(['update']);
        $this->middleware('permission:permission.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $permissions = Permission::orderBy('name')->get(['id', 'name']);

        if ($request->expectsJson()) {
            return response()->json([
                'permissions' => $permissions,
            ]);
        }

        return view('pages.acl.permission.index');
    }

    public function show(Permission $permission): JsonResponse
    {
        return response()->json([
            'id' => $permission->id,
            'name' => $permission->name,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:permissions,name'],
        ]);

        $permission = Permission::create([
            'name' => $validated['name'],
            'guard_name' => 'web',
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return response()->json([
            'message' => 'Permissão registada com sucesso.',
            'data' => $permission,
        ], 201);
    }

    public function update(Request $request, Permission $permission): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('permissions', 'name')->ignore($permission->id)],
        ]);

        $permission->update([
            'name' => $validated['name'],
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return response()->json([
            'message' => 'Permissão atualizada com sucesso.',
            'data' => $permission,
        ]);
    }

    public function destroy(Permission $permission): JsonResponse
    {
        // Evita apagar permissões críticas do ACL (opcional)
        if (in_array($permission->name, ['acesso-total'], true)) {
            return response()->json([
                'message' => 'Não é permitido eliminar esta permissão.'
            ], 403);
        }

        $permission->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return response()->json([
            'message' => 'Permissão eliminada com sucesso.'
        ]);
    }
}
