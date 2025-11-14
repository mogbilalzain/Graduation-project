# Dashboard Layout - Usage Guide

## How to Use This Layout

### Basic Usage

```blade
@extends('layouts.dashboard')

@section('page-title', 'My Dashboard Page')

@section('content')
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold mb-4">Your Content Here</h2>
        <p>This is where your dashboard content goes.</p>
    </div>
@endsection
```

### With Additional Scripts

```blade
@extends('layouts.dashboard')

@section('page-title', 'Analytics')

@section('content')
    <!-- Your content -->
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Your custom scripts
    </script>
@endpush
```

---

## Editable Tailwind Classes

Customize these classes in `resources/views/layouts/dashboard.blade.php`:

| Element | Current Class | Purpose | Alternative Options |
|---------|--------------|---------|---------------------|
| **Sidebar Width** | `w-60` (240px) | Desktop sidebar width | `w-48` (192px), `w-64` (256px), `w-72` (288px) |
| **Sidebar Background** | `bg-white` | Sidebar color | `bg-gray-50`, `bg-gray-800`, `bg-indigo-900` |
| **Header Height** | `h-16` (64px) | Header height | `h-12` (48px), `h-14` (56px), `h-20` (80px) |
| **Header Background** | `bg-white` | Header color | `bg-gray-50`, `bg-indigo-600`, `bg-gray-800` |
| **Main Background** | `bg-gray-50` | Content area background | `bg-white`, `bg-gray-100`, `bg-gray-200` |
| **Footer Height** | `h-12` (48px) | Footer height | `h-10` (40px), `h-14` (56px), `h-16` (64px) |
| **Mobile Breakpoint** | `md:` (768px) | When sidebar shows/hides | `lg:` (1024px), `sm:` (640px) |

---

## Acceptance Criteria Checklist

Use this checklist to verify the layout works correctly:

### Desktop (≥768px)
- [ ] Sidebar is visible on the right side
- [ ] Sidebar width is 240px (w-60)
- [ ] Sidebar is fixed and full height (100vh)
- [ ] Header is sticky at the top
- [ ] Main content area scrolls independently
- [ ] Footer is fixed at the bottom
- [ ] Sidebar toggle button is hidden

### Mobile (<768px)
- [ ] Sidebar is hidden by default
- [ ] Sidebar toggle button (hamburger) is visible in header
- [ ] Clicking toggle opens sidebar from right
- [ ] Sidebar overlays content with backdrop
- [ ] Clicking backdrop closes sidebar
- [ ] Close button (X) is visible in sidebar
- [ ] Clicking close button closes sidebar

### Accessibility
- [ ] Sidebar has `role="navigation"` and `aria-label`
- [ ] Toggle button has `aria-label` and `aria-expanded`
- [ ] All interactive elements are keyboard accessible
- [ ] Focus states are visible (ring-2 ring-indigo-500)
- [ ] Overlay has `aria-hidden="true"`

### Functionality
- [ ] Alpine.js x-data initializes correctly
- [ ] Sidebar state toggles on button click
- [ ] Transitions are smooth (300ms)
- [ ] Scrollbars work correctly in sidebar and main content
- [ ] @yield('content') renders page content
- [ ] @yield('page-title') updates header title
- [ ] @stack('scripts') allows additional scripts

### Visual
- [ ] No layout shift when sidebar opens/closes
- [ ] Shadows and borders render correctly
- [ ] Colors match design system
- [ ] Responsive spacing works on all screen sizes
- [ ] Custom scrollbar styling applies

---

## File Structure

```
resources/
└── views/
    └── layouts/
        └── dashboard.blade.php    ← Main layout file
    └── admin/
        └── dashboard.blade.php    ← Your content page (extends layout)
```

---

## Customization Tips

### Change Sidebar Position (Left to Right)
Replace `right-0` with `left-0` in sidebar classes and adjust `translate-x` directions.

### Dark Mode Sidebar
Replace sidebar classes:
```html
bg-white → bg-gray-900
text-gray-700 → text-gray-200
border-gray-200 → border-gray-700
```

### Remove Footer
Simply delete the `<footer>` element from the layout file.

### Add Breadcrumbs
Add this after the header title:
```blade
<nav class="text-sm text-gray-600">
    @yield('breadcrumbs')
</nav>
```

---

## Technical Notes

- **Alpine.js**: Used for sidebar toggle state management (lightweight, ~15KB)
- **Tailwind CSS**: All styling via utility classes (no custom CSS except scrollbar)
- **RTL Support**: `dir="rtl"` and `space-x-reverse` for Arabic/RTL layouts
- **Performance**: Fixed positioning prevents repaints during scroll
- **Browser Support**: Modern browsers (Chrome, Firefox, Safari, Edge)

---

## Troubleshooting

**Issue**: Sidebar doesn't toggle on mobile
- **Fix**: Ensure Alpine.js CDN is loading correctly
- **Check**: Browser console for JavaScript errors

**Issue**: Content overlaps footer
- **Fix**: Verify `flex-1` class on main content area
- **Check**: No fixed heights on main content

**Issue**: Scrollbar not working
- **Fix**: Ensure `overflow-y-auto` is present on main and sidebar
- **Check**: Parent containers don't have `overflow-hidden`

---

**Version**: 1.0  
**Last Updated**: {{ date('Y-m-d') }}  
**Laravel Version**: 11.x / 12.x  
**Tailwind Version**: 3.x / 4.x

