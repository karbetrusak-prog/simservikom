<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MServiceRequest extends Model
{
    protected $table = 'service_requests';

    protected $fillable = [
        'request_code',
        'customer_id',
        'service_type_id',
        'device_category',
        'device_brand',
        'device_model',
        'serial_number',
        'customer_complaint',
        'request_method',
        'request_status',
        'submitted_at',
        'notes',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'service_request_id');
    }

    public function estimates()
    {
        return $this->hasMany(ServiceEstimate::class, 'service_request_id');
    }

    public function pickupReturnSchedules()
    {
        return $this->hasMany(PickupReturnSchedule::class, 'service_request_id');
    }
}