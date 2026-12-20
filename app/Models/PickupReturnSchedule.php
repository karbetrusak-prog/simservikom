<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PickupReturnSchedule extends Model
{
    protected $table = 'pickup_return_schedules';

    protected $fillable = [
        'service_request_id',
        'schedule_type',
        'method',
        'recipient_name',
        'contact_number',
        'address',
        'scheduled_at',
        'assigned_staff_id',
        'courier_name',
        'courier_service',
        'courier_fee',
        'schedule_status',
        'customer_approved_fee',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'courier_fee' => 'decimal:2',
        'customer_approved_fee' => 'boolean',
    ];
}