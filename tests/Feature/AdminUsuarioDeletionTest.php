<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminUsuarioDeletionTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_dashboard_shows_a_delete_form_for_each_usuario(): void
    {
        $admin = Admin::factory()->create();
        $usuario = $this->createUsuario();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertSee('Usuários cadastrados')
            ->assertSee(route('legacy.usuarios.destroy'), false)
            ->assertSee('<input type="hidden" name="id" value="'.$usuario->id.'">', false)
            ->assertSee('Excluir');
    }

    public function test_admin_can_delete_usuario_and_its_profile_image_from_the_dashboard(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('imagens/usuarios/usuario.png', 'imagem');
        $admin = Admin::factory()->create();
        $usuario = $this->createUsuario([
            'imagem' => 'imagens/usuarios/usuario.png',
        ]);

        $this->actingAs($admin, 'admin')
            ->delete(route('legacy.usuarios.destroy'), ['id' => $usuario->id])
            ->assertRedirectToRoute('admin.dashboard')
            ->assertSessionHas('status', 'Usuário excluído com sucesso.');

        $this->assertDatabaseMissing('usuario', ['id' => $usuario->id]);
        Storage::disk('public')->assertMissing('imagens/usuarios/usuario.png');
    }

    public function test_admin_can_delete_usuario_with_a_json_request(): void
    {
        $admin = Admin::factory()->create();
        $usuario = $this->createUsuario();

        $this->actingAs($admin, 'admin')
            ->deleteJson(route('legacy.usuarios.destroy'), ['id' => $usuario->id])
            ->assertOk()
            ->assertExactJson([
                'message' => 'Usuário excluído com sucesso.',
                'erro' => 'n',
            ]);

        $this->assertDatabaseMissing('usuario', ['id' => $usuario->id]);
    }

    public function test_guest_cannot_delete_usuario(): void
    {
        $usuario = $this->createUsuario();

        $this->delete(route('legacy.usuarios.destroy'), ['id' => $usuario->id])
            ->assertUnauthorized();

        $this->assertModelExists($usuario);
    }

    public function test_delete_requires_an_existing_usuario_id(): void
    {
        $admin = Admin::factory()->create();
        $usuario = $this->createUsuario();

        $this->actingAs($admin, 'admin')
            ->deleteJson(route('legacy.usuarios.destroy'))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('id');

        $this->assertModelExists($usuario);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createUsuario(array $attributes = []): Usuario
    {
        return Usuario::query()->create(array_merge([
            'nome' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'senha' => 'SenhaTeste123!',
            'cpf' => fake()->unique()->numerify('###########'),
            'data_nascimento' => '1995-04-12',
        ], $attributes));
    }
}
