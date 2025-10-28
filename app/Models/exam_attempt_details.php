<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam_attempt_details extends Model
{
    /** @use HasFactory<\Database\Factories\ExamAttemptDetailsFactory> */
    use HasFactory;
    protected $fillable = [
        'exam_attempt_id',
        'question_id',
        'user_answer',
        'correct_answer',
        'is_correct',
        'points_earned',
        'points_possible',
        'answered_at',
        'time_taken_seconds'
    ];
    protected $casts = [
        'is_correct'        => 'boolean',
        'points_earned'    => 'decimal:2',
        'points_possible'  => 'decimal:2',
        'answered_at'      => 'datetime',
        'time_taken_seconds' => 'integer',
    ];
    public function examAttempt(){
        return $this->belongsTo(Exam_attempts::class, 'exam_attempt_id');
    }
    public function question(){
        return $this->belongsTo(Questions::class, 'question_id');
    }
    public function scopeCorrect($query){
        return $query->where('is_correct', true);
        
    }
    public function scopeIncorrect($query){
        return $query->where('is_correct', false);
        
    }
    public function scopeAnswered($query)  {
        return $query->whereNotNull('user_answer');
    }
    public function scopeUnanswered($query)  {
        return $query->whereNull('user_answer');
    }
    public function getScorePercentage() {
        if ($this->points_possible > 0) {
            return ($this->points_earned / $this->points_possible) * 100;
        }
        return 0;
    }
    public function isAnswered(): bool {
        return !is_null($this->user_answer);
    }
    public function getTimeTakenFormatted(): string {

        if (!$this->time_taken_seconds) {
            return 'Not recorded';
        }
        $minutes = floor($this->time_taken_seconds / 60);
        $seconds = $this->time_taken_seconds % 60;

        // return sprintf('%02d:%02d', $minutes, $seconds);
        return $minutes > 0 ? "{$minutes}m {$seconds}s" : "{$seconds}s";
    }

}