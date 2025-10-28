<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam_settings extends Model
{
    /** @use HasFactory<\Database\Factories\ExamSettingsFactory> */
    use HasFactory;

    protected $fillable = [
        'exam_id',
        'shuffle_questions',
        'shuffle_choices',
        'show_results_immediately',
        'allow_retakes',
        'max_attempts',
        'passing_score'
    ];
    protected $casts = [
        'shuffle_questions'       => 'boolean',
        'shuffle_choices'         => 'boolean',
        'show_results_immediately'=> 'boolean',
        'allow_retakes'           => 'boolean',
        'max_attempts'            => 'integer',
        'passing_score'           => 'decimal:2',
    ];
    public function exam(){
        return $this->belongsTo(Exams::class, 'exam_id');
    }
    public function scopeAllowingRetakes($query){
        return $query->where('allow_retakes', true);
    }
    public function scopeWithShuffledQuestions($query){
        return $query->where('shuffle_questions', true);
    }
    public function scopeWithImmediateResults($query){
        return $query->where('show_results_immediately', true);
    }
    public function hasAttemptLimit(): bool {
        return !is_null($this->max_attempts) && $this->max_attempts > 0;
    }
    public function isRetakeAllowed (): bool {
        return $this->allow_retakes;
    }
    public function shouldShuffleQuestions(): bool {
        return $this->shuffle_questions;
    }
    public function shouldShuffleChoices(): bool {
        return $this->shuffle_choices;
    }
    public function shouldShowResultsImmediately(): bool {
        return $this->show_results_immediately;
    }

}
