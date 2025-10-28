<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class userAddresses extends Model
{
    /** @use HasFactory<\Database\Factories\UserAddressesFactory> */
    use HasFactory;
    protected $table = 'user_addresses';
    protected $fillable = ['user_id', 'address_line1', 'address_line2', 'city', 'state', 'postal_code', 'country', 'is_primary'];

    protected function user()
    {
        return $this->belongsTo(User::class);
    }
}