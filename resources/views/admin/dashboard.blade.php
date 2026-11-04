@extends('admin.layouts.app')

@section('title', 'Visão geral | Administração')

@section('content')
    <div class="mb-4">
        <p class="small text-uppercase text-danger fw-semibold mb-2">Visão geral</p>
        <h1 class="h3 mb-2">Olá, {{ $admin->name }}</h1>
        <p class="text-body-secondary mb-0">Acompanhe um resumo do sistema e da sua conta administrativa.</p>
    </div>

    <div class="row g-3 g-xl-4">
        <div class="col-12 col-md-4">
            <article class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3 p-4">
                    <span class="admin-stat-icon rounded-3 bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center">
                        <i class="bi bi-people fs-4" aria-hidden="true"></i>
                    </span>
                    <div>
                        <div class="text-body-secondary small">Funcionários cadastrados</div>
                        <div class="fs-3 fw-semibold">{{ number_format($statistics['employees'], 0, ',', '.') }}</div>
                    </div>
                </div>
            </article>
        </div>
        <div class="col-12 col-md-4">
            <article class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3 p-4">
                    <span class="admin-stat-icon rounded-3 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center">
                        <i class="bi bi-key fs-4" aria-hidden="true"></i>
                    </span>
                    <div>
                        <div class="text-body-secondary small">Chaves cadastradas</div>
                        <div class="fs-3 fw-semibold">{{ number_format($statistics['keys'], 0, ',', '.') }}</div>
                    </div>
                </div>
            </article>
        </div>
        <div class="col-12 col-md-4">
            <article class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3 p-4">
                    <span class="admin-stat-icon rounded-3 bg-warning-subtle text-warning-emphasis d-inline-flex align-items-center justify-content-center">
                        <i class="bi bi-clipboard-check fs-4" aria-hidden="true"></i>
                    </span>
                    <div>
                        <div class="text-body-secondary small">Empréstimos registrados</div>
                        <div class="fs-3 fw-semibold">{{ number_format($statistics['loans'], 0, ',', '.') }}</div>
                    </div>
                </div>
            </article>
        </div>
    </div>

    <div class="row g-3 g-xl-4 mt-1">
        <div class="col-12 col-lg-7">
            <section class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h2 class="h5 mb-2">Sessão administrativa ativa</h2>
                    <p class="text-body-secondary mb-0">Você entrou em uma área protegida para administradores. Encerre a sessão ao terminar de usar este dispositivo.</p>
                </div>
            </section>
        </div>
        <div class="col-12 col-lg-5">
            <section class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Sua conta</h2>
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-body-secondary fw-normal">Nome</dt>
                        <dd class="col-sm-8">{{ $admin->name }}</dd>
                        <dt class="col-sm-4 text-body-secondary fw-normal">E-mail</dt>
                        <dd class="col-sm-8 text-break">{{ $admin->email }}</dd>
                        <dt class="col-sm-4 text-body-secondary fw-normal">Desde</dt>
                        <dd class="col-sm-8 mb-0">{{ $admin->created_at?->format('d/m/Y') ?? '—' }}</dd>
                    </dl>
                </div>
            </section>
        </div>
    </div>
@endsection
