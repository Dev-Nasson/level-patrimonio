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
        $roles = Role::orderBy('name')->get();

        if ($request->expectsJson()) {
            $usuarios = User::with('roles')
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function (User $u) {
                    return [
                        'id' => $u->id,
                        'name' => $u->name,
                        'email' => $u->email,
                        'status' => $u->status,
                        'roles' => $u->roles->pluck('name')->values(),
                        'created_at' => optional($u->created_at)->format('d/m/Y H:i'),
                        'updated_at' => optional($u->updated_at)->format('d/m/Y H:i'),
                    ];
                });

            return response()->json([
                'usuarios' => $usuarios,
            ]);
        }

        // View no padrão dos outros cadastros (List.js + modal + script separado)
        return view('pages.usuario.index', compact('roles'));
    }

    /**
     * Detalhes do usuário (usado para ver/editar via modal).
     * GET /usuarios/{user}
     */
    public function show(User $user): JsonResponse
    {
        $user->load('roles');

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'status' => $user->status,
            'roles' => $user->roles->pluck('name')->values(),
            'created_at' => optional($user->created_at)->format('d/m/Y H:i'),
            'updated_at' => optional($user->updated_at)->format('d/m/Y H:i'),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:6'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['exists:roles,name'],
        ]);

        // Segurança: só um admin pode atribuir o papel admin a alguém
        if (in_array('admin', $validated['roles'] ?? [], true) && !auth()->user()?->hasRole('admin')) {
            return response()->json([
                'message' => 'Apenas o Administrador pode atribuir o papel admin.'
            ], 403);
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
            'generated_password' => $validated['password'] ? null : $plainPassword,
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'status' => $user->status,
                'roles' => $user->roles->pluck('name')->values(),
            ],
        ], 201);
    }

    public function update(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'status' => ['required', Rule::in(['activo', 'inactivo'])],
            'password' => ['nullable', 'string', 'min:6'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['exists:roles,name'],
        ]);

        // Segurança: só um admin pode atribuir o papel admin a alguém
        if (in_array('admin', $validated['roles'] ?? [], true) && !auth()->user()?->hasRole('admin')) {
            return response()->json([
                'message' => 'Apenas o Administrador pode atribuir o papel admin.'
            ], 403);
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'status' => $validated['status'],
        ]);

        if (!empty($validated['password'])) {
            $user->update([
                'password' => Hash::make($validated['password']),
            ]);
        }

        $user->syncRoles($validated['roles'] ?? []);
        $user->load('roles');

        return response()->json([
            'message' => 'Usuário atualizado com sucesso.',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'status' => $user->status,
                'roles' => $user->roles->pluck('name')->values(),
            ],
        ]);
    }

    public function destroy(User $user): JsonResponse
    {
        // 1) Segurança: impedir apagar admin
        if ($user->hasRole('admin')) {
            return response()->json([
                'message' => 'Não é permitido eliminar um utilizador administrador.'
            ], 403);
        }

        // 2) Segurança: impedir auto-eliminação
        if (auth()->id() === $user->id) {
            return response()->json([
                'message' => 'Não pode eliminar o seu próprio utilizador.'
            ], 403);
        }

        try {
            $user->syncRoles([]);
            $user->delete();

            return response()->json([
                'message' => 'Usuário eliminado com sucesso.'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Erro ao eliminar usuário.'
            ], 500);
        }
    }
}
