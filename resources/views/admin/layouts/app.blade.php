<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f9fa">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Administração | Controle de Chaves')</title>
    <link rel="icon" type="image/png" href="{{ asset('chave.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('painel.css') . '?v=' . filemtime(public_path('painel.css')) }}">
</head>
<body class="bg-body-tertiary">
    <div class="d-flex min-vh-100">
        <aside class="admin-sidebar offcanvas-lg offcanvas-start text-bg-dark flex-shrink-0" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarTitle">
            <div class="offcanvas-header d-lg-none border-bottom border-secondary">
                <h2 class="h6 mb-0" id="adminSidebarTitle">Administração</h2>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Fechar menu"></button>
            </div>
            <div class="d-flex flex-column gap-4 p-3 p-lg-4 min-vh-100">
                <a class="d-flex align-items-center gap-3 text-white text-decoration-none" href="{{ route('admin.dashboard') }}">
                    <span class="admin-brand-mark d-inline-flex align-items-center justify-content-center rounded bg-danger fw-bold">S</span>
                    <span class="fw-semibold lh-sm">Controle de Chaves<span class="d-block small fw-normal text-white-50">Área administrativa</span></span>
                </a>

                <div>
                    <div class="small text-uppercase text-white-50 fw-semibold mb-2">Administração</div>
                    <nav class="nav nav-pills flex-column gap-1" aria-label="Navegação administrativa">
                        <a class="nav-link active d-flex align-items-center gap-2" href="{{ route('admin.dashboard') }}#usuarios"><i class="bi bi-people" aria-hidden="true"></i><span>Usuários</span></a>
                        <a class="nav-link text-white d-flex align-items-center gap-2" href="{{ route('admin.dashboard') }}#funcionarios"><i class="bi bi-person-badge" aria-hidden="true"></i><span>Funcionários</span></a>
                        <a class="nav-link text-white d-flex align-items-center gap-2" href="{{ route('admin.dashboard') }}#chaves"><i class="bi bi-key" aria-hidden="true"></i><span>Chaves</span></a>
                        <a class="nav-link text-white d-flex align-items-center gap-2" href="{{ route('admin.dashboard') }}#emprestimos"><i class="bi bi-arrow-left-right" aria-hidden="true"></i><span>Empréstimos</span></a>
                        <a class="nav-link text-white d-flex align-items-center gap-2" href="{{ route('admin.dashboard') }}#historico"><i class="bi bi-clock-history" aria-hidden="true"></i><span>Histórico</span></a>
                    </nav>
                </div>

                <div class="mt-auto border-top border-secondary pt-3">
                    <div class="small text-white-50 mb-1">Sessão ativa</div>
                    <div class="fw-semibold text-truncate">{{ $admin->name }}</div>
                    <div class="small text-white-50 text-truncate">{{ $admin->email }}</div>
                </div>
            </div>
        </aside>

        <div class="admin-content flex-grow-1">
            <header class="navbar bg-white border-bottom px-3 px-lg-4 py-3">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Abrir menu">
                        <i class="bi bi-list fs-5" aria-hidden="true"></i>
                    </button>
                    <span class="fw-semibold">Painel administrativo</span>
                </div>
                <div class="d-flex align-items-center gap-2 gap-sm-3">
                    <span class="d-none d-md-inline text-body-secondary small">{{ $admin->name }}</span>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="btn btn-outline-danger btn-sm" type="submit">
                            <i class="bi bi-box-arrow-right me-1" aria-hidden="true"></i>
                            <span class="d-none d-sm-inline">Sair</span>
                        </button>
                    </form>
                </div>
            </header>

            <main class="container-fluid p-3 p-lg-4">
                @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2" aria-hidden="true"></i>
                        {{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <strong>Confira os campos informados.</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="{{ asset('jquery-3.7.1.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('painel.js') . '?v=' . filemtime(public_path('painel.js')) }}"></script>
    @vite('resources/js/cadastro_chave.js')
</body>
</html>
