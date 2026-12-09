<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Chave;
use App\Models\Emprestimo;
use App\Models\Funcionario;
use App\Models\LogEmprestimo;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LegacyChaveRoutesTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_cannot_use_admin_key_routes(): void
    {
        $this->getJson('/api/listar_chaves')->assertUnauthorized();
    }

    public function test_admin_can_list_keys_from_the_api(): void
    {
        $this->actingAs(Admin::factory()->create(), 'admin');
        $chave = Chave::factory()->create(['nome_chave' => 'Chave da biblioteca']);

        $this->getJson('/api/listar_chaves')
            ->assertOk()
            ->assertJsonPath('chaves.0.id', $chave->id);
    }

    public function test_admin_can_create_a_key_with_an_image_through_the_api(): void
    {
        Storage::fake('public');
        $this->actingAs(Admin::factory()->create(), 'admin');

        $response = $this->post('/api/salvar_chave', [
            'nome_chave' => 'Chave do laboratório',
            'localizacao' => 'Bloco A',
            'status' => 'Disponível',
            'imagem' => UploadedFile::fake()->image('chave.jpg'),
        ]);

        $response->assertCreated()->assertJsonPath('erro', 'n');

        $chave = Chave::query()->firstOrFail();
        Storage::disk('public')->assertExists($chave->imagem);
    }

    public function test_admin_can_update_a_key_and_replace_its_image_through_the_api(): void
    {
        Storage::fake('public');
        $this->actingAs(Admin::factory()->create(), 'admin');
        $imagemAnterior = 'imagens/chaves/anterior.jpg';
        Storage::disk('public')->put($imagemAnterior, 'imagem anterior');
        $chave = Chave::factory()->create(['imagem' => $imagemAnterior]);

        $response = $this->post('/api/alterar_chave', [
            '_method' => 'PUT',
            'id' => $chave->id,
            'nome_chave' => 'Chave atualizada',
            'localizacao' => 'Bloco C',
            'status' => 'Disponível',
            'imagem' => UploadedFile::fake()->image('nova-chave.jpg'),
        ]);

        $response->assertOk()->assertJsonPath('erro', 'n');
        $this->assertSame('Chave atualizada', $chave->fresh()->nome_chave);
        Storage::disk('public')->assertExists($chave->fresh()->imagem);
        Storage::disk('public')->assertMissing($imagemAnterior);
    }

    public function test_admin_can_delete_a_key_with_closed_loan_history_through_the_api(): void
    {
        Storage::fake('public');
        $this->actingAs(Admin::factory()->create(), 'admin');
        $funcionario = Funcionario::query()->create([
            'nome' => 'Ana Teste',
            'email' => 'ana.api@example.test',
        ]);
        $chave = Chave::factory()->create(['imagem' => 'imagens/chaves/chave.jpg']);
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
        Storage::disk('public')->put('imagens/chaves/chave.jpg', 'imagem da chave');
        Storage::disk('public')->put('imagens/emprestimos/registro.jpg', 'imagem do empréstimo');

        $response = $this->delete('/api/deletar_chave', ['id' => $chave->id]);

        $response->assertOk()->assertJsonPath('erro', 'n');
        $this->assertModelMissing($chave);
        $this->assertModelMissing($emprestimo);
        $this->assertModelMissing($log);
        Storage::disk('public')->assertMissing('imagens/chaves/chave.jpg');
        Storage::disk('public')->assertMissing('imagens/emprestimos/registro.jpg');
    }

    public function test_admin_cannot_delete_a_key_with_an_active_loan_through_the_api(): void
    {
        $this->actingAs(Admin::factory()->create(), 'admin');
        $funcionario = Funcionario::query()->create([
            'nome' => 'Ana Teste',
            'email' => 'ana.ativa@example.test',
        ]);
        $chave = Chave::factory()->create(['status' => 'Emprestada']);
        $emprestimo = Emprestimo::query()->create([
            'funcionario_id' => $funcionario->id,
            'chave_id' => $chave->id,
            'status' => 'Em andamento',
        ]);

        $response = $this->delete('/api/deletar_chave', ['id' => $chave->id]);

        $response->assertStatus(409)->assertJsonPath('erro', 's');
        $this->assertModelExists($chave);
        $this->assertModelExists($emprestimo);
    }
}
