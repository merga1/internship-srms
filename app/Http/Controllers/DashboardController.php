<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'student') {
            return redirect()->action([\App\Http\Controllers\StudentController::class, 'index']);
        } elseif ($user->role === 'teacher') {
            return redirect()->action([\App\Http\Controllers\TeacherController::class, 'index']);
        } elseif ($user->role === 'parent') {
            return redirect()->action([\App\Http\Controllers\ParentController::class, 'index']);
        } elseif ($user->role === 'admin') {
            return redirect()->action([\App\Http\Controllers\AdminController::class, 'index']);
        }

        return view('dashboard');
    }
}
