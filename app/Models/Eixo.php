<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Eloquent\Model;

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
}
