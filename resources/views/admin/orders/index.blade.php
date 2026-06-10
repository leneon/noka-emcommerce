@extends('layouts.admin')
@section('title', 'Commandes')

@section('content')
<div class="px-5 py-6 lg:px-10 lg:py-8 space-y-6" x-data="ordersPage()">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Commandes</h1>
            <p class="text-sm text-gray-500 mt-0.5"><span x-text="orders.length"></span> commandes</p>
        </div>
    </div>

    {{-- Filtres statuts --}}
    <div class="flex flex-wrap gap-2">
        @foreach(['', 'A_TRAITER', 'CONFIRME', 'EN_LIVRAISON', 'LIVRE', 'ANNULE'] as $s)
            <button wire:ignore
                @click="filterStatus = '{{ $s }}'; load()"
                :class="filterStatus === '{{ $s }}' ? 'bg-orange-500 text-white' : 'bg-white text-gray-700 border border-gray-200'"
                class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors">
                {{ $s ?: 'Tous' }}
            </button>
        @endforeach
    </div>

    {{-- Tableau --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">N° commande</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Client</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Total</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Statut</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Date</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="o in orders" :key="o.id">
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 font-mono font-semibold text-gray-900 text-xs" x-text="o.order_number"></td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-900" x-text="o.customer?.first_name ?? '—'"></p>
                                <p class="text-xs text-gray-400" x-text="o.customer?.phone ?? ''"></p>
                            </td>
                            <td class="px-6 py-4 font-semibold text-gray-900" x-text="o.total.toLocaleString() + ' FCFA'"></td>
                            <td class="px-6 py-4">
                                <span :class="statusClass(o.status)" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium" x-text="statusLabel(o.status)"></span>
                            </td>
                            <td class="px-6 py-4 text-gray-500 text-xs" x-text="new Date(o.created_at).toLocaleDateString('fr-FR')"></td>
                            <td class="px-6 py-4">
                                <button @click="openOrder(o)" class="text-orange-500 hover:text-orange-600 text-xs font-semibold transition-colors">
                                    Voir détails →
                                </button>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="orders.length === 0">
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400 text-sm">Aucune commande</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Panneau détail commande --}}
    <div x-show="selectedOrder" class="fixed inset-0 bg-black/40 z-50 flex items-end sm:items-center justify-center p-4" @click.self="selectedOrder = null">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto p-6 space-y-5">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-gray-900" x-text="selectedOrder?.order_number"></h2>
                    <p class="text-sm text-gray-500" x-text="selectedOrder?.customer?.first_name + ' · ' + (selectedOrder?.customer?.phone ?? '')"></p>
                </div>
                <button @click="selectedOrder = null" class="text-gray-400 hover:text-gray-600 p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Articles --}}
            <div>
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Articles</h3>
                <div class="space-y-2">
                    <template x-for="item in selectedOrder?.items ?? []" :key="item.id">
                        <div class="flex items-center justify-between bg-gray-50 rounded-lg px-4 py-2.5">
                            <div>
                                <p class="text-sm font-medium text-gray-900" x-text="item.product?.title"></p>
                                <p class="text-xs text-gray-400" x-text="item.variant ? 'Variante: ' + item.variant.value : ''"></p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold text-gray-900" x-text="item.unit_price.toLocaleString() + ' FCFA'"></p>
                                <p class="text-xs text-gray-400" x-text="'× ' + item.quantity"></p>
                            </div>
                        </div>
                    </template>
                </div>
                <div class="flex justify-between mt-3 px-4 pt-3 border-t border-gray-100">
                    <span class="font-semibold text-gray-700">Total</span>
                    <span class="font-bold text-gray-900" x-text="selectedOrder?.total?.toLocaleString() + ' FCFA'"></span>
                </div>
            </div>

            {{-- Changer statut --}}
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nouveau statut</label>
                    <select x-model="newStatus" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                        @foreach(['A_TRAITER','CONFIRME','ANNULE','REPORTE','ERRONE','INJOIGNABLE','EN_LIVRAISON','LIVRE','LIVRAISON_ANNULEE','SUIVI_EN_COURS','SUIVI_TERMINE','SAV_EFFECTUE','SAV_NON_EFFECTUE'] as $s)
                            <option value="{{ $s }}">{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Commentaire</label>
                    <input x-model="statusComment" type="text" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400" placeholder="Optionnel">
                </div>
            </div>
            <button @click="updateStatus()" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2.5 rounded-xl text-sm transition-colors">
                Mettre à jour le statut
            </button>

            {{-- Historique --}}
            <div x-show="selectedOrder?.logs?.length > 0">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Historique</h3>
                <div class="space-y-2 max-h-40 overflow-y-auto">
                    <template x-for="log in (selectedOrder?.logs ?? []).slice().reverse()" :key="log.id">
                        <div class="flex items-start gap-3 text-xs">
                            <div class="w-1.5 h-1.5 rounded-full bg-orange-400 mt-1.5 flex-shrink-0"></div>
                            <div>
                                <span class="font-medium text-gray-700" x-text="log.to_status"></span>
                                <span class="text-gray-400 ml-1" x-text="log.comment ? '· ' + log.comment : ''"></span>
                                <p class="text-gray-400" x-text="new Date(log.created_at).toLocaleString('fr-FR')"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
function ordersPage() {
    return {
        orders: [], filterStatus: '', selectedOrder: null, newStatus: 'A_TRAITER', statusComment: '',

        statusLabel(s) {
            const m = { A_TRAITER:'À traiter', CONFIRME:'Confirmé', ANNULE:'Annulé', REPORTE:'Reporté', EN_LIVRAISON:'En livraison', LIVRE:'Livré', LIVRAISON_ANNULEE:'Livraison annulée', SUIVI_EN_COURS:'Suivi en cours' };
            return m[s] ?? s;
        },
        statusClass(s) {
            const m = { A_TRAITER:'bg-yellow-50 text-yellow-700', CONFIRME:'bg-blue-50 text-blue-700', ANNULE:'bg-red-50 text-red-600', EN_LIVRAISON:'bg-purple-50 text-purple-700', LIVRE:'bg-emerald-50 text-emerald-700' };
            return m[s] ?? 'bg-gray-100 text-gray-600';
        },

        async load() {
            const url = this.filterStatus ? `/api/admin/orders?status=${this.filterStatus}` : '/api/admin/orders';
            const res = await this.api('GET', url);
            const data = await res.json();
            this.orders = data.orders ?? [];
        },

        async openOrder(o) {
            const res = await this.api('GET', `/api/admin/orders/${o.id}`);
            const data = await res.json();
            this.selectedOrder = data.order;
            this.newStatus = data.order.status;
            this.statusComment = '';
        },

        async updateStatus() {
            if (!this.selectedOrder) return;
            await this.api('PATCH', `/api/admin/orders/${this.selectedOrder.id}/status`, { status: this.newStatus, comment: this.statusComment });
            await this.openOrder(this.selectedOrder);
            await this.load();
        },

        api(method, url, body = null) {
            const opts = { method, headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'Authorization': `Bearer ${localStorage.getItem('admin_token') ?? ''}` } };
            if (body) opts.body = JSON.stringify(body);
            return fetch(url, opts);
        },

        init() { this.load(); }
    }
}
</script>
@endsection
