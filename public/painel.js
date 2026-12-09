$(document).ready(function () {
    let titulosDosRecursos = {
        funcionario: {
            criar: 'Novo funcionário',
            editar: 'Editar funcionário',
        },
        chave: {
            criar: 'Nova chave',
            editar: 'Editar chave',
        },
        emprestimo: {
            criar: 'Novo empréstimo',
            editar: 'Editar empréstimo',
        },
    };

    let camposDosDetalhes = {
        funcionario: [
            ['Nome', 'nome'],
            ['E-mail', 'email'],
            ['Cargo', 'cargo'],
        ],
        chave: [
            ['Identificação', 'nomeChave'],
            ['Localização', 'localizacao'],
            ['Situação', 'status'],
        ],
        emprestimo: [
            ['Funcionário', 'funcionario'],
            ['Chave', 'chave'],
            ['Retirada', 'retirada'],
            ['Devolução', 'devolucao'],
            ['Situação', 'status'],
        ],
    };

    function preencherFormulario(recurso, botao, estaEditando) {
        let formulario = $('[data-resource-form="' + recurso + '"]');

        if (!formulario.length) {
            return;
        }

        formulario[0].reset();
        formulario.attr(
            'action',
            estaEditando
                ? $(botao).data('update-url')
                : formulario.data('store-url')
        );

        let campoDoMetodo = formulario.find('[data-method-override]');

        if (campoDoMetodo.length) {
            campoDoMetodo.val(estaEditando ? 'PUT' : '');
        }

        formulario
            .find('[data-edit-only] input, [data-edit-only] select')
            .prop('disabled', !estaEditando);

        formulario.find('[data-edit-field]').each(function () {
            if (!estaEditando) {
                return;
            }

            let campo = $(this);
            let nomeDoDado = campo.attr('name').replace(/_([a-z])/g, function (_, letra) {
                return letra.toUpperCase();
            });

            let valorDoCampo = $(botao).data(nomeDoDado);

            if (valorDoCampo === undefined || valorDoCampo === null) {
                valorDoCampo = '';
            }

            campo.val(valorDoCampo);
        });

        let titulo = $('[data-resource-title="' + recurso + '"]');

        if (titulo.length) {
            titulo.text(titulosDosRecursos[recurso][estaEditando ? 'editar' : 'criar']);
        }
    }

    function mostrarDetalhes(botao) {
        let recurso = botao.data('view-resource');
        let titulo = $('#modalDetalhesTitulo');
        let detalhes = $('#detalhesRecurso');

        if (!titulo.length || !detalhes.length) {
            return;
        }

        titulo.text(botao.data('detail-title') || 'Detalhes do registro');
        detalhes.empty();

        $.each(camposDosDetalhes[recurso] || [], function (indice, dadosDoCampo) {
            let rotulo = dadosDoCampo[0];
            let campo = dadosDoCampo[1];
            let nomeDoDado = 'detail' + campo.charAt(0).toUpperCase() + campo.slice(1);
            let termo = $('<dt>')
                .addClass('col-sm-4 text-body-secondary')
                .text(rotulo);
            let descricao = $('<dd>')
                .addClass('col-sm-8')
                .text(botao.data(nomeDoDado) || '—');

            detalhes.append(termo, descricao);
        });
    }

    function obterMensagemDoErro(requisicao) {
        let resposta = requisicao.responseJSON || {};
        let primeiraMensagem = '';

        if (resposta.errors) {
            $.each(resposta.errors, function (campo, mensagens) {
                if ($.isArray(mensagens)) {
                    primeiraMensagem = mensagens[0] || '';
                } else {
                    primeiraMensagem = mensagens || '';
                }

                return false;
            });
        }

        return primeiraMensagem
            || resposta.message
            || resposta.msg_erro
            || 'Não foi possível concluir a operação. Confira os dados e tente novamente.';
    }

    function obterMensagemDaPagina(resposta, classeDoAlerta) {
        if (typeof resposta !== 'string') {
            return '';
        }

        let pagina = $('<div>').append($.parseHTML(resposta));

        return pagina.find('.alert-' + classeDoAlerta).first().text().trim();
    }

    function mostrarMensagem(icon, titulo, mensagem, aoFechar) {
        if (window.Swal) {
            Swal.fire({
                icon: icon,
                title: titulo,
                text: mensagem,
            }).then(function () {
                if (aoFechar) {
                    aoFechar();
                }
            });

            return;
        }

        window.alert(mensagem);

        if (aoFechar) {
            aoFechar();
        }
    }

    function enviarFormulario(formulario) {
        let botoes = formulario.find('[type="submit"]');
        let textosDosBotoes = botoes.map(function () {
            return $(this).text();
        }).get();

        botoes.prop('disabled', true);

        $.ajax({
            type: 'POST',
            url: formulario.attr('action'),
            data: new FormData(formulario[0]),
            processData: false,
            contentType: false,
            headers: {
                Accept: 'application/json',
            },
            success: function (resposta) {
                if (resposta && resposta.erro === 's') {
                    mostrarMensagem(
                        'error',
                        'Erro',
                        resposta.message || 'Não foi possível salvar as alterações.'
                    );

                    return;
                }

                let erroDaPagina = obterMensagemDaPagina(resposta, 'danger')
                    || obterMensagemDaPagina(resposta, 'warning');

                if (erroDaPagina) {
                    mostrarMensagem('error', 'Erro', erroDaPagina);

                    return;
                }

                let mensagem = (resposta && resposta.message)
                    || obterMensagemDaPagina(resposta, 'success')
                    || 'Alterações salvas com sucesso.';

                mostrarMensagem('success', 'Sucesso', mensagem, function () {
                    window.location.reload();
                });
            },
            error: function (requisicao) {
                let mensagemDaPagina = obterMensagemDaPagina(requisicao.responseText, 'danger')
                    || obterMensagemDaPagina(requisicao.responseText, 'warning');

                mostrarMensagem('error', 'Erro', mensagemDaPagina || obterMensagemDoErro(requisicao));
            },
            complete: function () {
                botoes.each(function (indice) {
                    $(this).prop('disabled', false).text(textosDosBotoes[indice]);
                });
                formulario.data('confirmado', false);
            },
        });
    }

    function confirmarExclusao(botao) {
        let formulario = $(botao.data('delete-form'))[0];
        let mensagem = botao.data('confirm-message') || 'Essa ação não poderá ser desfeita.';

        if (!formulario) {
            return;
        }

        if (!window.Swal) {
            if (window.confirm(mensagem)) {
                formulario.requestSubmit();
            }

            return;
        }

        Swal.fire({
            icon: 'warning',
            title: 'Deseja excluir?',
            text: mensagem,
            showCancelButton: true,
            confirmButtonText: 'Sim, excluir',
            cancelButtonText: 'Cancelar',
        }).then(function (resultado) {
            if (resultado.isConfirmed) {
                formulario.requestSubmit();
            }
        });
    }

    $(document).on('submit', '[data-api-form], [data-ajax-form]', function (evento) {
        evento.preventDefault();

        let formulario = $(this);
        let mensagemDeConfirmacao = formulario.data('confirm-message');

        if (mensagemDeConfirmacao && !formulario.data('confirmado')) {
            if (!window.Swal) {
                if (window.confirm(mensagemDeConfirmacao)) {
                    formulario.data('confirmado', true);
                    formulario[0].requestSubmit();
                }

                return;
            }

            Swal.fire({
                icon: 'warning',
                title: 'Deseja excluir?',
                text: mensagemDeConfirmacao,
                showCancelButton: true,
                confirmButtonText: 'Sim, excluir',
                cancelButtonText: 'Cancelar',
            }).then(function (resultado) {
                if (resultado.isConfirmed) {
                    formulario.data('confirmado', true);
                    formulario[0].requestSubmit();
                }
            });

            return;
        }

        enviarFormulario(formulario);
    });

    $(document).on('click', function (evento) {
        let alvo = $(evento.target);
        let botaoDeCriacao = alvo.closest('[data-create-resource]');
        let botaoDeVisualizacao = alvo.closest('[data-view-resource]');
        let botaoDeEdicao = alvo.closest('[data-edit-resource]');
        let botaoDeExclusao = alvo.closest('[data-delete-form]');

        if (botaoDeCriacao.length) {
            preencherFormulario(botaoDeCriacao.data('create-resource'), botaoDeCriacao[0], false);
        }

        if (botaoDeVisualizacao.length) {
            mostrarDetalhes(botaoDeVisualizacao);
        }

        if (botaoDeEdicao.length) {
            preencherFormulario(botaoDeEdicao.data('edit-resource'), botaoDeEdicao[0], true);
        }

        if (botaoDeExclusao.length) {
            evento.preventDefault();
            confirmarExclusao(botaoDeExclusao);
        }
    });

    $('#profilePhotoInput').on('change', function () {
        let formulario = $(this).closest('form')[0];

        if (this.files && this.files.length && formulario) {
            formulario.requestSubmit();
        }
    });

    let modalAbertoPorErro = $('[data-open-modal]').first().data('open-modal');

    if (modalAbertoPorErro && window.bootstrap) {
        let elementoModal = $('#' + modalAbertoPorErro);

        if (elementoModal.length) {
            bootstrap.Modal.getOrCreateInstance(elementoModal[0]).show();
        }
    }
});
