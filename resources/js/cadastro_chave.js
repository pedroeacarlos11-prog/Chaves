$(document).ready(function () {
    let formulariosDasChaves = '[data-chave-form]';
    let botoesDeExcluirChave = '[data-deletar-chave]';
    let tamanhoMaximoDaImagem = 10 * 1024 * 1024;

    function mostrarMensagem(icon, titulo, texto, atualizarPagina) {
        Swal.fire({
            icon: icon,
            title: titulo,
            text: texto,
        }).then(function () {
            if (atualizarPagina) {
                window.location.reload();
            }
        });
    }

    function mostrarErroDaRequisicao(requisicao, mensagemPadrao) {
        let resposta = requisicao.responseJSON || {};
        let mensagemDosErros = '';

        if (resposta.errors) {
            $.each(resposta.errors, function (campo, mensagens) {
                if ($.isArray(mensagens)) {
                    mensagemDosErros = mensagens[0] || '';
                } else {
                    mensagemDosErros = mensagens || '';
                }

                return false;
            });
        }

        let mensagem = mensagemDosErros || resposta.message || resposta.msg_erro || mensagemPadrao;

        mostrarMensagem('error', 'Erro', mensagem, false);
    }

    function enviar_chave(formulario, operacao) {
        let dados = new FormData(formulario);
        let campoImagem = $(formulario).find('[name="imagem"]')[0];
        let botaoSalvar = $(formulario).find('[type="submit"]');
        let textoOriginal = botaoSalvar.text();
        let estaEditando = operacao === 'alterar';

        if (campoImagem && campoImagem.files[0] && campoImagem.files[0].size > tamanhoMaximoDaImagem) {
            mostrarMensagem('warning', 'Imagem muito grande', 'Escolha uma imagem de até 10 MB.', false);

            return;
        }

        if (estaEditando) {
            dados.set('_method', 'PUT');
        }

        botaoSalvar.prop('disabled', true).text(estaEditando ? 'Salvando...' : 'Cadastrando...');

        $.ajax({
            type: 'POST',
            url: formulario.action,
            data: dados,
            processData: false,
            contentType: false,
            dataType: 'json',
            headers: {
                Accept: 'application/json',
            },
            success: function (resposta) {
                if (resposta.erro !== 'n') {
                    mostrarMensagem(
                        'error',
                        'Não foi possível salvar',
                        resposta.message || 'Confira os dados e tente novamente.',
                        false
                    );

                    return;
                }

                mostrarMensagem(
                    'success',
                    'Sucesso',
                    resposta.message || (estaEditando ? 'Chave alterada com sucesso.' : 'Chave cadastrada com sucesso.'),
                    true
                );
            },
            error: function (requisicao) {
                mostrarErroDaRequisicao(requisicao, 'Não foi possível salvar a chave. Tente novamente.');
            },
            complete: function () {
                botaoSalvar.prop('disabled', false).text(textoOriginal);
            },
        });
    }

    function cadastrar_chave(formulario) {
        enviar_chave($(formulario)[0], 'cadastrar');
    }

    function alterar_chave(formulario) {
        enviar_chave($(formulario)[0], 'alterar');
    }

    function deletar_chave(id_chave, url, mensagem, botao) {
        let textoDaConfirmacao = mensagem || 'Deseja excluir esta chave?';
        let token = $('meta[name="csrf-token"]').attr('content');

        Swal.fire({
            icon: 'warning',
            title: 'Deseja excluir?',
            text: textoDaConfirmacao,
            showCancelButton: true,
            confirmButtonText: 'Sim, excluir',
            cancelButtonText: 'Cancelar',
        }).then(function (resultado) {
            if (!resultado.isConfirmed) {
                return;
            }

            let botaoExcluir = $(botao);
            botaoExcluir.prop('disabled', true);

            $.ajax({
                type: 'DELETE',
                url: url,
                data: {
                    id: id_chave,
                },
                dataType: 'json',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': token,
                },
                success: function (resposta) {
                    if (resposta.erro !== 'n') {
                        mostrarMensagem(
                            'error',
                            'Não foi possível excluir',
                            resposta.message || 'Tente novamente.',
                            false
                        );

                        return;
                    }

                    mostrarMensagem(
                        'success',
                        'Sucesso',
                        resposta.message || 'Chave excluída com sucesso.',
                        true
                    );
                },
                error: function (requisicao) {
                    mostrarErroDaRequisicao(requisicao, 'Não foi possível excluir a chave. Tente novamente.');
                },
                complete: function () {
                    botaoExcluir.prop('disabled', false);
                },
            });
        });
    }

    $(document).on('submit', formulariosDasChaves, function (evento) {
        evento.preventDefault();

        let formulario = this;
        let metodo = $(formulario).find('[name="_method"]').val();

        if (metodo === 'PUT') {
            alterar_chave(formulario);
        } else {
            cadastrar_chave(formulario);
        }
    });

    $(document).on('click', botoesDeExcluirChave, function (evento) {
        evento.preventDefault();

        let botao = $(this);

        deletar_chave(
            botao.data('id'),
            botao.data('url'),
            botao.data('confirm-message'),
            this
        );
    });

    window.cadastrar_chave = cadastrar_chave;
    window.alterar_chave = alterar_chave;
    window.deletar_chave = deletar_chave;
});
