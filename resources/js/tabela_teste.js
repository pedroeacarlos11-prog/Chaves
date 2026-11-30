$(document).ready(function() {

});

function deleta_funcuionario(id_funcionario){
    let usuario_id = $.cookie('usuario_id');
    let token = $.cookie('token');
    $.ajax({
        type: "DELETE",
        url: "/api/deletar_funcionario/",
        data: {
            'id_funcionario': id_funcionario,
            'usuario_id': usuario_id,
            'token': token
        },
        dataType: "json",
        success: function(response) {
            if (response.erro == 'n') {
                small.fire({
                    icon: 'success',
                    title: 'sucesso',
                    text: 'Funcionario deletado com sucesso!'
                }).then(() => {
                    location.reload();
                });
            } else {
                small.fire({
                    icon: 'error',
                    title: 'Erro',
                    text: 'ocorreu um erro ao deletar o funcionario!'
                });
            }
        }

});