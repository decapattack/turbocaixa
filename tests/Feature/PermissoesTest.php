<?php

namespace Tests\Feature;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermissoesTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        
        Permission::create(['name' => 'ver_relatorios']);
        Permission::create(['name' => 'criar_produtos']);
        $role = Role::create(['name' => 'financeiro']);
        $role->givePermissionTo('ver_relatorios');
    }

    public function test_acesso_a_rota_protegida_sem_autenticacao(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_verificacao_de_role(): void
    {
        $user = User::factory()->create();
        $user->assignRole('financeiro');

        $this->assertTrue($user->hasRole('financeiro'));
        $this->assertFalse($user->hasRole('super_admin'));
    }

    public function test_verificacao_de_permission(): void
    {
        $user = User::factory()->create();
        $user->assignRole('financeiro');

        $this->assertTrue($user->hasPermissionTo('ver_relatorios'));
        $this->assertFalse($user->hasPermissionTo('criar_produtos'));
    }
}
