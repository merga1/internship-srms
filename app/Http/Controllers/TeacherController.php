<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        // Real Stats
        $totalStudents = \App\Models\User::where('role', 'student')->count();
        $totalClasses = \App\Models\Subject::count(); // Proxy for classes
        $averageScore = \App\Models\Grade::avg('marks') ?? 0;
        $classAverage = number_format($averageScore, 1);
        
        // Mock "Pending Grades" logic (e.g., exams taken but not fully graded? 
        // For now, let's just use a placeholder or count upcoming exams as 'pending work')
        $pendingGrades = \App\Models\Exam::whereDate('date', '<=', now())->count(); 

        $recentGrades = \App\Models\Grade::with(['student', 'exam.subject'])
            ->latest()
            ->take(5)
            ->get();

        // Mock Schedule Data (as per design req)
        $upcomingClasses = [
             ['class' => '10-A', 'subject' => 'Mathematics', 'time' => '09:00 AM', 'room' => 'Room 101'],
             ['class' => '10-B', 'subject' => 'Physics', 'time' => '11:00 AM', 'room' => 'Room 103'],
             ['class' => '11-A', 'subject' => 'Chemistry', 'time' => '02:00 PM', 'room' => 'Room 205'],
        ];

        // Mock Performance Data
        $classPerformance = [
            ['month' => 'Aug', 'score' => 72],
            ['month' => 'Sep', 'score' => 75],
            ['month' => 'Oct', 'score' => 78],
            ['month' => 'Nov', 'score' => 76],
            ['month' => 'Dec', 'score' => 82],
            ['month' => 'Jan', 'score' => 85],
        ];

        return view('teacher.dashboard', compact(
            'totalStudents', 
            'totalClasses', 
            'pendingGrades', 
            'classAverage', 
            'recentGrades',
            'upcomingClasses',
            'classPerformance'
        ));
    }

    public function createGrade()
    {
        $students = \App\Models\User::where('role', 'student')->get();
        $exams = \App\Models\Exam::with('subject')->get();
        return view('teacher.grades.create', compact('students', 'exams'));
    }

    public function storeGrade(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id,role,student',
            'exam_id' => 'required|exists:exams,id',
            'marks' => 'required|numeric|min:0|max:100',
            'remarks' => 'nullable|string'
        ]);

        \App\Models\Grade::create($request->all());

        return redirect()->back()->with('success', 'Grade added successfully.');
    }
}
