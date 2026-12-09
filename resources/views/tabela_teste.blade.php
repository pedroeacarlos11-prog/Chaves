
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funcionários cadastrados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"rel="stylesheet">
    <link rel="stylesheet"href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">

    <main class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Funcionários cadastrados</h1>
            <span class="badge text-bg-danger">
                Total: {{ count($dados) }}
            </span>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">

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
                                <th class="text-center">Ações</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($dados as $dado)

                                <tr>

                                    <td>{{ $dado->funcionario_id }}</td>

                                    <td>
                                        @if ($dado->funcionario_imagem)

                                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($dado->funcionario_imagem) }}"
                                                alt="Imagem do funcionário"
                                                class="rounded object-fit-cover"
                                                width="56" height="56">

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
                                                alt="Imagem do usuário"
                                                class="rounded object-fit-cover"
                                                width="56" height="56">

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

                                    <td>
                                        <div class="d-flex gap-2 justify-content-center">

                                            <button type="button"
                                                class="btn btn-danger btn-sm"
                                                data-deletar-funcionario="{{ $dado->funcionario_id }}">

                                                <i class="bi bi-trash"></i>
                                                Deletar

                                            </button>

                                            <a href="{{ route('editar_funcionario', $dado->funcionario_id) }}"
                                                class="btn btn-warning btn-sm">

                                                <i class="bi bi-pencil-square"></i>
                                                Alterar

                                            </a>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="14" class="text-center py-4">
                                        Nenhum funcionário encontrado.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>
        </div>

    </main>

    <script src="{{ asset('jquery-3.7.1.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"
        integrity="sha512-3j3VU6WC5rPQB4Ld1jnLV7Kd5xr+cq9avvhwqzbH/taCRNURoeEpoPBK9pDyeukwSxwRPJ8fDgvYXd6SkaZ2TA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @vite('resources/js/tabela_teste.js')

</body>
</html>
