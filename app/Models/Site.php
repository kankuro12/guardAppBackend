<?php

namespace App\Models;

use App\Models\Scopes\OrganizationScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Site extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id', 'client_id', 'supervisor_id', 'name',
        'address', 'geo_lat', 'geo_lng', 'required_guards_count', 'status',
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

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function guards()
    {
        return $this->belongsToMany(Guard::class, 'site_guard')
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
