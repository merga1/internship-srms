@php
    $navItems = [
        ['label' => 'Dashboard', 'icon' => 'fa-th-large', 'href' => route('teacher.dashboard'), 'active' => request()->routeIs('teacher.dashboard')],
        ['label' => 'Add Grades', 'icon' => 'fa-plus-circle', 'href' => route('teacher.grades.create'), 'active' => request()->routeIs('teacher.grades.*')],
        ['label' => 'Classes & Students', 'icon' => 'fa-chalkboard', 'href' => route('teacher.dashboard') . '#classes', 'active' => false],
        ['label' => 'Parent Links', 'icon' => 'fa-users', 'href' => route('teacher.dashboard') . '#parents', 'active' => false],
        ['section' => 'Account'],
        ['label' => 'Profile Settings', 'icon' => 'fa-user-cog', 'href' => route('profile.edit'), 'active' => request()->routeIs('profile.edit')],
    ];
@endphp

<x-srms.portal-shell
    theme="teacher"
    :pageTitle="config('app.name', 'SRMS') . ' - Teacher Portal'"
    portalTitle="TEACHER PORTAL"
    :portalSubtitle="Auth::user()->assigned_class ? 'Class ' . Auth::user()->assigned_class : null"
    :greeting="'Hello, ' . explode(' ', Auth::user()->name)[0] . '!'"
    subheading="Manage your classes, exams, and student grades."
    userIcon="fa-chalkboard-teacher"
    :navItems="$navItems"
    :actionHref="route('teacher.grades.create')"
    actionLabel="Add Grade"
    actionIcon="fa-plus"
>
    {{ $slot }}
</x-srms.portal-shell>
