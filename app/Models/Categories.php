<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Categories extends Model
{
    /** @use HasFactory<\Database\Factories\CategoriesFactory> */
    use HasFactory;

    protected $fillable = [
        'name', 
        'slug',
        'description',
        'icon',
        'color',
        'is_active',
        'created_by',

    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function boot(){

        parent::boot();

        static::creating(function ($category){
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });

        static::updating(function ($category){
            if (empty($category->slug) && $category->isDirty('name')) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    public function exams(){
        return $this->hasMany(Exams::class, 'category_id');
    }

    public function subjects(){
        return $this->hasMany(Subjects::class);
    }

    public function activeExams()
    {
        return $this->hasMany(Exams::class, 'category_id')->where('is_active', true);
    }
    
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeActive($query){
        return $query->where('is_active', true);
    }
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    
    public function getExamsCountAttribute()
    {
        return $this->exams()->count();
    }

    public function getActiveExamsCountAttribute()
    {
        return $this->activeExams()->count();
    }
    
    public function getStatusAttribute()
    {
        return $this->is_active ? 'Active' : 'Inactive';
    }

    public function getStatusColorAttribute()
    {
        return $this->is_active ? 'green' : 'red';
    }

    public function scopeOrdered($query){
        return $query->orderBy('sort_order')->orderBy('name');
    }

}
