# Laravel Blade Template Structure Demo

This project demonstrates how to properly structure Laravel Blade templates using modern best practices, component-based architecture, and responsive design principles.

## 🏗️ Project Structure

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

## 🎯 Key Features

### 1. Layout Inheritance
- **Main Layout** (`layouts/app.blade.php`): Base template with HTML structure
- **Sections**: Uses `@yield` and `@section` for content areas
- **Stacks**: Uses `@stack` for additional CSS/JS per page

### 2. Partial Templates
- **Header** (`layouts/partials/header.blade.php`): Navigation and branding
- **Footer** (`layouts/partials/footer.blade.php`): Site footer with links and info
- **Includes**: Uses `@include` to include partials in main layout

### 3. Reusable Components
- **Card Component**: Flexible card with title and content slots
- **Button Component**: Multiple variants (primary, secondary, outline, danger)
- **Props Support**: Components accept parameters for customization

### 4. Responsive Design
- **Mobile-First**: Built with mobile responsiveness in mind
- **Tailwind CSS**: Utility-first CSS framework
- **Custom Styles**: Additional CSS for enhanced UX

## 🚀 Getting Started

### Prerequisites
- PHP 8.1 or higher
- Composer
- Node.js and NPM

### Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd laravel-template-demo
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Build assets**
   ```bash
   npm run build
   ```

6. **Start the development server**
   ```bash
   php artisan serve
   ```

## 📚 Template Concepts Explained

### Layout Inheritance

The main layout template serves as the foundation for all pages:

```blade
<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Default Title')</title>
    @stack('styles')
</head>
<body>
    @include('layouts.partials.header')
    
    <main>
        @yield('content')
    </main>
    
    @include('layouts.partials.footer')
    
    @stack('scripts')
</body>
</html>
```

### Using the Layout

Pages extend the main layout and define their content:

```blade
@extends('layouts.app')

@section('title', 'Page Title')

@section('content')
    <h1>Page Content</h1>
    <p>This is the main content area.</p>
@endsection
```

### Reusable Components

Create components for consistent UI elements:

```blade
<!-- resources/views/components/card.blade.php -->
@props(['title' => '', 'class' => ''])

<div class="bg-white rounded-lg shadow-md p-6 {{ $class }}">
    @if($title)
        <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $title }}</h3>
    @endif
    
    {{ $slot }}
</div>
```

Using the component:

```blade
<x-card title="Card Title" class="mb-4">
    <p>Card content goes here.</p>
</x-card>
```

### Partial Templates

Break down complex templates into smaller parts:

```blade
<!-- Header partial -->
<header class="bg-white shadow-sm">
    <nav>
        <!-- Navigation content -->
    </nav>
</header>
```

Include partials in your layout:

```blade
@include('layouts.partials.header')
```

## 🎨 Styling

This project uses **Tailwind CSS** for styling with custom enhancements:

- **Responsive Design**: Mobile-first approach
- **Component Styling**: Consistent button and card styles
- **Custom Animations**: Hover effects and transitions
- **Accessibility**: Focus states and proper contrast

## 📱 Pages

### Home Page (`/`)
- Hero section with call-to-action
- Feature showcase
- Code examples
- Template structure overview

### About Page (`/about`)
- Detailed explanation of template concepts
- Benefits of proper structure
- Code examples and best practices

### Services Page (`/services`)
- Service offerings grid
- Feature cards with descriptions
- Call-to-action section

### Contact Page (`/contact`)
- Contact form
- Contact information
- Social media links

## 🔧 Customization

### Adding New Pages

1. Create a new Blade template in `resources/views/`
2. Add a route in `routes/web.php`
3. Extend the main layout:

```blade
@extends('layouts.app')

@section('title', 'New Page')

@section('content')
    <!-- Page content -->
@endsection
```

### Creating New Components

1. Create a new file in `resources/views/components/`
2. Use props for customization:

```blade
@props(['variant' => 'default'])

<div class="component {{ $variant }}">
    {{ $slot }}
</div>
```

### Modifying Styles

- Edit `resources/css/app.css` for custom styles
- Use Tailwind classes in templates
- Add custom CSS for specific components

## 🚀 Best Practices

1. **Keep layouts simple**: Main layout should only contain structure
2. **Use partials for repeated content**: Header, footer, navigation
3. **Create reusable components**: Buttons, cards, forms
4. **Follow naming conventions**: Use kebab-case for files
5. **Document your components**: Add comments explaining props
6. **Test responsiveness**: Ensure mobile compatibility
7. **Optimize performance**: Minimize CSS/JS per page

## 📖 Additional Resources

- [Laravel Blade Documentation](https://laravel.com/docs/blade)
- [Tailwind CSS Documentation](https://tailwindcss.com/docs)
- [Laravel Component Documentation](https://laravel.com/docs/blade#components)

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

**Happy Coding!** 🎉