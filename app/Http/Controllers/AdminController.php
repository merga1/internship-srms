<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Subject;

class AdminController extends Controller
{
    public function index()
    {
        // Stats for the dashboard
        $totalStudents = User::where('role', 'student')->count();
        $totalTeachers = User::where('role', 'teacher')->count();
        $totalParents = User::where('role', 'parent')->count();
        $totalClasses = Subject::count();
        $totalGrades = \App\Models\Grade::count();
        $upcomingExams = \App\Models\Exam::whereDate('date', '>=', now())->count();
        $activeNotices = \App\Models\Notice::count();

        // Recent Activity (sorted by real timestamp, not human-readable string)
        $recentUsers = User::latest()->take(5)->get()->map(function($user) {
            return [
                'type' => 'user',
                'title' => 'New ' . ucfirst($user->role) . ' registered',
                'description' => $user->name . ' joined the system.',
                'time' => $user->created_at->diffForHumans(),
                'timestamp' => $user->created_at->timestamp,
                'icon' => 'user-plus',
                'color' => 'blue'
            ];
        });

        $recentNotices = \App\Models\Notice::latest()->take(3)->get()->map(function($notice) {
            return [
                'type' => 'notice',
                'title' => 'Notice: ' . $notice->title,
                'description' => 'Target: ' . ucfirst($notice->target_role),
                'time' => $notice->created_at->diffForHumans(),
                'timestamp' => $notice->created_at->timestamp,
                'icon' => 'bullhorn',
                'color' => 'orange'
            ];
        });

        $recentActivity = $recentUsers->concat($recentNotices)->sortByDesc('timestamp')->take(6)->values();

        // Performance Data (Demo/Aggregated)
        // Average marks per subject
        $performanceData = Subject::with(['exams.grades'])->get()->map(function($subject) {
            $totalMarks = 0;
            $count = 0;
            foreach($subject->exams as $exam) {
                foreach($exam->grades as $grade) {
                    $totalMarks += $grade->marks;
                    $count++;
                }
            }
            return [
                'subject' => $subject->name,
                'average' => $count > 0 ? round($totalMarks / $count, 1) : 0
            ];
        })->filter(fn($item) => $item['average'] > 0)->values();

        // Monthly Student Registrations (Last 6 Months)
        $registrationTrends = collect(range(5, 0))->map(function($i) {
            $month = now()->subMonths($i);
            return [
                'month' => $month->format('M'),
                'count' => User::where('role', 'student')
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count()
            ];
        });

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalTeachers',
            'totalParents',
            'totalClasses',
            'totalGrades',
            'upcomingExams',
            'activeNotices',
            'recentActivity',
            'performanceData',
            'registrationTrends'
        ));
    }

    public function createTeacher()
    {
        $subjects = Subject::all();
        return view('admin.teachers.create', compact('subjects'));
    }

    public function storeTeacher(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'gender' => 'required|string',
            'dob' => 'required|date',
            'place_of_birth' => 'required|string|max:255',
            'current_address' => 'required|string|max:255',
            'qualification' => 'required|string|max:255',
            'has_experience' => 'required|boolean',
            'experience_details' => 'nullable|string',
            'reference_info' => 'nullable|string',
            'assigned_class' => 'required|string|max:255',
            'subject_id' => 'required|exists:subjects,id',
            'phone' => 'required|string|max:20',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role' => 'teacher',
            'gender' => $validated['gender'],
            'dob' => $validated['dob'],
            'place_of_birth' => $validated['place_of_birth'],
            'current_address' => $validated['current_address'],
            'qualification' => $validated['qualification'],
            'has_experience' => $validated['has_experience'],
            'experience_details' => $validated['experience_details'] ?? null,
            'reference_info' => $validated['reference_info'] ?? null,
            'assigned_class' => $validated['assigned_class'],
            'subject_id' => $validated['subject_id'],
            'phone' => $validated['phone'],
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Teacher created successfully.');
    }

    public function createStudent()
    {
        $parents = User::where('role', 'parent')->get();
        return view('admin.students.create', compact('parents'));
    }

    public function storeStudent(Request $request)
    {
        $validated = $request->validate([
            // Student Personal Info
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'gender' => 'required|string',
            'dob' => 'required|date',
            'grade_level' => 'required|string',
            'academic_year' => 'required|string',
            
            // Family Info
            'father_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'grandfather_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            
            // Guardian Account (Parent)
            'parent_email' => 'required|string|email|max:255', 
            'parent_password' => 'nullable|string|min:8', 
        ]);

        // 1. Create Request for Student
        $studentData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role' => 'student',
            'gender' => $validated['gender'],
            'dob' => $validated['dob'],
            'grade_level' => $validated['grade_level'],
            'academic_year' => $validated['academic_year'],
            'father_name' => $validated['father_name'],
            'mother_name' => $validated['mother_name'],
            'grandfather_name' => $validated['grandfather_name'],
        ];

        $student = User::create($studentData);

        // 2. Handle Parent (Family Head)
        // Check if parent email already exists
        $parent = User::where('email', $validated['parent_email'])->first();

        if (!$parent) {
            // Create new Parent Account
            // Use Father's name as the main Parent Name for now, or a combination
            $parentName = "Parent of " . $validated['name']; 
            
            $parent = User::create([
                'name' => $parentName, 
                'email' => $validated['parent_email'],
                'password' => bcrypt($validated['parent_password'] ?? 'password'), 
                'role' => 'parent',
                'phone' => $validated['phone'],
            ]);
        } else {
            // Update existing parent phone if shared? Or just leave it. 
            // For now, let's update it to ensure contact info is fresh.
            $parent->update(['phone' => $validated['phone']]);
        }

        // 3. Link Student to Parent
        $student->parents()->attach($parent->id);

        return redirect()->route('admin.dashboard')->with('success', 'Student and Family registered successfully.');
    }

    // Teacher CRUD
    public function indexTeachers()
    {
        $teachers = User::where('role', 'teacher')->with('subject')->latest()->paginate(10);
        return view('admin.teachers.index', compact('teachers'));
    }

    public function editTeacher(User $teacher)
    {
        abort_unless($teacher->role === User::ROLE_TEACHER, 404);
        $subjects = Subject::all();
        return view('admin.teachers.edit', compact('teacher', 'subjects'));
    }

    public function updateTeacher(Request $request, User $teacher)
    {
        abort_unless($teacher->role === User::ROLE_TEACHER, 404);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $teacher->id,
            'password' => 'nullable|string|min:8',
            'gender' => 'required|string',
            'dob' => 'required|date',
            'place_of_birth' => 'required|string|max:255',
            'current_address' => 'required|string|max:255',
            'qualification' => 'required|string|max:255',
            'has_experience' => 'required|boolean',
            'experience_details' => 'nullable|string',
            'reference_info' => 'nullable|string',
            'assigned_class' => 'required|string|max:255',
            'subject_id' => 'required|exists:subjects,id',
            'phone' => 'required|string|max:20',
        ]);

        $data = $validated;
        if ($request->filled('password')) {
            $data['password'] = bcrypt($validated['password']);
        } else {
            unset($data['password']);
        }

        $teacher->update($data);

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher updated successfully.');
    }

    public function deleteTeacher(User $teacher)
    {
        abort_unless($teacher->role === User::ROLE_TEACHER, 404);
        $teacher->delete();
        return redirect()->route('admin.teachers.index')->with('success', 'Teacher deleted successfully.');
    }

    // Student CRUD
    public function indexStudents()
    {
        $students = User::where('role', 'student')->with('parents')->latest()->paginate(10);
        return view('admin.students.index', compact('students'));
    }

    public function editStudent(User $student)
    {
        abort_unless($student->role === User::ROLE_STUDENT, 404);
        return view('admin.students.edit', compact('student'));
    }

    public function updateStudent(Request $request, User $student)
    {
        abort_unless($student->role === User::ROLE_STUDENT, 404);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $student->id,
            'password' => 'nullable|string|min:8',
            'gender' => 'required|string',
            'dob' => 'required|date',
            'grade_level' => 'required|string',
            'academic_year' => 'required|string',
            'father_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'grandfather_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
        ]);

        $data = $validated;
        if ($request->filled('password')) {
            $data['password'] = bcrypt($validated['password']);
        } else {
            unset($data['password']);
        }

        $student->update($data);

        // Update linked parent phone for the family
        $parent = $student->parents->first();
        if ($parent) {
            $parent->update(['phone' => $request->phone]);
        }

        return redirect()->route('admin.students.index')->with('success', 'Student updated successfully.');
    }

    public function deleteStudent(User $student)
    {
        abort_unless($student->role === User::ROLE_STUDENT, 404);
        $student->delete();
        return redirect()->route('admin.students.index')->with('success', 'Student deleted successfully.');
    }

    // Parent CRUD
    public function indexParents()
    {
        $parents = User::where('role', 'parent')->with('students')->latest()->paginate(10);
        return view('admin.parents.index', compact('parents'));
    }

    public function editParent(User $parent)
    {
        abort_unless($parent->role === User::ROLE_PARENT, 404);
        return view('admin.parents.edit', compact('parent'));
    }

    public function updateParent(Request $request, User $parent)
    {
        abort_unless($parent->role === User::ROLE_PARENT, 404);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $parent->id,
            'password' => 'nullable|string|min:8',
            'phone' => 'required|string|max:20',
        ]);

        $data = $validated;
        if ($request->filled('password')) {
            $data['password'] = bcrypt($validated['password']);
        } else {
            unset($data['password']);
        }

        $parent->update($data);

        return redirect()->route('admin.parents.index')->with('success', 'Parent updated successfully.');
    }

    public function deleteParent(User $parent)
    {
        abort_unless($parent->role === User::ROLE_PARENT, 404);
        $parent->delete();
        return redirect()->route('admin.parents.index')->with('success', 'Parent deleted successfully.');
    }

    // Subject CRUD
    public function indexSubjects()
    {
        $subjects = Subject::latest()->paginate(15);
        return view('admin.subjects.index', compact('subjects'));
    }

    public function createSubject()
    {
        return view('admin.subjects.create');
    }

    public function storeSubject(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:subjects',
            'grade_level' => 'required|string',
        ]);

        Subject::create($validated);

        return redirect()->route('admin.subjects.index')->with('success', 'Subject created successfully.');
    }

    public function editSubject(Subject $subject)
    {
        return view('admin.subjects.edit', compact('subject'));
    }

    public function updateSubject(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:subjects,code,' . $subject->id,
            'grade_level' => 'required|string',
        ]);

        $subject->update($validated);

        return redirect()->route('admin.subjects.index')->with('success', 'Subject updated successfully.');
    }

    public function deleteSubject(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('admin.subjects.index')->with('success', 'Subject deleted successfully.');
    }
}
