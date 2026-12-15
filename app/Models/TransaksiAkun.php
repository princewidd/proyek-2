<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class TransaksiAkun extends Model
{
    protected $table = 'transaksi_akun';

    protected $fillable = [
        'user_id',
        'akun_game_id',
        'harga_final',
        'status',
        'email_akun',
        'username_akun',
        'password_akun',
        'catatan_akun',
        'akun_dikirim_at',
    ];

    protected function casts(): array
    {
        return [
            'password_akun' => 'encrypted',
            'akun_dikirim_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function akunGame()
    {
        return $this->belongsTo(AkunGame::class);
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
