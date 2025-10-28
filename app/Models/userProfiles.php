<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class userProfiles extends Model
{
    /** @use HasFactory<\Database\Factories\UserProfilesFactory> */
    use HasFactory;
    protected $table = 'user_profiles';
    protected $fillable = ['user_id', 
                           'first_name', 
                           'last_name', 
                           'dob', 
                           'gender', 
                           'avatar'];

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function imageProfiles()
    {
        // return $this->hasMany(imageProfile::class, 'user_profile_id');
        return $this->hasMany(ImageProfile::class, 'user_profile_id', 'user_id');
    }
    public function primaryImage()
    {
        return $this->hasOne(ImageProfile::class, 'user_profile_id')->where('is_primary', true);
    }

    // Add this relationship for dashboard compatibility
    public function images()
    {
        return $this->hasMany(ImageProfile::class, 'user_profile_id');
    }
}
