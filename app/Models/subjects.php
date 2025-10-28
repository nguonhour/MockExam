<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

// use App\Models\subject_performances;

class Subjects extends Model
{
    /** @use HasFactory<\Database\Factories\SubjectsFactory> */
    use HasFactory;
    protected $fillable = [
        'university_id',
        'category_id',
        'created_by',
        'name',
        'slug',
        'description',
        'code',
        'icon',
        'color',
        'level',
        'is_active',
        'sort_order',
    ];
    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
    protected static function booted()
    {
        static::creating(function ($subject) {
            if (empty($subject->sort_order)) {
                $maxSortOrder = self::where('university_id', $subject->university_id)->max('sort_order');
                $subject->sort_order = $maxSortOrder ? $maxSortOrder + 1 : 1;
            }
            if (empty($subject->slug)) {
                $subject->slug = Str::slug($subject->name);
            }
        });
    }
    public function university()
    {
        return $this->belongsTo(Universities::class, 'university_id');
    }
    public function category()
    {
        return $this->belongsTo(Categories::class, 'category_id');
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function questions(){
        return $this->hasMany(Questions::class, 'subject_id');
    }
    public function performances()
    {
        return $this->hasMany(subject_performances::class, 'subject_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
    public function scopeByUniversity($query, $universityId)
    {
        return $query->where('university_id', $universityId);
    }

}