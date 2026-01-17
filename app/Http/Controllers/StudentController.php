<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $grades = \App\Models\Grade::where('user_id', $user->id)->with('exam.subject')->get();
        
        // Stats
        $averageScore = $grades->isEmpty() ? 0 : round($grades->avg('marks'), 1);
        $totalSubjects = \App\Models\Subject::count(); // Total available subjects
        $subjectsPassed = $grades->unique('exam.subject_id')->filter(function($grade) {
            return $grade->marks >= 50;
        })->count();
        
        // Upcoming Exams Count
        $upcomingExamsCount = \App\Models\Exam::whereDate('date', '>=', now())->count();

        // Recent Grades for Table
        $recentGrades = \App\Models\Grade::where('user_id', $user->id)
            ->with(['exam', 'exam.subject'])
            ->latest()
            ->take(5)
            ->get();

        // Upcoming Exams (List)
        $exams = \App\Models\Exam::with('subject')
            ->whereDate('date', '>=', now())
            ->orderBy('date')
            ->take(3)
            ->get();

        // Performance Data (Monthly Average)
        $performanceData = $grades->sortBy('created_at')->groupBy(function($grade) {
            return $grade->created_at->format('M');
        })->map(function($monthGrades) {
            return round($monthGrades->avg('marks'));
        });

        // Subject-wise Performance vs Class Average
        $subjects = \App\Models\Subject::all();
        $analytics = $subjects->map(function($subject) use ($user) {
            // Student's average in this subject
            $studentAvg = \App\Models\Grade::where('user_id', $user->id)
                ->whereHas('exam', function($q) use ($subject) {
                    $q->where('subject_id', $subject->id);
                })->avg('marks') ?? 0;

            // Class average in this subject
            $classAvg = \App\Models\Grade::whereHas('exam', function($q) use ($subject) {
                    $q->where('subject_id', $subject->id);
                })->avg('marks') ?? 0;

            return [
                'subject' => $subject->name,
                'student' => round($studentAvg),
                'class' => round($classAvg)
            ];
        });

        // Ensure we have at least some months for the chart if empty
        if ($performanceData->isEmpty()) {
            $performanceData = collect([
                'Jan' => 0, 'Feb' => 0, 'Mar' => 0 
            ]);
        }

        // Recent Notices
        $notices = \App\Models\Notice::where(function($q) {
                $q->where('target_role', 'student')
                  ->orWhere('target_role', 'all');
            })
            ->latest()
            ->take(3)
            ->get();

        return view('student.dashboard', compact(
            'averageScore', 
            'subjectsPassed', 
            'totalSubjects', 
            'upcomingExamsCount', 
            'recentGrades', 
            'exams', 
            'performanceData',
            'analytics',
            'notices'
        ));
    }

    public function exams()
    {
        $exams = \App\Models\Exam::with('subject')
            ->whereDate('date', '>=', now())
            ->orderBy('date')
            ->get();
        return view('student.exams.index', compact('exams'));
    }

    public function grades()
    {
        $grades = \App\Models\Grade::where('user_id', auth()->id())
            ->with(['exam', 'exam.subject'])
            ->latest()
            ->get();

        return view('student.grades.index', compact('grades'));
    }

    public function notifications()
    {
        $notices = \App\Models\Notice::where(function($q) {
                $q->where('target_role', 'student')
                  ->orWhere('target_role', 'all');
            })
            ->latest()
            ->paginate(10);

        return view('student.notifications.index', compact('notices'));
    }

    public function performance()
    {
        $user = auth()->user();
        $grades = \App\Models\Grade::where('user_id', $user->id)
            ->with(['exam', 'exam.subject'])
            ->get();

        $subjectsPerformance = $grades->groupBy('exam.subject_id')->map(function($subjectGrades) {
            return [
                'name' => $subjectGrades->first()->exam->subject->name,
                'avg' => round($subjectGrades->avg('marks')),
                'count' => $subjectGrades->count()
            ];
        });

        return view('student.performance', compact('grades', 'subjectsPerformance'));
    }
}
