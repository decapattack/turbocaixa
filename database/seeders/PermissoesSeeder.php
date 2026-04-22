<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class PermissoesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Modulos
        $modulos = [
            'empresa', 'clientes', 'fornecedores', 'produtos', 'categorias', 'pedidos', 'usuarios', 'relatorios'
        ];

        // Create permissions
        foreach ($modulos as $modulo) {
            Permission::create(['name' => "ver_{$modulo}"]);
            Permission::create(['name' => "criar_{$modulo}"]);
            Permission::create(['name' => "editar_{$modulo}"]);
            Permission::create(['name' => "excluir_{$modulo}"]);
        }

        // Create roles and assign created permissions
        $roleSuperAdmin = Role::create(['name' => 'super_admin']);
        // super_admin tem todas as permissoes via Gate::before em AuthServiceProvider (ou AppServiceProvider em Laravel 11)

        $roleAdmin = Role::create(['name' => 'administrador']);
        $roleAdmin->givePermissionTo(Permission::all());

        $roleVendedor = Role::create(['name' => 'vendedor']);
        $roleVendedor->givePermissionTo([
            'ver_clientes', 'criar_clientes', 'editar_clientes',
            'ver_produtos', 'ver_categorias',
            'ver_pedidos', 'criar_pedidos', 'editar_pedidos'
        ]);

        $roleFinanceiro = Role::create(['name' => 'financeiro']);
        $roleFinanceiro->givePermissionTo([
            'ver_relatorios'
        ]);

        $roleEstoque = Role::create(['name' => 'estoque']);
        $roleEstoque->givePermissionTo([
            'ver_produtos', 'criar_produtos', 'editar_produtos',
            'ver_categorias', 'criar_categorias', 'editar_categorias',
            'ver_fornecedores', 'criar_fornecedores', 'editar_fornecedores'
        ]);

        $roleGerente = Role::create(['name' => 'gerente']);
        $roleGerente->givePermissionTo(Permission::all());

        // Create default user
        $user = User::firstOrCreate(
            ['email' => 'admin@erp.com'],
            [
                'name' => 'Super Administrador',
                'password' => bcrypt('password'),
            ]
        );
        
        $user->assignRole($roleSuperAdmin);
    }
}
