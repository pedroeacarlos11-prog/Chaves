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

class EmprestimoControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_register_a_loan_with_an_image(): void
    {
        Storage::fake('public');
        $funcionario = $this->createFuncionario();
        $chave = Chave::factory()->create();

        $response = $this->actingAs(Admin::factory()->create(), 'admin')
            ->from(route('admin.dashboard'))
            ->post(route('admin.emprestimos.store'), [
                'funcionario_id' => $funcionario->id,
                'chave_id' => $chave->id,
                'data_retirada' => '2026-10-19',
                'hora_retirada' => '08:00',
                'imagem' => UploadedFile::fake()->image('registro.jpg'),
            ]);

        $response->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('status');

        $emprestimo = Emprestimo::query()->firstOrFail();
        Storage::disk('public')->assertExists($emprestimo->imagem);
        $this->assertSame('Emprestada', $chave->fresh()->status);
        $this->assertDatabaseHas('log_emprestimo', [
            'emprestimo_id' => $emprestimo->id,
            'acao' => 'Empréstimo registrado',
        ]);
    }

    public function test_admin_can_update_a_loan_and_replace_its_image(): void
    {
        Storage::fake('public');
        $funcionario = $this->createFuncionario();
        $chave = Chave::factory()->create(['status' => 'Emprestada']);
        $emprestimo = $this->createEmprestimo($funcionario, $chave);
        $imagemAnterior = 'imagens/emprestimos/anterior.jpg';
        Storage::disk('public')->put($imagemAnterior, 'imagem anterior');
        $emprestimo->update(['imagem' => $imagemAnterior]);

        $response = $this->actingAs(Admin::factory()->create(), 'admin')
            ->from(route('admin.dashboard'))
            ->put(route('admin.emprestimos.update', $emprestimo), [
                'funcionario_id' => $funcionario->id,
                'chave_id' => $chave->id,
                'data_retirada' => '2026-10-19',
                'hora_retirada' => '09:30',
                'status' => 'Em andamento',
                'imagem' => UploadedFile::fake()->image('nova-imagem.jpg'),
            ]);

        $response->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('status');

        $emprestimo->refresh();
        $this->assertSame('09:30', $emprestimo->hora_retirada);
        Storage::disk('public')->assertExists($emprestimo->imagem);
        Storage::disk('public')->assertMissing($imagemAnterior);
    }

    public function test_admin_can_delete_a_loan_and_its_history(): void
    {
        Storage::fake('public');
        $funcionario = $this->createFuncionario();
        $chave = Chave::factory()->create(['status' => 'Emprestada']);
        $emprestimo = $this->createEmprestimo($funcionario, $chave);
        $emprestimo->update(['imagem' => 'imagens/emprestimos/emprestimo.jpg']);
        $log = LogEmprestimo::query()->create([
            'emprestimo_id' => $emprestimo->id,
            'acao' => 'Empréstimo registrado',
        ]);
        Storage::disk('public')->put('imagens/emprestimos/emprestimo.jpg', 'imagem');

        $response = $this->actingAs(Admin::factory()->create(), 'admin')
            ->from(route('admin.dashboard'))
            ->delete(route('admin.emprestimos.destroy', $emprestimo));

        $response->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('status');
        $this->assertModelMissing($emprestimo);
        $this->assertModelMissing($log);
        $this->assertSame('Disponível', $chave->fresh()->status);
        Storage::disk('public')->assertMissing('imagens/emprestimos/emprestimo.jpg');
    }

    private function createFuncionario(): Funcionario
    {
        return Funcionario::query()->create([
            'nome' => 'Ana Teste',
            'email' => 'ana.teste@example.test',
        ]);
    }

    private function createEmprestimo(Funcionario $funcionario, Chave $chave): Emprestimo
    {
        return Emprestimo::query()->create([
            'funcionario_id' => $funcionario->id,
            'chave_id' => $chave->id,
            'data_retirada' => '2026-10-19',
            'hora_retirada' => '08:00:00',
            'status' => 'Em andamento',
        ]);
    }
}
