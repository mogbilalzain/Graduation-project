@props(['active' => false])

@php
$classes = ($active ?? false)
            ? 'block {{ app()->getLocale() === "ar" ? "pr" : "pl" }}-3 {{ app()->getLocale() === "ar" ? "pl" : "pr" }}-4 py-2 border-{{ app()->getLocale() === "ar" ? "r" : "l" }}-4 border-indigo-600 text-base font-medium text-indigo-700 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-900/20 focus:outline-none focus:text-indigo-800 dark:focus:text-indigo-300 focus:bg-indigo-100 dark:focus:bg-indigo-900/30 focus:border-indigo-700 transition duration-150 ease-in-out'
            : 'block {{ app()->getLocale() === "ar" ? "pr" : "pl" }}-3 {{ app()->getLocale() === "ar" ? "pl" : "pr" }}-4 py-2 border-{{ app()->getLocale() === "ar" ? "r" : "l" }}-4 border-transparent text-base font-medium text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 hover:border-gray-300 dark:hover:border-gray-600 focus:outline-none focus:text-gray-800 dark:focus:text-gray-200 focus:bg-gray-50 dark:focus:bg-gray-700 focus:border-gray-300 dark:focus:border-gray-600 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>

