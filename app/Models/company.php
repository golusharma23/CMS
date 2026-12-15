<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = [
        'name',
        'company_code',
        'vendor_code',
        'contact_email',
        'contact_phone',
        'max_services',
        'max_technicians',
        'unlimited_users',
        'max_users',
        'status',
    ];

    protected $casts = [
        'unlimited_users' => 'boolean',
    ];

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }
}
