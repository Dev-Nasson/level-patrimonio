@extends('layouts.app')
@section('title', 'Registo de acessos')

@section('content')
    @component('components.breadcrumb')

        @slot('li_1') Segurança @endslot
        @slot('title') Registo de acessos @endslot

    @endcomponent

    <div class="card">

        <div class="card-body">

            <form method="GET" class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Utilizador</label>

                    <select name="user_id" class="form-select">
                        <option value="">Todos</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>

                </div>

                <div class="col-md-4">
                    <label class="form-label">Ação</label>

                    <select name="action" class="form-select">
                        <option value="">Todas</option>
                        @foreach (['page_view','login','logout'] as $action)
                            <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>{{ $action }}</option>
                        @endforeach
                    </select>

                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Filtrar</button>
                    <a href="{{ route('access-logs.index') }}" class="btn btn-light">Limpar</a>
                </div>

            </form>

            <div class="table-responsive">

                <table class="table table-nowrap align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>Data</th>
                            <th>Utilizador</th>
                            <th>Ação</th>
                            <th>IP</th>
                            <th>Dispositivo</th>
                            <th>Plataforma</th>
                            <th>Navegador</th>
                            <th>Rota</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($logs as $log)
                            <tr>
                                <td>{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                                <td>{{ $log->user->name ?? 'Sistema' }}</td>
                                <td>{{ $log->action }}</td>
                                <td>{{ $log->ip_address }}</td>
                                <td>{{ $log->device ?? '-' }}</td>
                                <td>{{ $log->platform ?? '-' }}</td>
                                <td>{{ $log->browser ?? '-' }}</td>
                                <td>
                                    <div>{{ $log->route_name ?? '-' }}</div>
                                    <small class="text-muted">{{ $log->path }}</small>
                                </td>
                            </tr>

                        @empty

                            <tr><td colspan="8" class="text-center text-muted">Nenhum registo encontrado.</td></tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- <div class="mt-3">{{ $logs->links() }}</div> --}}

        </div>
    </div>

@endsection

@section('script')
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/libs/list.js/list.min.js') }}"></script>

<!-- listjs init -->
{{-- <script src="{{ URL::asset('build/js/pages/listjs.init.js') }}"></script> --}}
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>

@endsection
