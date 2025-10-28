<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class leaderboards extends Model
{
    /** @use HasFactory<\Database\Factories\LeaderboardsFactory> */
    use HasFactory;

    protected $fillable = [
        'category_id',
        'leaderboard_type',
        'exam_level',
        'time_period',
        'top_students',
        'last_updated'
    ];
    protected $casts = [
        'top_students' => 'array',
        'last_updated' => 'datetime',
    ];
    public function category(){
        return $this->belongsTo(Categories::class, 'category_id');
    }
    public function scopeByType($query, $type){
        return $query->where('leaderboard_type', $type);
    }
    public function scopeByLevel($query, $level){
        return $query->where('exam_level', $level);
    }
    public function scopeByTimePeriod($query, $period){
        return $query->where('time_period', $period);
    }
    public function scopeByCategory($query, $categoryId){
        return $query->where('category_id', $categoryId);
    }
    public function scopeRecent($query){
        return $query->orderBy('last_updated', 'desc');
    }
    public function getTopStudentsCount(){
        return is_array($this->top_students) ? count($this->top_students) : 0;
    }
    public function isOutdated($hours = 24){
        return $this->last_updated->diffInHours(now()) > $hours;
    }
    public function getStudentRank($studentId) : ?int {

        if (!is_array($this->top_students)) {
            return null;
        }

        foreach ($this->top_students as $index => $student){
            if (isset($student['user_id']) && $student['user_id'] === $studentId) {
                return $index + 1; // Rankings start at 1
            }
        }
        return null;
    }

}
