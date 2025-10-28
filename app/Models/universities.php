<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

use app\Models\Subjects;

class Universities extends Model
{
    /** @use HasFactory<\Database\Factories\UniversitiesFactory> */
    use HasFactory;
    protected $fillable = [
        'created_by',
        'name',
        'slug',
        'description',
        'code',
        'country',
        'city',
        'logo',
        'website',
        'is_active',
        'sort_order',
    ];
    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
    protected static function booted()
    {
        static::creating(function ($university) {
            if (empty($university->sort_order)) {
                $maxSortOrder = self::max('sort_order');
                $university->sort_order = $maxSortOrder ? $maxSortOrder + 1 : 1;
            }
            if (empty($university->slug)) {
                $university->slug = Str::slug($university->name);
            }
        });
    }
    public function users()
    {
        return $this->hasMany(User::class);
    }
    public function exams()
    {
        return $this->hasMany(Exams::class);
    }
    public function subjects()
    {
        return $this->hasMany(Subjects::class, 'university_id');
    }
    public function activeSubjects()
    {
        return $this->hasMany(Subjects::class, 'university_id')->where('is_active', true);
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');  
    }
    public function getSubjectsCountAttribute()
    {
        return $this->subjects()->count();
    }
    public function getActiveSubjectsCountAttribute()
    {
        return $this->activeSubjects()->count();
    }

}
