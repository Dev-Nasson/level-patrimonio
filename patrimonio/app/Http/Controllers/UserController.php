<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:user.view')->only(['index', 'show']);
        $this->middleware('permission:user.create')->only(['store']);
        $this->middleware('permission:user.edit')->only(['update']);
        $this->middleware('permission:user.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $roles = Role::query()
            ->when(! $request->user()?->isSuperAdmin(), fn ($query) => $query->whereNotIn('name', [
                User::ROLE_SUPER_ADMIN,
                User::ROLE_ADMIN,
            ]))
            ->orderBy('name')
            ->get();

        if ($request->expectsJson()) {
            $usuarios = User::with('roles')
                ->latest()
                ->get()
                ->map(fn (User $user) => $this->userPayload($user, $request));

            return response()->json(['usuarios' => $usuarios]);
        }

        return view('pages.usuario.index', compact('roles'));
    }

    public function show(Request $request, User $user): JsonResponse
    {
        $user->load('roles');

        return response()->json($this->userPayload($user, $request));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'status' => ['nullable', Rule::in(['activo', 'inactivo'])],
            'password' => ['nullable', 'string', 'min:6'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['exists:roles,name'],
        ]);

        if ($message = $this->roleAssignmentProtectionMessage($validated['roles'] ?? [], $request)) {
            return response()->json(['message' => $message], 403);
        }

        $plainPassword = $validated['password'] ?? 'LGP25';
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($plainPassword),
            'status' => $validated['status'] ?? 'activo',
        ]);

        $user->syncRoles($validated['roles'] ?? []);
        $user->load('roles');

        return response()->json([
            'message' => 'Usuário registado com sucesso.',
            'generated_password' => empty($validated['password']) ? $plainPassword : null,
            'data' => $this->userPayload($user, $request),
        ], 201);
    }

    public function update(Request $request, User $user): JsonResponse
    {
        if ($message = $this->userProtectionMessage($user, $request)) {
            return response()->json(['message' => $message], 403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'status' => ['required', Rule::in(['activo', 'inactivo'])],
            'password' => ['nullable', 'string', 'min:6'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['exists:roles,name'],
        ]);

        if ($message = $this->roleAssignmentProtectionMessage($validated['roles'] ?? [], $request)) {
            return response()->json(['message' => $message], 403);
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'status' => $validated['status'],
        ]);

        if (! empty($validated['password'])) {
            $user->update(['password' => Hash::make($validated['password'])]);
        }

        $user->syncRoles($validated['roles'] ?? []);
        $user->load('roles');

        return response()->json([
            'message' => 'Usuário atualizado com sucesso.',
            'data' => $this->userPayload($user, $request),
        ]);
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        if ($message = $this->userProtectionMessage($user, $request)) {
            return response()->json(['message' => $message], 403);
        }

        if ($request->user()?->is($user)) {
            return response()->json(['message' => 'Não pode eliminar o seu próprio utilizador.'], 403);
        }

        $user->syncRoles([]);
        $user->delete();

        return response()->json(['message' => 'Usuário eliminado com sucesso.']);
    }

    private function userPayload(User $user, Request $request): array
    {
        $message = $this->userProtectionMessage($user, $request);

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'status' => $user->status,
            'roles' => $user->roles->pluck('name')->values(),
            'created_at' => optional($user->created_at)->format('d/m/Y H:i'),
            'updated_at' => optional($user->updated_at)->format('d/m/Y H:i'),
            'protected' => $message !== null,
            'protection_message' => $message,
        ];
    }

    private function userProtectionMessage(User $user, Request $request): ?string
    {
        if ($user->hasRole(User::ROLE_SUPER_ADMIN)) {
            return 'O utilizador SuperAdmin é protegido. Altere apenas o seu próprio perfil.';
        }

        if ($user->hasRole(User::ROLE_ADMIN) && ! $request->user()?->isSuperAdmin()) {
            return 'Apenas o SuperAdmin pode alterar ou eliminar um utilizador Admin.';
        }

        return null;
    }

    private function roleAssignmentProtectionMessage(array $roles, Request $request): ?string
    {
        if ($request->user()?->isSuperAdmin()) {
            return null;
        }

        if (in_array(User::ROLE_SUPER_ADMIN, $roles, true)) {
            return 'Apenas o SuperAdmin pode atribuir o papel SuperAdmin.';
        }

        if (in_array(User::ROLE_ADMIN, $roles, true)) {
            return 'Apenas o SuperAdmin pode atribuir o papel Admin.';
        }

        return null;
    }
}
