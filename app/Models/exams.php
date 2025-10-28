<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class exams extends Model
{
    /** @use HasFactory<\Database\Factories\ExamsFactory> */
    use HasFactory;

    protected $fillable = [
        'subject_id',
        'university_id',
        'category_id',
        'created_by',
        'title',
        'description',
        'level',
        'duration_minutes',
        'total_questions',
        'passing_score',
        'is_published',
        'is_active',
        'published_at',
        'is_randomized', 
        'questions_per_exam', 
    ];
    
    protected $casts = 
        [
            'published_at' => 'datetime',
            'is_published' => 'boolean',
            'is_active'    => 'boolean',
            'is_randomized' => 'boolean',
        ];
    
    public function subject()
    {
        return $this->belongsTo(subjects::class, 'subject_id');
    }

    public function university()
    {
        return $this->belongsTo(universities::class, 'university_id');
    }
    public function creator(){
        return $this->belongsTo(User::class, 'created_by');
    }

    public function category(){
        return $this->belongsTo(Categories::class, 'category_id');
    }

    public function questions()
    {
        return $this->belongsToMany(questions::class, 'exam_question')
                    ->withPivot('question_order', 'marks')
                    ->orderBy('exam_question.question_order');
    }

    public function allQuestions()
    {
        return $this->hasMany(questions::class, 'exam_id');
    }

    // Get randomized questions for a student
    public function getRandomizedQuestions($count = null)
    {
        $count = $count ?? $this->questions_per_exam ?? $this->total_questions;
        
        return $this->questions()
                    ->inRandomOrder()
                    ->limit($count)
                    ->get();
    }

    public function attempts(){
        return $this->hasMany(Exam_attempts::class, 'exam_id');
    }

    public function setting(){
        return $this->hasOne(Exam_settings::class, 'exam_id');
    }

    // Scopes
    public function scopeActive($query){
        return $query->where('is_active', true);
    }

    public function scopePublished($query){
        return $query->where('status', 'published');
    }

    public function scopeAvailable($query){
        return $query->where('start_time', '<=', now())
                     ->where('end_time', '>=', now())
                     ->where('status', 'published')
                     ->where('is_active', true);
    }

}
