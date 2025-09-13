<nav class="hidden md:flex space-x-8">
    <a href="{{ route('home') }}" 
       class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200 {{ request()->routeIs('home') ? 'text-blue-600 bg-blue-50' : '' }}">
        Home
    </a>
    <a href="{{ route('about') }}" 
       class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200 {{ request()->routeIs('about') ? 'text-blue-600 bg-blue-50' : '' }}">
        About
    </a>
    <a href="{{ route('services') }}" 
       class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200 {{ request()->routeIs('services') ? 'text-blue-600 bg-blue-50' : '' }}">
        Services
    </a>
    <a href="{{ route('contact') }}" 
       class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200 {{ request()->routeIs('contact') ? 'text-blue-600 bg-blue-50' : '' }}">
        Contact
    </a>
</nav>
