<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
    <link rel="icon" type="image/png" href="{{ asset('storage/login_vermelho.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"
        integrity="sha512-3j3VU6WC5rPQB4Ld1jnLV7Kd5xr+cq9avvhwqzbH/taCRNURoeEpoPBK9pDyeukwSxwRPJ8fDgvYXd6SkaZ2TA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<style>
   body {
    min-height: 100vh;
    background-image: url("{{ asset('storage/sesi_vermelho.png') }}");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
}

.container > .row.justify-content-center.align-items-center.min-vh-100 {
    padding-top: clamp(8rem, 22vh, 12rem) !important;
}

.login-card {
    --bs-primary: #e30613;
    --bs-primary-rgb: 227, 6, 19;
    background-color: rgba(33, 37, 41, 0.92) !important;
    backdrop-filter: blur(5px);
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

.login-card .btn-outline-primary {
    --bs-btn-color: #e30613;
    --bs-btn-border-color: #e30613;
    --bs-btn-hover-color: #fff;
    --bs-btn-hover-bg: #bd0712;
    --bs-btn-hover-border-color: #b00610;
    --bs-btn-focus-shadow-rgb: 227, 6, 19;
    --bs-btn-active-color: #fff;
    --bs-btn-active-bg: #a80610;
    --bs-btn-active-border-color: #9b050e;
    --bs-btn-disabled-color: #e30613;
    --bs-btn-disabled-border-color: #e30613;
}

.login-card .btn-outline-light {
    --bs-btn-color: #d5d8dc;
    --bs-btn-border-color: #6c757d;
    --bs-btn-hover-color: #212529;
    --bs-btn-hover-bg: #adb5bd;
    --bs-btn-hover-border-color: #adb5bd;
    --bs-btn-focus-shadow-rgb: 173, 181, 189;
    --bs-btn-active-color: #212529;
    --bs-btn-active-bg: #adb5bd;
    --bs-btn-active-border-color: #adb5bd;
}
</style>

        @vite('resources/js/login.js')

        
        
</head>



<body>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-12 col-md-6 col-lg-4 rounded border border-primary p-4 shadow login-card">
                 <h3 class="mt-3 mb-4 text-center text-primary">Login</h3>
            @if (session('status'))
                <div class="alert alert-success" role="status">{{ session('status') }}</div>
            @endif
            <form id="login-form" data-login-url="{{ url('/api/login') }}" data-home-url="{{ route('inicio') }}">
            <div class="mb-3">
                <label for="email" class="form-label text-light">Email </label>
                <svg xmlns="http://www.w3.org/2000/svg" style="font-size: 2rem; color: rgb(238, 241, 246);" width="16" height="16" fill="currentColor" class="bi bi-envelope" viewBox="0 0 16 16">
                    <path  d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z"/>
                </svg>
                <input type="email" class="form-control bg-black text-light border-primary" id="email" autocomplete="email" aria-describedby="emailHelp" required>
                <div id="emailHelp" class="form-label text-light">Informe seu Email cadastrado.</div>
            </div>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label text-light">Senha</label>
                <svg xmlns="http://www.w3.org/2000/svg" style="font-size: 2rem; color: rgb(238, 241, 246);"width="16" height="16" fill="currentColor" class="bi bi-key" viewBox="0 0 16 16">
                <path d="M0 8a4 4 0 0 1 7.465-2H14a.5.5 0 0 1 .354.146l1.5 1.5a.5.5 0 0 1 0 .708l-1.5 1.5a.5.5 0 0 1-.708 0L13 9.207l-.646.647a.5.5 0 0 1-.708 0L11 9.207l-.646.647a.5.5 0 0 1-.708 0L9 9.207l-.646.647A.5.5 0 0 1 8 10h-.535A4 4 0 0 1 0 8m4-3a3 3 0 1 0 2.712 4.285A.5.5 0 0 1 7.163 9h.63l.853-.854a.5.5 0 0 1 .708 0l.646.647.646-.647a.5.5 0 0 1 .708 0l.646.647.646-.647a.5.5 0 0 1 .708 0l.646.647.793-.793-1-1h-6.63a.5.5 0 0 1-.451-.285A3 3 0 0 0 4 5"/>
                <path d="M4 8a1 1 0 1 1-2 0 1 1 0 0 1 2 0"/>
                </svg>
                <input type="password" class="form-control bg-black text-light border-primary" id="senha" autocomplete="current-password" aria-describedby="senhaHelp" required>
            </div>

            <button type="button" class="btn btn-primary w-100" id="entrar">Entrar</button>
            </form>

            <a class="btn btn-outline-primary w-100 mt-2" href="{{ route('usuario.register') }}">Criar conta</a>
            <a class="btn btn-outline-light w-100 mt-2" href="{{ route('admin.login') }}">Login do administrador</a>

            </div>
        </div>

        
    </div>

</body>

</html>

