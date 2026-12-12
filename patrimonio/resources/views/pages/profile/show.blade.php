@extends('layouts.app')
@section('title', 'O meu perfil')

@section('css')

    <style>
        .profile-hero { background: linear-gradient(135deg, #1f2c3e, #35597f); border-radius: 18px; color: #fff; }
        .profile-avatar { width: 82px; height: 82px; display: grid; place-items: center; border-radius: 50%; background: rgba(255,255,255,.16); border: 3px solid rgba(255,255,255,.35); font-size: 1.65rem; font-weight: 700; }
        .profile-stat { border: 1px solid #e9edf3; border-radius: 14px; padding: 1rem; height: 100%; background: #fff; }
        .profile-stat-label { color: #7a8492; font-size: .78rem; text-transform: uppercase; letter-spacing: .04em; }
        .permission-module { border: 1px solid #e9edf3; border-radius: 12px; padding: .85rem; height: 100%; }
    </style>

@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('li_1') Conta @endslot
        @slot('title') O meu perfil @endslot
    @endcomponent

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="profile-hero p-4 p-lg-5 mb-4">
        <div class="d-flex flex-column flex-md-row align-items-md-center gap-4">
            <div class="profile-avatar">{{ $user->initials() }}</div>
            <div class="flex-grow-1">
                <div class="text-white-50 mb-1">Conta autenticada</div>
                <h2 class="text-white mb-1">{{ $user->name }}</h2>
                <div class="text-white-50">{{ $user->email }}</div>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    @forelse ($user->roles as $role)
                        <span class="badge bg-light text-dark px-3 py-2">
                            {{ $role->name === 'superadmin' ? 'SuperAdmin' : ucfirst($role->name) }}
                        </span>
                    @empty
                        <span class="badge bg-warning text-dark">Sem papel atribuído</span>
                    @endforelse
                </div>
            </div>
            <span class="badge {{ $user->status === 'activo' ? 'bg-success' : 'bg-danger' }} fs-6 px-3 py-2">
                {{ $user->status === 'activo' ? 'Activo' : 'Inativo' }}
            </span>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="profile-stat">
                <div class="profile-stat-label">Membro desde</div>
                <div class="fw-semibold mt-1">{{ optional($user->created_at)->format('d/m/Y H:i') ?: '-' }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="profile-stat">
                <div class="profile-stat-label">Última actualização</div>
                <div class="fw-semibold mt-1">{{ optional($user->updated_at)->format('d/m/Y H:i') ?: '-' }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="profile-stat">
                <div class="profile-stat-label">Permissões efectivas</div>
                <div class="fw-semibold mt-1">{{ $user->getAllPermissions()->count() }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-1">Dados pessoais e segurança</h5>
                    <p class="text-muted mb-0">Actualize os seus dados de acesso.</p>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.update') }}" class="needs-validation" novalidate>
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nome</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nova senha</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" minlength="6" autocomplete="new-password">
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Confirmar nova senha</label>
                                <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
                            </div>
                        </div>
                        <div class="mt-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary px-4">Guardar alterações</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-1">Resumo de acessos</h5>
                    <p class="text-muted mb-0">Módulos e acções autorizadas pelo ACL.</p>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @forelse ($permissionsByModule as $module => $permissions)
                            <div class="col-md-6 col-xl-12">
                                <div class="permission-module">
                                    <div class="fw-semibold text-capitalize mb-2">{{ $module }}</div>
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach ($permissions as $permission)
                                            <span class="badge bg-primary-subtle text-primary">{{ str($permission->name)->after('.') }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-warning mb-0">Ainda não existem permissões atribuídas à sua conta.</div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/libs/list.js/list.min.js') }}"></script>
<!-- listjs init -->
<script src="{{ URL::asset('build/js/app.js') }}"></script>
@endsection

