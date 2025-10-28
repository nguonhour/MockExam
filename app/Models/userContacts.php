<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class userContacts extends Model
{
    /** @use HasFactory<\Database\Factories\UserContactsFactory> */
    use HasFactory;
    protected $table = 'user_contacts';
    protected $fillable = ['user_id', 'phone_number', 'email', 'telegram', 'whatsapp', 'facebook', 'instagram', 'linkedin', 'website', 'is_primary'];

    protected function user()
    {
        return $this->belongsTo(User::class);
    }
}