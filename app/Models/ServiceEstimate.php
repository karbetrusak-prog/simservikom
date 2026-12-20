<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceEstimate extends Model
{
    protected $table = 'service_estimates';

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'estimate_id');
    }
}
