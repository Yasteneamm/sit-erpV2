@props([
    'placeholder' => 'Rechercher...',
    'name' => 'search',
    'value' => null,
])

<div class="relative">
    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
        <svg class="w-4 h-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
        </svg>
    </div>
    <input
        type="text"
        name="{{ $name }}"
        value="{{ $value ?? request($name) }}"
        placeholder="{{ $placeholder }}"
        {{ $attributes->merge(['class' => 'pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-lg text-sm w-72 md:w-80 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-colors']) }}
    />
</div>
