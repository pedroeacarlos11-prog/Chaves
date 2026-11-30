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
    background-image: url("{{ asset('storage/r.png') }}");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
}

.login-card {
    background-color: rgba(33, 37, 41, 0.92) !important;
    backdrop-filter: blur(5px);
}
</style>

    @extends('layout.principal')
    @vite('resources/js/cadastro_funcionario.js')

        
</head>
<body>
    
<h3 class="text-center text-white">Cadastro de Funcionario</h3>
<div class="row mt-3 justify-content-center d-flex text-white">

    <div class="col-6 row">
        <div class="mb-3 col-6"> 
            <label for="nome" class="form-label text-white">Nome</label>
            <input type="text" class="form-control form-control-sm" id="nome">
        </div>  
        
        <div class="mb-3 col-6">
            <label for="email" class="form-label text-white">Email</label>
            <input type="email" class="form-control form-control-sm " id="email">
        </div>

        <div class="mb-3 col-6">
            <label for="senha" class="form-label text-white">Senha</label>
            <input type="text" class="form-control form-control-sm" id="senha">
        </div>

        <div class="mb-3 col-6">
            <label for="cpf" class="form-label text-white">CPF</label>
            <input type="text" class="form-control form-control-sm" id="cpf">
        </div>

        <div class="mb-3 col-6">
            <label for="data de nascimento" class="form-label text-white">Data de Nascimento</label>
            <input type="date" class="form-control form-control-sm" id="data_de_nascimento">
        </div>

        <div class="mb-3 col-6">
            <label for="usuario" class="form-label text-white">Usuario</label>
            <select class="form-select form-select-sm " id="usuario" name="usuario">
                @foreach ($usuarios as $u)
                    <option value="{{ $u['id'] }}">{{ $u['nome'] }}</option>
                @endforeach
            </select>

            <div class="mb-3 col-6">
                <label for="imagem" class="form-label">Imagem</label>
                <input type="file" class="form-control form-control-sm" id="imagem" name="imagem">
            </div>
            
            <button type="button" class="btn btn-primary btn-sm mt-2" id="cadastrar">Cadastrar</button>

    </div>
</div>
    
</body>
</html>
