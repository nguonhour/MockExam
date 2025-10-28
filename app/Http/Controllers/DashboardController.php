<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        switch ($user->getUserRole()) {
            case 'super_admin':
                return redirect()->route('super-admin.dashboard');
            case 'admin':
                return redirect()->route('admin.dashboard');
            default:
                return redirect()->route('user.dashboard');
                // return $this->userDashboard();
        }
    }

    // protected function userDashboard()
    // {
    //     $user = Auth::user();
    //     $data = $this->getUserDashboardData($user);

    //     return view('user.dashboard', compact('data'));
    // }

    // protected function getUserDashboardData($user)
    // {
    //     // Add your dashboard data logic here
    //     return [
    //         'user' => $user,
    //         // Add other dashboard data as needed
    //     ];
    // }

}
