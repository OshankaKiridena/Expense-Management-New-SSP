<div class="p-8 bg-gray-100 min-h-screen">

    {{-- Header --}}
    <div class="bg-white p-6 rounded shadow mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold">Expense Summary</h1>
                <p class="mt-1 text-gray-500">Your spending overview — daily, monthly &amp; yearly.</p>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('user.dashboard') }}"
                   class="bg-gray-800 hover:bg-gray-700 text-white px-5 py-2 rounded font-semibold transition">
                    ← Dashboard
                </a>
                <button
                    wire:click="logout"
                    class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded font-semibold transition">
                    Logout
                </button>
            </div>
        </div>
    </div>

    {{-- Stat cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-lg font-semibold text-gray-500 mb-2">Today's Total</h2>
            <p class="text-4xl font-bold text-green-500">Rs. {{ number_format($dailyTotal, 2) }}</p>
            <p class="text-sm text-gray-400 mt-2">{{ now()->format('d M Y') }}</p>
        </div>

        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-lg font-semibold text-gray-500 mb-2">This Month's Total</h2>
            <p class="text-4xl font-bold text-blue-500">Rs. {{ number_format($monthlyTotal, 2) }}</p>
            <p class="text-sm text-gray-400 mt-2">
                {{ \Carbon\Carbon::create()->month($selectedMonth)->format('F') }} {{ $selectedYear }}
            </p>
        </div>

        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-lg font-semibold text-gray-500 mb-2">This Year's Total</h2>
            <p class="text-4xl font-bold text-red-500">Rs. {{ number_format($yearlyTotal, 2) }}</p>
            <p class="text-sm text-gray-400 mt-2">Year {{ $selectedYear }}</p>
        </div>

    </div>

    {{-- Filter bar --}}
    <div class="bg-white p-4 rounded shadow mb-8 flex flex-wrap items-center gap-4">
        <span class="font-semibold text-gray-700">Filter:</span>

        <div class="flex items-center gap-2">
            <label for="es-year" class="text-sm text-gray-600">Year</label>
            <select id="es-year" wire:model.live="selectedYear"
                    class="border p-2 rounded text-sm">
                @foreach($availableYears as $yr)
                    <option value="{{ $yr }}">{{ $yr }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-2">
            <label for="es-month" class="text-sm text-gray-600">Month</label>
            <select id="es-month" wire:model.live="selectedMonth"
                    class="border p-2 rounded text-sm">
                @foreach(range(1,12) as $m)
                    <option value="{{ $m }}">{{ \Carbon\Carbon::create()->month($m)->format('F') }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Monthly bar chart (full width) --}}
    <div class="bg-white p-6 rounded shadow mb-8">
        <h2 class="text-2xl font-bold mb-6">Monthly Spending — {{ $selectedYear }}</h2>

        @php
            $yearlyBreakdownCollection = collect($yearlyBreakdown);
            $yMax = $yearlyBreakdownCollection->max('total') ?: 1;
        @endphp

        @if($yearlyBreakdownCollection->sum('total') > 0)
            <div style="display:flex; align-items:flex-end; gap:8px; height:180px;">
                @foreach($yearlyBreakdownCollection as $row)
                    @php
                        $pct = $row['total'] > 0 ? max(6, round(($row['total'] / $yMax) * 180)) : 2;
                    @endphp
                    <div style="flex:1; display:flex; flex-direction:column; align-items:center; gap:4px; height:100%; justify-content:flex-end;">
                        <div title="Rs. {{ number_format($row['total'], 2) }}"
                             style="width:100%; height:{{ $pct }}px; background:#3b82f6;
                                    border-radius:4px 4px 0 0; cursor:default;
                                    transition:opacity .2s;"
                             onmouseover="this.style.opacity='.75'"
                             onmouseout="this.style.opacity='1'">
                        </div>
                        <span style="font-size:.65rem; color:#6b7280; text-align:center;">{{ $row['month_name'] }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-400 text-center py-10">No expenses recorded for {{ $selectedYear }}.</p>
        @endif
    </div>

    {{-- Daily chart + Category breakdown --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

        {{-- Daily bar chart --}}
        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-2xl font-bold mb-6">Daily Spending — Last 30 Days</h2>

            @php
                $dailyBreakdownCollection = collect($dailyBreakdown);
                $dMax = $dailyBreakdownCollection->max('total') ?: 1;
            @endphp

            @if($dailyBreakdownCollection->isNotEmpty())
                <div style="display:flex; align-items:flex-end; gap:4px; height:160px;">
                    @foreach($dailyBreakdownCollection as $row)
                        @php
                            $pct = max(4, round(((float)$row['total'] / (float)$dMax) * 160));
                        @endphp
                        <div style="flex:1; display:flex; flex-direction:column; align-items:center; gap:3px; height:100%; justify-content:flex-end;">
                            <div title="Rs. {{ number_format($row['total'], 2) }} ({{ \Carbon\Carbon::parse($row['day'])->format('d M') }})"
                                 style="width:100%; height:{{ $pct }}px; background:#22c55e;
                                        border-radius:4px 4px 0 0; cursor:default;
                                        transition:opacity .2s;"
                                 onmouseover="this.style.opacity='.75'"
                                 onmouseout="this.style.opacity='1'">
                            </div>
                            <span style="font-size:.6rem; color:#9ca3af; text-align:center;">{{ \Carbon\Carbon::parse($row['day'])->format('d/m') }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-400 text-center py-10">No expenses in the last 30 days.</p>
            @endif
        </div>

        {{-- Category breakdown --}}
        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-2xl font-bold mb-6">
                Category Breakdown —
                {{ \Carbon\Carbon::create()->month($selectedMonth)->format('F') }} {{ $selectedYear }}
            </h2>

            @php
                $monthlyCategoryBreakdownCollection = collect($monthlyCategoryBreakdown);
                $cMax = $monthlyCategoryBreakdownCollection->max('total') ?: 1;
            @endphp

            @if($monthlyCategoryBreakdownCollection->isNotEmpty())
                <div class="flex flex-col gap-4">
                    @foreach($monthlyCategoryBreakdownCollection as $row)
                        @php $pct = round(((float)$row['total'] / (float)$cMax) * 100); @endphp
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="font-semibold text-gray-700">{{ $row['category_name'] }}</span>
                                <span class="text-blue-500 font-bold">Rs. {{ number_format($row['total'], 2) }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="bg-blue-500 h-2.5 rounded-full"
                                     style="width: {{ $pct }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-400 text-center py-10">No expenses this month.</p>
            @endif
        </div>

    </div>

</div>
