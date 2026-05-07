@props([
    'headers' => [],
])

<div {{ $attributes->merge(['class' => 'bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden flex flex-col']) }}>
    <div class="overflow-x-auto flex-1">
        <table class="w-full text-left text-sm whitespace-nowrap">
            @if(count($headers) > 0)
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500">
                    <tr>
                        @foreach($headers as $header)
                            <th class="px-6 py-4 font-semibold uppercase tracking-wider text-[10px] {{ $header['class'] ?? '' }}">
                                {{ $header['label'] ?? $header }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
            @endif
            <tbody class="divide-y divide-slate-100">
                {{ $slot }}
            </tbody>
        </table>
    </div>

    @isset($footer)
        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50 flex items-center justify-between text-xs text-slate-500 shrink-0" style="margin-top:auto;">
            {{ $footer }}
        </div>
    @endisset
</div>
