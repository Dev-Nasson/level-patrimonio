@extends('layouts.app')

@php
    // Segurança extra (caso a rota não injete a variável)
    $hideSidebar = $hideSidebar ?? true;
@endphp

@section('title')
    Sem Permissão
@endsection

@section('content')

<div class="row justify-content-center">
    <div class="col-xxl-6 col-lg-8">
        <div class="card mt-4">
            <div class="card-body p-4">
                <div class="text-center">
                    <div class="avatar-xl mx-auto mb-3">
                        <div class="avatar-title bg-warning-subtle text-warning rounded-circle fs-1">
                            <i class="ri-lock-2-line"></i>
                        </div>
                    </div>

                    <h3 class="mb-2">Acesso bloqueado</h3>
                    <p class="text-muted mb-4">
                        A sua conta foi criada, mas <strong>ainda não tem permissões atribuídas</strong>.
                        <br>
                        Contacte o Administrador para atribuir um papel/permissões.
                    </p>

                    <div class="d-flex justify-content-center gap-2">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-danger">
                                <i class="ri-logout-box-r-line me-1"></i> Sair
                            </button>
                        </form>

                        <a href="{{ route('dashboard') }}" class="btn btn-light">
                            <i class="ri-home-8-line me-1"></i> Tentar novamente
                        </a>
                    </div>

                    <hr class="my-4">

                    <div class="alert alert-info mb-0 text-start">
                        <strong>Dica ao Administrador:</strong>
                        Vá em <em>Configurações → ACL</em> e atribua permissões a um papel (ex.: <strong>funcionario</strong>),
                        depois atribua o papel ao utilizador.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
