@props([
    'value',
    'label',
    'description' => null,
    'color' => 'indigo',
    'icon' => null,
    'alert' => false,
])

@php
    $colorMap = [
        'indigo'  => ['bg' => 'bg-indigo-50',  'text' => 'text-indigo-600'],
        'emerald' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600'],
        'amber'   => ['bg' => 'bg-amber-50',   'text' => 'text-amber-600'],
        'rose'    => ['bg' => 'bg-rose-50',     'text' => 'text-rose-600'],
        'blue'    => ['bg' => 'bg-blue-50',     'text' => 'text-blue-600'],
    ];
    $c = $colorMap[$color] ?? $colorMap['indigo'];
@endphp

<div {{ $attributes->merge(['class' => 'bg-white border border-slate-200 rounded-2xl p-5 shadow-sm relative overflow-hidden group']) }}>
    @if($alert)
        <div class="absolute top-0 right-0 w-12 h-12 bg-rose-50 rounded-bl-full -z-0"></div>
    @endif
    <div class="flex justify-between items-start mb-4 relative z-10">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $c['bg'] }} {{ $c['text'] }}">
            @if($icon)
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">{!! $icon !!}</svg>
            @endif
        </div>
    </div>
    <div class="relative z-10">
        <p class="text-2xl font-bold text-slate-900 leading-none">{{ $value }}</p>
        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-2 mb-1">{{ $label }}</p>
        @if($description)
            <p class="text-[10px] text-slate-500 font-medium">{{ $description }}</p>
        @endif
    </div>
</div>
