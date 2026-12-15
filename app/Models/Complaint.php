<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Complaint extends Model
{
    protected $fillable = [
        'company_id',
        'user_id',
        'service_id',
        'technician_id',
        'parent_complaint_id',
        'complaint_type',
        'requester_name',
        'requester_email',
        'requester_mobile',
        'vendor_id',
        'subject',
        'description',
        'status',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function parentComplaint(): BelongsTo
    {
        return $this->belongsTo(Complaint::class, 'parent_complaint_id');
    }

    public function childComplaints(): HasMany
    {
        return $this->hasMany(Complaint::class, 'parent_complaint_id');
    }
}
