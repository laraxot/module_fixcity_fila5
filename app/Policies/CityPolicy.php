<?php

declare(strict_types=1);

namespace Modules\Fixcity\Policies;

use Modules\Fixcity\Models\City;
use Modules\Xot\Contracts\UserContract;

/**
 * Il catalogo degli enti (contatti, PEC, responsabili, stato commerciale del tenant) e' della piattaforma, non del
 * singolo Comune: lo gestisce l'amministratore o chi ha i permessi `city.*`. Gli operatori di un ente non lo vedono.
 *
 * @see ../../docs/contracts/city-catalog.md
 */
final class CityPolicy extends BasePolicy
{
    public function viewAny(UserContract $user): bool
    {
        return $user->hasRole('admin') || $user->hasPermissionToOrCreate('city.viewAny');
    }

    public function view(UserContract $user, City $_city): bool
    {
        return $user->hasRole('admin') || $user->hasPermissionToOrCreate('city.view');
    }

    public function create(UserContract $user): bool
    {
        return $user->hasRole('admin') || $user->hasPermissionToOrCreate('city.create');
    }

    /**
     * Comprende la verifica del dominio, che scrive sul record.
     */
    public function update(UserContract $user, City $_city): bool
    {
        return $user->hasRole('admin') || $user->hasPermissionToOrCreate('city.update');
    }

    public function delete(UserContract $user, City $_city): bool
    {
        return $user->hasRole('admin') || $user->hasPermissionToOrCreate('city.delete');
    }

    public function deleteAny(UserContract $user): bool
    {
        return $user->hasRole('admin') || $user->hasPermissionToOrCreate('city.delete');
    }
}
