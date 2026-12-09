@extends('admin.layouts.app')

@section('title', 'Cadastrar funcionário | Controle de Chaves')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <p class="small text-uppercase text-danger fw-semibold mb-2">Área restrita</p>
            <h1 class="h3 mb-1">Cadastrar funcionário</h1>
            <p class="text-body-secondary mb-0">Consulte um cadastro pelo ID ou preencha os dados para cadastrar um novo funcionário.</p>
        </div>
        <a class="btn btn-outline-secondary" href="{{ route('admin.dashboard') }}#funcionarios">Voltar ao painel</a>
    </div>

    <section class="card border-0 shadow-sm admin-form-panel">
        <div class="card-header bg-white py-3">
            <h2 class="h5 mb-0">Dados do funcionário</h2>
        </div>
        <div class="card-body p-3 p-lg-4">
            <form id="form-funcionario" method="POST" action="{{ route('legacy.funcionarios.store') }}" enctype="multipart/form-data" data-lookup-url="{{ route('legacy.funcionarios.show') }}" data-edit-url-prefix="{{ url('/editar_funcionario') }}">
                @csrf

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label" for="id_funcionario">ID do funcionário</label>
                        <div class="input-group">
                            <input class="form-control" id="id_funcionario" name="id_funcionario" type="number" min="1" step="1" inputmode="numeric" autocomplete="off" aria-describedby="id-funcionario-ajuda">
                            <button class="btn btn-outline-primary" id="buscar-funcionario" type="button">Buscar</button>
                        </div>
                        <div class="form-text" id="id-funcionario-ajuda">Digite o ID para carregar os dados de um funcionário já cadastrado.</div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="nome">Nome</label>
                        <input class="form-control" id="nome" name="nome" maxlength="255" autocomplete="name" required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="email">E-mail</label>
                        <input class="form-control" id="email" name="email" type="email" maxlength="255" autocomplete="email" required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="senha">Senha</label>
                        <input class="form-control" id="senha" name="senha" type="password" minlength="8" autocomplete="new-password" required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="cpf">CPF</label>
                        <input class="form-control" id="cpf" name="cpf" maxlength="14" required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="data_de_nascimento">Data de nascimento</label>
                        <input class="form-control" id="data_de_nascimento" name="data_de_nascimento" type="date" required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="usuario">Usuário vinculado</label>
                        <select class="form-select" id="usuario" name="usuario" required>
                            <option value="">Selecione um usuário</option>
                            @foreach ($usuarios as $usuario)
                                <option value="{{ $usuario->id }}">{{ $usuario->nome }} — {{ $usuario->email }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="imagem">Imagem (opcional)</label>
                        <input class="form-control" id="imagem" name="imagem" type="file" accept="image/jpeg,image/png,image/webp">
                    </div>
                </div>

                <div class="alert d-none mt-3 mb-0" id="mensagem-funcionario" role="status" aria-live="polite"></div>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <button class="btn btn-primary" id="cadastrar" type="submit">Cadastrar funcionário</button>
                    <a class="btn btn-outline-secondary d-none" id="editar-funcionario" href="#">Editar cadastro encontrado</a>
                </div>
            </form>
        </div>
    </section>

    @vite('resources/js/cadastro_funcionario.js')
@endsection
