<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $fillable = [
        'nama',
        'email',
        'nomor_whatsapp',
        'catatan',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'klien_id');
    }
}