@extends('admin.layouts.app')

@section('title', 'Painel administrativo | Controle de Chaves')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <p class="small text-uppercase text-danger fw-semibold mb-2">Área restrita</p>
            <h1 class="h3 mb-1">Olá, {{ $admin->name }}</h1>
            <p class="text-body-secondary mb-0">Consulte e edite os cadastros e o histórico do sistema.</p>
        </div>
        <a class="btn btn-outline-primary" href="{{ route('admin.cadastro_funcionario') }}">
            <i class="bi bi-person-plus me-2" aria-hidden="true"></i>Cadastrar funcionário
        </a>
    </div>

    <section class="row g-3 mb-4" aria-label="Resumo do sistema">
        <div class="col-6 col-xl"><article class="card border-0 shadow-sm h-100"><div class="card-body"><div class="small text-body-secondary">Usuários</div><div class="fs-3 fw-semibold">{{ number_format($statistics['users'], 0, ',', '.') }}</div></div></article></div>
        <div class="col-6 col-xl"><article class="card border-0 shadow-sm h-100"><div class="card-body"><div class="small text-body-secondary">Funcionários</div><div class="fs-3 fw-semibold">{{ number_format($statistics['employees'], 0, ',', '.') }}</div></div></article></div>
        <div class="col-6 col-xl"><article class="card border-0 shadow-sm h-100"><div class="card-body"><div class="small text-body-secondary">Chaves</div><div class="fs-3 fw-semibold">{{ number_format($statistics['keys'], 0, ',', '.') }}</div></div></article></div>
        <div class="col-6 col-xl"><article class="card border-0 shadow-sm h-100"><div class="card-body"><div class="small text-body-secondary">Empréstimos</div><div class="fs-3 fw-semibold">{{ number_format($statistics['loans'], 0, ',', '.') }}</div></div></article></div>
        <div class="col-6 col-xl"><article class="card border-0 shadow-sm h-100"><div class="card-body"><div class="small text-body-secondary">Eventos no histórico</div><div class="fs-3 fw-semibold">{{ number_format($statistics['loanLogs'], 0, ',', '.') }}</div></div></article></div>
    </section>

    <section id="usuarios" class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3"><h2 class="h5 mb-0">Usuários cadastrados</h2><p class="small text-body-secondary mb-0 mt-1">Dados pessoais visíveis somente nesta área administrativa.</p></div>
        <div class="card-body">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 justify-content-center">
                @forelse ($usuarios as $usuario)
                    <div class="col d-flex justify-content-center">
                        <article class="card h-100 w-100" style="max-width: 320px">
                            @if ($usuario->imagem)
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($usuario->imagem) }}" alt="Imagem de {{ $usuario->nome }}" class="card-img-top object-fit-cover" style="height: 180px">
                            @else
                                <div class="card-img-top bg-body-secondary d-flex align-items-center justify-content-center text-body-secondary" style="height: 180px">Sem imagem</div>
                            @endif

                            <div class="card-body">
                                <h3 class="card-title h5">{{ $usuario->nome }}</h3>
                                <dl class="row small mb-3">
                                    <dt class="col-5">ID</dt><dd class="col-7">{{ $usuario->id }}</dd>
                                    <dt class="col-5">E-mail</dt><dd class="col-7 text-break">{{ $usuario->email }}</dd>
                                    <dt class="col-5">CPF</dt><dd class="col-7">{{ $usuario->cpf }}</dd>
                                    <dt class="col-5">Nascimento</dt><dd class="col-7">{{ $usuario->data_nascimento ? \Illuminate\Support\Carbon::parse($usuario->data_nascimento)->format('d/m/Y') : '—' }}</dd>
                                    <dt class="col-5">Cadastro</dt><dd class="col-7 mb-0">{{ $usuario->created_at?->format('d/m/Y') ?? '—' }}</dd>
                                </dl>

                                <details>
                                    <summary class="btn btn-outline-primary btn-sm w-100">Editar</summary>
                                    <form class="border rounded p-3 mt-2" method="POST" action="{{ route('admin.usuarios.update', $usuario) }}" enctype="multipart/form-data">
                                        @csrf @method('PUT')
                                        <label class="form-label" for="usuario-nome-{{ $usuario->id }}">Nome</label><input class="form-control form-control-sm mb-2" id="usuario-nome-{{ $usuario->id }}" name="nome" value="{{ $usuario->nome }}" required>
                                        <label class="form-label" for="usuario-email-{{ $usuario->id }}">E-mail</label><input class="form-control form-control-sm mb-2" id="usuario-email-{{ $usuario->id }}" name="email" type="email" value="{{ $usuario->email }}" required>
                                        <label class="form-label" for="usuario-cpf-{{ $usuario->id }}">CPF</label><input class="form-control form-control-sm mb-2" id="usuario-cpf-{{ $usuario->id }}" name="cpf" value="{{ $usuario->cpf }}" maxlength="14" required>
                                        <label class="form-label" for="usuario-nascimento-{{ $usuario->id }}">Data de nascimento</label><input class="form-control form-control-sm mb-2" id="usuario-nascimento-{{ $usuario->id }}" name="data_nascimento" type="date" value="{{ $usuario->data_nascimento }}" required>
                                        <label class="form-label" for="usuario-imagem-{{ $usuario->id }}">Nova foto (opcional)</label><input class="form-control form-control-sm mb-3" id="usuario-imagem-{{ $usuario->id }}" name="imagem" type="file" accept="image/jpeg,image/png,image/webp">
                                        <button class="btn btn-primary btn-sm" type="submit">Salvar altera&ccedil;&otilde;es</button>
                                    </form>
                                </details>

                                <form class="mt-2" method="POST" action="{{ route('legacy.usuarios.destroy') }}">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="id" value="{{ $usuario->id }}">
                                    <button class="btn btn-outline-danger btn-sm w-100" type="submit">Excluir</button>
                                </form>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12 text-center text-body-secondary py-4">Nenhum usu&aacute;rio cadastrado.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="funcionarios" class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div><h2 class="h5 mb-0">Funcionários</h2><p class="small text-body-secondary mb-0 mt-1">Edite os dados ou remova cadastros sem empréstimos vinculados.</p></div>
            <details><summary class="btn btn-sm btn-primary">Novo funcionário</summary>
                <form class="border rounded bg-white p-3 mt-2" method="POST" action="{{ route('admin.funcionarios.store') }}" enctype="multipart/form-data" data-ajax-form>
                    @csrf
                    <div class="row g-2">
                        <div class="col-md-6"><label class="form-label" for="novo-funcionario-nome">Nome</label><input class="form-control" id="novo-funcionario-nome" name="nome" required></div>
                        <div class="col-md-6"><label class="form-label" for="novo-funcionario-email">E-mail</label><input class="form-control" id="novo-funcionario-email" name="email" type="email" required></div>
                        <div class="col-md-6"><label class="form-label" for="novo-funcionario-cargo">Cargo</label><input class="form-control" id="novo-funcionario-cargo" name="cargo"></div>
                        <div class="col-md-6"><label class="form-label" for="novo-funcionario-senha">Senha inicial</label><input class="form-control" id="novo-funcionario-senha" name="senha" type="password" minlength="8" required></div>
                        <div class="col-md-4"><label class="form-label" for="novo-funcionario-cpf">CPF</label><input class="form-control" id="novo-funcionario-cpf" name="cpf" maxlength="14" required></div>
                        <div class="col-md-4"><label class="form-label" for="novo-funcionario-nascimento">Nascimento</label><input class="form-control" id="novo-funcionario-nascimento" name="data_de_nascimento" type="date" required></div>
                        <div class="col-md-4"><label class="form-label" for="novo-funcionario-usuario">Usuário vinculado</label><select class="form-select" id="novo-funcionario-usuario" name="usuario" required><option value="">Selecione</option>@foreach ($usuarios as $usuario)<option value="{{ $usuario->id }}">{{ $usuario->nome }}</option>@endforeach</select></div>
                        <div class="col-12"><label class="form-label" for="novo-funcionario-imagem">Imagem (opcional)</label><input class="form-control mb-3" id="novo-funcionario-imagem" name="imagem" type="file" accept="image/jpeg,image/png,image/webp"></div>
                        <div class="col-12"><button class="btn btn-primary" type="submit">Cadastrar funcionário</button></div>
                    </div>
                </form>
            </details>
        </div>
        <div class="card-body">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 justify-content-center">
                @forelse ($funcionarios as $funcionario)
                    <div class="col d-flex justify-content-center">
                        <article class="card h-100 w-100" style="max-width: 320px">
                            @if ($funcionario->imagem)
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($funcionario->imagem) }}" alt="Imagem de {{ $funcionario->nome }}" class="card-img-top object-fit-cover" style="height: 180px">
                            @else
                                <div class="card-img-top bg-body-secondary d-flex align-items-center justify-content-center text-body-secondary" style="height: 180px">Sem imagem</div>
                            @endif

                            <div class="card-body">
                                <h3 class="card-title h5">{{ $funcionario->nome }}</h3>
                                <dl class="row small mb-3">
                                    <dt class="col-5">ID</dt><dd class="col-7">{{ $funcionario->id }}</dd>
                                    <dt class="col-5">E-mail</dt><dd class="col-7 text-break">{{ $funcionario->email }}</dd>
                                    <dt class="col-5">Cargo</dt><dd class="col-7">{{ $funcionario->cargo ?: '—' }}</dd>
                                    <dt class="col-5">CPF</dt><dd class="col-7">{{ $funcionario->cpf ?: '—' }}</dd>
                                    <dt class="col-5">Nascimento</dt><dd class="col-7">{{ $funcionario->data_de_nascimento ? \Illuminate\Support\Carbon::parse($funcionario->data_de_nascimento)->format('d/m/Y') : '—' }}</dd>
                                    <dt class="col-5">Usu&aacute;rio</dt><dd class="col-7 mb-0">{{ $usuarios->firstWhere('id', $funcionario->usuario)?->nome ?? '—' }}</dd>
                                </dl>

                                <details class="mb-2">
                                    <summary class="btn btn-outline-primary btn-sm w-100">Editar</summary>
                                    <form class="border rounded p-3 mt-2 text-start" method="POST" action="{{ route('admin.funcionarios.update', $funcionario) }}" enctype="multipart/form-data" data-ajax-form>
                                        @csrf @method('PUT')
                                        <label class="form-label" for="funcionario-nome-{{ $funcionario->id }}">Nome</label><input class="form-control form-control-sm mb-2" id="funcionario-nome-{{ $funcionario->id }}" name="nome" value="{{ $funcionario->nome }}" required>
                                        <label class="form-label" for="funcionario-email-{{ $funcionario->id }}">E-mail</label><input class="form-control form-control-sm mb-2" id="funcionario-email-{{ $funcionario->id }}" name="email" type="email" value="{{ $funcionario->email }}" required>
                                        <label class="form-label" for="funcionario-cargo-{{ $funcionario->id }}">Cargo</label><input class="form-control form-control-sm mb-2" id="funcionario-cargo-{{ $funcionario->id }}" name="cargo" value="{{ $funcionario->cargo }}">
                                        <label class="form-label" for="funcionario-cpf-{{ $funcionario->id }}">CPF</label><input class="form-control form-control-sm mb-2" id="funcionario-cpf-{{ $funcionario->id }}" name="cpf" value="{{ $funcionario->cpf }}" maxlength="14">
                                        <label class="form-label" for="funcionario-nascimento-{{ $funcionario->id }}">Nascimento</label><input class="form-control form-control-sm mb-2" id="funcionario-nascimento-{{ $funcionario->id }}" name="data_de_nascimento" type="date" value="{{ $funcionario->data_de_nascimento }}">
                                        <label class="form-label" for="funcionario-usuario-{{ $funcionario->id }}">Usu&aacute;rio vinculado</label><select class="form-select form-select-sm mb-3" id="funcionario-usuario-{{ $funcionario->id }}" name="usuario"><option value="">Sem v&iacute;nculo</option>@foreach ($usuarios as $usuario)<option value="{{ $usuario->id }}" @selected($funcionario->usuario == $usuario->id)>{{ $usuario->nome }}</option>@endforeach</select>
                                        <label class="form-label" for="funcionario-imagem-{{ $funcionario->id }}">Nova imagem (opcional)</label><input class="form-control form-control-sm mb-3" id="funcionario-imagem-{{ $funcionario->id }}" name="imagem" type="file" accept="image/jpeg,image/png,image/webp">
                                        <button class="btn btn-primary btn-sm" type="submit">Salvar</button>
                                    </form>
                                </details>
                                <form method="POST" action="{{ route('admin.funcionarios.destroy', $funcionario) }}" data-ajax-form data-confirm-message="Excluir este funcionário? Empréstimos encerrados e o histórico também serão removidos.">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm w-100" type="submit">Excluir</button>
                                </form>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12 text-center text-body-secondary py-4">Nenhum funcion&aacute;rio cadastrado.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="chaves" class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div><h2 class="h5 mb-0">Chaves</h2><p class="small text-body-secondary mb-0 mt-1">Atualize a localização e a disponibilidade.</p></div>
            <details><summary class="btn btn-sm btn-primary">Nova chave</summary><form class="border rounded bg-white p-3 mt-2" method="POST" action="{{ route('legacy.chaves.store') }}" enctype="multipart/form-data" data-chave-form>@csrf
                <label class="form-label" for="nova-chave-nome">Nome</label><input class="form-control mb-2" id="nova-chave-nome" name="nome_chave" required>
                <label class="form-label" for="nova-chave-localizacao">Localização</label><input class="form-control mb-2" id="nova-chave-localizacao" name="localizacao">
                <label class="form-label" for="nova-chave-status">Status</label><select class="form-select mb-3" id="nova-chave-status" name="status"><option>Disponível</option><option>Emprestada</option><option>Indisponível</option></select>
                <label class="form-label" for="nova-chave-imagem">Imagem (opcional)</label><input class="form-control mb-3" id="nova-chave-imagem" name="imagem" type="file" accept="image/jpeg,image/png,image/webp">
                <button class="btn btn-primary" type="submit">Cadastrar chave</button>
            </form></details>
        </div>
        <div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>ID</th><th>Imagem</th><th>Chave</th><th>Localização</th><th>Status</th><th>Ações</th></tr></thead><tbody>
            @forelse ($chaves as $chave)
                <tr><td>{{ $chave->id }}</td><td>@if ($chave->imagem)<img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($chave->imagem) }}" alt="Imagem de {{ $chave->nome_chave }}" class="rounded object-fit-cover" width="48" height="48">@else—@endif</td><td>{{ $chave->nome_chave }}</td><td>{{ $chave->localizacao ?: '—' }}</td><td>{{ $chave->status }}</td><td class="text-nowrap">
                    <details class="d-inline-block"><summary class="btn btn-sm btn-outline-primary">Editar</summary><form class="border rounded bg-white p-3 mt-2 text-start" method="POST" action="{{ route('legacy.chaves.update') }}" enctype="multipart/form-data" data-chave-form>@csrf @method('PUT')
                        <input type="hidden" name="id" value="{{ $chave->id }}">
                        <label class="form-label" for="chave-nome-{{ $chave->id }}">Nome</label><input class="form-control form-control-sm mb-2" id="chave-nome-{{ $chave->id }}" name="nome_chave" value="{{ $chave->nome_chave }}" required>
                        <label class="form-label" for="chave-localizacao-{{ $chave->id }}">Localização</label><input class="form-control form-control-sm mb-2" id="chave-localizacao-{{ $chave->id }}" name="localizacao" value="{{ $chave->localizacao }}">
                        <label class="form-label" for="chave-status-{{ $chave->id }}">Status</label><select class="form-select form-select-sm mb-3" id="chave-status-{{ $chave->id }}" name="status"><option @selected($chave->status === 'Disponível')>Disponível</option><option @selected($chave->status === 'Emprestada')>Emprestada</option><option @selected($chave->status === 'Indisponível')>Indisponível</option></select>
                        <label class="form-label" for="chave-imagem-{{ $chave->id }}">Nova imagem (opcional)</label><input class="form-control form-control-sm mb-3" id="chave-imagem-{{ $chave->id }}" name="imagem" type="file" accept="image/jpeg,image/png,image/webp">
                        <button class="btn btn-primary btn-sm" type="submit">Salvar</button>
                    </form></details>
                    <button class="btn btn-sm btn-outline-danger" type="button" data-deletar-chave data-id="{{ $chave->id }}" data-url="{{ route('legacy.chaves.destroy') }}" data-confirm-message="Excluir esta chave? Empréstimos encerrados e o histórico também serão removidos.">Excluir</button>
                </td></tr>
            @empty
                <tr><td colspan="6" class="text-center text-body-secondary py-4">Nenhuma chave cadastrada.</td></tr>
            @endforelse
        </tbody></table></div>
    </section>

    <section id="emprestimos" class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div><h2 class="h5 mb-0">Empréstimos</h2><p class="small text-body-secondary mb-0 mt-1">Edite datas, responsável, chave e status.</p></div>
            <details><summary class="btn btn-sm btn-primary">Novo empréstimo</summary><form class="border rounded bg-white p-3 mt-2" method="POST" action="{{ route('admin.emprestimos.store') }}" enctype="multipart/form-data" data-ajax-form>@csrf
                <label class="form-label" for="novo-emprestimo-funcionario">Funcionário</label><select class="form-select mb-2" id="novo-emprestimo-funcionario" name="funcionario_id" required><option value="">Selecione</option>@foreach ($funcionarios as $funcionario)<option value="{{ $funcionario->id }}">{{ $funcionario->nome }}</option>@endforeach</select>
                <label class="form-label" for="novo-emprestimo-chave">Chave</label><select class="form-select mb-2" id="novo-emprestimo-chave" name="chave_id" required><option value="">Selecione</option>@foreach ($chaves as $chave)<option value="{{ $chave->id }}" @disabled($chave->status !== 'Disponível')>{{ $chave->nome_chave }} — {{ $chave->status }}</option>@endforeach</select>
                <label class="form-label" for="novo-emprestimo-data">Data da retirada</label><input class="form-control mb-2" id="novo-emprestimo-data" name="data_retirada" type="date" required>
                <label class="form-label" for="novo-emprestimo-hora">Hora da retirada</label><input class="form-control mb-3" id="novo-emprestimo-hora" name="hora_retirada" type="time" required>
                <label class="form-label" for="novo-emprestimo-imagem">Imagem (opcional)</label><input class="form-control mb-3" id="novo-emprestimo-imagem" name="imagem" type="file" accept="image/jpeg,image/png,image/webp">
                <button class="btn btn-primary" type="submit">Registrar empréstimo</button>
            </form></details>
        </div>
        <div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>ID</th><th>Imagem</th><th>Funcionário</th><th>Chave</th><th>Retirada</th><th>Devolução</th><th>Status</th><th>Ações</th></tr></thead><tbody>
            @forelse ($emprestimos as $emprestimo)
                <tr><td>{{ $emprestimo->id }}</td><td>@if ($emprestimo->imagem)<img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($emprestimo->imagem) }}" alt="Imagem do empréstimo {{ $emprestimo->id }}" class="rounded object-fit-cover" width="48" height="48">@else—@endif</td><td>{{ $emprestimo->funcionario?->nome ?? '—' }}</td><td>{{ $emprestimo->chave?->nome_chave ?? '—' }}</td>
                    <td>{{ \Illuminate\Support\Carbon::parse($emprestimo->data_retirada)->format('d/m/Y') }} {{ substr((string) $emprestimo->hora_retirada, 0, 5) }}</td>
                    <td>{{ $emprestimo->data_devolucao ? \Illuminate\Support\Carbon::parse($emprestimo->data_devolucao)->format('d/m/Y') : '—' }} {{ $emprestimo->hora_devolucao ? substr((string) $emprestimo->hora_devolucao, 0, 5) : '' }}</td><td>{{ $emprestimo->status }}</td>
                    <td class="text-nowrap"><details class="d-inline-block"><summary class="btn btn-sm btn-outline-primary">Editar</summary><form class="border rounded bg-white p-3 mt-2 text-start" method="POST" action="{{ route('admin.emprestimos.update', $emprestimo) }}" enctype="multipart/form-data" data-ajax-form>@csrf @method('PUT')
                        <label class="form-label" for="emprestimo-funcionario-{{ $emprestimo->id }}">Funcionário</label><select class="form-select form-select-sm mb-2" id="emprestimo-funcionario-{{ $emprestimo->id }}" name="funcionario_id" required>@foreach ($funcionarios as $funcionario)<option value="{{ $funcionario->id }}" @selected($emprestimo->funcionario_id === $funcionario->id)>{{ $funcionario->nome }}</option>@endforeach</select>
                        <label class="form-label" for="emprestimo-chave-{{ $emprestimo->id }}">Chave</label><select class="form-select form-select-sm mb-2" id="emprestimo-chave-{{ $emprestimo->id }}" name="chave_id" required>@foreach ($chaves as $chave)<option value="{{ $chave->id }}" @selected($emprestimo->chave_id === $chave->id)>{{ $chave->nome_chave }}</option>@endforeach</select>
                        <label class="form-label" for="emprestimo-retirada-{{ $emprestimo->id }}">Data da retirada</label><input class="form-control form-control-sm mb-2" id="emprestimo-retirada-{{ $emprestimo->id }}" name="data_retirada" type="date" value="{{ $emprestimo->data_retirada }}" required>
                        <label class="form-label" for="emprestimo-hora-{{ $emprestimo->id }}">Hora da retirada</label><input class="form-control form-control-sm mb-2" id="emprestimo-hora-{{ $emprestimo->id }}" name="hora_retirada" type="time" value="{{ substr((string) $emprestimo->hora_retirada, 0, 5) }}" required>
                        <label class="form-label" for="emprestimo-devolucao-{{ $emprestimo->id }}">Data da devolução</label><input class="form-control form-control-sm mb-2" id="emprestimo-devolucao-{{ $emprestimo->id }}" name="data_devolucao" type="date" value="{{ $emprestimo->data_devolucao }}">
                        <label class="form-label" for="emprestimo-hora-devolucao-{{ $emprestimo->id }}">Hora da devolução</label><input class="form-control form-control-sm mb-2" id="emprestimo-hora-devolucao-{{ $emprestimo->id }}" name="hora_devolucao" type="time" value="{{ $emprestimo->hora_devolucao ? substr((string) $emprestimo->hora_devolucao, 0, 5) : '' }}">
                        <label class="form-label" for="emprestimo-status-{{ $emprestimo->id }}">Status</label><select class="form-select form-select-sm mb-3" id="emprestimo-status-{{ $emprestimo->id }}" name="status"><option @selected($emprestimo->status === 'Em andamento')>Em andamento</option><option @selected($emprestimo->status === 'Devolvido')>Devolvido</option><option @selected($emprestimo->status === 'Atrasado')>Atrasado</option></select>
                        <label class="form-label" for="emprestimo-imagem-{{ $emprestimo->id }}">Nova imagem (opcional)</label><input class="form-control form-control-sm mb-3" id="emprestimo-imagem-{{ $emprestimo->id }}" name="imagem" type="file" accept="image/jpeg,image/png,image/webp">
                        <button class="btn btn-primary btn-sm" type="submit">Salvar alterações</button>
                    </form></details>
                    <form class="d-inline" method="POST" action="{{ route('admin.emprestimos.destroy', $emprestimo) }}" data-ajax-form data-confirm-message="Excluir este empréstimo e os registros do histórico?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" type="submit">Excluir</button></form></td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-body-secondary py-4">Nenhum empréstimo registrado.</td></tr>
            @endforelse
        </tbody></table></div>
    </section>

    <section id="historico" class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3"><h2 class="h5 mb-0">Histórico de empréstimos</h2><p class="small text-body-secondary mb-0 mt-1">Eventos que não aparecem na área de usuário comum.</p></div>
        <div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>ID</th><th>Empréstimo</th><th>Ação</th><th>Data e hora</th></tr></thead><tbody>
            @forelse ($logs as $log)
                <tr><td>{{ $log->id }}</td><td>#{{ $log->emprestimo_id }}</td><td>{{ $log->acao }}</td><td>{{ $log->data_hora?->format('d/m/Y H:i') ?? '—' }}</td></tr>
            @empty
                <tr><td colspan="4" class="text-center text-body-secondary py-4">Nenhum evento no histórico.</td></tr>
            @endforelse
        </tbody></table></div>
    </section>
@endsection
