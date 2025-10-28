<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuthenticationProviders extends Model
{
    /** @use HasFactory<\Database\Factories\AuthenticationProvidersFactory> */
    use HasFactory;
    protected $table = 'authentication_providers';
    protected $fillable = [
        'user_id', 
        'provider_name', 
        'provider_id', 
        'identifier', 
        'provider_data', 
        'is_primary', 
        'verified_at'
    ];

    protected $casts = [
        'provider_data' => 'array',
        'is_primary' => 'boolean',
        'verified_at' => 'datetime',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isVerified(): bool
    {
        return !is_null($this->verified_at);
    }
    public function isPrimary(): bool
    {
        return $this->is_primary;
    }
    public function scopeVerified($query)
    {
        return $query->whereNotNull('verified_at');
    }
    public function scopeUnverified($query)
    {
        return $query->whereNull('verified_at');
    }
    public function scopeByProvider($query, $providerName)
    {
        return $query->where('provider_name', $providerName);
    }

}
