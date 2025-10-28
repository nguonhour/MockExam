<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class admin_answer_keys_histories extends Model
{
    /** @use HasFactory<\Database\Factories\AdminAnswerKeysHistoriesFactory> */
    use HasFactory;

    protected $table = 'admin_answer_keys_histories';

    protected $fillable = 
        [
            'admin_id',
            'answer_key_id',
            'exam_id',
            'action',
            'old_answer_keys',
            'new_answer_keys',
            'affected_questions',
            'changed_reason',
            'requires_regrading',
            'affected_attempts_count'
        ];
    protected $casts = 
        [
            'old_answer_keys'       => 'array',
            'new_answer_keys'       => 'array',
            'affected_questions'    => 'array',
            'requires_regrading'    => 'boolean',
            'affected_attempts_count'=> 'integer',
        ];
    
    public function exam(){
        return $this->belongsTo(Exams::class, 'exam_id');
    }
    public function admin(){
        return $this->belongsTo(User::class, 'admin_id');
    }
    public function answerKey(){
        return $this->belongsTo(admin_answer_keys::class, 'answer_key_id');
    }
    public function scopeRecent($query){
        return $query->orderBy('created_at', 'desc');
    }
    public function scopeForExam($query, $examId){
        return $query->where('exam_id', $examId);
    }
    public function scopeRequiresRegrading($query){
        return $query->where('requires_regrading', true);
    }
    public function scopeByAction($query, $action){
        return $query->where('action', $action);
    }
    public function scopeByAdmin($query, $adminId)
    {
        return $query->where('admin_id', $adminId);
    }

    // Helper methods
    public function getActionColorAttribute()
    {
        $colors = [
            'created' => 'success',
            'updated' => 'warning',
            'deleted' => 'danger',
            'restored' => 'info'
        ];

        return $colors[$this->action] ?? 'secondary';
    }

    public function getFormattedChangedReasonAttribute()
    {
        return $this->changed_reason ? ucfirst($this->changed_reason) : 'No reason provided';
    }

}
