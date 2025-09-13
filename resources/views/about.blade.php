@extends('layouts.app')

@section('title', 'About - Laravel Template Demo')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">About This Demo</h1>
            <p class="text-xl md:text-2xl text-indigo-100 max-w-4xl mx-auto">
                A comprehensive demonstration of Laravel Blade template architecture, showcasing 
                modern best practices, component-based design, and scalable template organization.
            </p>
        </div>
    </div>
</section>

<!-- Introduction Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Why Proper Template Structure Matters</h2>
            <p class="text-lg text-gray-600 max-w-4xl mx-auto">
                Laravel Blade templates are the foundation of your application's user interface. 
                A well-structured template system not only improves code maintainability but also 
                enhances developer productivity, ensures consistency, and makes your application 
                more scalable and maintainable.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
            <x-card title="Developer Experience" class="text-center">
                <div class="text-blue-600 mb-4">
                    <svg class="h-12 w-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                    </svg>
                </div>
                <p class="text-gray-600">
                    Clean, organized templates make development faster and more enjoyable. 
                    Developers can quickly find and modify the right components.
                </p>
            </x-card>

            <x-card title="Maintainability" class="text-center">
                <div class="text-green-600 mb-4">
                    <svg class="h-12 w-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="text-gray-600">
                    Well-structured templates are easier to maintain, debug, and update. 
                    Changes can be made in one place and reflected everywhere.
                </p>
            </x-card>

            <x-card title="Team Collaboration" class="text-center">
                <div class="text-purple-600 mb-4">
                    <svg class="h-12 w-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <p class="text-gray-600">
                    Clear template organization helps team members understand the codebase 
                    and work together more effectively.
                </p>
            </x-card>
        </div>
    </div>
</section>

<!-- Template Organization Principles -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Template Organization Principles</h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                This demo follows established best practices for organizing Laravel Blade templates 
                in a scalable and maintainable way.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Main Content -->
            <div class="space-y-8">
                <div>
                    <h3 class="text-2xl font-semibold text-gray-900 mb-4">1. Layout Inheritance</h3>
                    <p class="text-gray-600 mb-4">
                        The main layout template serves as the foundation for all pages. It defines the 
                        overall HTML structure, includes common elements like header and footer, and 
                        provides sections for page-specific content.
                    </p>
                    <div class="bg-gray-100 p-4 rounded-lg">
                        <div class="text-sm text-gray-800 space-y-1">
                            <div><strong>Main Layout Structure:</strong></div>
                            <div class="ml-4">• HTML document with head and body</div>
                            <div class="ml-4">• {{ '@' }}yield directive for page titles</div>
                            <div class="ml-4">• {{ '@' }}include directives for header/footer</div>
                            <div class="ml-4">• {{ '@' }}yield directive for main content</div>
                            <div class="ml-4">• {{ '@' }}stack directives for CSS/JS</div>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-2xl font-semibold text-gray-900 mb-4">2. Partial Templates</h3>
                    <p class="text-gray-600 mb-4">
                        Reusable template parts are stored in the `partials` directory. This includes 
                        header, footer, navigation, and other common elements that appear across multiple pages.
                    </p>
                    <div class="bg-gray-100 p-4 rounded-lg">
                        <div class="text-sm text-gray-800 space-y-1">
                            <div><strong>layouts/partials/header.blade.php</strong> - Navigation and branding</div>
                            <div><strong>layouts/partials/footer.blade.php</strong> - Site footer with links</div>
                            <div><strong>layouts/partials/navigation.blade.php</strong> - Main navigation menu</div>
                            <div><strong>layouts/partials/sidebar.blade.php</strong> - Sidebar content</div>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-2xl font-semibold text-gray-900 mb-4">3. Blade Components</h3>
                    <p class="text-gray-600 mb-4">
                        Custom components are created for reusable UI elements. These components 
                        accept props and can be used throughout the application with consistent styling.
                    </p>
                    <div class="bg-gray-100 p-4 rounded-lg">
                        <div class="text-sm text-gray-800 space-y-1">
                            <div><strong>Component Usage Examples:</strong></div>
                            <div class="ml-4">• &lt;x-card title="My Card"&gt;...&lt;/x-card&gt;</div>
                            <div class="ml-4">• &lt;x-button variant="primary"&gt;Click Me&lt;/x-button&gt;</div>
                            <div class="ml-4">• Props: title, variant, size, class</div>
                            <div class="ml-4">• Slots: content between opening and closing tags</div>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-2xl font-semibold text-gray-900 mb-4">4. Template Stacks</h3>
                    <p class="text-gray-600 mb-4">
                        Use stacks for page-specific CSS and JavaScript. This allows you to add 
                        styles and scripts only where needed, improving performance.
                    </p>
                    <div class="bg-gray-100 p-4 rounded-lg">
                        <div class="text-sm text-gray-800 space-y-1">
                            <div><strong>Stack Usage:</strong></div>
                            <div class="ml-4">• In layout: {{ '@' }}stack('styles') and {{ '@' }}stack('scripts')</div>
                            <div class="ml-4">• In pages: {{ '@' }}push('styles') ... {{ '@' }}endpush</div>
                            <div class="ml-4">• Allows page-specific CSS and JavaScript</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-8">
                <x-card title="Key Benefits" class="mb-8">
                    <ul class="space-y-4">
                        <li class="flex items-start">
                            <svg class="h-6 w-6 text-green-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <span class="font-medium text-gray-900">DRY Principle</span>
                                <p class="text-sm text-gray-600">Don't Repeat Yourself - write once, use everywhere</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-6 w-6 text-green-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <span class="font-medium text-gray-900">Consistent UI</span>
                                <p class="text-sm text-gray-600">Uniform look and feel across all pages</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-6 w-6 text-green-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <span class="font-medium text-gray-900">Easy Maintenance</span>
                                <p class="text-sm text-gray-600">Update once, changes everywhere</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-6 w-6 text-green-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <span class="font-medium text-gray-900">Better Organization</span>
                                <p class="text-sm text-gray-600">Clear file structure and separation of concerns</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-6 w-6 text-green-500 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <div>
                                <span class="font-medium text-gray-900">Team Collaboration</span>
                                <p class="text-sm text-gray-600">Clear structure helps team members work together</p>
                            </div>
                        </li>
                    </ul>
                </x-card>

                <x-card title="Template Hierarchy">
                    <div class="space-y-3 text-sm">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                            <span class="font-medium text-gray-900">Main Layout (app.blade.php)</span>
                        </div>
                        <div class="ml-6 space-y-2">
                            <div class="flex items-center">
                                <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                                <span class="text-gray-700">Header Partial</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                                <span class="text-gray-700">Footer Partial</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-2 h-2 bg-purple-500 rounded-full mr-2"></div>
                                <span class="text-gray-700">Page Content</span>
                            </div>
                            <div class="ml-4 space-y-1">
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-orange-500 rounded-full mr-2"></div>
                                    <span class="text-gray-600">Components</span>
                                </div>
                                <div class="flex items-center">
                                    <div class="w-2 h-2 bg-orange-500 rounded-full mr-2"></div>
                                    <span class="text-gray-600">Stacks</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </x-card>

                <x-card title="Best Practices">
                    <ul class="space-y-2 text-sm text-gray-700">
                        <li class="flex items-start">
                            <span class="text-blue-500 mr-2">•</span>
                            <span>Keep layouts simple and focused</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-blue-500 mr-2">•</span>
                            <span>Use meaningful file and directory names</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-blue-500 mr-2">•</span>
                            <span>Create reusable components for common UI elements</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-blue-500 mr-2">•</span>
                            <span>Use partials for repeated content blocks</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-blue-500 mr-2">•</span>
                            <span>Leverage stacks for page-specific assets</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-blue-500 mr-2">•</span>
                            <span>Document your components with clear prop descriptions</span>
                        </li>
                    </ul>
                </x-card>
            </div>
        </div>
    </div>
</section>

<!-- Technical Implementation -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Technical Implementation</h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                This demo uses modern Laravel features and follows current best practices 
                for template organization and component architecture.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <x-card title="Laravel 12" class="text-center">
                <div class="text-blue-600 mb-4">
                    <svg class="h-12 w-12 mx-auto" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm0 22C6.477 22 2 17.523 2 12S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
                        <path d="M12 6v6l4 2-4 2v6l-4-2 4-2V6l4 2-4 2z"/>
                    </svg>
                </div>
                <p class="text-sm text-gray-600">
                    Latest Laravel framework with enhanced Blade features and performance improvements.
                </p>
            </x-card>

            <x-card title="Tailwind CSS" class="text-center">
                <div class="text-cyan-600 mb-4">
                    <svg class="h-12 w-12 mx-auto" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12.001,4.8c-3.2,0-5.2,1.6-6,4.8c1.2-1.6,2.6-2.2,4.2-1.8c0.913,0.228,1.565,0.89,2.288,1.624 C13.666,10.618,15.027,12,18.001,12c3.2,0,5.2-1.6,6-4.8c-1.2,1.6-2.6,2.2-4.2,1.8c-0.913-0.228-1.565-0.89-2.288-1.624 C16.337,6.182,14.976,4.8,12.001,4.8z M6.001,12c-3.2,0-5.2,1.6-6,4.8c1.2-1.6,2.6-2.2,4.2-1.8c0.913,0.228,1.565,0.89,2.288,1.624 c1.177,1.194,2.538,2.576,5.512,2.576c3.2,0,5.2-1.6,6-4.8c-1.2,1.6-2.6,2.2-4.2,1.8c-0.913-0.228-1.565-0.89-2.288-1.624 C10.337,13.382,8.976,12,6.001,12z"/>
                    </svg>
                </div>
                <p class="text-sm text-gray-600">
                    Utility-first CSS framework for rapid UI development and consistent styling.
                </p>
            </x-card>

            <x-card title="Blade Components" class="text-center">
                <div class="text-green-600 mb-4">
                    <svg class="h-12 w-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
                <p class="text-sm text-gray-600">
                    Reusable Blade components with props, slots, and default values for maximum flexibility.
                </p>
            </x-card>

            <x-card title="Responsive Design" class="text-center">
                <div class="text-purple-600 mb-4">
                    <svg class="h-12 w-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                </div>
                <p class="text-sm text-gray-600">
                    Mobile-first responsive design that works perfectly on all device sizes.
                </p>
            </x-card>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-16 bg-gradient-to-r from-blue-600 to-purple-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold mb-4">Ready to Build Better Templates?</h2>
        <p class="text-xl text-blue-100 mb-8 max-w-3xl mx-auto">
            Start implementing these patterns in your own Laravel projects. Download the source code 
            and follow along with the examples to master Laravel Blade template architecture.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <x-button variant="secondary" size="lg" href="{{ route('services') }}">
                View Services
            </x-button>
            <x-button variant="outline" size="lg" href="{{ route('contact') }}" class="bg-white text-blue-600 hover:bg-blue-50">
                Get in Touch
            </x-button>
        </div>
    </div>
</section>
@endsection
