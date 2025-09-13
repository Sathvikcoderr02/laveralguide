@extends('layouts.app')

@section('title', 'Services - Laravel Template Demo')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-purple-600 to-blue-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl font-bold mb-4">Our Services</h1>
            <p class="text-xl text-purple-100 max-w-3xl mx-auto">
                Discover the power of well-structured Laravel Blade templates and how they can improve your development workflow.
            </p>
        </div>
    </div>
</section>

<!-- Services Grid -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Service 1 -->
            <x-card title="Template Architecture" class="text-center hover:shadow-lg transition-shadow duration-300">
                <div class="text-blue-600 mb-4">
                    <svg class="h-16 w-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Layout Design</h3>
                <p class="text-gray-600 mb-4">
                    Learn how to create flexible, maintainable layouts using Blade's inheritance system.
                </p>
                <ul class="text-sm text-gray-500 space-y-1 text-left">
                    <li>• Master layout templates</li>
                    <li>• Section-based content</li>
                    <li>• Yield directives</li>
                    <li>• Nested layouts</li>
                </ul>
            </x-card>

            <!-- Service 2 -->
            <x-card title="Component Development" class="text-center hover:shadow-lg transition-shadow duration-300">
                <div class="text-green-600 mb-4">
                    <svg class="h-16 w-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Reusable Components</h3>
                <p class="text-gray-600 mb-4">
                    Build consistent, reusable UI components that can be shared across your application.
                </p>
                <ul class="text-sm text-gray-500 space-y-1 text-left">
                    <li>• Component props</li>
                    <li>• Slot content</li>
                    <li>• Default values</li>
                    <li>• Component nesting</li>
                </ul>
            </x-card>

            <!-- Service 3 -->
            <x-card title="Partial Templates" class="text-center hover:shadow-lg transition-shadow duration-300">
                <div class="text-purple-600 mb-4">
                    <svg class="h-16 w-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Template Partials</h3>
                <p class="text-gray-600 mb-4">
                    Break down complex templates into manageable, reusable partials for better organization.
                </p>
                <ul class="text-sm text-gray-500 space-y-1 text-left">
                    <li>• Header/Footer partials</li>
                    <li>• Navigation components</li>
                    <li>• Form partials</li>
                    <li>• Content blocks</li>
                </ul>
            </x-card>

            <!-- Service 4 -->
            <x-card title="Styling Integration" class="text-center hover:shadow-lg transition-shadow duration-300">
                <div class="text-orange-600 mb-4">
                    <svg class="h-16 w-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zM21 5a2 2 0 00-2-2h-4a2 2 0 00-2 2v12a4 4 0 004 4h4a2 2 0 002-2V5z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">CSS Framework</h3>
                <p class="text-gray-600 mb-4">
                    Integrate modern CSS frameworks like Tailwind CSS with your Blade templates.
                </p>
                <ul class="text-sm text-gray-500 space-y-1 text-left">
                    <li>• Utility-first CSS</li>
                    <li>• Responsive design</li>
                    <li>• Component styling</li>
                    <li>• Dark mode support</li>
                </ul>
            </x-card>

            <!-- Service 5 -->
            <x-card title="Performance Optimization" class="text-center hover:shadow-lg transition-shadow duration-300">
                <div class="text-red-600 mb-4">
                    <svg class="h-16 w-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Template Caching</h3>
                <p class="text-gray-600 mb-4">
                    Optimize your Blade templates for better performance and faster rendering.
                </p>
                <ul class="text-sm text-gray-500 space-y-1 text-left">
                    <li>• Template compilation</li>
                    <li>• Caching strategies</li>
                    <li>• Asset optimization</li>
                    <li>• Lazy loading</li>
                </ul>
            </x-card>

            <!-- Service 6 -->
            <x-card title="Testing & Quality" class="text-center hover:shadow-lg transition-shadow duration-300">
                <div class="text-indigo-600 mb-4">
                    <svg class="h-16 w-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Template Testing</h3>
                <p class="text-gray-600 mb-4">
                    Ensure your templates work correctly with comprehensive testing strategies.
                </p>
                <ul class="text-sm text-gray-500 space-y-1 text-left">
                    <li>• Blade testing</li>
                    <li>• Component testing</li>
                    <li>• Integration tests</li>
                    <li>• Visual regression</li>
                </ul>
            </x-card>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-gray-50 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-gray-900 mb-4">Ready to Get Started?</h2>
        <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto">
            Start building better Laravel applications with well-structured Blade templates. 
            Download our example project and follow along with the code.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <x-button variant="primary" size="lg" href="{{ route('contact') }}">
                Contact Us
            </x-button>
            <x-button variant="outline" size="lg" href="https://github.com" target="_blank">
                View on GitHub
            </x-button>
        </div>
    </div>
</section>
@endsection
