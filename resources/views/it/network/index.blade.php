<x-app-layout>
    <div class="py-8 px-6" x-data="{ viewMode: 'weekly', showModal: false, userRows: [], trafficRows: [] }">

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            @foreach(['chart1' => ['Total', $totals['total']], 'chart2' => ['Active', $totals['active']], 'chart3' => ['Downlink', $totals['downlink']], 'chart4' => ['Uplink', $totals['uplink']]] as $id => $data)
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex flex-col">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $data[0] }}</p>
                <h3 class="text-2xl font-bold text-slate-800 mb-2">{{ number_format($data[1], 2) }}</h3>
                <div id="{{ $id }}" class="h-[60px] w-full mt-auto"></div>
            </div>
            @endforeach
        </div>

        <button @click="showModal = true" class="mb-6 bg-indigo-600 text-white px-6 py-2 rounded-lg text-xs font-bold hover:bg-indigo-700 transition">
            + INPUT DATA PDF MINGGUAN
        </button>

        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm mb-8" x-data="{ metric: 'client' }">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-sm text-slate-700">Tren Performa SSID</h3>
                <div class="flex gap-2">
                    <button @click="metric = 'client'; renderSsidTrend(viewMode, 'client')" :class="metric === 'client' ? 'bg-slate-800' : 'bg-slate-300'" class="text-white px-3 py-1 rounded text-[10px] font-bold transition">CLIENT</button>
                    <button @click="metric = 'traffic'; renderSsidTrend(viewMode, 'traffic')" :class="metric === 'traffic' ? 'bg-slate-800' : 'bg-slate-300'" class="text-white px-3 py-1 rounded text-[10px] font-bold transition">TRAFFIC</button>

                    <div class="w-px bg-slate-200 mx-2"></div>

                    <button @click="viewMode = 'weekly'; renderSsidTrend('weekly', metric)" :class="viewMode === 'weekly' ? 'bg-indigo-600' : 'bg-slate-400'" class="text-white px-3 py-1 rounded text-[10px] font-bold transition">WEEKLY</button>
                    <button @click="viewMode = 'monthly'; renderSsidTrend('monthly', metric)" :class="viewMode === 'monthly' ? 'bg-indigo-600' : 'bg-slate-400'" class="text-white px-3 py-1 rounded text-[10px] font-bold transition">MONTHLY</button>
                </div>
            </div>
            <div id="ssidTrendChart" class="h-[300px]"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                <h3 class="font-bold text-sm text-slate-700 mb-4">User Ranking by SSID</h3>
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-[10px]">
                        <tr>
                            <th class="p-3">SSID</th>
                            <th class="p-3">Clients</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">@foreach($stats->last()->user_ranking_ssid ?? [] as $r)<tr>
                            <td class="p-3">{{ $r['ssid'] }}</td>
                            <td class="p-3 font-bold">{{ $r['client'] }}</td>
                        </tr>@endforeach</tbody>
                </table>
                <div id="userRankingChart" class="h-[250px] mt-4"></div>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                <h3 class="font-bold text-sm text-slate-700 mb-4">Traffic Ranking by SSID</h3>
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-[10px]">
                        <tr>
                            <th class="p-3">SSID</th>
                            <th class="p-3">Traffic (GB)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">@foreach($stats->last()->traffic_ranking_ssid ?? [] as $r)<tr>
                            <td class="p-3">{{ $r['ssid'] }}</td>
                            <td class="p-3 font-bold">{{ $r['traffic'] }}</td>
                        </tr>@endforeach</tbody>
                </table>
                <div id="trafficRankingChart" class="h-[250px] mt-4"></div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm mb-8">
            <h3 class="font-bold text-sm text-slate-700 mb-4">Network History</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-400 uppercase text-[10px]">
                        <tr>
                            <th class="p-4">Date</th>
                            <th class="p-4">Total</th>
                            <th class="p-4">Active</th>
                            <th class="p-4">Downlink</th>
                            <th class="p-4">Uplink</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">@foreach($stats as $row)<tr class="hover:bg-slate-50">
                            <td class="p-4">{{ $row->report_date->format('d M Y') }}</td>
                            <td class="p-4">{{ $row->total_clients }}</td>
                            <td class="p-4">{{ $row->active_clients }}</td>
                            <td class="p-4">{{ $row->downlink_gb }}</td>
                            <td class="p-4">{{ $row->uplink_gb }}</td>
                        </tr>@endforeach</tbody>
                </table>
            </div>
        </div>

        <div x-show="showModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
            <div class="bg-white p-8 rounded-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
                <h3 class="font-bold mb-6">Input Data PDF</h3>
                <form action="{{ route('it.network.storeManual') }}" method="POST" class="grid grid-cols-2 gap-4">
                    @csrf
                    <input type="date" name="report_date" class="col-span-2 p-2 border rounded" required>
                    <input type="number" name="total_clients" placeholder="Total Clients" class="p-2 border rounded" required>
                    <input type="number" name="active_clients" placeholder="Active Clients" class="p-2 border rounded" required>
                    <input type="number" step="0.01" name="downlink_gb" placeholder="Downlink GB" class="p-2 border rounded" required>
                    <input type="number" step="0.01" name="uplink_gb" placeholder="Uplink GB" class="p-2 border rounded" required>
                    <div class="col-span-2 mt-4 border-t pt-4">
                        <label class="text-[10px] font-bold">USER RANKING (SSID)</label>
                        <template x-for="(r, i) in userRows" :key="i">
                            <div class="flex gap-2 mb-2"><select name="ssid_u[]" class="p-2 border rounded w-full text-xs">
                                    <option value="BOH Office">BOH Office</option>
                                    <option value="Arya Villas Ubud_Guest">Arya Villas Ubud_Guest</option>
                                    <option value="Aryaswara Villa Ubud_Guest">Aryaswara Villa Ubud_Guest</option>
                                    <option value="Arya Villas Ubud-Guest">Arya Villas Ubud-Guest</option>
                                    <option value="Aryaswara Villa Ubud-Guest">Aryaswara Villa Ubud-Guest</option>
                                    <option value="ASVU-TV">ASVU-TV</option>
                                    <option value="AVU-TV">AVU-TV</option>
                                </select><input name="client_u[]" type="number" class="p-2 border rounded w-24 text-xs" placeholder="Clients"></div>
                        </template>
                        <button type="button" @click="userRows.push({})" class="text-[10px] text-indigo-600 font-bold">+ Add SSID User</button>
                    </div>
                    <div class="col-span-2 mt-4 border-t pt-4">
                        <label class="text-[10px] font-bold">TRAFFIC RANKING (SSID)</label>
                        <template x-for="(r, i) in trafficRows" :key="i">
                            <div class="flex gap-2 mb-2"><select name="ssid_t[]" class="p-2 border rounded w-full text-xs">
                                    <option value="BOH Office">BOH Office</option>
                                    <option value="Arya Villas Ubud_Guest">Arya Villas Ubud_Guest</option>
                                    <option value="Aryaswara Villa Ubud_Guest">Aryaswara Villa Ubud_Guest</option>
                                    <option value="Arya Villas Ubud-Guest">Arya Villas Ubud-Guest</option>
                                    <option value="Aryaswara Villa Ubud-Guest">Aryaswara Villa Ubud-Guest</option>
                                    <option value="ASVU-TV">ASVU-TV</option>
                                    <option value="AVU-TV">AVU-TV</option>
                                </select><input name="traffic_t[]" type="number" step="0.1" class="p-2 border rounded w-24 text-xs" placeholder="GB"></div>
                        </template>
                        <button type="button" @click="trafficRows.push({})" class="text-[10px] text-indigo-600 font-bold">+ Add SSID Traffic</button>
                    </div>
                    <button type="submit" class="col-span-2 bg-slate-800 text-white py-3 rounded-lg mt-4">SIMPAN DATA</button>
                </form>
                <button @click="showModal = false" class="absolute top-4 right-4 text-slate-400">Tutup</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        const chartData = JSON.parse('{!! addslashes(json_encode($chartData)) !!}');
        const ssidTrends = JSON.parse('{!! addslashes(json_encode($ssidTrends ?? [])) !!}');
        const userRank = JSON.parse('{!! addslashes(json_encode($stats->last()->user_ranking_ssid ?? [])) !!}');
        const trafficRank = JSON.parse('{!! addslashes(json_encode($stats->last()->traffic_ranking_ssid ?? [])) !!}');

        let trendChart = null;

        // Fungsi untuk grafik kecil di kartu KPI
        function initSmallChart(id, name, series) {
            const el = document.querySelector("#" + id);
            if (!el || !series || series.length === 0) return;

            new ApexCharts(el, {
                chart: {
                    type: 'area',
                    height: 60,
                    sparkline: {
                        enabled: true
                    }
                },
                series: [{
                    name: name,
                    data: series
                }],
                stroke: {
                    curve: 'smooth',
                    width: 2
                },
                fill: {
                    opacity: 0.1
                },
                colors: ['#6366f1'],
                tooltip: {
                    theme: 'light'
                }
            }).render();
        }

        function renderSsidTrend(mode, metric = 'client') {
            const el = document.querySelector("#ssidTrendChart");
            if (!el) return;

            // Ambil data dari variabel global
            const data = ssidTrends[mode] ? (ssidTrends[mode][metric] || {}) : {};

            // 1. Dapatkan daftar semua tanggal unik sebagai sumbu X
            const dates = new Set();
            Object.values(data).forEach(ssidData => {
                Object.keys(ssidData).forEach(date => dates.add(date));
            });
            const categories = Array.from(dates).sort(); // Sort tanggal agar berurutan

            // 2. Format series untuk ApexCharts
            const series = Object.keys(data).map(ssid => {
                return {
                    name: ssid,
                    // Pastikan setiap nilai adalah angka, jika tidak ada, beri 0
                    data: categories.map(date => Number(data[ssid][date] || 0))
                };
            });

            if (trendChart) trendChart.destroy();

            trendChart = new ApexCharts(el, {
                chart: {
                    type: 'line',
                    height: 300,
                    toolbar: {
                        show: false
                    }
                },
                series: series,
                xaxis: {
                    categories: categories,
                    title: {
                        text: 'Date'
                    }
                },
                yaxis: {
                    title: {
                        text: metric === 'client' ? 'Clients' : 'Traffic (GB)'
                    }
                },
                stroke: {
                    curve: 'smooth',
                    width: 3
                }
            });
            trendChart.render();
        }

        function initBar(id, name, series, categories) {
            const el = document.querySelector("#" + id);
            if (!el) return;

            new ApexCharts(el, {
                chart: {
                    type: 'bar',
                    height: 250,
                    toolbar: {
                        show: false
                    }
                },
                series: [{
                    name: name,
                    data: series
                }],
                plotOptions: {
                    bar: {
                        horizontal: true,
                        borderRadius: 4
                    }
                },
                xaxis: {
                    categories: categories
                },
                colors: ['#334155']
            }).render();
        }

        // Eksekusi
        document.addEventListener("DOMContentLoaded", () => {
            try {
                // Render KPI Charts
                initSmallChart("chart1", "Total", chartData.clients);
                initSmallChart("chart2", "Active", chartData.active);
                initSmallChart("chart3", "Downlink", chartData.downlink);
                initSmallChart("chart4", "Uplink", chartData.uplink);

                // Render Trend
                renderSsidTrend('weekly');

                // Render Ranking
                if (userRank && userRank.length > 0) {
                    initBar("userRankingChart", "Clients", userRank.map(r => r.client), userRank.map(r => r.ssid));
                }
                if (trafficRank && trafficRank.length > 0) {
                    initBar("trafficRankingChart", "Traffic", trafficRank.map(r => r.traffic), trafficRank.map(r => r.ssid));
                }
            } catch (e) {
                console.error("Error rendering charts: ", e);
            }
        });
    </script>
</x-app-layout>