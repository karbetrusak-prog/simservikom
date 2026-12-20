<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diagnosis extends Model
{
    protected $table = 'diagnoses';

    protected $primaryKey = 'id';

    protected $fillable = [
        'repair_action_id',
        'hasil_diagnosis',
        'catatan',
    ];
}
