<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{

    public function citizenDashboard()
    {

        $user = Auth::user();

        if ($user->role != 'citizen') {
            abort(403);
        }

        return view('dashboard.citizen', compact('user'));
    }
    public function rescuerDashboard()
    {

        $user = Auth::user();

        if ($user->role != 'rescuer') {
            abort(403);
        }

        return view('dashboard.rescuer', compact('user'));
    }
    public function adminDashboard()
    {

        $user = Auth::user();

        if ($user->role != 'admin') {
            abort(403);
        }

        // Lấy tất cả người dân
        $citizens = User::where('role', 'citizen')->get();

        return view('dashboard.admin', compact('user', 'citizens'));
    }
}
