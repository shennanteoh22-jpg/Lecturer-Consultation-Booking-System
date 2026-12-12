<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $role = Auth::user()->role;

        if ($role === 'student') {
            return view('student-dashboard');
        } elseif ($role === 'lecturer') {
            return view('lecturer-dashboard');
        } else {
            abort(403, 'Unauthorized action.');
        }
    }
}