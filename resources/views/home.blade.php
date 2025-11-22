@extends('layouts.app')

@section('content')
<div>
    <div class="md:flex md:items-center md:justify-between">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">Dashboard</h2>
        </div>
        <div class="mt-4 flex md:ml-4 md:mt-0">
            <span class="text-sm text-gray-500">{{ now()->format('l, F j, Y') }}</span>
        </div>
    </div>

    <div class="mt-8">
        <h3 class="text-base font-semibold leading-6 text-gray-900">Core Modules</h3>
        <dl class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Daily Activity -->
            <div class="relative overflow-hidden rounded-lg bg-white px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6 hover:shadow-md transition-shadow duration-200">
                <dt>
                    <div class="absolute rounded-md bg-indigo-500 p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <p class="ml-16 truncate text-sm font-medium text-gray-500">Shift Logs</p>
                </dt>
                <dd class="ml-16 flex items-baseline pb-1 sm:pb-7">
                    <p class="text-2xl font-semibold text-gray-900">Daily Activity</p>
                    <div class="absolute inset-x-0 bottom-0 bg-gray-50 px-4 py-4 sm:px-6">
                        <div class="text-sm">
                            <a href="{{ route('daily-activities.index') }}" class="font-medium text-indigo-600 hover:text-indigo-500">View Logs <span class="sr-only"> Daily Activity</span></a>
                        </div>
                    </div>
                </dd>
            </div>

            <!-- Lockouts -->
            <div class="relative overflow-hidden rounded-lg bg-white px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6 hover:shadow-md transition-shadow duration-200">
                <dt>
                    <div class="absolute rounded-md bg-indigo-500 p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                    </div>
                    <p class="ml-16 truncate text-sm font-medium text-gray-500">Access Control</p>
                </dt>
                <dd class="ml-16 flex items-baseline pb-1 sm:pb-7">
                    <p class="text-2xl font-semibold text-gray-900">Lockouts</p>
                    <div class="absolute inset-x-0 bottom-0 bg-gray-50 px-4 py-4 sm:px-6">
                        <div class="text-sm">
                            <a href="{{ route('lockouts.index') }}" class="font-medium text-indigo-600 hover:text-indigo-500">Manage Requests <span class="sr-only"> Lockouts</span></a>
                        </div>
                    </div>
                </dd>
            </div>

            <!-- Visitors -->
            <div class="relative overflow-hidden rounded-lg bg-white px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6 hover:shadow-md transition-shadow duration-200">
                <dt>
                    <div class="absolute rounded-md bg-indigo-500 p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                    </div>
                    <p class="ml-16 truncate text-sm font-medium text-gray-500">Entry Logs</p>
                </dt>
                <dd class="ml-16 flex items-baseline pb-1 sm:pb-7">
                    <p class="text-2xl font-semibold text-gray-900">Visitors</p>
                    <div class="absolute inset-x-0 bottom-0 bg-gray-50 px-4 py-4 sm:px-6">
                        <div class="text-sm">
                            <a href="{{ route('building-visitors.index') }}" class="font-medium text-indigo-600 hover:text-indigo-500">View Visitors <span class="sr-only"> Visitors</span></a>
                        </div>
                    </div>
                </dd>
            </div>

            <!-- Student Guests -->
            <div class="relative overflow-hidden rounded-lg bg-white px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6 hover:shadow-md transition-shadow duration-200">
                <dt>
                    <div class="absolute rounded-md bg-indigo-500 p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5" />
                        </svg>
                    </div>
                    <p class="ml-16 truncate text-sm font-medium text-gray-500">Guest Registration</p>
                </dt>
                <dd class="ml-16 flex items-baseline pb-1 sm:pb-7">
                    <p class="text-2xl font-semibold text-gray-900">Student Guests</p>
                    <div class="absolute inset-x-0 bottom-0 bg-gray-50 px-4 py-4 sm:px-6">
                        <div class="text-sm">
                            <a href="{{ route('student-guests.index') }}" class="font-medium text-indigo-600 hover:text-indigo-500">View Guests <span class="sr-only"> Student Guests</span></a>
                        </div>
                    </div>
                </dd>
            </div>
        </dl>
    </div>

    <div class="mt-8">
        <h3 class="text-base font-semibold leading-6 text-gray-900">Operations</h3>
        <dl class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Service Requests -->
            <div class="relative overflow-hidden rounded-lg bg-white px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6 hover:shadow-md transition-shadow duration-200">
                <dt>
                    <div class="absolute rounded-md bg-indigo-500 p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.794 9.961a4.832 4.832 0 10-3.439-7.063l-1.115 1.115a4.5 4.5 0 01-3.36 4.486c-.969.177-1.938.22-2.903.127l2.25 2.25a4.5 4.5 0 014.486 3.361l1.115-1.115z" />
                        </svg>
                    </div>
                    <p class="ml-16 truncate text-sm font-medium text-gray-500">Maintenance</p>
                </dt>
                <dd class="ml-16 flex items-baseline pb-1 sm:pb-7">
                    <p class="text-2xl font-semibold text-gray-900">Service Requests</p>
                    <div class="absolute inset-x-0 bottom-0 bg-gray-50 px-4 py-4 sm:px-6">
                        <div class="text-sm">
                            <a href="{{ route('service-requests.index') }}" class="font-medium text-indigo-600 hover:text-indigo-500">View Requests <span class="sr-only"> Service Requests</span></a>
                        </div>
                    </div>
                </dd>
            </div>

            <!-- Vehicle Activity -->
            <div class="relative overflow-hidden rounded-lg bg-white px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6 hover:shadow-md transition-shadow duration-200">
                <dt>
                    <div class="absolute rounded-md bg-indigo-500 p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                        </svg>
                    </div>
                    <p class="ml-16 truncate text-sm font-medium text-gray-500">Fleet Management</p>
                </dt>
                <dd class="ml-16 flex items-baseline pb-1 sm:pb-7">
                    <p class="text-2xl font-semibold text-gray-900">Vehicle Activity</p>
                    <div class="absolute inset-x-0 bottom-0 bg-gray-50 px-4 py-4 sm:px-6">
                        <div class="text-sm">
                            <a href="{{ route('vehicle-activities.index') }}" class="font-medium text-indigo-600 hover:text-indigo-500">View Logs <span class="sr-only"> Vehicle Activity</span></a>
                        </div>
                    </div>
                </dd>
            </div>

            <!-- Space Checks -->
            <div class="relative overflow-hidden rounded-lg bg-white px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6 hover:shadow-md transition-shadow duration-200">
                <dt>
                    <div class="absolute rounded-md bg-indigo-500 p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                        </svg>
                    </div>
                    <p class="ml-16 truncate text-sm font-medium text-gray-500">Security Checks</p>
                </dt>
                <dd class="ml-16 flex items-baseline pb-1 sm:pb-7">
                    <p class="text-2xl font-semibold text-gray-900">Space Checks</p>
                    <div class="absolute inset-x-0 bottom-0 bg-gray-50 px-4 py-4 sm:px-6">
                        <div class="text-sm">
                            <a href="{{ route('space-checks.index') }}" class="font-medium text-indigo-600 hover:text-indigo-500">View Checks <span class="sr-only"> Space Checks</span></a>
                        </div>
                    </div>
                </dd>
            </div>

            <!-- Rover Patrols -->
            <div class="relative overflow-hidden rounded-lg bg-white px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6 hover:shadow-md transition-shadow duration-200">
                <dt>
                    <div class="absolute rounded-md bg-indigo-500 p-3">
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <p class="ml-16 truncate text-sm font-medium text-gray-500">Patrol Logs</p>
                </dt>
                <dd class="ml-16 flex items-baseline pb-1 sm:pb-7">
                    <p class="text-2xl font-semibold text-gray-900">Rover Patrols</p>
                    <div class="absolute inset-x-0 bottom-0 bg-gray-50 px-4 py-4 sm:px-6">
                        <div class="text-sm">
                            <a href="{{ route('rover-patrols.index') }}" class="font-medium text-indigo-600 hover:text-indigo-500">View Patrols <span class="sr-only"> Rover Patrols</span></a>
                        </div>
                    </div>
                </dd>
            </div>
        </dl>
    </div>

    @if(Auth::user()->role === 'admin')
    <div class="mt-8">
        <h3 class="text-base font-semibold leading-6 text-gray-900">Administration</h3>
        <dl class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-3">
            <div class="relative overflow-hidden rounded-lg bg-white px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6 hover:shadow-md transition-shadow duration-200 border-t-4 border-red-500">
                <dt>
                    <p class="truncate text-sm font-medium text-gray-500">System Access</p>
                </dt>
                <dd class="flex items-baseline pb-1 sm:pb-7">
                    <p class="text-2xl font-semibold text-gray-900">User Management</p>
                    <div class="absolute inset-x-0 bottom-0 bg-gray-50 px-4 py-4 sm:px-6">
                        <div class="text-sm">
                            <a href="{{ route('users.index') }}" class="font-medium text-red-600 hover:text-red-500">Manage Users</a>
                        </div>
                    </div>
                </dd>
            </div>

            <div class="relative overflow-hidden rounded-lg bg-white px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6 hover:shadow-md transition-shadow duration-200 border-t-4 border-red-500">
                <dt>
                    <p class="truncate text-sm font-medium text-gray-500">Locations</p>
                </dt>
                <dd class="flex items-baseline pb-1 sm:pb-7">
                    <p class="text-2xl font-semibold text-gray-900">Post Management</p>
                    <div class="absolute inset-x-0 bottom-0 bg-gray-50 px-4 py-4 sm:px-6">
                        <div class="text-sm">
                            <a href="{{ route('posts.index') }}" class="font-medium text-red-600 hover:text-red-500">Manage Posts</a>
                        </div>
                    </div>
                </dd>
            </div>

            <div class="relative overflow-hidden rounded-lg bg-white px-4 pb-12 pt-5 shadow sm:px-6 sm:pt-6 hover:shadow-md transition-shadow duration-200 border-t-4 border-red-500">
                <dt>
                    <p class="truncate text-sm font-medium text-gray-500">Schedules</p>
                </dt>
                <dd class="flex items-baseline pb-1 sm:pb-7">
                    <p class="text-2xl font-semibold text-gray-900">Shift Management</p>
                    <div class="absolute inset-x-0 bottom-0 bg-gray-50 px-4 py-4 sm:px-6">
                        <div class="text-sm">
                            <a href="{{ route('shifts.index') }}" class="font-medium text-red-600 hover:text-red-500">Manage Shifts</a>
                        </div>
                    </div>
                </dd>
            </div>
        </dl>
    </div>
    @endif
</div>
@endsection
