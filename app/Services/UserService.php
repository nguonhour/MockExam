<?php

namespace App\Services;

use App\Models\User;

class UserService
{
    public function getDashboardData(): array
    {
        $user = auth()->user();
        
        return [
            'user_info' => [
                'name' => $user->name,
                'email' => $user->email,
                'member_since' => $user->created_at->format('M Y'),
                'last_login' => $user->updated_at->format('M j, Y g:i A'),
            ],
            'activity' => [
                'total_sessions' => rand(10, 100),
                'hours_spent' => rand(20, 200),
                'last_activity' => now()->subHours(rand(1, 24))->format('M j, Y g:i A'),
            ],
            'notifications' => [
                'unread_count' => rand(0, 5),
                'latest' => [
                    'Welcome to StudentHub!',
                    'Profile updated successfully',
                    'New features available'
                ]
            ],
            'quick_stats' => [
                'profile_completion' => rand(60, 100) . '%',
                'account_status' => 'Active'
            ]
        ];
    }

    public function getSettings(): array
    {
        $user = auth()->user();
        
        return [
            'profile' => [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? '',
            ],
            'account' => [
                'email_verified' => $user->email_verified_at !== null,
                'two_factor_enabled' => false,
                'account_created' => $user->created_at->format('M j, Y'),
            ],
            'privacy' => [
                'profile_visibility' => 'public',
                'email_notifications' => true,
                'sms_notifications' => false,
            ]
        ];
    }

    public function getPreferences(): array
    {
        $user = auth()->user();
        
        return [
            'display' => [
                'theme' => 'light',
                'language' => 'en',
                'timezone' => 'UTC',
                'date_format' => 'MM/DD/YYYY',
            ],
            'notifications' => [
                'email_updates' => true,
                'push_notifications' => true,
                'weekly_digest' => true,
                'marketing_emails' => false,
            ],
            'privacy' => [
                'show_online_status' => true,
                'allow_contact' => true,
                'data_sharing' => false,
            ],
            'accessibility' => [
                'large_text' => false,
                'high_contrast' => false,
                'reduce_animations' => false,
            ]
        ];
    }

    public function updateSettings(array $data): array
    {
        $user = auth()->user();
        
        // Update only allowed fields
        $allowedFields = ['name', 'phone'];
        $updateData = array_intersect_key($data, array_flip($allowedFields));
        
        if (!empty($updateData)) {
            $user->update($updateData);
        }
        
        return $this->getSettings();
    }

    public function updatePreferences(array $data): array
    {
        // In a real app, you'd store preferences in a separate table or JSON column
        // For now, we'll just return the updated preferences
        return array_merge($this->getPreferences(), $data);
    }
}