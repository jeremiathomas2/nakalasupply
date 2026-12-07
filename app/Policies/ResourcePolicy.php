<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

abstract class ResourcePolicy
{
    /**
     * The resource key from config/admin_resources.php.
     */
    protected string $resource;

    public function viewAny(User $user): bool
    {
        return $this->allows($user, 'view');
    }

    public function view(User $user, Model $model): bool
    {
        return $this->allows($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->allows($user, 'create');
    }

    public function update(User $user, Model $model): bool
    {
        return $this->allows($user, 'update');
    }

    public function delete(User $user, Model $model): bool
    {
        return $this->allows($user, 'delete');
    }

    protected function allows(User $user, string $ability): bool
    {
        $permission = config("admin_resources.resources.{$this->resource}.permissions.{$ability}");

        return is_string($permission) && $user->can($permission);
    }
}
