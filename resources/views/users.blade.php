@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h2 class="text-2xl font-semibold">{{ __('messages.users') }}</h2>
        <div class="flex items-center gap-2">
            <button id="addUserBtn" class="px-3 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700">{{ __('messages.add_user') }}</button>
            <button id="bulkDeleteBtn" class="px-3 py-2 rounded-md bg-rose-600 text-white/90 hover:bg-rose-700 disabled:opacity-50" disabled>{{ __('messages.bulk_delete') }}</button>
        </div>
    </div>

    <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-800">
            <thead class="bg-gray-50 dark:bg-gray-800/60">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">
                        <input type="checkbox" id="selectAll">
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">{{ __('messages.name') }}</th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">{{ __('messages.email') }}</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider">{{ __('messages.actions') }}</th>
                </tr>
            </thead>
            <tbody id="usersTbody" class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-800">
                @foreach($users as $i => $user)
                <tr data-id="{{ $i }}">
                    <td class="px-4 py-3"><input type="checkbox" class="rowSelect"></td>
                    <td class="px-4 py-3 whitespace-nowrap">{{ $user['name'] }}</td>
                    <td class="px-4 py-3 whitespace-nowrap">{{ $user['email'] }}</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <button class="editBtn p-2 rounded-md border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 mr-1" aria-label="Edit" title="Edit">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                                <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25Zm2.92 2.33H5v-0.92l9.06-9.06l0.92 0.92L5.92 19.58ZM20.71 7.04a1.003 1.003 0 0 0 0-1.42l-2.34-2.34a1.003 1.003 0 0 0-1.42 0l-1.83 1.83l3.75 3.75l1.84-1.82Z" />
                            </svg>
                        </button>
                        <button class="deleteBtn p-2 rounded-md text-white bg-rose-600 hover:bg-rose-700" aria-label="Delete" title="Delete">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                                <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12ZM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4Z" />
                            </svg>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <p class="mt-3 text-sm text-gray-600 dark:text-gray-400">Shortcuts: Alt+H Home, Alt+U Users, Alt+N New, Alt+E Edit, Del Delete, Ctrl+Del Bulk Delete.</p>
</div>

@endsection