<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceEstimate extends Model
{
    protected $table = 'service_estimates';

    protected $fillable = [
        'service_request_id',
        'diagnosis_id',
        'revision_no',
        'created_by',
        'labor_cost',
        'other_cost',
        'total_cost',
        'estimated_duration',
        'estimate_status',
        'notes',
        'sent_at',
    ];

    protected $casts = [
        'labor_cost' => 'decimal:2',
        'other_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'sent_at' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(EstimateItem::class, 'estimate_id');
    }
}