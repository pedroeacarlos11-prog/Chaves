<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funcionários cadastrados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="bg-light">
    <main class="container-fluid py-4">
        <h1 class="h3 mb-4">Funcionários cadastrados</h1>

        <div class="table-responsive">
            <table class="table table-striped table-bordered align-middle bg-white">
                <thead class="table-dark">
                    <tr>
                        <th>ID funcionário</th>
                        <th>Imagem do funcionário</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Cargo</th>
                        <th>CPF</th>
                        <th>Nascimento</th>
                        <th>ID usuário</th>
                        <th>Imagem do usuário</th>
                        <th>Usuário</th>
                        <th>E-mail do usuário</th>
                        <th>CPF do usuário</th>
                        <th>Nascimento do usuário</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dados as $dado)
                        <tr>
                            <td>{{ $dado->funcionario_id }}</td>
                            <td>
                                @if ($dado->funcionario_imagem)
                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($dado->funcionario_imagem) }}"
                                        alt="Imagem do funcionário {{ $dado->funcionario_nome }}" class="rounded object-fit-cover" width="56" height="56">
                                @else
                                    <span class="text-body-secondary">Sem imagem</span>
                                @endif
                            </td>
                            <td>{{ $dado->funcionario_nome }}</td>
                            <td>{{ $dado->funcionario_email }}</td>
                            <td>{{ $dado->cargo ?? '—' }}</td>
                            <td>{{ $dado->funcionario_cpf ?? '—' }}</td>
                            <td>
                                {{ $dado->data_de_nascimento
                                    ? \Illuminate\Support\Carbon::parse($dado->data_de_nascimento)->format('d/m/Y')
                                    : '—' }}
                            </td>
                            <td>{{ $dado->usuario_id ?? '—' }}</td>
                            <td>
                                @if ($dado->usuario_imagem)
                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($dado->usuario_imagem) }}"
                                        alt="Imagem do usuário {{ $dado->usuario_nome }}" class="rounded object-fit-cover" width="56" height="56">
                                @else
                                    <span class="text-body-secondary">Sem imagem</span>
                                @endif
                            </td>
                            <td>{{ $dado->usuario_nome ?? '—' }}</td>
                            <td>{{ $dado->usuario_email ?? '—' }}</td>
                            <td>{{ $dado->usuario_cpf ?? '—' }}</td>
                            <td>
                                {{ $dado->usuario_data_nascimento
                                    ? \Illuminate\Support\Carbon::parse($dado->usuario_data_nascimento)->format('d/m/Y')
                                    : '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="13" class="text-center">Nenhum funcionário encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>
