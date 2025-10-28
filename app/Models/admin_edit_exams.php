<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class admin_edit_exams extends Model
{
    /** @use HasFactory<\Database\Factories\AdminEditExamsFactory> */
    use HasFactory;

    protected $table = 'admin_edit_exams';

    protected $fillable = [
        'admin_id',
        'exam_id',
        'actions',
        'old_data',
        'new_data',
        'changes_made',
        'edit_reason',
        'ip_address',
        'user_agent'
    ];

    protected $casts = [
        'old_data'      => 'array',
        'new_data'      => 'array',
        'changes_made'  => 'array',
    ];

    public function admin(){
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function exam(){
        return $this->belongsTo(Exams::class, 'exam_id');
    }

    public function scopeByAdmin($query, $adminId)  {
        return $query->where('admin_id', $adminId);
    }

    public function scopeForExam($query, $examId) {
        return $query->where('exam_id', $examId);
    }

    public function scopeByAction($query, $action) {
        return $query->where('actions', $action);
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

        return $changeCount === 1 ? '1 change made.' : "$changeCount changes made.";
        
    }

}
