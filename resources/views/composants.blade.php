@extends('layouts.app')

@section('title', 'Composants - SIT ERP')

@section('content')
@php
    $catalogProducts = [
        ['name' => 'ProSensor X1', 'code' => 'SEN-X1-001', 'category' => 'Sensors', 'stock' => 1240, 'min' => 200, 'unitCost' => 45.00, 'status' => 'Healthy'],
        ['name' => 'Industrial Servo M4', 'code' => 'SRV-M4-200', 'category' => 'Motors', 'stock' => 12, 'min' => 20, 'unitCost' => 350.00, 'status' => 'Low'],
        ['name' => 'Logic Controller Z', 'code' => 'PLC-Z-99', 'category' => 'Controllers', 'stock' => 0, 'min' => 5, 'unitCost' => 850.00, 'status' => 'Out of Stock'],
        ['name' => 'Thermal Paste 50g', 'code' => 'THM-P50', 'category' => 'Consumables', 'stock' => 450, 'min' => 100, 'unitCost' => 12.50, 'status' => 'Healthy'],
        ['name' => 'Cat6 Cable 10m', 'code' => 'CBL-CAT6-10M', 'category' => 'Cabling', 'stock' => 85, 'min' => 100, 'unitCost' => 8.00, 'status' => 'Low'],
        ['name' => 'Power Supply 500W', 'code' => 'PWR-SUPL-500W', 'category' => 'Power', 'stock' => 42, 'min' => 30, 'unitCost' => 65.00, 'status' => 'Healthy'],
    ];

    $metricCards = [
        ['value' => '4,892', 'label' => 'Total SKUs', 'description' => 'Across 3 warehouses', 'color' => 'indigo', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-8.25-4.5-8.25 4.5m16.5 0-8.25 4.5m8.25-4.5v9l-8.25 4.5m0-9L3.75 7.5m8.25 4.5v9"/>', 'alert' => false],
        ['value' => '$1.42M', 'label' => 'Total Stock Value', 'description' => '+2.4% vs last mo', 'color' => 'emerald', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941"/>', 'alert' => false],
        ['value' => '24', 'label' => 'Low Stock Alerts', 'description' => 'Action required', 'color' => 'amber', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M10.34 3.94 1.82 18a1.875 1.875 0 0 0 1.604 2.81h17.152A1.875 1.875 0 0 0 22.18 18L13.66 3.94a1.875 1.875 0 0 0-3.32 0Z"/>', 'alert' => true],
        ['value' => '8', 'label' => 'Out of Stock', 'description' => 'Critical shortage', 'color' => 'rose', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15"/>', 'alert' => true],
        ['value' => '142', 'label' => 'Pending Deliveries', 'description' => 'Exp. this week', 'color' => 'blue', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Zm10.5 0a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 4.5h10.5v9.75H3V4.5Zm10.5 2.25h3.879a1.5 1.5 0 0 1 1.28.72l1.59 2.595V14.25H13.5V6.75Z"/>', 'alert' => false],
    ];
@endphp

<div class="max-w-7xl mx-auto space-y-10 pb-16">

    {{-- 1. Page Header --}}
    <section class="space-y-4">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Composant #1</p>
            <h2 class="text-xl font-bold text-slate-900 mt-1">Page Header</h2>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
            <x-page-header title="Inventory & Stock Mgt" description="Real-time control over products, movements, and warehouses.">
                <x-btn-secondary>Scan Barcode</x-btn-secondary>
                <x-btn-primary>+ Quick Action</x-btn-primary>
            </x-page-header>
        </div>
    </section>

    {{-- 2. Buttons --}}
    <section class="space-y-4">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Composant #2 & #3</p>
            <h2 class="text-xl font-bold text-slate-900 mt-1">Boutons Primary & Secondary</h2>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
            <div class="flex flex-wrap gap-4">
                <x-btn-primary icon='<path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>'>New Product</x-btn-primary>
                <x-btn-primary>Save Changes</x-btn-primary>
                <x-btn-secondary>Cancel</x-btn-secondary>
                <x-btn-secondary>Import</x-btn-secondary>
                <x-btn-secondary icon='<path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z"/>'>Filters</x-btn-secondary>
            </div>
        </div>
    </section>

    {{-- 3. Search Bar --}}
    <section class="space-y-4">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Composant #4</p>
            <h2 class="text-xl font-bold text-slate-900 mt-1">Barre de Recherche</h2>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center gap-4">
                <x-search-bar placeholder="Search SKU, name, supplier..." />
                <x-btn-secondary icon='<path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z"/>'>Filters</x-btn-secondary>
            </div>
        </div>
    </section>

    {{-- 4. Form Input & Select --}}
    <section class="space-y-4">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Composant #5 & #6</p>
            <h2 class="text-xl font-bold text-slate-900 mt-1">Champs de Formulaire</h2>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-form-input name="product_name" label="Product Name" placeholder="e.g. Industrial Servo Motor" required />
                <x-form-input name="supplier_email" label="Contact Email" type="email" placeholder="e.g. sales@supplier.com" />
                <x-form-input
                    name="supplier_sku"
                    label="Supplier Reference / SKU"
                    placeholder="e.g. PRD-882-V2"
                    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h13.5M5.25 15.75h13.5"/>'
                />
                <x-form-select
                    name="category"
                    label="Category"
                    placeholder="Select a category"
                    :options="[
                        'hardware' => 'Hardware Components',
                        'electronics' => 'Electronics',
                        'machinery' => 'Machinery',
                        'packaging' => 'Packaging Materials',
                    ]"
                />
                <x-form-input
                    name="unit_price"
                    label="Unit Price"
                    type="number"
                    placeholder="0.00"
                    icon='<path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m3-9H9.75a2.25 2.25 0 1 0 0 4.5h4.5a2.25 2.25 0 1 1 0 4.5H9"/>'
                />
                <x-form-input
                    name="lead_time"
                    label="Lead Time"
                    type="number"
                    placeholder="14"
                    value="14"
                    suffix="D"
                />
            </div>
        </div>
    </section>

    {{-- 5. Metric Cards --}}
    <section class="space-y-4">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Composant #7</p>
                <h2 class="text-xl font-bold text-slate-900 mt-1">Metric Cards</h2>
            </div>
            <p class="text-xs text-slate-500">Last synced: Just now</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4">
            @foreach($metricCards as $card)
                <x-metric-card
                    :value="$card['value']"
                    :label="$card['label']"
                    :description="$card['description']"
                    :color="$card['color']"
                    :icon="$card['icon']"
                    :alert="$card['alert']"
                />
            @endforeach
        </div>
    </section>

    {{-- 6. Status Badges --}}
    <section class="space-y-4">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Composant #8</p>
            <h2 class="text-xl font-bold text-slate-900 mt-1">Status Badges</h2>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
            <div class="flex flex-wrap gap-3">
                <x-status-badge status="Healthy" />
                <x-status-badge status="Active" />
                <x-status-badge status="Low" />
                <x-status-badge status="En attente" />
                <x-status-badge status="En cours" />
                <x-status-badge status="Out of Stock" />
                <x-status-badge status="Critical" />
                <x-status-badge status="Inactive" />
                <x-status-badge status="Recu" />
                <x-status-badge status="Entree" />
                <x-status-badge status="Sortie" />
                <x-status-badge status="Annule" />
            </div>
        </div>
    </section>

    {{-- 7. Data Table --}}
    <section class="space-y-4">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Composant #9</p>
            <h2 class="text-xl font-bold text-slate-900 mt-1">Data Table</h2>
        </div>

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-2">
            <div class="flex items-center gap-4">
                <x-search-bar placeholder="Search SKU, name, supplier..." />
                <x-btn-secondary icon='<path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z"/>'>Filters</x-btn-secondary>
            </div>
            <x-btn-primary icon='<path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>'>New Product</x-btn-primary>
        </div>

        <x-data-table :headers="[
            ['label' => '', 'class' => 'w-10'],
            'Product Info',
            'Category',
            ['label' => 'Stock Level', 'class' => 'text-right'],
            'Status',
            ['label' => 'Total Value', 'class' => 'text-right'],
            ['label' => '', 'class' => 'text-right'],
        ]">
            @foreach($catalogProducts as $product)
                @php
                    $pct = $product['min'] > 0 ? min(100, max(5, ($product['stock'] / ($product['min'] * 3)) * 100)) : 0;
                    $barColor = match(true) {
                        $product['status'] === 'Healthy' => 'bg-emerald-400',
                        $product['status'] === 'Low' => 'bg-amber-400',
                        default => 'bg-rose-500',
                    };
                @endphp
                <tr class="hover:bg-slate-50 transition-colors group">
                    <td class="px-6 py-4">
                        <input type="checkbox" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" />
                    </td>
                    <td class="px-6 py-4 max-w-[220px]">
                        <div class="flex flex-col">
                            <span class="font-bold text-slate-900 group-hover:text-indigo-600 cursor-pointer transition-colors">{{ $product['name'] }}</span>
                            <span class="text-xs text-slate-400 font-mono mt-0.5">{{ $product['code'] }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ $product['category'] }}</td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex flex-col items-end gap-1">
                            <span class="font-bold text-slate-900">{{ $product['stock'] }}</span>
                            <div class="w-16 h-1.5 bg-slate-100 rounded-full overflow-hidden flex">
                                @if($product['stock'] > 0)
                                    <div class="h-full {{ $barColor }}" style="width: {{ $pct }}%"></div>
                                @else
                                    <div class="w-full bg-slate-200"></div>
                                @endif
                            </div>
                            <span class="text-[9px] text-slate-400 uppercase font-bold tracking-widest mt-0.5">Min: {{ $product['min'] }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <x-status-badge :status="$product['status']" />
                    </td>
                    <td class="px-6 py-4 text-right font-mono text-slate-600 text-xs">
                        ${{ number_format($product['stock'] * $product['unitCost'], 2, '.', ',') }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        <button type="button" class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors opacity-0 group-hover:opacity-100 mr-1" title="View Details">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                            </svg>
                        </button>
                        <button type="button" class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors opacity-0 group-hover:opacity-100" title="More">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM12.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0ZM18.75 12a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/>
                            </svg>
                        </button>
                    </td>
                </tr>
            @endforeach

            <x-slot:footer>
                <span>Showing 1 to 6 of 4,892 items</span>
                <div class="flex items-center gap-2">
                    <button type="button" class="px-2 py-1 rounded border border-slate-200 bg-white hover:bg-slate-100 disabled:opacity-50">Prev</button>
                    <button type="button" class="px-2 py-1 rounded border border-slate-200 bg-white hover:bg-slate-100 disabled:opacity-50">Next</button>
                </div>
            </x-slot:footer>
        </x-data-table>
    </section>

</div>
@endsection
