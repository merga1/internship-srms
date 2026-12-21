@php
    $navItems = [
        ['label' => 'Dashboard', 'icon' => 'fa-th-large', 'href' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard')],
        ['label' => 'Teachers', 'icon' => 'fa-chalkboard-teacher', 'href' => route('admin.teachers.index'), 'active' => request()->routeIs('admin.teachers.*')],
        ['label' => 'Students', 'icon' => 'fa-user-graduate', 'href' => route('admin.students.index'), 'active' => request()->routeIs('admin.students.*')],
        ['label' => 'Parents', 'icon' => 'fa-users-viewfinder', 'href' => route('admin.parents.index'), 'active' => request()->routeIs('admin.parents.*')],
        ['label' => 'Subjects', 'icon' => 'fa-book', 'href' => route('admin.subjects.index'), 'active' => request()->routeIs('admin.subjects.*')],
        ['section' => 'System'],
        ['label' => 'Notices', 'icon' => 'fa-bell', 'href' => '#', 'active' => false],
        ['label' => 'Settings', 'icon' => 'fa-cog', 'href' => route('profile.edit'), 'active' => request()->routeIs('profile.edit')],
    ];
@endphp

<x-srms.portal-shell
    theme="admin"
    :pageTitle="config('app.name', 'SRMS') . ' - Admin Portal'"
    portalTitle="ADMIN PORTAL"
    :greeting="'Welcome Back, ' . explode(' ', Auth::user()->name)[0] . '!'"
    subheading="Here's what's happening in your academy today."
    userIcon="fa-user-shield"
    :navItems="$navItems"
    :showSearch="true"
    :showSecurityLink="true"
    notificationsHref="#"
>
    {{ $slot }}
</x-srms.portal-shell>
