@extends('layouts.app')

@section('content')
<section class="relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
        <div class="text-center">
            <h1 class="text-4xl sm:text-5xl font-bold tracking-tight">{{ __('messages.hero_title') }}</h1>
            <p class="mt-4 text-lg text-gray-600 dark:text-gray-300">{{ __('messages.hero_desc') }}</p>
            <div class="mt-8">
                <a href="{{ route('users.index') }}" class="inline-flex items-center px-6 py-3 rounded-md bg-blue-600 text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600">{{ __('messages.get_started') }}</a>
            </div>
        </div>
    </div>
</section>
@endsection