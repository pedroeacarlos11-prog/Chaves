@extends('admin.layouts.guest')

@section('title', 'Entrar como administrador | Controle de Chaves')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4 p-md-5">
            <div class="mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger p-3 mb-3" aria-hidden="true">
                    <i class="bi bi-shield-lock fs-4"></i>
                </div>
                <h1 class="h3 mb-2">Acesso administrativo</h1>
                <p class="text-body-secondary mb-0">Entre com as credenciais da sua conta administradora.</p>
            </div>

            @if (session('status'))
                <div class="alert alert-success" role="status">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">Confira o e-mail e a senha informados.</div>
            @endif

            <form method="POST" action="{{ route('admin.login.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="email">E-mail</label>
                    <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" maxlength="255" required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password">Senha</label>
                    <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" autocomplete="current-password" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button class="btn btn-danger w-100" type="submit">
                    <i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i>
                    Entrar
                </button>
            </form>

            <p class="text-center text-body-secondary small mt-4 mb-0">
                Acesso restrito a administradores.
                <a href="{{ route('login') }}">Ir para o login do sistema</a>
            </p>
        </div>
    </div>
@endsection
