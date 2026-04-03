<x-app-layout>
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="min-h-screen py-8 bg-gray-100">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">

            <!-- Page Header -->
            <div class="mb-8 text-center">
                <h1 class="text-3xl font-bold text-gray-800">Design Factor Canvas</h1>
                <p class="mt-2 text-gray-600">Tailored Governance System based on aggregated Design Factors (1–10)</p>
            </div>

            <!-- Navigation Tabs -->
            <div class="flex flex-wrap justify-center gap-2 mb-8 hide-on-print">
                @php
                    $mainTabs = [
                        'DF1' => 'DF1: Enterprise Strategy',
                        'DF2' => 'DF2: Enterprise Goals',
                        'DF3' => 'DF3: Risk Profile',
                        'DF4' => 'DF4: IT-Related Issues',
                    ];
                @endphp

                @foreach($mainTabs as $tabType => $tabLabel)
                    @php
                        $isAccessible = isset($progress[$tabType]) && $progress[$tabType]['accessible'];
                        $isCompleted  = isset($progress[$tabType]) && $progress[$tabType]['completed'];
                    @endphp
                    <a href="{{ $isAccessible ? route('design-factors.index', $tabType) : '#' }}"
                        class="px-6 py-2 text-sm font-bold rounded-full transition-all inline-flex items-center gap-2 bg-white text-gray-600 hover:bg-gray-200"
                        {{ !$isAccessible ? 'onclick="return false;"' : '' }}>
                        {{ $tabLabel }}
                        @if($isCompleted)<span class="text-lg">✅</span>@endif
                    </a>
                @endforeach

                {{-- Summary DF1-DF4 Tab --}}
                @php
                    $summaryAccessible = isset($progress['Summary']) && $progress['Summary']['accessible'];
                @endphp
                <a href="{{ $summaryAccessible ? route('design-factors.summary') : '#' }}"
                    class="px-6 py-2 text-sm font-bold rounded-full transition-all inline-flex items-center gap-2
                    {{ $summaryAccessible ? 'bg-white text-gray-600 hover:bg-gray-200' : 'bg-gray-300 text-gray-500 cursor-not-allowed opacity-60' }}"
                    {{ !$summaryAccessible ? 'onclick="return false;"' : '' }}>
                    Summary
                </a>

                {{-- DF5 Tab --}}
                @php
                    $df5Accessible = isset($progress['DF5']) && $progress['DF5']['accessible'];
                    $df5Completed  = isset($progress['DF5']) && $progress['DF5']['completed'];
                @endphp
                <a href="{{ $df5Accessible ? route('design-factors.index', 'DF5') : '#' }}"
                    class="px-6 py-2 text-sm font-bold rounded-full transition-all inline-flex items-center gap-2
                    {{ $df5Accessible ? 'bg-white text-gray-600 hover:bg-gray-200' : 'bg-gray-300 text-gray-500 cursor-not-allowed opacity-60' }}"
                    {{ !$df5Accessible ? 'onclick="return false;"' : '' }}>
                    DF5: Governance Obj.
                    @if($df5Completed)<span class="text-lg">✅</span>@endif
                </a>

                @php
                    $otherTabs = [
                        'DF6'  => 'DF6: Threat Landscape',
                        'DF7'  => 'DF7: Importance of Role of IT',
                        'DF8'  => 'DF8: Sourcing Model',
                        'DF9'  => 'DF9: IT Implementation',
                        'DF10' => 'DF10: Tech Adoption',
                    ];
                @endphp

                @foreach($otherTabs as $tabType => $tabLabel)
                    @php
                        $isAccessible = isset($progress[$tabType]) && $progress[$tabType]['accessible'];
                        $isCompleted  = isset($progress[$tabType]) && $progress[$tabType]['completed'];
                    @endphp
                    <a href="{{ $isAccessible ? route('design-factors.index', $tabType) : '#' }}"
                        class="px-6 py-2 text-sm font-bold rounded-full transition-all inline-flex items-center gap-2
                        {{ $isAccessible ? 'bg-white text-gray-600 hover:bg-gray-200' : 'bg-gray-300 text-gray-500 cursor-not-allowed opacity-60' }}"
                        {{ !$isAccessible ? 'onclick="return false;"' : '' }}>
                        {{ $tabLabel }}
                        @if($isCompleted)<span class="text-lg">✅</span>@endif
                    </a>
                @endforeach

                {{-- Summary DF5-DF10 Tab (Active) --}}
                <a href="#"
                    class="px-6 py-2 text-sm font-bold rounded-full transition-all inline-flex items-center gap-2 bg-blue-600 text-white shadow-lg">
                    📊 Summary
                </a>
            </div>

            <!-- ============================================================ -->
            <!-- MAIN SECTION: Final Design Governance System (Phase 2)       -->
            <!-- ============================================================ -->
            <div class="mb-8 overflow-hidden bg-white border border-gray-200 shadow-sm rounded-xl">

                <!-- Header -->
                <div class="p-6 border-b border-gray-200 bg-slate-50">
                    <h2 class="text-xl font-bold text-gray-800">Final Design Governance System (Phase 1 + 2)</h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Aggregated importance scores from Design Factors 1–10 &mdash;
                        <em>Refined Scope: Governance/Management Objectives Score</em>
                    </p>
                </div>

                @if(!empty($results))

                <!-- Formula Info Bar -->
                <div class="px-6 py-3 bg-blue-50 border-b border-blue-100 flex flex-wrap gap-6 text-sm text-blue-800">
                    <span>
                        <strong>Formula:</strong>
                        IFERROR(IF(P&gt;0, MROUND(TRUNC(100·P/denom), 5), MROUND(TRUNC(100·P/denom), −5)), 0)
                    </span>
                    <span><strong>P50 (MAX sum):</strong> {{ number_format($p50Refined, 2) }}</span>
                    <span><strong>P51 (|MIN sum|):</strong> {{ number_format($p51Refined, 2) }}</span>
                    <span><strong>Denominator MAX(P50,P51):</strong> {{ number_format($denomRefined, 2) }}</span>
                </div>

                <!-- Bar Chart -->
                <div class="p-6">
                    <div class="relative print-chart-container" style="height: 1100px;">
                        <canvas id="summaryCanvas"></canvas>
                    </div>
                </div>

                <!-- Data Table (collapsed by default) expandable -->
                <div class="px-6 pb-6">
                    <details class="group">
                        <summary class="cursor-pointer inline-flex items-center gap-2 text-sm font-semibold text-gray-600 hover:text-gray-900 select-none">
                            <svg class="w-4 h-4 transition-transform group-open:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                            Tampilkan Tabel Detail (40 GMO)
                        </summary>

                        <div class="mt-4 overflow-x-auto rounded-lg border border-gray-200">
                            <table class="min-w-full text-sm">
                                <thead class="bg-slate-700 text-white">
                                    <tr>
                                        <th class="px-4 py-2 text-left font-semibold">Code</th>
                                        <th class="px-4 py-2 text-right font-semibold">DF1–DF4<br><span class="font-normal text-xs">(Initial RI)</span></th>
                                        <th class="px-4 py-2 text-right font-semibold">DF5 RI</th>
                                        <th class="px-4 py-2 text-right font-semibold">DF6 RI</th>
                                        <th class="px-4 py-2 text-right font-semibold">DF7 RI</th>
                                        <th class="px-4 py-2 text-right font-semibold">DF8 RI</th>
                                        <th class="px-4 py-2 text-right font-semibold">DF9 RI</th>
                                        <th class="px-4 py-2 text-right font-semibold">DF10 RI</th>
                                        <th class="px-4 py-2 text-right font-semibold">P (Sum)</th>
                                        <th class="px-4 py-2 text-right font-semibold">Score (Q)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @php
                                        // Build per-DF item maps
                                        $dfRiMaps = [];
                                        foreach (['DF5','DF6','DF7','DF8','DF9','DF10'] as $dfKey) {
                                            $varName = strtolower(str_replace('DF', 'df', $dfKey)) . 'Data';
                                            $dfRiMaps[$dfKey] = collect($$varName ?? [])->keyBy('code');
                                        }

                                        // Initial scope raw sums (DF1-DF4 sum of RI = rawSumsDF10 - DF5..DF10 contributions)
                                        // We'll derive DF1-DF4 sum from totalRaw - sum(DF5..DF10 RI)
                                    @endphp
                                    @foreach($results as $code => $score)
                                        @php
                                            $ri5  = (float) ($dfRiMaps['DF5'][$code]['relative_importance']  ?? 0);
                                            $ri6  = (float) ($dfRiMaps['DF6'][$code]['relative_importance']  ?? 0);
                                            $ri7  = (float) ($dfRiMaps['DF7'][$code]['relative_importance']  ?? 0);
                                            $ri8  = (float) ($dfRiMaps['DF8'][$code]['relative_importance']  ?? 0);
                                            $ri9  = (float) ($dfRiMaps['DF9'][$code]['relative_importance']  ?? 0);
                                            $ri10 = (float) ($dfRiMaps['DF10'][$code]['relative_importance'] ?? 0);
                                            $rawP = (float) ($rawSumsDF10[$code] ?? 0);
                                            $ri14 = $rawP - $ri5 - $ri6 - $ri7 - $ri8 - $ri9 - $ri10; // DF1-4 sum
                                            $rowBg = $score > 0 ? 'bg-green-50' : ($score < 0 ? 'bg-red-50' : '');

                                            $fmt  = fn($v) => ($v > 0 ? '+' : '') . number_format($v, 0);
                                            $fmtF = fn($v) => ($v > 0 ? '+' : '') . number_format($v, 2);
                                        @endphp
                                        <tr class="{{ $rowBg }}">
                                            <td class="px-4 py-1.5 font-bold text-gray-700">{{ $code }}</td>
                                            <td class="px-4 py-1.5 text-right {{ $ri14 > 0 ? 'text-green-700' : ($ri14 < 0 ? 'text-red-600' : 'text-gray-500') }}">
                                                {{ $fmtF($ri14) }}
                                            </td>
                                            <td class="px-4 py-1.5 text-right {{ $ri5 > 0 ? 'text-green-700' : ($ri5 < 0 ? 'text-red-600' : 'text-gray-500') }}">{{ $fmtF($ri5) }}</td>
                                            <td class="px-4 py-1.5 text-right {{ $ri6 > 0 ? 'text-green-700' : ($ri6 < 0 ? 'text-red-600' : 'text-gray-500') }}">{{ $fmtF($ri6) }}</td>
                                            <td class="px-4 py-1.5 text-right {{ $ri7 > 0 ? 'text-green-700' : ($ri7 < 0 ? 'text-red-600' : 'text-gray-500') }}">{{ $fmtF($ri7) }}</td>
                                            <td class="px-4 py-1.5 text-right {{ $ri8 > 0 ? 'text-green-700' : ($ri8 < 0 ? 'text-red-600' : 'text-gray-500') }}">{{ $fmtF($ri8) }}</td>
                                            <td class="px-4 py-1.5 text-right {{ $ri9 > 0 ? 'text-green-700' : ($ri9 < 0 ? 'text-red-600' : 'text-gray-500') }}">{{ $fmtF($ri9) }}</td>
                                            <td class="px-4 py-1.5 text-right {{ $ri10 > 0 ? 'text-green-700' : ($ri10 < 0 ? 'text-red-600' : 'text-gray-500') }}">{{ $fmtF($ri10) }}</td>
                                            <td class="px-4 py-1.5 text-right font-mono text-gray-700">{{ number_format($rawP, 2) }}</td>
                                            <td class="px-4 py-1.5 text-right font-extrabold {{ $score > 0 ? 'text-green-700' : ($score < 0 ? 'text-red-600' : 'text-gray-500') }}">
                                                {{ $score > 0 ? '+' : '' }}{{ $score }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </details>
                </div>

                @else
                <div class="p-12 text-center text-gray-400">
                    <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 17v-2a4 4 0 014-4h2m4 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="font-semibold">Belum ada data.</p>
                    <p class="text-sm mt-1">Silakan simpan DF1–DF10 terlebih dahulu untuk melihat summary.</p>
                </div>
                @endif
            </div>

            <!-- ============================================================ -->
            <!-- RADAR CHARTS SECTION (DF5 – DF10)                            -->
            <!-- ============================================================ -->
            <div class="mb-8">
                <div class="mb-6 text-center">
                    <h2 class="text-2xl font-bold text-gray-800">Radar Charts Design Factors 5–10</h2>
                    <p class="mt-2 text-sm text-gray-500">Resulting Governance/Management Objectives Importance per Design Factor</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    @foreach([
                        ['id'=>'df5RadarChart', 'key'=>'df5Data',  'title'=>'Design Factor 5',  'sub'=>'Threat Landscape',        'color'=>'59,130,246'],
                        ['id'=>'df6RadarChart', 'key'=>'df6Data',  'title'=>'Design Factor 6',  'sub'=>'Compliance Requirements', 'color'=>'14,165,233'],
                        ['id'=>'df7RadarChart', 'key'=>'df7Data',  'title'=>'Design Factor 7',  'sub'=>'Role of IT',              'color'=>'6,182,212'],
                        ['id'=>'df8RadarChart', 'key'=>'df8Data',  'title'=>'Design Factor 8',  'sub'=>'Sourcing Model',          'color'=>'20,184,166'],
                        ['id'=>'df9RadarChart', 'key'=>'df9Data',  'title'=>'Design Factor 9',  'sub'=>'IT Implementation',       'color'=>'16,185,129'],
                        ['id'=>'df10RadarChart','key'=>'df10Data', 'title'=>'Design Factor 10', 'sub'=>'Technology Adoption',     'color'=>'34,197,94'],
                    ] as $r)
                    <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-xl">
                        <div class="p-4 border-b border-gray-200 bg-slate-50">
                            <h3 class="text-lg font-bold text-gray-800">
                                {{ $r['title'] }}
                                <span class="text-sm font-normal italic text-gray-500">{{ $r['sub'] }}</span>
                            </h3>
                            <p class="text-xs text-gray-500 hide-on-print">Resulting GMO Importance</p>
                        </div>
                        <div class="p-6">
                            <div class="relative print-chart-container" style="height: 500px;">
                                <canvas id="{{ $r['id'] }}"></canvas>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- ============================================================ -->
            <!-- LOCK & DOWNLOAD BUTTONS                                      -->
            <!-- ============================================================ -->
            <div class="mt-8 mb-8 hide-on-print">
                <div class="p-6 bg-white border border-gray-200 shadow-sm rounded-xl">
                    <div class="text-center">
                        <h3 class="mb-4 text-xl font-bold text-gray-800">Finalisasi Summary DF5-DF10</h3>
                        <p class="mb-6 text-sm text-gray-600">
                            @if($isLocked)
                                DF5-DF10 telah dikunci. Penilaian Canvas Anda telah selesai.
                            @else
                                Kunci DF5-DF10 untuk menyelesaikan penilaian. Setelah dikunci, data tidak dapat diubah lagi.
                            @endif
                        </p>

                        <div class="flex flex-col items-center justify-center gap-4 sm:flex-row">
                            @if(!$isLocked)
                                <form id="lockForm" action="{{ route('design-factors.lock-summary-df510') }}" method="POST" class="inline">
                                    @csrf
                                    <button type="button" onclick="confirmLock()"
                                        class="px-8 py-3 text-white transition-all bg-red-600 rounded-lg shadow-md hover:bg-red-700 hover:shadow-lg">
                                        <i class="mr-2 fas fa-lock"></i>Simpan dan Kunci DF5-DF10
                                    </button>
                                </form>
                            @else
                                <button disabled
                                    class="px-8 py-3 text-gray-400 transition-all bg-gray-300 rounded-lg shadow-md cursor-not-allowed opacity-60">
                                    <i class="mr-2 fas fa-lock"></i>DF5-DF10 Sudah Dikunci
                                </button>
                                <a href="{{ route('user.assessments.index') }}"
                                    class="inline-block px-8 py-3 text-white transition-all bg-green-600 rounded-lg shadow-md hover:bg-green-700 hover:shadow-lg">
                                    <i class="mr-2 fas fa-check"></i>Selesai Penilaian
                                </a>
                            @endif
                            <button type="button" onclick="window.print()"
                                class="px-8 py-3 text-white transition-all bg-blue-600 rounded-lg shadow-md hover:bg-blue-700 hover:shadow-lg">
                                <i class="mr-2 fas fa-download"></i>Download Summary Final
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- /max-w-7xl -->
    </div><!-- /min-h-screen -->

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function () {

        // ----------------------------------------------------------------
        // 1. SUMMARY BAR CHART — Refined Scope Score (column Q of Excel)
        //    Urutan: sesuai urutan GMO kode (EDM01…MEA04), bukan descending sort
        //    Colors: positive = teal, negative = pink/red (like summary DF4)
        // ----------------------------------------------------------------
        const results    = @json($results);      // { code: score, ... }
        const rawSumsP   = @json($rawSumsDF10);  // { code: rawSum, ... }
        const p50        = @json($p50Refined);
        const p51        = @json($p51Refined);
        const denom      = @json($denomRefined);

        const gmoLabels  = Object.keys(results);   // preserve GMO order
        const scores     = Object.values(results);

        const summaryCanvas = document.getElementById('summaryCanvas');
        if (summaryCanvas && gmoLabels.length > 0) {
            const ctx = summaryCanvas.getContext('2d');

            // Colors: positive = teal, negative = pink/red
            const bgColors     = scores.map(v => v >= 0 ? 'rgba(75,192,192,0.65)'  : 'rgba(255,99,132,0.65)');
            const borderColors = scores.map(v => v >= 0 ? 'rgba(20,184,166,1)'      : 'rgba(239,68,68,1)');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: gmoLabels,
                    datasets: [{
                        label: 'Refined Scope Score',
                        data: scores,
                        backgroundColor: bgColors,
                        borderColor: borderColors,
                        borderWidth: 1,
                        borderSkipped: false,
                    }]
                },
                options: {
                    animation: false, // Fix prevent chart bars from disappearing on window.print
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y',    // horizontal bars
                    scales: {
                        x: {
                            min: -100,
                            max: 100,
                            grid: { color: '#e5e7eb' },
                            ticks: { stepSize: 25, font: { size: 11 } },
                            title: {
                                display: true,
                                text: 'Refined Scope Score (Q)',
                                font: { size: 12, weight: 'bold' }
                            }
                        },
                        y: {
                            grid: { display: false },
                            ticks: { autoSkip: false, font: { size: 10, weight: '600' } }
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                title: ctx => ctx[0].label,
                                label: ctx => {
                                    const code  = ctx.label;
                                    const score = ctx.raw;
                                    const rawP  = rawSumsP[code] !== undefined ? rawSumsP[code].toFixed(2) : '-';
                                    return [
                                        ` Score (Q): ${score > 0 ? '+' : ''}${score}`,
                                        ` Raw Sum (P): ${rawP}`,
                                        ` P50: ${p50.toFixed(2)}  |  P51: ${p51.toFixed(2)}  |  Denom: ${denom.toFixed(2)}`,
                                    ];
                                }
                            }
                        }
                    }
                }
            });
        } else if (summaryCanvas) {
            summaryCanvas.parentElement.innerHTML =
                '<div class="flex items-center justify-center h-full text-gray-400">' +
                '<p>Belum ada data. Silakan simpan DF1–DF10 terlebih dahulu.</p></div>';
        }

        // ----------------------------------------------------------------
        // 2. RADAR CHARTS (DF5–DF10)
        // ----------------------------------------------------------------
        const radarSets = [
            { id: 'df5RadarChart',  data: @json($df5Data),  title: 'DF5: Threat Landscape',        bg: 'rgba(59,130,246,0.2)',   border: 'rgba(59,130,246,1)'  },
            { id: 'df6RadarChart',  data: @json($df6Data),  title: 'DF6: Compliance Requirements',  bg: 'rgba(14,165,233,0.2)',   border: 'rgba(14,165,233,1)'  },
            { id: 'df7RadarChart',  data: @json($df7Data),  title: 'DF7: Role of IT',               bg: 'rgba(6,182,212,0.2)',    border: 'rgba(6,182,212,1)'   },
            { id: 'df8RadarChart',  data: @json($df8Data),  title: 'DF8: Sourcing Model',           bg: 'rgba(20,184,166,0.2)',   border: 'rgba(20,184,166,1)'  },
            { id: 'df9RadarChart',  data: @json($df9Data),  title: 'DF9: IT Implementation',        bg: 'rgba(16,185,129,0.2)',   border: 'rgba(16,185,129,1)'  },
            { id: 'df10RadarChart', data: @json($df10Data), title: 'DF10: Technology Adoption',     bg: 'rgba(34,197,94,0.2)',    border: 'rgba(34,197,94,1)'   },
        ];

        radarSets.forEach(function (set) {
            const canvas = document.getElementById(set.id);
            if (!canvas) return;

            if (!set.data || set.data.length === 0) {
                canvas.parentElement.innerHTML =
                    '<div class="flex items-center justify-center h-full text-gray-400"><p>Data tidak tersedia.</p></div>';
                return;
            }

            const ctx    = canvas.getContext('2d');
            const labels = set.data.map(item => item.code);
            // Shift by +100 so radar range 0–200 maps to -100…+100
            const values = set.data.map(item => (parseFloat(item.relative_importance) || 0) + 100);

            new Chart(ctx, {
                type: 'radar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: set.title,
                        data: values,
                        backgroundColor: set.bg,
                        borderColor: set.border,
                        borderWidth: 2,
                        pointBackgroundColor: set.border,
                        pointBorderColor: '#fff',
                        pointRadius: 2,
                        pointHoverRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        r: {
                            min: 0, max: 200,
                            ticks: {
                                stepSize: 50,
                                font: { size: 9 },
                                backdropColor: 'transparent',
                                callback: v => v - 100
                            },
                            grid:        { color: 'rgba(200,200,200,0.3)' },
                            pointLabels: { font: { size: 8 }, color: '#374151' }
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: ctx => {
                                    const actual = ctx.raw - 100;
                                    return `${ctx.label}: ${actual > 0 ? '+' : ''}${actual}`;
                                }
                            }
                        }
                    }
                }
            });
        });

    }); // DOMContentLoaded

    // ----------------------------------------------------------------
    // Confirmation dialog for locking DF5-DF10
    // ----------------------------------------------------------------
    window.confirmLock = function () {
        Swal.fire({
            title: 'Kunci DF5-DF10?',
            html: `<p class="text-gray-700">Anda akan mengunci <strong>DF5 sampai DF10</strong> secara permanen.</p>
                   <p class="mt-2 text-red-600"><strong>Peringatan:</strong> Setelah dikunci, data penilaian tidak dapat diubah lagi!</p>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor:  '#6b7280',
            confirmButtonText:  'Ya, Kunci Sekarang!',
            cancelButtonText:   'Batal',
            reverseButtons: true
        }).then(result => {
            if (result.isConfirmed) {
                document.getElementById('lockForm').submit();
            }
        });
    };
    </script>
    @endpush
</x-app-layout>