<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MRiwayatStatusServis extends Model
{
    protected $table = 'service_request_status_histories';

    protected $primaryKey = 'id';

    protected $fillable = [
        'service_request_id',
        'old_status',
        'new_status',
        'changed_by',
        'description',
        'changed_at',
    ];

    protected $casts = [
        'changed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi ke Permintaan Servis
    |--------------------------------------------------------------------------
    */

    public function serviceRequest()
    {
        return $this->belongsTo(
            MServiceRequest::class,
            'service_request_id',
            'id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi ke Admin yang mengubah status
    |--------------------------------------------------------------------------
    */

    public function admin()
    {
        return $this->belongsTo(
            User::class,
            'changed_by',
            'id'
        );
    }
}
