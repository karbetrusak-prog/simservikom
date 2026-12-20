<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkLog extends Model
{
    protected $table = 'work_logs';

    protected $fillable = [
        'service_request_id',
        'technician_id',
        'work_date',
        'work_description',
        'component_used',
        'quantity',
        'work_result',
        'work_status',
        'notes',
    ];

    protected $casts = [
        'work_date' => 'datetime',
        'quantity' => 'integer',
    ];

    public function serviceRequest(): BelongsTo
    {
        return $this->belongsTo(
            ServiceRequest::class,
            'service_request_id'
        );
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'technician_id'
        );
    }
}
