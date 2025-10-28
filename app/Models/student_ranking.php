<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class student_ranking extends Model
{
    /** @use HasFactory<\Database\Factories\StudentRankingFactory> */
    use HasFactory;

    protected $fillable =[
        'user_id',
        'category_id',
        'ranking_type',
        'exam_level',
        'rank_position',
        'average_score',
        'highest_score',
        'latest_score',
        'total_exams_taken',
        'exams_passed',
        'pass_rate',
        'total_points_earned',
        'total_time_spent_minutes',
        'ranking_date',
        'ranking_period',
    ];

    protected $casts = [
        'rank_position'        => 'integer',
        'average_score'         => 'decimal:2',
        'highest_score'         => 'decimal:2',
        'latest_score'          => 'decimal:2',
        'total_exams_taken'     => 'integer',
        'exams_passed'          => 'integer',
        'pass_rate'             => 'decimal:2',
        'total_points_earned'   => 'decimal:2',
        'total_time_spent_minutes' => 'integer',
        'ranking_date'          => 'datetime',
    ];

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
    public function category(){
        return $this->belongsTo(Categories::class, 'category_id');
    }
    public function scopeByuser($query, $userId){
        return $query->where('user_id', $userId);
    }
    public function scopeByCategory($query, $categoryId){
        return $query->where('category_id', $categoryId);
    }
    public function scopeByType($query, $type){
        return $query->where('ranking_type', $type);
    }
    public function scopeByLevel($query, $level){
        return $query->where('exam_level', $level);
    }
    public function scopeByPeriod($query, $period){
        return $query->where('ranking_period', $period);
    }
    public function scopeTopRanked($query, $limit = 10){
        return $query->orderBy('rank_position', 'asc')->limit($limit);
    }
    public function scopeByRankRange($query, $minRank, $maxRank){
        return $query->whereBetween('rank_position', [$minRank, $maxRank]);
    }
    public function getPassRatePercentage() : string {
        return number_format($this->pass_rate, 1) . '%';
    }
    public function getFormattedTimeSpent() : string {
        $hours = floor($this->total_time_spent_minutes / 60);
        $minutes = $this->total_time_spent_minutes % 60;

        return $hours > 0 ? "{$hours}h {$minutes}m" 
                          : "{$minutes}m";
    }
    public function isTopPerformer($threshold = 10) : bool {
        return $this->rank_position <= $threshold;
    }
    public function getScoreImprovement(): ?float{

        if ($this->total_exams_taken <= 1) {
            return null;
        }
        return $this->latest_score - $this->average_score;
    }

}
