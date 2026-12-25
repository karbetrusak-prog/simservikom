<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $table = 'invoices';

    protected $fillable = [
        'invoice_code',
        'service_request_id',
        'estimate_id',
        'issued_by',
        'service_amount',
        'courier_amount',
        'discount_amount',
        'total_amount',
        'invoice_status',
        'customer_payment_choice',
        'customer_choice_at',
        'issued_at',
        'due_date',
        'notes',
    ];

    protected $casts = [
        'service_amount'      => 'decimal:2',
        'courier_amount'      => 'decimal:2',
        'discount_amount'     => 'decimal:2',
        'total_amount'        => 'decimal:2',
        'issued_at'           => 'datetime',
        'due_date'            => 'date',
        'customer_choice_at'  => 'datetime',
    ];

    public function serviceRequest()
    {
        return $this->belongsTo(MServiceRequest::class, 'service_request_id');
    }

    public function estimate()
    {
        return $this->belongsTo(ServiceEstimate::class, 'estimate_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'invoice_id');
    }
}