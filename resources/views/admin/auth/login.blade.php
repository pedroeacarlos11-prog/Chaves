<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="theme-color" content="#212529">
    <title>Login do administrador | Controle de Chaves</title>
    <link rel="icon" type="image/png" href="{{ asset('storage/login_vermelho.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>

    <style>
        body {
            min-height: 100vh;
            background-image: url("{{ asset('storage/sesi_vermelho.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .login-card {
            --bs-primary: #e30613;
            --bs-primary-rgb: 227, 6, 19;
            background-color: rgba(33, 37, 41, 0.92);
            backdrop-filter: blur(5px);
        }

        .container > .row.justify-content-center.align-items-center.min-vh-100 {
            padding-top: clamp(8rem, 22vh, 12rem) !important;
        }

        .login-card .form-control:focus {
            border-color: #e30613;
            box-shadow: 0 0 0 0.25rem rgba(227, 6, 19, 0.25);
        }

        .login-card .btn-primary {
            --bs-btn-bg: #e30613;
            --bs-btn-border-color: #e30613;
            --bs-btn-hover-bg: #bd0712;
            --bs-btn-hover-border-color: #b00610;
            --bs-btn-focus-shadow-rgb: 227, 6, 19;
            --bs-btn-active-bg: #a80610;
            --bs-btn-active-border-color: #9b050e;
            --bs-btn-disabled-bg: #e30613;
            --bs-btn-disabled-border-color: #e30613;
        }
    </style>
</head>

<body>
    <main class="container">
        <div class="row justify-content-center align-items-center min-vh-100 py-4">
            <div class="col-12 col-md-6 col-lg-4 rounded border border-primary p-4 shadow login-card">
                <h1 class="h3 mt-3 mb-2 text-center text-primary">Login do administrador</h1>
                <p class="mb-4 text-center text-light">Acesso restrito à equipe administrativa.</p>

                @if (session('status'))
                    <div class="alert alert-success" role="status">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        Confira o e-mail e a senha informados.
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label text-light">E-mail</label>
                        <div class="d-flex align-items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor"
                                class="bi bi-envelope text-light flex-shrink-0" viewBox="0 0 16 16" aria-hidden="true">
                                <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z" />
                            </svg>
                            <input type="email" class="form-control bg-black text-light border-primary @error('email') is-invalid @enderror"
                                id="email" name="email" value="{{ old('email') }}" autocomplete="username"
                                maxlength="255" aria-describedby="emailHelp" required autofocus>
                        </div>
                        <div id="emailHelp" class="form-text text-light">Informe o e-mail da sua conta administradora.</div>
                    </div>

                    <div class="mb-4">
                        <label for="senha" class="form-label text-light">Senha</label>
                        <div class="d-flex align-items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor"
                                class="bi bi-key text-light flex-shrink-0" viewBox="0 0 16 16" aria-hidden="true">
                                <path d="M0 8a4 4 0 0 1 7.465-2H14a.5.5 0 0 1 .354.146l1.5 1.5a.5.5 0 0 1 0 .708l-1.5 1.5a.5.5 0 0 1-.708 0L13 9.207l-.646.647a.5.5 0 0 1-.708 0L11 9.207l-.646.647a.5.5 0 0 1-.708 0L9 9.207l-.646.647A.5.5 0 0 1 8 10h-.535A4 4 0 0 1 0 8m4-3a3 3 0 1 0 2.712 4.285A.5.5 0 0 1 7.163 9h.63l.853-.854a.5.5 0 0 1 .708 0l.646.647.646-.647a.5.5 0 0 1 .708 0l.646.647.646-.647a.5.5 0 0 1 .708 0l.646.647.793-.793-1-1h-6.63a.5.5 0 0 1-.451-.285A3 3 0 0 0 4 5" />
                                <path d="M4 8a1 1 0 1 1-2 0 1 1 0 0 1 2 0" />
                            </svg>
                            <input type="password" class="form-control bg-black text-light border-primary @error('password') is-invalid @enderror"
                                id="senha" name="password" autocomplete="current-password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Entrar</button>
                </form>

                <p class="mt-4 mb-0 text-center">
                    <a class="btn btn-primary w-100" href="{{ route('login') }}">Ir para o login de usuário</a>
                </p>
            </div>
        </div>
    </main>
</body>

</html>
