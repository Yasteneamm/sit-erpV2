@extends('layouts.app')

@section('title', 'Dashboard - SIT ERP')

@section('content')

@php
    $modules = [
        ['name' => 'CRM',             'category' => 'Croissance', 'href' => '#', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941"/>'],
        ['name' => 'Stock',            'category' => 'Operations', 'href' => '#', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/>'],
        ['name' => 'Interventions',    'category' => 'Operations', 'href' => '#', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.049.58.025 1.193-.14 1.743"/>'],
        ['name' => 'RH & Employes',    'category' => 'Core',       'href' => '#', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/>'],
        ['name' => 'Finance',          'category' => 'Core',       'href' => '#', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z"/>'],
        ['name' => 'Projets',          'category' => 'Operations', 'href' => '#', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9.776c.112-.017.227-.026.344-.026h15.812c.117 0 .232.009.344.026m-16.5 0a2.25 2.25 0 0 0-1.883 2.542l.857 6a2.25 2.25 0 0 0 2.227 1.932H19.05a2.25 2.25 0 0 0 2.227-1.932l.857-6a2.25 2.25 0 0 0-1.883-2.542m-16.5 0V6A2.25 2.25 0 0 1 6 3.75h3.879a1.5 1.5 0 0 1 1.06.44l2.122 2.12a1.5 1.5 0 0 0 1.06.44H18A2.25 2.25 0 0 1 20.25 9v.776"/>'],
    ];

    $n = count($modules);
    $radius = 35;

    $positions = [];
    foreach ($modules as $i => $m) {
        $angle = ($i / $n) * 2 * M_PI - M_PI / 2;
        $x = 50 + cos($angle) * $radius;
        $y = 50 + sin($angle) * $radius;
        $positions[] = ['x' => $x, 'y' => $y];
    }
@endphp

<div class="relative w-full h-full flex flex-col">

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Ecosysteme Actif</h1>
        <p class="text-slate-500 text-base mt-1">Votre reseau de modules d'entreprise personnalise.</p>
    </div>

    {{-- Mind Map Container --}}
    <div id="eco-container" class="flex-1 relative overflow-hidden flex items-center justify-center border border-slate-200 rounded-2xl bg-white shadow-sm" style="min-height: 600px;">

        {{-- Dot pattern background --}}
        <div class="absolute inset-0" style="opacity: 0.03; background-image: radial-gradient(#6366f1 1px, transparent 1px); background-size: 16px 16px;"></div>

        {{-- SVG Connection Lines --}}
        <svg id="eco-svg" class="absolute inset-0 w-full h-full pointer-events-none" style="z-index: 0;" viewBox="0 0 100 100" preserveAspectRatio="none">
            @foreach($modules as $i => $m)
                <path
                    id="eco-line-{{ $i }}"
                    d=""
                    fill="none"
                    stroke="#e2e8f0"
                    stroke-width="1.5"
                    vector-effect="non-scaling-stroke"
                />
            @endforeach
        </svg>

        {{-- Module Nodes --}}
        @foreach($modules as $i => $m)
            <a
                href="{{ $m['href'] }}"
                id="eco-module-{{ $i }}"
                class="absolute"
                style="left: {{ $positions[$i]['x'] }}%; top: {{ $positions[$i]['y'] }}%; transform: translate(-50%, -50%); z-index: 10; animation: eco-float-{{ $i % 3 }} {{ 4 + ($i % 3) }}s ease-in-out {{ $i * 0.2 }}s infinite;"
            >
                <div style="background: white; padding: 12px 20px; border-radius: 16px; box-shadow: 0 1px 2px rgba(0,0,0,0.05); border: 1px solid #c7d2fe; display: flex; flex-direction: column; align-items: center; gap: 8px; width: 140px; cursor: pointer; transition: all 0.2s ease;"
                     onmouseover="this.style.boxShadow='0 4px 12px rgba(0,0,0,0.1)'; this.style.transform='translateY(-4px)'; this.style.borderColor='#818cf8';"
                     onmouseout="this.style.boxShadow='0 1px 2px rgba(0,0,0,0.05)'; this.style.transform='translateY(0)'; this.style.borderColor='#c7d2fe';"
                >
                    <div style="width: 32px; height: 32px; border-radius: 12px; background: #eef2ff; color: #4f46e5; display: flex; align-items: center; justify-content: center; box-shadow: inset 0 1px 2px rgba(0,0,0,0.06);">
                        <svg style="width: 16px; height: 16px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">{!! $m['icon'] !!}</svg>
                    </div>
                    <div style="text-align: center; width: 100%;">
                        <h3 style="font-weight: 700; font-size: 11px; color: #0f172a; line-height: 1.2; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $m['name'] }}</h3>
                        <p style="font-size: 9px; text-transform: uppercase; font-weight: 700; letter-spacing: 0.1em; color: #94a3b8; margin-top: 4px;">{{ $m['category'] }}</p>
                    </div>
                </div>
            </a>
        @endforeach

        {{-- Central Hub Node --}}
        <div id="eco-hub" class="absolute" style="z-index: 20; top: 50%; left: 50%; transform: translate(-50%, -50%); animation: eco-pulse 4s ease-in-out infinite;">
            <div style="width: 128px; height: 128px; background: #4f46e5; border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; color: white; box-shadow: 0 10px 25px rgba(79, 70, 229, 0.25); border: 4px solid white; position: relative; z-index: 10;">
                <p style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.15em; opacity: 0.7; margin-bottom: 4px;">Root</p>
                <p style="font-size: 14px; font-weight: 700; text-align: center; line-height: 1.2;">SIT<br>ERP</p>
            </div>
        </div>

        @if(count($modules) === 0)
            <div class="absolute" style="z-index: 30; top: 50%; left: 50%; transform: translate(-50%, -50%); margin-top: 128px; white-space: nowrap;">
                <p style="color: #64748b; background: rgba(255,255,255,0.8); backdrop-filter: blur(8px); padding: 8px 24px; border-radius: 9999px; border: 1px solid #e2e8f0; box-shadow: 0 1px 2px rgba(0,0,0,0.05); font-size: 14px;">
                    Votre ecosysteme est vide. Allez dans le <strong style="color: #334155; font-weight: 700;">Module Store</strong> pour activer des modules.
                </p>
            </div>
        @endif
    </div>
</div>

<style>
    @keyframes eco-float-0 {
        0%, 100% { transform: translate(-50%, -50%) translateY(0px) translateX(0px); }
        50% { transform: translate(-50%, -50%) translateY(-10px) translateX(5px); }
    }
    @keyframes eco-float-1 {
        0%, 100% { transform: translate(-50%, -50%) translateY(0px) translateX(0px); }
        50% { transform: translate(-50%, -50%) translateY(8px) translateX(-6px); }
    }
    @keyframes eco-float-2 {
        0%, 100% { transform: translate(-50%, -50%) translateY(0px) translateX(0px); }
        50% { transform: translate(-50%, -50%) translateY(-7px) translateX(-5px); }
    }
    @keyframes eco-pulse {
        0%, 100% { transform: translate(-50%, -50%) scale(1); }
        50% { transform: translate(-50%, -50%) scale(1.02); }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var container = document.getElementById('eco-container');
        var count = {{ $n }};
        var radius = {{ $radius }};
        var cx = 50, cy = 50;

        var bases = [];
        var curves = [];
        for (var i = 0; i < count; i++) {
            var angle = (i / count) * 2 * Math.PI - Math.PI / 2;
            bases.push({
                x: 50 + Math.cos(angle) * radius,
                y: 50 + Math.sin(angle) * radius
            });

            var curveOffset = (i % 2 === 0) ? 0.6 : -0.6;
            curves.push({
                cp1x: 50 + Math.cos(angle + curveOffset) * (radius * 0.3),
                cp1y: 50 + Math.sin(angle + curveOffset) * (radius * 0.3),
                cp2x: 50 + Math.cos(angle - curveOffset) * (radius * 0.7),
                cp2y: 50 + Math.sin(angle - curveOffset) * (radius * 0.7)
            });
        }

        function updateLines() {
            var cRect = container.getBoundingClientRect();

            for (var i = 0; i < count; i++) {
                var mod = document.getElementById('eco-module-' + i);
                var line = document.getElementById('eco-line-' + i);
                if (!mod || !line) continue;

                var mRect = mod.getBoundingClientRect();
                var mx = ((mRect.left + mRect.width / 2) - cRect.left) / cRect.width * 100;
                var my = ((mRect.top + mRect.height / 2) - cRect.top) / cRect.height * 100;

                line.setAttribute('d',
                    'M ' + cx + ' ' + cy +
                    ' C ' + curves[i].cp1x + ' ' + curves[i].cp1y +
                    ', ' + curves[i].cp2x + ' ' + curves[i].cp2y +
                    ', ' + mx + ' ' + my
                );
            }

            requestAnimationFrame(updateLines);
        }

        requestAnimationFrame(updateLines);
    });
</script>
@endsection
