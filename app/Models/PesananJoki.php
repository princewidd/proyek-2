<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class PesananJoki extends Model
{
    protected $table = 'pesanan_joki';

    protected $fillable = ['user_id', 'paket_joki_id', 'email_akun', 'password_akun', 'catatan', 'status'];

    protected function casts(): array
    {
        return [
            'password_akun' => 'encrypted',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function paketJoki()
    {
        return $this->belongsTo(PaketJoki::class);
    }

    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function review(): MorphOne
    {
        return $this->morphOne(Review::class, 'reviewable');
    }
}
