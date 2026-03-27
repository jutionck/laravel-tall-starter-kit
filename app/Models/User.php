<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'phone',
        'avatar',
        'last_login_at',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public static function roleContexts(): array
    {
        return [
            'operator' => [
                'label' => 'Administrator',
                'dashboard_route' => 'operator.dashboard',
                'dashboard_permission' => 'operator.dashboard.view',
            ],
            // Add new application specific roles here
        ];
    }

    public function availableRoleContexts(): array
    {
        $available = [];

        foreach (self::roleContexts() as $roleName => $context) {
            if ($this->hasRole($roleName) && $this->can($context['dashboard_permission'])) {
                $available[$roleName] = $context;
            }
        }

        return $available;
    }

    public function resolveActiveRole(?string $requestedRole = null): ?string
    {
        $available = $this->availableRoleContexts();

        if ($requestedRole && array_key_exists($requestedRole, $available)) {
            return $requestedRole;
        }

        return array_key_first($available);
    }

    public function dashboardRouteForRole(?string $roleName): ?string
    {
        if (! $roleName) {
            return null;
        }

        return self::roleContexts()[$roleName]['dashboard_route'] ?? null;
    }

    public function roleLabel(?string $roleName): string
    {
        if (! $roleName) {
            return 'Pengguna';
        }

        return self::roleContexts()[$roleName]['label'] ?? (string) str($roleName)->replace('_', ' ')->title();
    }
}
