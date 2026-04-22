<?php

namespace App\Policies;

use App\Models\Cliente;
use App\Models\User;

class ClientePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('ver_cliente');
    }

    public function view(User $user, Cliente $cliente): bool
    {
        return $user->hasPermissionTo('ver_cliente');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('criar_cliente');
    }

    public function update(User $user, Cliente $cliente): bool
    {
        return $user->hasPermissionTo('editar_cliente');
    }

    public function delete(User $user, Cliente $cliente): bool
    {
        return $user->hasPermissionTo('excluir_cliente');
    }

    public function restore(User $user, Cliente $cliente): bool
    {
        return $user->hasPermissionTo('editar_cliente');
    }

    public function forceDelete(User $user, Cliente $cliente): bool
    {
        return $user->hasPermissionTo('excluir_cliente');
    }
}
