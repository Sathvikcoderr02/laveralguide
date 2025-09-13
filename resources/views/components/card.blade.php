@props(['title' => '', 'class' => ''])

<div class="bg-white rounded-lg shadow-md p-6 {{ $class }}">
    @if($title)
        <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $title }}</h3>
    @endif
    
    {{ $slot }}
</div>
