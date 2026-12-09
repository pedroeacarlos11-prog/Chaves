$(document).ready(function () {
    let small = Swal.mixin({
        customClass: {
            confirmButton: 'btn btn-danger mx-2',
            cancelButton: 'btn btn-secondary mx-2',
        },
        buttonsStyling: false,
    });

    function deleta_funcionario(id_funcionario) {
        let usuario_id = $.cookie('usuario_id');
        let token = $.cookie('token');

        small.fire({
            icon: 'warning',
            title: 'Deseja excluir?',
            text: 'Essa ação não poderá ser desfeita!',
            showCancelButton: true,
            confirmButtonText: 'Sim, deletar',
            cancelButtonText: 'Cancelar',
        }).then(function (resultado) {
            if (!resultado.isConfirmed) {
                return;
            }

            $.ajax({
                type: 'DELETE',
                url: '/api/deletar_funcionario/',
                data: {
                    id_funcionario: id_funcionario,
                    usuario_id: usuario_id,
                    token: token,
                },
                dataType: 'json',
                success: function (response) {
                    if (response.erro === 'n') {
                        small.fire({
                            icon: 'success',
                            title: 'Sucesso!',
                            text: 'Funcionário deletado com sucesso!',
                        }).then(function () {
                            location.reload();
                        });
                    } else {
                        small.fire({
                            icon: 'error',
                            title: 'Erro',
                            text: 'Ocorreu um erro ao deletar o funcionário!',
                        });
                    }
                },
                error: function () {
                    small.fire({
                        icon: 'error',
                        title: 'Erro',
                        text: 'Não foi possível realizar a exclusão!',
                    });
                },
            });
        });
    }

    $(document).on('click', '[data-deletar-funcionario]', function (evento) {
        evento.preventDefault();

        let id_funcionario = $(this).data('deletar-funcionario');

        deleta_funcionario(id_funcionario);
    });
});
