<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class question_options extends Model
{
    /** @use HasFactory<\Database\Factories\QuestionOptionsFactory> */
    use HasFactory;
    protected $fillable = [
        'question_id',
        'option_text',
        'is_correct',
        'sort_order',
        'option_label',
        'image_url',
        'explanation',
        'partial_credit',
    ];
    protected $casts = [
        'is_correct' => 'boolean',
        'sort_order' => 'integer',
        'partial_credit' => 'decimal:2',
    ];

    public function question(){
        return $this->belongsTo(Questions::class, 'question_id');
    }
    public function scopeCorrect($query){
        return $query->where('is_correct', true);
    }
    public function scopeIncorrect($query){
        return $query->where('is_correct', false);
    }
    public function hasImage(): bool {
        return !is_null($this->image_url);
    }
    public function hasExplanation(): bool {
        return !is_null($this->explanation) && trim($this->explanation) !== '';
    }
    

}
