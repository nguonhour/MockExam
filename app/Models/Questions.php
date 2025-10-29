<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Questions extends Model
{
    /** @use HasFactory<\Database\Factories\QuestionsFactory> */
    use HasFactory;

    protected $fillable = 
        [
            'exam_id',
            'subject_id',
            'university_id',
            'category_id',
            'country',
            'created_by',
            'title',
            'description',
            'question_type',
            'image_url',
            'choices',
            'choice_images',
            'correct_answer',
            'explanation',
            'difficulty_level',
            'tags',
            'reference_materials',
            'learning_objectives',
            'points',
            'time_limit',
            'order',
            'is_active',
        ];
    
    protected $casts =
        [
            'choices'       => 'array',
            'choice_images' => 'array',
            'tags'          => 'array',
            'learning_objectives' => 'array',
            'points'        => 'decimal:2',
            'time_limit'    => 'integer',
            'order'         => 'integer',
            'is_active'     => 'boolean',
        ];
    
    public function exam(){
        return $this->belongsTo(Exams::class, 'exam_id');
    }
    public function exams(){
        return $this->hasMany(Exams::class, 'exam_question_id')->withPivot('question_order', 'marks');
    }
    public function category(){
        return $this->belongsTo(Categories::class, 'category_id');
    }
    public function subject(){
        return $this->belongsTo(Subjects::class, 'subject_id');
    }
    public function university(){
        return $this->belongsTo(Universities::class, 'university_id');
    }
    public function  answerKeys(){
        return $this->hasMany(admin_answer_keys::class, 'question_id');
    }
    public function creator(){
        return $this->belongsTo(User::class, 'created_by');
    }
    public function questionOptions(){
        return $this->hasMany(question_options::class, 'question_id')->orderBy('sort_order');
    }
    public function correctOption(){
        return $this->hasOne(question_options::class, 'question_id')->where('is_correct', true);
    }

    public function examAttemptDetails(){
        return $this->hasMany(Exam_attempt_details::class, 'question_id');
    }

    // Scopes
    public function scopeForExam($query, $examId){
        return $query->where('exam_id', $examId);
    }

    public function scopeOrdered($query){
        return $query->orderBy('order');
    }
    public function scopeActive($query){
        return $query->where('is_active', true);
    }
    public function scopeByType($query, $type)
    {
        return $query->where('question_type', $type);
    }

    public function scopeByDifficulty($query, $difficulty)
    {
        return $query->where('difficulty_level', $difficulty);
    }


    public function hasImage(): bool {
        return !is_null($this->image_url);
    }

    public function hasChoiceImage(): bool {
        return !is_null($this->choice_images) && count($this->choice_images) > 0;
    }

    public function getChoicesCount(): int {
        return is_array($this->choices) ? count($this->choices) : 0;
    }

    public function hasTimeLimit(): bool {
        return !is_null($this->time_limit) && $this->time_limit > 0;
    }

}
