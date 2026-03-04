<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'organization_id',
        'name',
        'email',
        'password',
        'role',
        'phone',
        'photo',
        'status',
        'client_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ─── Role Helpers ────────────────────────────────────────────────────────

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles);
    }

    public function isOrgAdmin(): bool  { return $this->role === 'org_admin'; }
    public function isAdmin(): bool     { return $this->role === 'admin'; }
    public function isClient(): bool    { return $this->role === 'client'; }
    public function isGuard(): bool     { return $this->role === 'guard'; }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function guardProfile()
    {
        return $this->hasOne(Guard::class);
    }

    public function clientRecord()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function incidentComments()
    {
        return $this->hasMany(IncidentComment::class);
    }

    // ─── Dashboard URL Helper ─────────────────────────────────────────────────

    public function dashboardRoute(): string
    {
        $slug = $this->organization->slug ?? '';
        return match ($this->role) {
            'org_admin', 'admin' => route('admin.dashboard', $slug),
            'client'             => route('client.dashboard', $slug),
            'guard'              => route('guard.dashboard', $slug),
            default              => '/',
        };
    }
}
