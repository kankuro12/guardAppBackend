<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'email', 'phone', 'address',
        'logo', 'plan', 'status', 'owner_id',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function clients()
    {
        return $this->hasMany(Client::class);
    }

    public function sites()
    {
        return $this->hasMany(Site::class);
    }

    public function guards()
    {
        return $this->hasMany(Guard::class);
    }

    public function shifts()
    {
        return $this->hasMany(Shift::class);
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

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
