<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

#[Fillable(['company_id', 'name', 'email', 'username', 'phone', 'password', 'role', 'status'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_SUPER_ADMIN = 'SUPER_ADMIN';
    public const ROLE_ADMIN = 'ADMIN';
    public const ROLE_ACCOUNTANT = 'ACCOUNTANT';
    public const ROLE_HR = 'HR';
    public const ROLE_USER = 'USER';
    public const ROLE_EMPLOYEE = 'EMPLOYEE';

    public const ALL_ROLES = [
        self::ROLE_SUPER_ADMIN,
        self::ROLE_ADMIN,
        self::ROLE_ACCOUNTANT,
        self::ROLE_HR,
        self::ROLE_USER,
        self::ROLE_EMPLOYEE,
    ];

    public const COMPANY_ROLES = [
        self::ROLE_ADMIN,
        self::ROLE_ACCOUNTANT,
        self::ROLE_HR,
        self::ROLE_USER,
        self::ROLE_EMPLOYEE,
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isActive(): bool
    {
        return $this->status === 'ACTIVE';
    }

    /**
     * Invalidate all active sessions and remember-me tokens for this user.
     */
    public function invalidateSessions(): void
    {
        $this->forceFill([
            'remember_token' => Str::random(60),
            'session_version' => ((int) ($this->session_version ?? 1)) + 1,
        ])->save();

        if (config('session.driver') === 'database' && Schema::hasTable(config('session.table', 'sessions'))) {
            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $this->id)
                ->delete();
        }
    }

    /**
     * Count non-expired active database sessions for the given user IDs.
     *
     * @param  array<int, int|string>  $userIds
     * @return array<int|string, int>
     */
    public static function activeSessionCountsFor(array $userIds): array
    {
        if (
            empty($userIds)
            || config('session.driver') !== 'database'
            || ! Schema::hasTable(config('session.table', 'sessions'))
        ) {
            return [];
        }

        $cutoff = now()->subMinutes((int) config('session.lifetime', 120))->getTimestamp();

        return DB::table(config('session.table', 'sessions'))
            ->select('user_id', DB::raw('COUNT(*) as total'))
            ->whereIn('user_id', $userIds)
            ->where('last_activity', '>=', $cutoff)
            ->groupBy('user_id')
            ->pluck('total', 'user_id')
            ->toArray();
    }

    /**
     * Check whether the user holds a given permission (Super Admin has all).
     */
    public function hasPermission(string $permissionName): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        Permission::syncDefaultsIfEmpty();

        $permission = Permission::where('name', $permissionName)->first();
        if (! $permission) {
            return false;
        }

        $override = DB::table('user_permissions')
            ->where('user_id', $this->id)
            ->where('permission_id', $permission->id)
            ->value('allowed');

        if ($override !== null) {
            return (bool) $override;
        }

        return DB::table('role_permissions')
            ->where('role', $this->role)
            ->where('permission_id', $permission->id)
            ->exists();
    }

    /**
     * Return all effective permission names for this user.
     *
     * @return array<int, string>
     */
    public function effectivePermissions(): array
    {
        Permission::syncDefaultsIfEmpty();

        if ($this->isSuperAdmin()) {
            return Permission::pluck('name')->all();
        }

        $rolePermIds = DB::table('role_permissions')
            ->where('role', $this->role)
            ->pluck('permission_id')
            ->all();

        $overrides = DB::table('user_permissions')
            ->where('user_id', $this->id)
            ->pluck('allowed', 'permission_id')
            ->all();

        $effectiveIds = [];
        foreach (Permission::pluck('id') as $permId) {
            if (array_key_exists($permId, $overrides)) {
                if ((bool) $overrides[$permId]) {
                    $effectiveIds[] = $permId;
                }
            } elseif (in_array($permId, $rolePermIds, true)) {
                $effectiveIds[] = $permId;
            }
        }

        return Permission::whereIn('id', $effectiveIds)->pluck('name')->all();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
