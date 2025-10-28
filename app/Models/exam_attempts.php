<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam_attempts extends Model
{
    /** @use HasFactory<\Database\Factories\ExamAttemptsFactory> */
    use HasFactory;
    protected $table = 'exam_attempts';
    protected $fillable = 
        [
            'exam_id', 
            'user_id', 
            'started_at', 
            'completed_at', 
            'status',
            'score', 
            'answers',
            'time_taken',
            'is_completed',
        ];

    protected $casts = 
        [
            'started_at'         => 'datetime',
            'completed_at'       => 'datetime',
            'answers'            => 'array',
            'is_completed'       => 'boolean',
        ];
    
    public function exam(){
        return $this->belongsTo(Exams::class, 'exam_id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function attemptDetails(){
        return $this->hasMany(Exam_attempt_details::class, 'exam_attempt_id');
    }

    public function result(){
        return $this->hasOne(Student_results::class, 'exam_attempt_id');
    }

    // Scopes
    public function scopeCompleted($query){
        return $query->where('is_completed', true);
    }

    public function scopePassed($query){
        return $query->where('score', '>=', 60);
    }

}
