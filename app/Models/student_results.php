<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class student_results extends Model
{
    /** @use HasFactory<\Database\Factories\StudentResultsFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'exam_id',
        'category_id',
        'exam_attempt_id',
        'exam_title',
        'category_name',
        'exam_level',
        'score_percentage',
        'points_earned',
        'points_possible',
        'correct_answers',
        'total_questions',
        'time_taken_seconds',
        'completed_at',
        'is_passed',
        'grade',
        'feedback',
        'started_at',
    ];

    protected $casts =[
        'score_percentage'   => 'decimal:2',
        'points_earned'     => 'decimal:2',
        'points_possible'   => 'decimal:2',
        'correct_answers'   => 'integer',
        'total_questions'   => 'integer',
        'time_taken_seconds'=> 'integer',
        'is_passed'        => 'boolean',
        'started_at'       => 'datetime',
        'completed_at'     => 'datetime',
    ];

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
    public function exam(){
        return $this->belongsTo(Exams::class, 'exam_id');
    }
    public function category(){
        return $this->belongsTo(Categories::class, 'category_id');
    }
    public function examAttempt(){
        return $this->belongsTo(Exam_attempts::class, 'exam_attempt_id');
    }
    public function scopePassed($query){
        return $query->where('is_passed', true);
    }
    public function scopeFailed($query){
        return $query->where('is_passed', false);
    }
    public function scopeByLevel($query, $level){
        return $query->where('exam_level', $level);
    }
    public function scopeByCategory($query, $categoryId){
        return $query->where('category_id', $categoryId);
    }
    public function scopeByUser($query, $userId){
        return $query->where('user_id', $userId);
    }
    public function scopeRecent($query){
        return $query->orderBy('completed_at', 'desc');
    }
    public function scopeHighScores($query, $threshold = 90){
        return $query->where('score_percentage', '>=', $threshold);
    }
    public function getAccuracyPercentage(): float {
        if ($this->total_questions <= 0) {
            return 0;
        }
        return ($this->correct_answers / $this->total_questions) * 100;
    }
    public function getTimeTakenFormatted(): string {

        $hours = floor($this->time_taken_seconds / 3600);
        $minutes = floor(($this->time_taken_seconds % 3600) / 60);
        $seconds = $this->time_taken_seconds % 60;

        return $hours > 0 ? "{$hours}h {$minutes}m {$seconds}s" 
                          : ($minutes > 0 ? "{$minutes}m {$seconds}s" 
                          : "{$seconds}s");
    }
    public function getGradeLabel(bool $includeDescription = true): string {
        $grade = match(true) {
        $this->score_percentage >= 90 => 'A',
        $this->score_percentage >= 80 => 'B', 
        $this->score_percentage >= 70 => 'C',
        $this->score_percentage >= 60 => 'D',
        default => 'F',
    };

    if (!$includeDescription) {
        return $grade;
    }

    return match($grade) {
        'A' => 'A (Excellent)',
        'B' => 'B (Very Good)',
        'C' => 'C (Good)',
        'D' => 'D (Satisfactory)',
        'F' => 'F (Fail)',
    };
    }
    public function isExcellent($threshold = 90): bool {
        return $this->score_percentage >= $threshold;
    }
    public function isSatisfactory($threshold = 60): bool {
        return $this->score_percentage >= $threshold;
    }
    public function isFailed($threshold = 60): bool {
        return $this->score_percentage < $threshold;
    }
    public function getDuration(): int {
        if (!$this->started_at || !$this->completed_at) {
            return $this->time_taken_seconds ?? 0;
        }
        return $this->started_at->diffInSeconds($this->completed_at);
    }

}
