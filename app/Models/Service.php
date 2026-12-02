<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
  protected $fillable = [
    'nama_layanan',
    'deskripsi',
    'harga_standar',
    'satuan',
    'estimasi_hari',
    'gambar',
    'status',
  ];

  public function orders(): HasMany
  {
      return $this->hasMany(Order::class, 'layanan_id');
  }
}