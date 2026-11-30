
$(document).ready(function () {

    const resourceTitles = {
        funcionario: {
            create: 'Novo funcionário',
            edit: 'Editar funcionário'
        },
        chave: {
            create: 'Nova chave',
            edit: 'Editar chave'
        },
        emprestimo: {
            create: 'Novo empréstimo',
            edit: 'Editar empréstimo'
        }
    };

    const resourceDetailFields = {
        funcionario: [
            ['Nome', 'nome'],
            ['E-mail', 'email'],
            ['Cargo', 'cargo']
        ],
        chave: [
            ['Identificação', 'nomeChave'],
            ['Localização', 'localizacao'],
            ['Situação', 'status']
        ],
        emprestimo: [
            ['Funcionário', 'funcionario'],
            ['Chave', 'chave'],
            ['Retirada', 'retirada'],
            ['Devolução', 'devolucao'],
            ['Situação', 'status']
        ]
    };

    function setResourceForm(resource, button, isEditing) {

        const form = $(`[data-resource-form="${resource}"]`);

        if (!form.length) return;

        form[0].reset();

        form.attr(
            'action',
            isEditing
                ? $(button).data('update-url')
                : form.data('store-url')
        );

        const methodOverride = form.find('[data-method-override]');

        if (methodOverride.length) {
            methodOverride.val(isEditing ? 'PUT' : '');
        }

        form.find('[data-edit-only] input, [data-edit-only] select')
            .prop('disabled', !isEditing);

        form.find('[data-edit-field]').each(function () {

            if (!isEditing) return;

            const field = $(this);

            const datasetKey = field.attr('name')
                .replace(/_([a-z])/g, function (_, letter) {
                    return letter.toUpperCase();
                });

            field.val($(button).data(datasetKey) ?? '');

        });

        const title = $(`[data-resource-title="${resource}"]`);

        if (title.length) {
            title.text(
                resourceTitles[resource][isEditing ? 'edit' : 'create']
            );
        }
    }

    $(document).on('click', function (event) {

        const target = $(event.target);

        const createButton = target.closest('[data-create-resource]');

        if (createButton.length) {

            setResourceForm(
                createButton.data('create-resource'),
                createButton[0],
                false
            );
        }

        const viewButton = target.closest('[data-view-resource]');

        if (viewButton.length) {

            const resource = viewButton.data('view-resource');

            const title = $('#modalDetalhesTitulo');
            const details = $('#detalhesRecurso');

            if (title.length && details.length) {

                title.text(
                    viewButton.data('detail-title') ||
                    'Detalhes do registro'
                );

                details.empty();

                (resourceDetailFields[resource] || []).forEach(function ([label, key]) {

                    const term = $('<dt>')
                        .addClass('col-sm-4 text-body-secondary')
                        .text(label);

                    const description = $('<dd>')
                        .addClass('col-sm-8')
                        .text(
                            viewButton.data(
                                'detail' +
                                key.charAt(0).toUpperCase() +
                                key.slice(1)
                            ) || '—'
                        );

                    details.append(term, description);

                });
            }
        }

        // Editar registro
        const editButton = target.closest('[data-edit-resource]');

        if (editButton.length) {

            setResourceForm(
                editButton.data('edit-resource'),
                editButton[0],
                true
            );
        }

        const deleteButton = target.closest('[data-delete-form]');

        if (deleteButton.length) {

            const message = $('#mensagemConfirmacao');
            const confirmButton = $('#confirmarExclusao');

            if (message.length) {
                message.text(
                    deleteButton.data('confirm-message') ||
                    'Deseja excluir este registro?'
                );
            }

            if (confirmButton.length) {
                confirmButton.data(
                    'form-id',
                    deleteButton.data('delete-form')
                );
            }
        }

    });

    $('#confirmarExclusao').on('click', function () {

        const formId = $(this).data('form-id');

        const form = formId ? $(formId) : $();

        if (form.length && form[0] instanceof HTMLFormElement) {
            form[0].requestSubmit();
        }

    });

    $('#profilePhotoInput').on('change', function () {

        if (this.files && this.files.length) {
            $(this).closest('form')[0]?.requestSubmit();
        }

    });

    const modalId = $('[data-open-modal]').first().data('open-modal');

    if (modalId && window.bootstrap) {

        const modalElement = document.getElementById(modalId);

        if (modalElement) {

            const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

            modal.show();
        }
    }

});
