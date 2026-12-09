<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Funcionario;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class FuncionarioEditPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_open_user_registration_form_with_employee_details(): void
    {
        $admin = Admin::factory()->create();
        $usuario = Usuario::query()->create([
            'nome' => 'Usuário vinculado',
            'email' => 'usuario.vinculado@example.test',
            'senha' => 'senha-de-teste',
            'cpf' => '123.456.789-00',
            'data_nascimento' => '1990-01-01',
        ]);
        $funcionario = Funcionario::query()->create([
            'nome' => 'Ana Teste',
            'email' => 'ana.teste@example.test',
            'cargo' => 'Técnica',
            'cpf' => '444.444.444-44',
            'data_de_nascimento' => '2000-03-14',
            'usuario' => $usuario->id,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('editar_funcionario', $funcionario->id))
            ->assertOk()
            ->assertSee('Editar funcionário')
            ->assertSee('value="Ana Teste"', false)
            ->assertSee('value="ana.teste@example.test"', false)
            ->assertSee('value="Técnica"', false)
            ->assertSee('value="444.444.444-44"', false)
            ->assertSee('value="2000-03-14"', false)
            ->assertSee('Usuário vinculado')
            ->assertSee('usuario.vinculado@example.test')
            ->assertSee(route('admin.funcionarios.update', $funcionario), false);
    }

    public function test_guest_cannot_open_employee_details(): void
    {
        $funcionario = $this->createFuncionario();

        $this->get('/editar_funcionario/'.$funcionario->id)
            ->assertRedirectToRoute('login');
    }

    public function test_unknown_employee_id_returns_not_found(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')
            ->get('/editar_funcionario/999999')
            ->assertNotFound();
    }

    private function createFuncionario(): Funcionario
    {
        return Funcionario::query()->create([
            'nome' => 'Ana Teste',
            'email' => 'ana.teste@example.test',
        ]);
    }
}
