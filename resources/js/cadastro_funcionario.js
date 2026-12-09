$(document).ready(function () {
    let formulario = $('#form-funcionario');
    let botaoCadastrar = $('#cadastrar');
    let campoImagem = $('#imagem');
    let tamanhoMaximoDaImagem = 10 * 1024 * 1024;

    formulario.on('submit', function (evento) {
        evento.preventDefault();

        let nome = $('#nome').val().trim();
        let email = $('#email').val().trim();
        let senha = $('#senha').val();
        let cpf = $('#cpf').val().trim();
        let dataDeNascimento = $('#data_de_nascimento').val();
        let usuario = $('#usuario').val();
        let arquivoImagem = campoImagem[0].files[0];

        if (!nome || !email || !senha || !cpf || !dataDeNascimento || !usuario) {
            Swal.fire({
                icon: 'error',
                title: 'Confira os campos',
                text: 'Preencha todos os campos obrigatórios.',
            });

            return;
        }

        if (arquivoImagem && arquivoImagem.size > tamanhoMaximoDaImagem) {
            Swal.fire({
                icon: 'error',
                title: 'Imagem muito grande',
                text: 'Escolha uma imagem de até 10 MB.',
            });

            return;
        }

        botaoCadastrar.prop('disabled', true).text('Cadastrando...');

        $.ajax({
            type: 'POST',
            url: formulario.attr('action'),
            data: new FormData(this),
            processData: false,
            contentType: false,
            success: function (resposta) {
                let cadastroRealizado = resposta.erro === 'n';

                Swal.fire({
                    icon: cadastroRealizado ? 'success' : 'error',
                    title: cadastroRealizado ? 'Cadastro realizado' : 'Não foi possível cadastrar',
                    text: resposta.message || 'Tente novamente.',
                });
            },
            error: function (requisicao) {
                let erros = requisicao.responseJSON && requisicao.responseJSON.errors;
                let primeiraMensagem = '';

                if (erros) {
                    $.each(erros, function (campo, mensagens) {
                        if ($.isArray(mensagens)) {
                            primeiraMensagem = mensagens[0] || '';
                        } else {
                            primeiraMensagem = mensagens || '';
                        }

                        return false;
                    });
                }

                let mensagem = primeiraMensagem
                    || (requisicao.responseJSON && requisicao.responseJSON.message)
                    || 'Não foi possível cadastrar o funcionário. Tente novamente.';

                Swal.fire({
                    icon: 'error',
                    title: 'Erro no cadastro',
                    text: mensagem,
                });
            },
            complete: function () {
                botaoCadastrar.prop('disabled', false).text('Cadastrar funcionário');
            },
        });
    });
});
