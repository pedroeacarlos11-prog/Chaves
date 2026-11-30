$(document).ready(function(){

    $('#cadastrar').click(function(){

        if($('#nome').val() === '' || $('#email').val() === '' || $('#senha').val() === '' || $('#cpf').val() === ''|| $('#data_de_nascimento').val() === '' || $('#usuario').val() === '') {
           
            swal.fire({
                icon: 'error',  
                title: 'Erro',
                text: 'Por favor, preencha todos os campos.',
            });
            return false;
        }

        let usuario = $('#usuario').val();
        let email = $('#email').val();

         let file = $('#imagem')[0].files[0];
            if (file && !file.size > 10000000) {
                swal.fire({
                    icon: 'error',
                    title: 'Erro',
                    text: 'O arquivo de imagem deve ter no máximo 10MB.',
                });
                return false;
            }

            let formData = new FormData();
            if (file) {
                formData.append('imagem', file);
            }
            formData.append('nome', $('#nome').val());
            formData.append('email', $('#email').val());
            formData.append('senha', $('#senha').val());
            formData.append('cpf', $('#cpf').val());
            formData.append('data_de_nascimento', $('#data_de_nascimento').val());
            formData.append('usuario', usuario);


        $.ajax({
            type: 'POST',
            url: '/api/salvar_funcionario',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);
                if(response.erro == 'n'){
                    swal.fire({
                        icon: 'success',
                        title: 'Sucesso',
                        text: response.message,
                    });
                }
                else {
                    swal.fire({
                        icon: 'error',
                        title: 'Erro',
                        text: response.message,
                    });
                }
                else {
                    swal.fire({
                        icon: 'error',
                        title: 'Erro',
                        text: response.message,
                    });
                }
            },
            error: function(xhr) {
                const errors = xhr.responseJSON && xhr.responseJSON.errors;
                const message = errors
                    ? Object.values(errors).flat()[0]
                    : 'Não foi possível cadastrar o funcionário.';

                swal.fire({
                    icon: 'error',
                    title: 'Erro',
                    text: message,
                });
            }
        });

    });

});