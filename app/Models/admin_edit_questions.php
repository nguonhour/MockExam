<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class admin_edit_questions extends Model
{
    /** @use HasFactory<\Database\Factories\AdminEditQuestionsFactory> */
    use HasFactory;
    protected $table = 'admin_edit_questions';
    protected $fillable = [
        'admin_id',
        'exam_id',
        'question_id',
        'actions',
        'old_data',
        'new_data',
        'changes_made',
        'edit_reason',
        'affects_active_attempts',
        'ip_address',
        'user_agent'
    ];
    protected $casts = [
        'old_data'                  => 'array',
        'new_data'                  => 'array',
        'changes_made'              => 'array',
        'affects_active_attempts'   => 'boolean',
    ];

    public function admin(){
        return $this->belongsTo(User::class, 'admin_id');
    }
    public function exam(){
        return $this->belongsTo(Exams::class, 'exam_id');
    }
    public function question(){
        return $this->belongsTo(Questions::class, 'question_id');
    }
    public function scopeByAdmin($query, $adminId)  {
        return $query->where('admin_id', $adminId);
    }
    public function scopeForExam($query, $examId) {
        return $query->where('exam_id', $examId);
    }
    public function scopeForQuestion($query, $questionId) {
        return $query->where('question_id', $questionId);
    }
    public function scopeByAction($query, $action) {
        return $query->where('actions', $action);
    }
    public function scopeAffectsActiveAttempts($query, $value) {
        return $query->where('affects_active_attempts', $value);
    }
    public function scopeRecent($query){
        return $query->orderBy('created_at', 'desc');
    }
    public function getChangeSummary()  {
        if (!$this->changes_made) {
            return 'No changes recorded.';
        }

        $changes = is_array($this->changes_made) ? $this->changes_made : [];
        $changeCount = count($changes);

        return $changeCount === 1 ? '1 change made.' : "{$changeCount} changes made.";
    }
    public function hasImpactOnActiveAttempts() {
        return $this->affects_active_attempts;
    }

}
