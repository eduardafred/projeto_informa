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
        'denuncias_quant',
    ];

    public function eixo()
    {
        return $this->belongsTo(Eixo::class);
    }

    public function replies()
    {
        return $this->hasMany(Reply::class, 'question_id', '_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected static function booted()
    {
        static::deleting(function ($question) {
            Reply::where('question_id', $question->_id)->delete();
        });
    }
}
