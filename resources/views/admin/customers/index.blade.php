@extends('layouts.admin')
@section('title', 'Clients')
@section('content')
<div class="px-5 py-6 lg:px-10 lg:py-8 space-y-6" x-data="customersPage()">
    <div class="flex items-center justify-between">
        <div><h1 class="text-2xl font-bold text-gray-900">Clients</h1><p class="text-sm text-gray-500 mt-0.5"><span x-text="total"></span> clients</p></div>
    </div>
    <div class="flex gap-3">
        <input type="search" x-model.debounce="search" @input="load()" placeholder="Rechercher par nom ou téléphone…" class="px-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 w-72">
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Nom</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Téléphone</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Adresse</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Commandes</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Inscrit le</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="c in customers" :key="c.id">
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-900" x-text="c.first_name"></td>
                            <td class="px-6 py-4 text-gray-500 font-mono text-xs" x-text="c.phone"></td>
                            <td class="px-6 py-4 text-gray-500 text-xs" x-text="c.address"></td>
                            <td class="px-6 py-4"><span class="bg-orange-50 text-orange-700 px-2 py-0.5 rounded-full text-xs font-semibold" x-text="c.orders_count"></span></td>
                            <td class="px-6 py-4 text-gray-400 text-xs" x-text="new Date(c.created_at).toLocaleDateString('fr-FR')"></td>
                        </tr>
                    </template>
                    <tr x-show="customers.length === 0"><td colspan="5" class="px-6 py-12 text-center text-gray-400 text-sm">Aucun client</td></tr>
                </tbody>
            </table>
        </div>
        <div class="flex items-center justify-between px-6 py-3 border-t border-gray-100 text-sm text-gray-500">
            <span x-text="`Page ${page} / ${lastPage}`"></span>
            <div class="flex gap-2">
                <button @click="page--;load()" :disabled="page <= 1" class="px-3 py-1 rounded border border-gray-200 disabled:opacity-40">←</button>
                <button @click="page++;load()" :disabled="page >= lastPage" class="px-3 py-1 rounded border border-gray-200 disabled:opacity-40">→</button>
            </div>
        </div>
    </div>
</div>
<script>
function customersPage() {
    return {
        customers: [], search: '', page: 1, lastPage: 1, total: 0,
        async load() {
            const res = await fetch(`/api/admin/customers?q=${this.search}&page=${this.page}`, { headers: { Accept: 'application/json', Authorization: `Bearer ${localStorage.getItem('admin_token') ?? ''}` } });
            const data = await res.json();
            this.customers = data.data ?? [];
            this.lastPage = data.last_page ?? 1;
            this.total = data.total ?? 0;
        },
        init() { this.load(); }
    }
}
</script>
@endsection
