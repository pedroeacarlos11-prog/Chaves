<?php

namespace Tests\Feature\Painel;

use App\Models\Admin;
use App\Models\Funcionario;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class FuncionarioTableTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_view_employees_and_linked_user_data(): void
    {
        $usuario = Usuario::query()->create([
            'nome' => 'Pedro Usuário',
            'email' => 'pedro.usuario@example.com',
            'senha' => 'password',
            'cpf' => '11122233344',
            'data_nascimento' => '2000-01-01',
        ]);
        Funcionario::query()->create([
            'nome' => 'Carlos Funcionário',
            'email' => 'carlos.funcionario@example.com',
            'cargo' => 'Técnico',
            'senha' => 'password',
            'cpf' => '55566677788',
            'data_de_nascimento' => '1995-02-03',
            'usuario' => $usuario->id,
        ]);
        Funcionario::query()->create([
            'nome' => 'Funcionário sem usuário vinculado',
            'email' => 'sem.usuario@example.com',
            'cargo' => 'Auxiliar',
        ]);

        $this->actingAs(Admin::factory()->create(), 'admin')
            ->get(route('tabela_teste'))
            ->assertOk()
            ->assertSee('Carlos Funcionário')
            ->assertSee('Pedro Usuário')
            ->assertSee('03/02/1995')
            ->assertSee('01/01/2000')
            ->assertSee('Funcionário sem usuário vinculado');
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get(route('tabela_teste'))
            ->assertRedirectToRoute('admin.login');
    }
}
