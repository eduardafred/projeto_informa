<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Eloquent\Model;

class Question extends Model
{
    /** @use HasFactory<\Database\Factories\QuestionFactory> */
    use HasFactory;
    protected $connection = 'mongodb';
    
    protected $fillable = [
        'content',
        'eixo_id',
        'user_id',
    ];

    public function eixo()
    {
        return $this->belongsTo(Eixo::class);
    }

    public function reply()
    {
        return $this->hasMany(Reply::class);
    }
}
