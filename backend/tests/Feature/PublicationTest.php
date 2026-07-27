<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Publication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_usuario_nao_autenticado_nao_acessa_publicacoes()
    {
        $this->getJson('/api/publications')->assertStatus(401);
    }

    public function test_usuario_pode_fazer_login()
    {
        $user = User::factory()->create();
        $this->postJson('/api/login', ['email' => $user->email, 'password' => 'password'])
            ->assertStatus(200);
    }

    public function test_usuario_pode_criar_publicacao()
    {
        $user = User::factory()->create();
        $this->actingAs($user)->postJson('/api/publications', [
            'title' => 'Teste',
            'content' => 'Conteúdo',
            'social_network' => 'instagram',
            'status' => 'draft'
        ])->assertStatus(201);
    }

    public function test_usuario_pode_listar_publicacoes()
    {
        $user = User::factory()->create();
        $this->actingAs($user)->getJson('/api/publications')->assertStatus(200);
    }

    public function test_usuario_pode_editar_publicacao()
    {
        $user = User::factory()->create();
        $pub = Publication::factory()->create(['user_id' => $user->id, 'status' => 'draft']);

        $this->actingAs($user)->putJson("/api/publications/{$pub->id}", ['title' => 'Novo Titulo'])
            ->assertStatus(200);
    }

    public function test_usuario_pode_excluir_publicacao()
    {
        $user = User::factory()->create();
        $pub = Publication::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)->deleteJson("/api/publications/{$pub->id}")
            ->assertStatus(204);
    }

    public function test_nao_pode_agendar_publicacao_com_data_passada()
    {
        $user = User::factory()->create();
        $this->actingAs($user)->postJson('/api/publications', [
            'title' => 'Teste',
            'status' => 'scheduled',
            'scheduled_at' => '2020-01-01'
        ])->assertStatus(422);
    }
}
