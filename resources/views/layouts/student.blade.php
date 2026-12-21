@php
    $navItems = [
        ['label' => 'Dashboard', 'icon' => 'fa-th-large', 'href' => route('student.dashboard'), 'active' => request()->routeIs('student.dashboard')],
        ['label' => 'Grade Result', 'icon' => 'fa-file-invoice', 'href' => route('student.grades'), 'active' => request()->routeIs('student.grades')],
        ['label' => 'Exam Schedule', 'icon' => 'fa-calendar-alt', 'href' => route('student.exams'), 'active' => request()->routeIs('student.exams')],
        ['label' => 'Performance', 'icon' => 'fa-chart-line', 'href' => route('student.performance'), 'active' => request()->routeIs('student.performance')],
        ['section' => 'Resources'],
        ['label' => 'Notices', 'icon' => 'fa-bell', 'href' => route('student.notifications'), 'active' => request()->routeIs('student.notifications')],
        ['label' => 'Payments', 'icon' => 'fa-credit-card', 'href' => '#', 'active' => false],
    ];
@endphp

<x-srms.portal-shell
    theme="student"
    :pageTitle="config('app.name', 'SRMS') . ' - ' . Auth::user()->name"
    portalTitle="STUDENT PORTAL"
    :greeting="'Welcome, ' . explode(' ', Auth::user()->name)[0] . '!'"
    subheading="Ready to excel in your studies today?"
    userIcon="fa-user-graduate"
    :navItems="$navItems"
    :showSearch="true"
    :notificationsHref="route('student.notifications')"
    :notificationsDot="true"
>
    {{ $slot }}
</x-srms.portal-shell>
