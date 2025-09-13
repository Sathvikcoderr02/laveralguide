@extends('layouts.app')

@section('title', 'Home - Laravel Template Demo')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">
                Welcome to Laravel Template Demo
            </h1>
            <p class="text-xl md:text-2xl mb-8 text-blue-100">
                Learn how to structure Laravel Blade templates with proper separation of concerns
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <x-button variant="secondary" size="lg" href="{{ route('about') }}">
                    Learn More
                </x-button>
                <x-button variant="outline" size="lg" href="{{ route('contact') }}" class="bg-white text-blue-600 hover:bg-blue-50">
                    Get Started
                </x-button>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Template Structure Features</h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                This demo showcases best practices for organizing Laravel Blade templates
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <x-card title="Layout Inheritance" class="text-center">
                <div class="text-blue-600 mb-4">
                    <svg class="h-12 w-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
                <p class="text-gray-600">
                    Use {{ '@' }}extends and {{ '@' }}section directives to create reusable layouts with proper inheritance.
                </p>
            </x-card>

            <x-card title="Component Reusability" class="text-center">
                <div class="text-green-600 mb-4">
                    <svg class="h-12 w-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </div>
                <p class="text-gray-600">
                    Create reusable Blade components for consistent UI elements across your application.
                </p>
            </x-card>

            <x-card title="Partial Templates" class="text-center">
                <div class="text-purple-600 mb-4">
                    <svg class="h-12 w-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <p class="text-gray-600">
                    Break down complex templates into smaller, manageable partials for better organization.
                </p>
            </x-card>
        </div>
    </div>
</section>

<!-- Code Example Section -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Template Structure Example</h2>
            <p class="text-lg text-gray-600">
                Here's how the template structure is organized in this project
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <x-card title="File Structure">
                <div class="space-y-2 text-sm font-mono">
                    <div class="text-gray-600">resources/views/</div>
                    <div class="ml-4 text-blue-600">layouts/</div>
                    <div class="ml-8 text-green-600">app.blade.php</div>
                    <div class="ml-8 text-green-600">partials/</div>
                    <div class="ml-12 text-green-600">header.blade.php</div>
                    <div class="ml-12 text-green-600">footer.blade.php</div>
                    <div class="ml-4 text-blue-600">components/</div>
                    <div class="ml-8 text-green-600">card.blade.php</div>
                    <div class="ml-8 text-green-600">button.blade.php</div>
                    <div class="text-blue-600">home.blade.php</div>
                    <div class="text-blue-600">about.blade.php</div>
                    <div class="text-blue-600">services.blade.php</div>
                    <div class="text-blue-600">contact.blade.php</div>
                </div>
            </x-card>

            <x-card title="Layout Template">
                <div class="text-sm text-gray-700 space-y-2">
                    <p><strong>Main Layout Structure:</strong></p>
                    <ul class="list-disc list-inside space-y-1 ml-4">
                        <li>HTML document structure with head and body</li>
                        <li>{{ '@' }}yield directive for page titles</li>
                        <li>{{ '@' }}include directives for header and footer</li>
                        <li>{{ '@' }}yield directive for main content area</li>
                        <li>{{ '@' }}stack directives for additional CSS/JS</li>
                    </ul>
                    <p class="text-xs text-gray-500 mt-3">
                        The layout uses Blade inheritance with {{ '@' }}extends, {{ '@' }}section, and {{ '@' }}include directives 
                        to create a reusable template structure.
                    </p>
                </div>
            </x-card>
        </div>
    </div>
</section>
@endsection
