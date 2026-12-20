<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MNotifikasi extends Model
{
    protected $table = 'notifications';

    protected $primaryKey = 'id';

    protected $fillable = [
        'user_id',
        'service_request_id',
        'title',
        'message',
        'notification_type',
        'target_url',
        'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi ke User / Pelanggan
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'user_id',
            'id'
        );
    }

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
}
