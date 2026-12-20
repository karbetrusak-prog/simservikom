<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    protected $table = 'service_requests';

    protected $guarded = [];

    public function workLogs()
    {
        return $this->hasMany(WorkLog::class, 'service_request_id');
    }


    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'service_request_id');
    }

}