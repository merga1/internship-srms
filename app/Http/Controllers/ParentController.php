<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ParentController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $children = $user->students()->with(['grades.exam.subject'])->get();

        // Stats
        $childrenCount = $children->count();
        $allGrades = $children->pluck('grades')->flatten();
        $averageScore = $allGrades->avg('marks') ?? 0;
        
        $overallGrade = 'N/A';
        if ($averageScore >= 90) $overallGrade = 'A';
        elseif ($averageScore >= 80) $overallGrade = 'B';
        elseif ($averageScore >= 70) $overallGrade = 'C';
        elseif ($averageScore >= 60) $overallGrade = 'D';
        elseif ($childrenCount > 0) $overallGrade = 'F';

        $upcomingExams = \App\Models\Exam::with('subject')
            ->whereDate('date', '>=', now())
            ->orderBy('date')
            ->take(5)
            ->get();
        
        $upcomingExamsCount = \App\Models\Exam::whereDate('date', '>=', now())->count();

        // Simple performance data (Monthly average for the graph)
        $performanceData = $allGrades->sortBy('created_at')->groupBy(function($grade) {
            return $grade->created_at->format('M');
        })->map(function($grades) {
            return round($grades->avg('marks'));
        });

        return view('parent.dashboard', compact(
            'children', 
            'childrenCount', 
            'averageScore', 
            'overallGrade', 
            'upcomingExams', 
            'upcomingExamsCount',
            'performanceData'
        ));
    }
}
