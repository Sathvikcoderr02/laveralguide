<!-- Mobile Navigation Menu -->
<div class="mobile-menu hidden md:hidden">
    <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 border-t border-gray-200">
        <a href="{{ route('home') }}" 
           class="text-gray-700 hover:text-blue-600 block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('home') ? 'text-blue-600 bg-blue-50' : '' }}">
            Home
        </a>
        <a href="{{ route('about') }}" 
           class="text-gray-700 hover:text-blue-600 block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('about') ? 'text-blue-600 bg-blue-50' : '' }}">
            About
        </a>
        <a href="{{ route('services') }}" 
           class="text-gray-700 hover:text-blue-600 block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('services') ? 'text-blue-600 bg-blue-50' : '' }}">
            Services
        </a>
        <a href="{{ route('contact') }}" 
           class="text-gray-700 hover:text-blue-600 block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('contact') ? 'text-blue-600 bg-blue-50' : '' }}">
            Contact
        </a>
    </div>
</div>
