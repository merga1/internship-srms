<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        $teacher = auth()->user();

        // Real Stats
        $totalStudents = User::where('role', 'student')->count();
        $totalClasses = Subject::count();
        $averageScore = Grade::avg('marks') ?? 0;
        $classAverage = number_format($averageScore, 1);
        $pendingGrades = Exam::whereDate('date', '<=', now())->count();
        $totalGradesCount = Grade::count();
        $passRate = $totalGradesCount > 0
            ? round((Grade::where('marks', '>=', 50)->count() / $totalGradesCount) * 100)
            : 0;

        $recentGrades = Grade::with(['student', 'exam.subject'])
            ->latest()
            ->take(8)
            ->get();

        // Real lists for tabs
        $students = User::where('role', 'student')
            ->with(['parents'])
            ->latest()
            ->get();

        $subjects = Subject::withCount('exams')->get();

        $parents = User::where('role', 'parent')
            ->with('students')
            ->latest()
            ->get();

        $upcomingExams = Exam::with('subject')
            ->whereDate('date', '>=', now())
            ->orderBy('date')
            ->take(4)
            ->get();

        // Schedule preview (falls back to clean sample timetable)
        $upcomingClasses = [
            ['class' => '10-A', 'subject' => 'Mathematics', 'time' => '09:00 AM', 'room' => 'Room 101'],
            ['class' => '10-B', 'subject' => 'Physics', 'time' => '11:00 AM', 'room' => 'Room 103'],
            ['class' => '11-A', 'subject' => 'Chemistry', 'time' => '02:00 PM', 'room' => 'Room 205'],
        ];

        // Real monthly grade average trend (with clean fallback when no grades exist yet)
        $dbTrend = Grade::all()
            ->sortBy('created_at')
            ->groupBy(fn ($grade) => $grade->created_at->format('M'))
            ->map(fn ($group) => [
                'month' => $group->first()->created_at->format('M'),
                'score' => round($group->avg('marks'), 1),
            ])
            ->values();

        $hasRealTrend = $dbTrend->isNotEmpty();

        $classPerformance = $hasRealTrend
            ? $dbTrend
            : collect([
                ['month' => 'Aug', 'score' => 72],
                ['month' => 'Sep', 'score' => 75],
                ['month' => 'Oct', 'score' => 78],
                ['month' => 'Nov', 'score' => 76],
                ['month' => 'Dec', 'score' => 82],
                ['month' => 'Jan', 'score' => 85],
            ]);

        return view('teacher.dashboard', compact(
            'teacher',
            'totalStudents',
            'totalClasses',
            'pendingGrades',
            'classAverage',
            'passRate',
            'recentGrades',
            'students',
            'subjects',
            'parents',
            'upcomingExams',
            'upcomingClasses',
            'classPerformance',
            'hasRealTrend'
        ));
    }

    public function createGrade()
    {
        $students = User::where('role', 'student')->orderBy('name')->get();
        $exams = Exam::with('subject')->orderBy('date', 'desc')->get();

        return view('teacher.grades.create', compact('students', 'exams'));
    }

    public function storeGrade(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id,role,student',
            'exam_id' => 'required|exists:exams,id',
            'marks' => 'required|numeric|min:0|max:100',
            'remarks' => 'nullable|string|max:500',
        ]);

        Grade::create($validated);

        return redirect()
            ->route('teacher.grades.create')
            ->with('success', 'Grade added successfully.');
    }
}
