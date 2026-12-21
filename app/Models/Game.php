<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = ['name', 'slug', 'img'];

    protected function gambarUrl(): Attribute
    {
        return Attribute::get(function () {
            if ($this->img === null || $this->img === '') {
                return null;
            }

            if (str_starts_with($this->img, 'games/')) {
                return asset('storage/'.$this->img);
            }

            $webp = pathinfo($this->img, PATHINFO_FILENAME).'.webp';

            if (is_file(public_path('img/beranda/'.$webp))) {
                return asset('img/beranda/'.$webp);
            }

            return asset('img/beranda/'.$this->img);
        });
    }
}
