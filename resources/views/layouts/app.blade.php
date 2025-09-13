<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@include('layouts.head')
<body class="font-sans antialiased">
    <div id="app">
        <!-- Header Section -->
        @include('layouts.partials.header')

        <!-- Main Content Section -->
        <main class="min-h-screen">
            @yield('content')
        </main>

        <!-- Footer Section -->
        @include('layouts.partials.footer')
    </div>

    <!-- Additional JavaScript -->
    @include('layouts.scripts')
</body>
</html>
