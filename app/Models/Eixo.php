<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Eloquent\Model;
use Illuminate\Support\Str;

class Eixo extends Model
{
    /** @use HasFactory<\Database\Factories\EixoFactory> */
    use HasFactory;
    protected $fillable = [
        'name',
        'user_id',
    ];

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    protected static function booted()
    {
        static::saving(function ($eixo) {
            $eixo->slug = Str::slug($eixo->name);
        });
    }
}
