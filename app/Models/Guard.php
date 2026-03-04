<?php

namespace App\Models;

use App\Models\Scopes\OrganizationScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guard extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id', 'user_id', 'employee_code',
        'id_proof_type', 'id_proof_number', 'emergency_contact',
        'joining_date', 'status',
    ];

    protected $casts = [
        'joining_date' => 'date',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new OrganizationScope);

        static::creating(function ($model) {
            if (app()->bound('currentOrganization') && ! $model->organization_id) {
                $model->organization_id = app('currentOrganization')->id;
            }
        });
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sites()
    {
        return $this->belongsToMany(Site::class, 'site_guard')
            ->withPivot('assigned_date')->withTimestamps();
    }

    public function rosters()
    {
        return $this->hasMany(Roster::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function incidents()
    {
        return $this->hasMany(Incident::class);
    }
}
