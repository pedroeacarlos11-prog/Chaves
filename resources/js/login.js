$(function () {
    $('#entrar').on('click', function () {
        const email = $('#email').val().trim();
        const senha = $('#senha').val();

        if (email === '' || senha === '') {
            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: 'Por favor, preencha todos os campos.',
            });

            return;
        }

        if (senha.length < 8) {
            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: 'A senha deve ter pelo menos 8 caracteres.',
            });

            return;
        }

        const botaoEntrar = $(this);
        botaoEntrar.prop('disabled', true).text('Entrando...');

        $.ajax({
            url: $('#login-form').data('login-url'),
            type: 'POST',
            data: { email, senha },
            success: function (response) {
                if (response.erro !== 'n') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro',
                        text: response.message || response.mensagem || 'E-mail ou senha inválidos.',
                    });

                    return;
                }

                $.cookie('token', response.token, { expires: 7, path: '/' });
                $.cookie('usuario_id', response.usuario_id, { expires: 7, path: '/' });

                window.location.assign($('#login-form').data('home-url'));
            },
            error: function (xhr) {
                const message = xhr.responseJSON?.errors?.email?.[0]
                    || xhr.responseJSON?.errors?.senha?.[0]
                    || xhr.responseJSON?.message
                    || 'Não foi possível entrar. Tente novamente.';

                Swal.fire({
                    icon: 'error',
                    title: 'Erro',
                    text: message,
                });
            },
            complete: function () {
                botaoEntrar.prop('disabled', false).text('Entrar');
            },
        });
    });

    $('#senha').on('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            $('#entrar').trigger('click');
        }
    });
});
