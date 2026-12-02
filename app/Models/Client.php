<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'nama',
        'email',
        'nomor_whatsapp',
        'catatan',
    ];
}