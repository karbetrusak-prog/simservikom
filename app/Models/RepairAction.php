<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepairAction extends Model
{
    protected $table = 'repair_actions';

    protected $fillable = [
        'service_request_id',
        'technician_id',
        'diagnosis_id',
        'action_description',
        'action_date',
        'action_status',
        'result',
        'notes',
    ];

    protected $casts = [
        'action_date' => 'datetime',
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

    public function diagnosis(): BelongsTo
    {
        return $this->belongsTo(
            Diagnosis::class,
            'diagnosis_id'
        );
    }
}