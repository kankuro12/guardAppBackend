<?php

namespace App\Models;

use App\Models\Scopes\OrganizationScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id', 'roster_id', 'guard_id', 'site_id', 'shift_id',
        'check_in_at', 'check_out_at', 'ip_address', 'latitude', 'longitude',
        'device_info', 'punch_status', 'date',
    ];

    protected $casts = [
        'check_in_at'  => 'datetime',
        'check_out_at' => 'datetime',
        'date'         => 'date',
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

    public function roster()
    {
        return $this->belongsTo(Roster::class);
    }

    public function guardRecord()
    {
        return $this->belongsTo(Guard::class);
    }

    public function site()
    {
        return $this->belongsTo(Site::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }
}
