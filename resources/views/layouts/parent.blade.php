@php
    $navItems = [
        ['label' => 'Dashboard', 'icon' => 'fa-th-large', 'href' => route('parent.dashboard'), 'active' => request()->routeIs('parent.dashboard')],
        ['label' => "Children's Grades", 'icon' => 'fa-file-invoice', 'href' => route('parent.dashboard') . '#grades', 'active' => false],
        ['label' => 'Upcoming Exams', 'icon' => 'fa-calendar-alt', 'href' => route('parent.dashboard') . '#exams', 'active' => false],
        ['label' => 'School Notices', 'icon' => 'fa-bell', 'href' => route('parent.dashboard') . '#notices', 'active' => false],
        ['section' => 'Account'],
        ['label' => 'Profile Settings', 'icon' => 'fa-user-cog', 'href' => route('profile.edit'), 'active' => request()->routeIs('profile.edit')],
    ];
@endphp

<x-srms.portal-shell
    theme="parent"
    :pageTitle="config('app.name', 'SRMS') . ' - Parent Portal'"
    portalTitle="PARENT PORTAL"
    :greeting="'Welcome, ' . explode(' ', Auth::user()->name)[0] . '!'"
    subheading="Monitor your children's academic progress and school updates."
    userIcon="fa-user-friends"
    :navItems="$navItems"
    :notificationsHref="route('parent.dashboard') . '#notices'"
>
    {{ $slot }}
</x-srms.portal-shell>
