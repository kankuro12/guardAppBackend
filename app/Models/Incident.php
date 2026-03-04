<?php

namespace App\Models;

use App\Models\Scopes\OrganizationScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id', 'site_id', 'guard_id',
        'title', 'description', 'occurred_at', 'severity', 'status',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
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

    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    public function guardRecord()
    {
        return $this->belongsTo(Guard::class);
    }

    public function photos()
    {
        return $this->hasMany(IncidentPhoto::class);
    }

    public function comments()
    {
        return $this->hasMany(IncidentComment::class)->latest();
    }
}
