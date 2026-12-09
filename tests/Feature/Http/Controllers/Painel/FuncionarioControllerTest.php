<?php

namespace Tests\Feature\Http\Controllers\Painel;

use App\Models\Admin;
use App\Models\Chave;
use App\Models\Emprestimo;
use App\Models\Funcionario;
use App\Models\LogEmprestimo;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FuncionarioControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_create_funcionario_with_an_image(): void
    {
        Storage::fake('public');

        $response = $this->actingAs(Admin::factory()->create(), 'admin')
            ->from(route('admin.dashboard'))
            ->post(route('admin.funcionarios.store'), [
                'nome' => 'Ana Teste',
                'email' => 'ana.teste@example.test',
                'cargo' => 'Instrutora',
                'imagem' => UploadedFile::fake()->image('funcionaria.jpg'),
            ]);

        $response->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('status');

        $funcionario = Funcionario::query()->firstOrFail();
        $this->assertSame('Instrutora', $funcionario->cargo);
        Storage::disk('public')->assertExists($funcionario->imagem);
    }

    public function test_admin_can_update_funcionario_and_replace_its_image(): void
    {
        Storage::fake('public');
        $funcionario = $this->createFuncionario();
        $imagemAnterior = 'imagens/funcionarios/anterior.jpg';
        Storage::disk('public')->put($imagemAnterior, 'imagem anterior');
        $funcionario->update(['imagem' => $imagemAnterior]);

        $response = $this->actingAs(Admin::factory()->create(), 'admin')
            ->from(route('admin.dashboard'))
            ->put(route('admin.funcionarios.update', $funcionario), [
                'nome' => 'Ana Martins',
                'email' => $funcionario->email,
                'cargo' => 'Coordenadora',
                'imagem' => UploadedFile::fake()->image('nova-imagem.jpg'),
            ]);

        $response->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('status');

        $funcionario->refresh();
        $this->assertSame('Ana Martins', $funcionario->nome);
        $this->assertSame('Coordenadora', $funcionario->cargo);
        Storage::disk('public')->assertExists($funcionario->imagem);
        Storage::disk('public')->assertMissing($imagemAnterior);
    }

    public function test_admin_can_delete_funcionario_with_closed_loans_and_their_history(): void
    {
        Storage::fake('public');
        $funcionario = $this->createFuncionario();
        $funcionario->update(['imagem' => 'imagens/funcionarios/ana.jpg']);
        $chave = Chave::factory()->create();
        $emprestimo = Emprestimo::query()->create([
            'funcionario_id' => $funcionario->id,
            'chave_id' => $chave->id,
            'data_retirada' => '2026-10-15',
            'hora_retirada' => '08:00:00',
            'data_devolucao' => '2026-10-15',
            'hora_devolucao' => '09:00:00',
            'status' => 'Devolvido',
            'imagem' => 'imagens/emprestimos/registro.jpg',
        ]);
        $log = LogEmprestimo::query()->create([
            'emprestimo_id' => $emprestimo->id,
            'acao' => 'Devolução registrada',
        ]);
        Storage::disk('public')->put('imagens/funcionarios/ana.jpg', 'imagem');
        Storage::disk('public')->put('imagens/emprestimos/registro.jpg', 'imagem');

        $response = $this->actingAs(Admin::factory()->create(), 'admin')
            ->from(route('admin.dashboard'))
            ->delete(route('admin.funcionarios.destroy', $funcionario));

        $response->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('status');
        $this->assertModelMissing($funcionario);
        $this->assertModelMissing($emprestimo);
        $this->assertModelMissing($log);
        Storage::disk('public')->assertMissing('imagens/funcionarios/ana.jpg');
        Storage::disk('public')->assertMissing('imagens/emprestimos/registro.jpg');
    }

    public function test_admin_can_delete_funcionario_without_loan_history(): void
    {
        Storage::fake('public');
        $funcionario = $this->createFuncionario();

        $response = $this->actingAs(Admin::factory()->create(), 'admin')
            ->from(route('admin.dashboard'))
            ->delete(route('admin.funcionarios.destroy', $funcionario));

        $response->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('status');
        $this->assertModelMissing($funcionario);
    }

    public function test_admin_cannot_delete_funcionario_with_an_active_loan(): void
    {
        $funcionario = $this->createFuncionario();
        $chave = Chave::factory()->create(['status' => 'Emprestada']);
        $emprestimo = Emprestimo::query()->create([
            'funcionario_id' => $funcionario->id,
            'chave_id' => $chave->id,
            'status' => 'Em andamento',
        ]);

        $response = $this->actingAs(Admin::factory()->create(), 'admin')
            ->from(route('admin.dashboard'))
            ->delete(route('admin.funcionarios.destroy', $funcionario));

        $response->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('error');
        $this->assertModelExists($funcionario);
        $this->assertModelExists($emprestimo);
    }

    public function test_guest_cannot_delete_funcionario(): void
    {
        $funcionario = $this->createFuncionario();

        $this->delete(route('admin.funcionarios.destroy', $funcionario))
            ->assertRedirectToRoute('admin.login');
    }

    private function createFuncionario(): Funcionario
    {
        return Funcionario::query()->create([
            'nome' => 'Ana Teste',
            'email' => 'ana.teste@example.test',
        ]);
    }
}
