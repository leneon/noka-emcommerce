@extends('layouts.admin')
@section('title', 'Tableau de bord')

@section('content')
<div class="px-5 py-6 lg:px-10 lg:py-8 space-y-8" x-data="dashboard()">

    {{-- Filtres de période --}}
    <div class="flex flex-wrap items-center gap-3">
        <button @click="setPeriod('today')"    :class="period === 'today'    ? 'bg-orange-500 text-white' : 'bg-white text-gray-700 border border-gray-200'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">Aujourd'hui</button>
        <button @click="setPeriod('week')"     :class="period === 'week'     ? 'bg-orange-500 text-white' : 'bg-white text-gray-700 border border-gray-200'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">7 jours</button>
        <button @click="setPeriod('month')"    :class="period === 'month'    ? 'bg-orange-500 text-white' : 'bg-white text-gray-700 border border-gray-200'" class="px-4 py-2 rounded-lg text-sm font-medium transition-colors">30 jours</button>
        <span class="text-gray-400 text-sm ml-2" x-text="periodLabel"></span>
    </div>

    {{-- KPI CARDS --}}
    <div class="grid gap-5 grid-cols-1 sm:grid-cols-2 xl:grid-cols-4">
        <template x-for="card in kpis" :key="card.title">
            <div class="bg-white rounded-xl shadow-sm p-5 flex flex-col gap-3 border border-orange-50">
                <div class="flex items-start justify-between">
                    <h3 class="text-sm font-medium text-gray-500" x-text="card.title"></h3>
                    <div class="w-9 h-9 rounded-lg flex items-center justify-center text-lg bg-orange-50" x-text="card.icon"></div>
                </div>
                <div class="text-2xl font-bold text-gray-900" x-text="card.value"></div>
                <template x-if="card.change">
                    <div class="flex items-center gap-1 text-sm font-medium" :class="card.positive ? 'text-emerald-600' : 'text-red-500'">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" x-bind:d="card.positive ? 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6' : 'M13 17h8m0 0V9m0 8l-8-8-4 4-6-6'"/>
                        </svg>
                        <span x-text="card.change"></span>
                    </div>
                </template>
            </div>
        </template>
    </div>

    {{-- Graphique + statuts en deux colonnes --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- Graphique CA / Commandes par jour --}}
        <div class="xl:col-span-2 bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <h3 class="font-bold text-gray-900">Activité — Chiffre d'affaires</h3>
                <div class="flex rounded-lg overflow-hidden border border-gray-200">
                    <button @click="chartMode = 'revenue'" :class="chartMode === 'revenue' ? 'bg-orange-500 text-white' : 'bg-gray-50 text-gray-500'" class="px-3 py-1 text-xs font-medium transition-colors">CA</button>
                    <button @click="chartMode = 'orders'"  :class="chartMode === 'orders'  ? 'bg-orange-500 text-white' : 'bg-gray-50 text-gray-500'" class="px-3 py-1 text-xs font-medium transition-colors">Commandes</button>
                </div>
            </div>

            {{-- Barres SVG simple --}}
            <div class="h-48 flex items-end gap-1.5 px-2" x-ref="chart">
                <template x-for="(bar, i) in chartBars" :key="i">
                    <div class="flex-1 flex flex-col items-center gap-1 group">
                        <div class="relative flex-1 flex items-end w-full">
                            <div class="w-full rounded-t-md bg-orange-400 group-hover:bg-orange-500 transition-colors cursor-pointer"
                                 :style="`height: ${bar.pct}%; min-height: 4px`"
                                 :title="`${bar.label}: ${bar.val}`"></div>
                        </div>
                        <span class="text-[10px] text-gray-400 truncate w-full text-center" x-text="bar.label"></span>
                    </div>
                </template>
            </div>
        </div>

        {{-- Répartition des statuts --}}
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <h3 class="font-bold text-gray-900 mb-5">Statuts des commandes</h3>
            <div class="space-y-3" x-show="statusData.length > 0">
                <template x-for="s in statusData" :key="s.label">
                    <div>
                        <div class="flex justify-between text-xs font-medium text-gray-700 mb-1">
                            <span x-text="s.label"></span>
                            <span x-text="s.count"></span>
                        </div>
                        <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-orange-400 rounded-full transition-all" :style="`width: ${s.pct}%`"></div>
                        </div>
                    </div>
                </template>
            </div>
            <p x-show="statusData.length === 0" class="text-sm text-gray-400 text-center py-8">Aucune donnée</p>
        </div>
    </div>

    {{-- Formule conversion --}}
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <h3 class="font-bold text-gray-900 mb-4">Formule de conversion</h3>
        <div class="flex flex-wrap items-center gap-3 text-sm">
            <div class="bg-orange-50 rounded-lg px-4 py-3 text-center">
                <p class="text-xs text-gray-500 mb-0.5">Sessions</p>
                <p class="font-bold text-gray-900 text-lg" x-text="metrics.visitorCount ?? '—'"></p>
            </div>
            <span class="text-gray-400 font-bold">×</span>
            <div class="bg-orange-50 rounded-lg px-4 py-3 text-center">
                <p class="text-xs text-gray-500 mb-0.5">Taux de conv.</p>
                <p class="font-bold text-orange-600 text-lg" x-text="metrics.convRate ? metrics.convRate + '%' : '—'"></p>
            </div>
            <span class="text-gray-400 font-bold">=</span>
            <div class="bg-orange-100 rounded-lg px-4 py-3 text-center">
                <p class="text-xs text-gray-500 mb-0.5">Commandes</p>
                <p class="font-bold text-gray-900 text-lg" x-text="metrics.orderCount ?? '—'"></p>
            </div>
            <span class="text-gray-400 font-bold">×</span>
            <div class="bg-orange-50 rounded-lg px-4 py-3 text-center">
                <p class="text-xs text-gray-500 mb-0.5">Panier moyen</p>
                <p class="font-bold text-gray-900 text-lg" x-text="avgOrder"></p>
            </div>
            <span class="text-gray-400 font-bold">=</span>
            <div class="bg-orange-500 rounded-lg px-4 py-3 text-center">
                <p class="text-xs text-orange-100 mb-0.5">CA Total</p>
                <p class="font-bold text-white text-lg" x-text="metrics.totalRevenue ? metrics.totalRevenue.toLocaleString() + ' FCFA' : '—'"></p>
            </div>
        </div>
    </div>

</div>

<script>
function dashboard() {
    return {
        period: 'week',
        periodLabel: '',
        chartMode: 'revenue',
        metrics: {},
        kpis: [],
        chartBars: [],
        statusData: [],

        get avgOrder() {
            if (!this.metrics.totalRevenue || !this.metrics.orderCount || this.metrics.orderCount === 0) return '—';
            return Math.round(this.metrics.totalRevenue / this.metrics.orderCount).toLocaleString() + ' FCFA';
        },

        setPeriod(p) {
            this.period = p;
            const now = new Date();
            const pad = n => String(n).padStart(2,'0');
            const fmt = d => `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}`;
            let from, to = fmt(now);

            if (p === 'today') {
                from = to;
                this.periodLabel = "Aujourd'hui";
            } else if (p === 'week') {
                const d = new Date(now); d.setDate(d.getDate() - 6);
                from = fmt(d);
                this.periodLabel = '7 derniers jours';
            } else {
                const d = new Date(now); d.setDate(d.getDate() - 29);
                from = fmt(d);
                this.periodLabel = '30 derniers jours';
            }
            this.fetchMetrics(from, to);
        },

        async fetchMetrics(from, to) {
            try {
                const token = document.cookie.match(/XSRF-TOKEN=([^;]+)/)?.[1] ?? '';
                const res = await fetch(`/api/admin/metrics?from=${from}&to=${to}`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-XSRF-TOKEN': decodeURIComponent(token),
                        'Authorization': `Bearer ${localStorage.getItem('admin_token') ?? ''}`
                    }
                });
                const data = await res.json();
                this.metrics = data;
                this.buildKpis(data);
                this.buildChart(data);
                this.buildStatus(data);
            } catch (e) {
                console.warn('Metrics fetch error', e);
            }
        },

        buildKpis(data) {
            this.kpis = [
                { title: 'Visiteurs',              value: (data.visitorCount ?? 0).toLocaleString(),                                  icon: '👥', change: null },
                { title: "Chiffre d'affaires",     value: ((data.totalRevenue ?? 0)).toLocaleString() + ' FCFA',                      icon: '💰', change: null },
                { title: 'Volume de commandes',    value: (data.orderCount ?? 0).toLocaleString(),                                    icon: '📦', change: null },
                { title: 'Taux de conversion',     value: (data.convRate ?? 0) + '%',                                                 icon: '🎯', change: null },
            ];
        },

        buildChart(data) {
            const days = data.dailyRevenue ?? [];
            if (!days.length) { this.chartBars = []; return; }
            const maxVal = Math.max(...days.map(d => this.chartMode === 'revenue' ? d.revenue : d.orders));
            this.chartBars = days.map(d => ({
                label: d.date.slice(5),
                val: this.chartMode === 'revenue' ? d.revenue.toLocaleString() + ' FCFA' : d.orders,
                pct: maxVal > 0 ? Math.round(((this.chartMode === 'revenue' ? d.revenue : d.orders) / maxVal) * 100) : 0,
            }));
        },

        buildStatus(data) {
            const raw = data.statusBreakdown ?? {};
            const total = Object.values(raw).reduce((a, b) => a + b, 0);
            this.statusData = Object.entries(raw).map(([label, count]) => ({
                label,
                count,
                pct: total > 0 ? Math.round((count / total) * 100) : 0,
            })).sort((a, b) => b.count - a.count).slice(0, 8);
        },

        init() {
            this.setPeriod('week');
            this.$watch('chartMode', () => this.buildChart(this.metrics));
        }
    }
}
</script>
@endsection
