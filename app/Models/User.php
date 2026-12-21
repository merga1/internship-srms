<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_STUDENT = 'student';
    public const ROLE_TEACHER = 'teacher';
    public const ROLE_PARENT = 'parent';
    public const ROLE_ADMIN = 'admin';

    /**
     * Authoritative list of supported application roles.
     *
     * @var list<string>
     */
    public const ROLES = [
        self::ROLE_STUDENT,
        self::ROLE_TEACHER,
        self::ROLE_PARENT,
        self::ROLE_ADMIN,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'father_name',
        'mother_name',
        'grandfather_name',
        'dob',
        'grade_level',
        'academic_year',
        'gender',
        'place_of_birth',
        'current_address',
        'qualification',
        'has_experience',
        'experience_details',
        'reference_info',
        'assigned_class',
        'subject_id',
        'phone',
        'avatar',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Determine whether the account is active and allowed to sign in.
     */
    public function isActive(): bool
    {
        return $this->is_active !== false;
    }

    /**
     * Determine whether the user holds a supported role.
     */
    public function hasValidRole(): bool
    {
        return is_string($this->role) && in_array($this->role, self::ROLES, true);
    }

    /**
     * Resolve the dashboard route name for the user's authoritative DB role.
     */
    public function dashboardRouteName(): ?string
    {
        return match ($this->role) {
            self::ROLE_STUDENT => 'student.dashboard',
            self::ROLE_TEACHER => 'teacher.dashboard',
            self::ROLE_PARENT => 'parent.dashboard',
            self::ROLE_ADMIN => 'admin.dashboard',
            default => null,
        };
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'student_id');
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'parent_student', 'parent_id', 'student_id');
    }

    public function parents()
    {
        return $this->belongsToMany(User::class, 'parent_student', 'student_id', 'parent_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
