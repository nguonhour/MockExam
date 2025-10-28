<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class imageProfile extends Model
{
    /** @use HasFactory<\Database\Factories\ImageProfileFactory> */
    use HasFactory;
    protected $table = 'image_profiles';
    protected $fillable = [
        'user_profile_id', 
        'image_name', 
        'image_path', 
        'image_type', 
        'image_size', 
        'mime_type', 
        'is_primary'
    ];

    public function userProfile()
    {
        return $this->belongsTo(userProfiles::class, 'user_profile_id');
    }
}
