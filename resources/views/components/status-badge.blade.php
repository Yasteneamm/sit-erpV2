@props([
    'status',
    'size' => 'sm',
])

@php
    $variants = [
        'healthy'      => [
            'classes' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>',
            'iconClass' => 'text-emerald-600',
        ],
        'active'       => [
            'classes' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'icon' => '<circle cx="12" cy="12" r="3.5" fill="currentColor" stroke="none"></circle>',
            'iconClass' => 'text-emerald-600',
        ],
        'recu'         => [
            'classes' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75 10.5 18l9-13.5"/>',
            'iconClass' => 'text-emerald-600',
        ],
        'livre'        => [
            'classes' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75 10.5 18l9-13.5"/>',
            'iconClass' => 'text-emerald-600',
        ],
        'low'          => [
            'classes' => 'bg-amber-50 text-amber-700 border-amber-200',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 17.25h18M7.5 13.5l4.5-4.5 4.5 4.5"/>',
            'iconClass' => 'text-amber-600',
        ],
        'en_attente'   => [
            'classes' => 'bg-amber-50 text-amber-700 border-amber-200',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/>',
            'iconClass' => 'text-amber-600',
        ],
        'en_cours'     => [
            'classes' => 'bg-amber-50 text-amber-700 border-amber-200',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/>',
            'iconClass' => 'text-amber-600',
        ],
        'critical'     => [
            'classes' => 'bg-rose-50 text-rose-700 border-rose-200',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 3.94 1.82 18a1.875 1.875 0 0 0 1.604 2.81h17.152A1.875 1.875 0 0 0 22.18 18L13.66 3.94a1.875 1.875 0 0 0-3.32 0Z"/>',
            'iconClass' => 'text-rose-600',
        ],
        'out_of_stock' => [
            'classes' => 'bg-rose-50 text-rose-700 border-rose-200',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 3.94 1.82 18a1.875 1.875 0 0 0 1.604 2.81h17.152A1.875 1.875 0 0 0 22.18 18L13.66 3.94a1.875 1.875 0 0 0-3.32 0Z"/>',
            'iconClass' => 'text-rose-600',
        ],
        'annule'       => [
            'classes' => 'bg-rose-50 text-rose-700 border-rose-200',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0A48.11 48.11 0 0 1 8.25 5.393m0 0V4.5A2.25 2.25 0 0 1 10.5 2.25h3A2.25 2.25 0 0 1 15.75 4.5v.893m-7.5 0h7.5"/>',
            'iconClass' => 'text-rose-600',
        ],
        'info'         => [
            'classes' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v.75m0 3.75v.75m0 6.75a9 9 0 1 1 0-18 9 9 0 0 1 0 18Z"/>',
            'iconClass' => 'text-indigo-600',
        ],
        'entree'       => [
            'classes' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 19.5V4.5m0 0 6 6m-6-6-6 6"/>',
            'iconClass' => 'text-emerald-600',
        ],
        'sortie'       => [
            'classes' => 'bg-amber-50 text-amber-700 border-amber-200',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m0 0 6-6m-6 6-6-6"/>',
            'iconClass' => 'text-amber-600',
        ],
        'inactive'     => [
            'classes' => 'bg-slate-100 text-slate-600 border-slate-200',
            'icon' => '<circle cx="12" cy="12" r="3.5" fill="currentColor" stroke="none"></circle>',
            'iconClass' => 'text-slate-400',
        ],
    ];

    $key = str_replace([' ', '-'], '_', strtolower($status));
    $variant = $variants[$key] ?? [
        'classes' => 'bg-slate-100 text-slate-600 border-slate-200',
        'icon' => null,
        'iconClass' => 'text-slate-400',
    ];

    $sizeClass = $size === 'lg'
        ? 'px-3 py-1.5 text-xs'
        : 'px-2.5 py-1 text-[10px]';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-md font-bold uppercase tracking-wider border w-fit {$sizeClass} {$variant['classes']}"]) }}>
    @if($variant['icon'])
        <svg class="w-3 h-3 {{ $variant['iconClass'] }}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">{!! $variant['icon'] !!}</svg>
    @endif
    {{ $slot->isEmpty() ? $status : $slot }}
</span>
