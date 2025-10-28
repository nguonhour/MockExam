<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class subject_performances extends Model
{
    /** @use HasFactory<\Database\Factories\SubjectPerformancesFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'subject_name',
        'overall_average_score',
        'hightest_score_achieved',
        'latest_score',
        'easy_average_score',
        'medium_average_score',
        'hard_average_score',
        'total_exams_taken',
        'easy_exams_taken',
        'medium_exams_taken',
        'hard_exams_taken',
        'exams_passed',
        'pass_rate',
        'total_time_spent_minutes',
        'average_exam_duration_minutes',
        'improvement_rate',
        'performance_trend',
        'last_exam_date',
        'best_score_date'
    ];

    protected $casts = [
        'overall_average_score'        => 'decimal:2',
        'hightest_score_achieved'      => 'decimal:2',
        'latest_score'                 => 'decimal:2',
        'easy_average_score'           => 'decimal:2',
        'medium_average_score'         => 'decimal:2',
        'hard_average_score'           => 'decimal:2',
        'total_exams_taken'            => 'integer',
        'easy_exams_taken'             => 'integer',
        'medium_exams_taken'           => 'integer',
        'hard_exams_taken'             => 'integer',
        'exams_passed'                 => 'integer',
        'pass_rate'                    => 'decimal:2',
        'total_time_spent_minutes'     => 'integer',
        'average_exam_duration_minutes'=> 'decimal:2',
        'improvement_rate'             => 'decimal:2',
        'last_exam_date'               => 'datetime',
        'best_score_date'              => 'datetime',
    ];
    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
    public function category(){
        return $this->belongsTo(Categories::class, 'category_id');
    }
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeByTrend($query, $trend)
    {
        return $query->where('performance_trend', $trend);
    }

    public function scopeHighPerformers($query, $threshold = 80)
    {
        return $query->where('overall_average_score', '>=', $threshold);
    }
    public function scopeRecentActivity($query, $days = 30)
    {
        return $query->where('last_exam_date', '>=', now()->subDays($days));
    }

    public function getPassRatePercentage(): string
    {
        return number_format($this->pass_rate, 1) . '%';
    }

    public function getFormattedTimeSpent(): string
    {
        $hours = floor($this->total_time_spent_minutes / 60);
        $minutes = $this->total_time_spent_minutes % 60;
        
        return $hours > 0 
            ? "{$hours}h {$minutes}m" 
            : "{$minutes}m";
    }

    public function isImproving(): bool
    {
        return $this->performance_trend === 'improving';
    }

    public function isDeclining(): bool
    {
        return $this->performance_trend === 'declining';
    }

    public function isStable(): bool
    {
        return $this->performance_trend === 'stable';
    }
    public function getStrongestLevel(): ?string
    {
        $levels = [
            'easy' => $this->easy_average_score,
            'medium' => $this->medium_average_score,
            'hard' => $this->hard_average_score
        ];

        $levels = array_filter($levels, fn($score) => !is_null($score));
        
        if (empty($levels)) {
            return null;
        }

        return array_keys($levels, max($levels))[0];
    }

    public function getWeakestLevel(): ?string
    {
        $levels = [
            'easy' => $this->easy_average_score,
            'medium' => $this->medium_average_score,
            'hard' => $this->hard_average_score
        ];

        $levels = array_filter($levels, fn($score) => !is_null($score));
        
        if (empty($levels)) {
            return null;
        }

        return array_keys($levels, min($levels))[0];
    }
    public function hasRecentActivity($days = 30): bool
    {
        return $this->last_exam_date && 
               $this->last_exam_date->diffInDays(now()) <= $days;
    }

    public function getOverallGrade(): string
    {
        return match(true) {
            $this->overall_average_score >= 90 => 'A (Excellent)',
            $this->overall_average_score >= 80 => 'B (Very Good)',
            $this->overall_average_score >= 70 => 'C (Good)',
            $this->overall_average_score >= 60 => 'D (Satisfactory)',
            default => 'F (Needs Improvement)',
        };
    }

}