<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Notice;

class ParentController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $children = $user->students()->with(['grades.exam.subject'])->get();

        // Stats
        $childrenCount = $children->count();
        $allGrades = $children->pluck('grades')->flatten();
        $hasGrades = $allGrades->isNotEmpty();
        $averageScore = $hasGrades ? $allGrades->avg('marks') : 0;

        // Only compute letter grade when actual grades exist (avoid falsely showing 'F' when ungraded)
        $overallGrade = 'N/A';
        if ($hasGrades) {
            if ($averageScore >= 90) $overallGrade = 'A';
            elseif ($averageScore >= 80) $overallGrade = 'B';
            elseif ($averageScore >= 70) $overallGrade = 'C';
            elseif ($averageScore >= 60) $overallGrade = 'D';
            else $overallGrade = 'F';
        }

        $upcomingExams = Exam::with('subject')
            ->whereDate('date', '>=', now())
            ->orderBy('date')
            ->take(5)
            ->get();

        $upcomingExamsCount = Exam::whereDate('date', '>=', now())->count();

        // Monthly average trend for Chart.js
        $performanceData = $allGrades->sortBy('created_at')->groupBy(function ($grade) {
            return $grade->created_at->format('M');
        })->map(function ($grades) {
            return round($grades->avg('marks'), 1);
        });

        // School notices targeting parents or everyone
        $notices = Notice::where(function ($q) {
            $q->where('target_role', 'parent')
              ->orWhere('target_role', 'all');
        })
            ->latest()
            ->take(4)
            ->get();

        return view('parent.dashboard', compact(
            'children',
            'childrenCount',
            'averageScore',
            'overallGrade',
            'hasGrades',
            'upcomingExams',
            'upcomingExamsCount',
            'performanceData',
            'notices'
        ));
    }
}
