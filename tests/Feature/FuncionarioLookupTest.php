<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Funcionario;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class FuncionarioLookupTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_cadastro_page_contains_employee_lookup(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.cadastro_funcionario'))
            ->assertOk()
            ->assertSee('id="id_funcionario"', false)
            ->assertSee(route('legacy.funcionarios.show'), false)
            ->assertSee(url('/editar_funcionario'), false);
    }

    public function test_admin_can_fetch_employee_details_by_id(): void
    {
        $admin = Admin::factory()->create();
        $funcionario = $this->createFuncionario();

        $this->actingAs($admin, 'admin')
            ->getJson(route('legacy.funcionarios.show', ['id' => $funcionario->id]))
            ->assertOk()
            ->assertJsonPath('erro', 'n')
            ->assertJsonPath('funcionario.id', $funcionario->id)
            ->assertJsonPath('funcionario.nome', 'Ana Teste')
            ->assertJsonPath('funcionario.email', 'ana.teste@example.com')
            ->assertJsonPath('funcionario.cpf', '444.444.444-44');
    }

    public function test_guest_cannot_fetch_employee_details(): void
    {
        $funcionario = $this->createFuncionario();

        $this->getJson(route('legacy.funcionarios.show', ['id' => $funcionario->id]))
            ->assertUnauthorized();
    }

    private function createFuncionario(): Funcionario
    {
        return Funcionario::query()->create([
            'nome' => 'Ana Teste',
            'email' => 'ana.teste@example.com',
            'cargo' => 'Técnica',
            'cpf' => '444.444.444-44',
            'data_de_nascimento' => '2000-03-14',
        ]);
    }
}
