<?php

namespace App\Models;

use Illuminate\Http\Request;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable //implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'user_type',
        'phone',
        'first_name',
        'last_name',
        'date_of_birth',
        'is_active',
        'email_verified_at'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // public function getUserRole()
    // {
    //     if (isset($this->user_type) && !empty($this->user_type)) {
    //         return $this->user_type;
    //     }
    //     $email = $this->email;

    //     if (str_ends_with($email, '@superadmin.edu.itc')) {
    //         return 'super_admin';
    //     } elseif (str_ends_with($email, '@admin.edu.itc') || str_ends_with($email, '@customer.edu.itc')) {
    //         return 'admin';
    //     } else {
    //         return 'user';
    //     }
    // }

    public function getUserRole(): string
    {
        $raw = $this->user_type ?? $this->role ?? null;

        if (!empty($raw)) {
            $raw = (string) $raw;
        } else {
            $email = $this->email ?? '';
            if (str_ends_with($email, '@superadmin.edu.itc')) {
                $raw = 'super_admin';
            } elseif (str_ends_with($email, '@admin.edu.itc') || str_ends_with($email, '@customer.edu.itc')) {
                $raw = 'admin';
            } else {
                $raw = 'user';
            }
        }

        $map = [
            'superAdmin' => 'super_admin',
            'super-admin' => 'super_admin',
            'super_admin' => 'super_admin',
            'admin' => 'admin',
            'user' => 'user',
        ];

        $normalized = $map[$raw] ?? strtolower(str_replace([' ', '-'], '_', $raw));

        return $normalized;
    }

    public function getRoleDisplayName(): string
    {
        return match($this->getUserRole()) {
            'super_admin' => 'SuperAdmin',
            'admin' => 'Admin', 
            'user' => 'Student',
            default => ucfirst(str_replace('_', ' ', $this->getUserRole()))
            // default => 'Unknown'
        };
    }

    /**
     * Check if user is a super admin
     */
    public function isSuperAdmin(): bool
    {
        // return $this->getUserRole() === 'super_admin';
        return $this->getUserRole() === 'super_admin' || 
               $this->getUserRole() === 'superAdmin'  ||
               str_ends_with($this->email, '@superadmin.edu.itc');
    }
    

    /**
     * Check if user is an admin
     */
    public function isAdmin(): bool
    {
        // return $this->getUserRole() === 'admin';
        return $this->getUserRole() === 'admin' || 
               str_ends_with($this->email, '@admin.edu.itc') ||
               str_ends_with($this->email, '@customer.edu.itc');
    }

    public function isRegularAdmin()
    {
        return $this->getUserRole() === 'admin' || $this->getUserRole() === 'regularAdmin';
    }

    /**
     * Check if user is a regular user
     */
    public function isUser(): bool
    {
        return $this->getUserRole() === 'user';
    }

    public function hasAdminAccess()
    {
        return $this->isAdmin() || $this->isSuperAdmin();
    }

    public function hasSuperAdminAccess(): bool
    {
        return $this->isSuperAdmin();
    }

    public function isActive(): bool
    {
        return $this->is_active ?? true;
    }
    public function profile()
    {
        return $this->hasOne(userProfiles::class);
    }

    public function userProfile()
    {
        return $this->hasOne(userProfiles::class, 'user_id');
    }
    // public function profile()
    // {
    //     return $this->hasOne(\App\Models\userProfiles::class, 'user_id');
    // }
    public function primaryImage()
    {
        return $this->hasManyThrough(
            imageProfile::class,
            userProfiles::class,
            'user_id',           // Foreign key on userProfiles table
            'user_profile_id',   // Foreign key on imageProfile table
            'id',                // Local key on users table
            'id'                 // Local key on userProfiles table
        )->where('is_primary', true);
    }
    public function userAddresses()
    {
        return $this->hasMany(userAddresses::class);
    }
    public function userContacts()
    {
        return $this->hasMany(userContacts::class);
    }
    public function authenticationProviders()
    {
        return $this->hasMany(AuthenticationProviders::class);
    }
    public function createdExams()
    {
        return $this->hasMany(exams::class, 'created_by');
    }

    public function examAttempts()
    {
        return $this->hasMany(Exam_attempts::class);
    }

    public function studentResults()
    {
        return $this->hasMany(student_results::class);
    }
    public function studentRankings() {
        return $this->hasMany(student_ranking::class);
    }
    public function leaderboards()
    {
        return $this->hasMany(leaderboards::class);
    }

    public function subjectPerformances()
    {
        return $this->hasMany(subject_performances::class);
    }

    public function getFullNameAttribute(): string
    {
        if ($this->first_name && $this->last_name) {
            return trim($this->first_name . ' ' . $this->last_name);
        }
        return $this->name ?? '';
    }



    

    public function getPhoneProvider()
    {
        return $this->authenticationProviders()
                   ->where('provider_name', 'phone')
                   ->first();
    }

    public function getFirebaseProvider()
    {
        return $this->authenticationProviders()
                   ->where('provider_name', 'firebase')
                   ->first();
    }

    public function hasVerifiedPhone(): bool
    {
        $phoneProvider = $this->getPhoneProvider();
        return $phoneProvider && $phoneProvider->isVerified();
    }

    public function getPhoneNumber(): ?string
    {
        $phoneProvider = $this->getPhoneProvider();
        return $phoneProvider?->identifier;
    }
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    public function scopeByRole($query, $role)
    {
        return $query->where('user_type', $role);
    }

    public function scopeSuperAdmins($query)
    {
        return $query->where('user_type', 'super_admin')
                    ->orWhere('email', 'like', '%@superadmin.edu.itc');
    }

    public function scopeAdmins($query)
    {
        return $query->where('user_type', 'admin')
                    ->orWhere('email', 'like', '%@admin.edu.itc')
                    ->orWhere('email', 'like', '%@customer.edu.itc');
    }

    public function scopeUsers($query)
    {
        return $query->where('user_type', 'user');
    }

    public function scopeVerified($query)
    {
        return $query->whereNotNull('email_verified_at');
    }

    public function scopeUnverified($query)
    {
        return $query->whereNull('email_verified_at');
    }

    /**
     * Boot method for model events
     */
    protected static function boot()
    {
        parent::boot();

        // Automatically set user_type based on email when creating
        static::creating(function ($user) {
            if (empty($user->user_type)) {
                $user->user_type = $user->getUserRole();
            }
            
            // Set default active status
            if (!isset($user->is_active)) {
                $user->is_active = true;
            }
        });

        // Update user_type when email changes
        static::updating(function ($user) {
            if ($user->isDirty('email') && empty($user->user_type)) {
                $user->user_type = $user->getUserRole();
            }
        });
    }
}
