<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class admin_answer_keys extends Model
{
    /** @use HasFactory<\Database\Factories\AdminAnswerKeysFactory> */
    use HasFactory;

    protected $table = 'admin_answer_keys';

    protected $fillable =[
        'exam_id',
        'created_by',
        'last_updated_by',
        'answer_keys',
        'question_details',
        'total_points',
        'passing_score',
        'is_current',
        'version',
        'version_notes',
        'effective_from',
        'effective_until'
    ];

    protected $casts = [
        'answer_keys'       => 'array',
        'question_details'  => 'array',
        'total_points'      => 'decimal:2',
        'passing_score'     => 'decimal:2',
        'is_current'        => 'boolean',
        'version'           => 'integer',
        'effective_from'    => 'datetime',
        'effective_until'   => 'datetime',
    ];

    public function exam(){
        return $this->belongsTo(Exams::class, 'exam_id');
    }
    public function question(){
        return $this->belongsTo(Questions::class, 'question_id');
    }
    public function creator(){
        return $this->belongsTo(User::class, 'created_by');
    }
    public function lastUpdatedBy(){
        return $this->belongsTo(User::class, 'last_updated_by');
    }
    public function histories(){
        return $this->hasMany(admin_answer_keys_histories::class, 'answer_key_id');
    }
    public function scopeCurrent($query){
        return $query->where('is_current', true);
    }
    public function scopeForExam($query, $examId){
        return $query->where('exam_id', $examId);
    }
    public function scopeEffective($query, $date = null){

        $date = $date ?? now();

        return $query->where(function($q) use ($date){
            $q->whereNull('effective_from')->orWhere('effective_from', '<=', $date);
        })->where(function($q) use ($date){
            $q->whereNull('effective_until')->orWhere('effective_until', '>=', $date);
        });

    }
    public function scopeLatestVersion($query){
        return $query->orderBy('version', 'desc');
    }
    public function isEffective($date = null): bool {
        $date = $date ?? now();
        $fromCheck = !$this->effective_from || $this->effective_from <= $date;
        $untilCheck = !$this->effective_until || $this->effective_until >= $date;
        return $fromCheck && $untilCheck;
    }

}
