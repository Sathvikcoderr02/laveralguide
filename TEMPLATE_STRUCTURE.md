# Laravel Blade Template Structure Visualization

## Template Hierarchy

```
┌─────────────────────────────────────────────────────────────┐
│                    Main Layout (app.blade.php)              │
│  ┌─────────────────────────────────────────────────────────┐│
│  │                HTML Document Structure                  ││
│  │  <!DOCTYPE html>                                       ││
│  │  <html>                                                ││
│  │    <head>                                              ││
│  │      @yield('title')                                   ││
│  │      @stack('styles')                                  ││
│  │    </head>                                             ││
│  │    <body>                                              ││
│  │      @include('layouts.partials.header')               ││
│  │      <main>                                            ││
│  │        @yield('content')                               ││
│  │      </main>                                           ││
│  │      @include('layouts.partials.footer')               ││
│  │      @stack('scripts')                                 ││
│  │    </body>                                             ││
│  │  </html>                                               ││
│  └─────────────────────────────────────────────────────────┘│
└─────────────────────────────────────────────────────────────┘
                                │
                                │ extends
                                ▼
┌─────────────────────────────────────────────────────────────┐
│                    Page Templates                          │
│  ┌─────────────┐ ┌─────────────┐ ┌─────────────┐ ┌─────────┐│
│  │   home.blade│ │ about.blade │ │services.blade│ │contact.││
│  │             │ │             │ │             │ │blade    ││
│  │ @extends    │ │ @extends    │ │ @extends    │ │@extends ││
│  │ @section    │ │ @section    │ │ @section    │ │@section ││
│  │ @endsection │ │ @endsection │ │ @endsection │ │@endsection││
│  └─────────────┘ └─────────────┘ └─────────────┘ └─────────┘│
└─────────────────────────────────────────────────────────────┘
                                │
                                │ include
                                ▼
┌─────────────────────────────────────────────────────────────┐
│                    Partial Templates                       │
│  ┌─────────────────────────────────────────────────────────┐│
│  │              layouts/partials/                          ││
│  │  ┌─────────────────┐  ┌─────────────────┐               ││
│  │  │ header.blade.php│  │ footer.blade.php│               ││
│  │  │                 │  │                 │               ││
│  │  │ • Navigation    │  │ • Links         │               ││
│  │  │ • Logo          │  │ • Contact Info  │               ││
│  │  │ • Mobile Menu   │  │ • Social Media  │               ││
│  │  └─────────────────┘  └─────────────────┘               ││
│  └─────────────────────────────────────────────────────────┘│
└─────────────────────────────────────────────────────────────┘
                                │
                                │ component usage
                                ▼
┌─────────────────────────────────────────────────────────────┐
│                    Reusable Components                     │
│  ┌─────────────────────────────────────────────────────────┐│
│  │              components/                                ││
│  │  ┌─────────────────┐  ┌─────────────────┐               ││
│  │  │  card.blade.php │  │button.blade.php │               ││
│  │  │                 │  │                 │               ││
│  │  │ • Props support │  │ • Multiple      │               ││
│  │  │ • Slot content  │  │   variants      │               ││
│  │  │ • Default values│  │ • Size options  │               ││
│  │  └─────────────────┘  └─────────────────┘               ││
│  └─────────────────────────────────────────────────────────┘│
└─────────────────────────────────────────────────────────────┘
```

## File Structure

```
resources/views/
├── layouts/
│   ├── app.blade.php              # Main layout template
│   └── partials/
│       ├── header.blade.php       # Header partial
│       └── footer.blade.php       # Footer partial
├── components/
│   ├── card.blade.php             # Reusable card component
│   └── button.blade.php           # Reusable button component
├── home.blade.php                 # Home page
├── about.blade.php                # About page
├── services.blade.php             # Services page
└── contact.blade.php              # Contact page
```

## Key Concepts

### 1. Layout Inheritance
- **@extends**: Extends a parent layout
- **@yield**: Defines a section in the parent layout
- **@section**: Defines content for a section
- **@endsection**: Closes a section

### 2. Partial Templates
- **@include**: Includes another template
- **Partials**: Reusable template fragments
- **Organization**: Group related partials in directories

### 3. Blade Components
- **Props**: Pass data to components
- **Slots**: Define content areas in components
- **Reusability**: Use across multiple pages
- **Consistency**: Maintain uniform UI elements

### 4. Stacks
- **@stack('styles')**: For page-specific CSS
- **@stack('scripts')**: For page-specific JavaScript
- **@push**: Add content to a stack
- **@prepend**: Add content to the beginning of a stack

## Benefits

1. **DRY Principle**: Don't Repeat Yourself
2. **Maintainability**: Easy to update common elements
3. **Consistency**: Uniform look and feel
4. **Organization**: Clear file structure
5. **Reusability**: Components can be used anywhere
6. **Performance**: Efficient template compilation
7. **Team Collaboration**: Clear separation of concerns

## Usage Examples

### Creating a New Page
```blade
@extends('layouts.app')

@section('title', 'My New Page')

@section('content')
    <h1>Welcome to My New Page</h1>
    <x-card title="Example Card">
        <p>This is card content.</p>
    </x-card>
@endsection
```

### Creating a New Component
```blade
@props(['title' => '', 'variant' => 'default'])

<div class="my-component {{ $variant }}">
    @if($title)
        <h3>{{ $title }}</h3>
    @endif
    {{ $slot }}
</div>
```

### Using Stacks
```blade
@push('styles')
    <style>
        .custom-style { color: red; }
    </style>
@endpush

@push('scripts')
    <script>
        console.log('Page loaded');
    </script>
@endpush
```
