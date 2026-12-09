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

class ChaveControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_create_key_with_an_image(): void
    {
        Storage::fake('public');

        $response = $this->actingAs(Admin::factory()->create(), 'admin')
            ->from(route('admin.dashboard'))
            ->post(route('admin.chaves.store'), [
                'nome_chave' => 'Chave do laboratório',
                'localizacao' => 'Bloco A',
                'status' => 'Disponível',
                'imagem' => UploadedFile::fake()->image('chave.jpg'),
            ]);

        $response->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('status');

        $chave = Chave::query()->firstOrFail();
        Storage::disk('public')->assertExists($chave->imagem);
    }

    public function test_admin_can_update_key_and_upload_an_image(): void
    {
        Storage::fake('public');
        $chave = Chave::factory()->create();

        $response = $this->actingAs(Admin::factory()->create(), 'admin')
            ->from(route('admin.dashboard'))
            ->put(route('admin.chaves.update', $chave), [
                'nome_chave' => 'Chave atualizada',
                'localizacao' => 'Bloco C',
                'status' => 'Disponível',
                'imagem' => UploadedFile::fake()->image('chave.jpg'),
            ]);

        $response->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('status');

        $chave->refresh();
        $this->assertSame('Chave atualizada', $chave->nome_chave);
        $this->assertSame('Bloco C', $chave->localizacao);
        Storage::disk('public')->assertExists($chave->imagem);
    }

    public function test_admin_can_delete_key_with_closed_loans_and_their_history(): void
    {
        Storage::fake('public');
        $funcionario = $this->createFuncionario();
        $chave = Chave::factory()->create(['imagem' => 'imagens/chaves/chave.jpg']);
        $emprestimo = $this->createEmprestimo($funcionario, $chave, 'Devolvido');
        $emprestimo->update(['imagem' => 'imagens/emprestimos/registro.jpg']);
        $log = LogEmprestimo::query()->create([
            'emprestimo_id' => $emprestimo->id,
            'acao' => 'Devolução registrada',
        ]);
        Storage::disk('public')->put($chave->imagem, 'imagem da chave');
        Storage::disk('public')->put($emprestimo->imagem, 'imagem do empréstimo');

        $response = $this->actingAs(Admin::factory()->create(), 'admin')
            ->from(route('admin.dashboard'))
            ->delete(route('admin.chaves.destroy', $chave));

        $response->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('status');
        $this->assertModelMissing($chave);
        $this->assertModelMissing($emprestimo);
        $this->assertModelMissing($log);
        Storage::disk('public')->assertMissing('imagens/chaves/chave.jpg');
        Storage::disk('public')->assertMissing('imagens/emprestimos/registro.jpg');
    }

    public function test_admin_can_delete_key_without_loan_history(): void
    {
        Storage::fake('public');
        $chave = Chave::factory()->create();

        $response = $this->actingAs(Admin::factory()->create(), 'admin')
            ->from(route('admin.dashboard'))
            ->delete(route('admin.chaves.destroy', $chave));

        $response->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('status');
        $this->assertModelMissing($chave);
    }

    public function test_admin_cannot_delete_key_with_an_active_loan(): void
    {
        $funcionario = $this->createFuncionario();
        $chave = Chave::factory()->create(['status' => 'Emprestada']);
        $emprestimo = $this->createEmprestimo($funcionario, $chave, 'Em andamento');

        $response = $this->actingAs(Admin::factory()->create(), 'admin')
            ->from(route('admin.dashboard'))
            ->delete(route('admin.chaves.destroy', $chave));

        $response->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('error');
        $this->assertModelExists($chave);
        $this->assertModelExists($emprestimo);
    }

    private function createFuncionario(): Funcionario
    {
        return Funcionario::query()->create([
            'nome' => 'Ana Teste',
            'email' => 'ana.teste@example.test',
        ]);
    }

    private function createEmprestimo(Funcionario $funcionario, Chave $chave, string $status): Emprestimo
    {
        return Emprestimo::query()->create([
            'funcionario_id' => $funcionario->id,
            'chave_id' => $chave->id,
            'data_retirada' => '2026-10-15',
            'hora_retirada' => '08:00:00',
            'data_devolucao' => $status === 'Devolvido' ? '2026-10-15' : null,
            'hora_devolucao' => $status === 'Devolvido' ? '09:00:00' : null,
            'status' => $status,
        ]);
    }
}
