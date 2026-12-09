$(document).ready(function () {
    $('#entrar').on('click', function () {
        let email = $('#email').val().trim();
        let senha = $('#senha').val();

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

        let botaoEntrar = $(this);
        botaoEntrar.prop('disabled', true).text('Entrando...');

        $.ajax({
            url: $('#login-form').data('login-url'),
            type: 'POST',
            data: {
                email: email,
                senha: senha,
            },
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
                let message = 'Não foi possível entrar. Tente novamente.';

                if (xhr.responseJSON) {
                    if (xhr.responseJSON.errors && xhr.responseJSON.errors.email) {
                        message = xhr.responseJSON.errors.email[0];
                    } else if (xhr.responseJSON.errors && xhr.responseJSON.errors.senha) {
                        message = xhr.responseJSON.errors.senha[0];
                    } else if (xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
                }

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
