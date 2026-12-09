<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    
<style>
    body {
        background-color: #b30016 !important;
        min-height: 100vh;
    }

    .card {
        background-color: #212529;
        border: 1px solid #ff2638 !important;
        border-radius: 12px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.35) !important;
    }

    .card h1,
    .card label,
    .card p {
        color: #ffffff;
    }

    .form-control {
        background-color: #111111;
        color: #ffffff;
        border: 1px solid #ff2638;
    }

    .form-control:focus {
        background-color: #111111;
        color: #ffffff;
        border-color: #ff2638;
        box-shadow: 0 0 0 0.2rem rgba(255, 38, 56, 0.25);
    }

    .form-control::file-selector-button {
        background-color: #343a40;
        color: white;
    }

    .btn-primary {
        background-color: #e60020 !important;
        border-color: #e60020 !important;
        color: white !important;
    }

    .btn-primary:hover {
        background-color: #b80019 !important;
        border-color: #b80019 !important;
    }

    a {
        color: #ff5260;
    }

    a:hover {
        color: #ffffff;
    }
</style>

</head>

<body>
    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
        <div class="row justify-content-center w-100">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <h1 class="h3 text-center mb-4">Cadastro de Usuário</h1>

                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">Revise os campos destacados e tente novamente.</div>
                        @endif

                        <form method="POST" action="{{ route('cadastro_usuario') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3 col-6">
                                <label for="nome" class="form-label">Nome</label>
                                <input type="text"0 class="form-control @error('nome') is-invalid @enderror" id="nome"
                                    name="nome" value="{{ old('nome') }}" maxlength="255" autocomplete="name" required>
                                @error('nome')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3 col-6">
                                <label for="email" class="form-label">E-mail</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                    name="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3 col-6">
                                <label for="senha" class="form-label">Senha</label>
                                <input type="password" class="form-control @error('senha') is-invalid @enderror" id="senha"
                                    name="senha" autocomplete="new-password" required>
                                @error('senha')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3 col-6">
                                <label for="confirmar_senha" class="form-label">Confirmar senha</label>
                                <input type="password" class="form-control" id="confirmar_senha" name="confirmar_senha"
                                    autocomplete="new-password" required>
                            </div>

                            <div class="mb-3 col-6">
                                <label for="cpf" class="form-label">CPF</label>
                                <input type="text" class="form-control @error('cpf') is-invalid @enderror" id="cpf"
                                    name="cpf" value="{{ old('cpf') }}" maxlength="14" autocomplete="off" required>
                                @error('cpf')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="data_nascimento" class="form-label">Data de nascimento</label>
                                <input type="date" class="form-control @error('data_nascimento') is-invalid @enderror"
                                    id="data_nascimento" name="data_nascimento" value="{{ old('data_nascimento') }}"
                                    required>
                                @error('data_nascimento')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="imagem" class="form-label">Imagem (opcional)</label>
                                <input type="file" class="form-control @error('imagem') is-invalid @enderror" id="imagem"
                                    name="imagem" accept="image/jpeg,image/png,image/webp">
                                @error('imagem')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Cadastrar Usuário</button>
                        </form>

                        <p class="text-center mt-4 mb-0">
                            Já tem uma conta? <a href="{{ route('login') }}">Voltar ao login</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>

</html>

