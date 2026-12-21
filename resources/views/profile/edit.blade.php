@php
    $layout = match (Auth::user()->role) {
        'admin' => 'admin-layout',
        'student' => 'student-layout',
        'teacher' => 'teacher-layout',
        'parent' => 'parent-layout',
        default => 'app-layout',
    };
@endphp

<x-dynamic-component :component="$layout">
    <div class="space-y-6">
        <x-srms.page-header title="Profile Settings" subtitle="Manage your account information, avatar, and password security." />

        <div class="space-y-6 max-w-3xl">
            <x-srms.data-card>
                @include('profile.partials.update-profile-information-form')
            </x-srms.data-card>

            <x-srms.data-card>
                @include('profile.partials.update-password-form')
            </x-srms.data-card>

            <x-srms.data-card class="!border-red-200 !bg-red-50/40">
                @include('profile.partials.delete-user-form')
            </x-srms.data-card>
        </div>
    </div>
</x-dynamic-component>
