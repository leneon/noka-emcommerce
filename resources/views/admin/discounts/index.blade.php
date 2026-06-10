@extends('layouts.admin')
@section('title', 'Réductions')
@section('content')
<div class="px-5 py-6 lg:px-10 lg:py-8 space-y-6" x-data="discountsPage()">
    <div class="flex items-center justify-between">
        <div><h1 class="text-2xl font-bold text-gray-900">Réductions</h1></div>
        <button @click="openModal()" class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouveau code
        </button>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Code</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Type</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Valeur</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Utilisations</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Statut</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="d in discounts" :key="d.id">
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-mono font-bold text-orange-600" x-text="d.code"></td>
                            <td class="px-6 py-4 text-gray-500" x-text="d.type === 'PERCENT' ? 'Pourcentage' : 'Montant fixe'"></td>
                            <td class="px-6 py-4 font-semibold text-gray-900" x-text="d.type === 'PERCENT' ? d.value + '%' : d.value.toLocaleString() + ' FCFA'"></td>
                            <td class="px-6 py-4 text-gray-500" x-text="d.used_count + (d.usage_limit ? ' / ' + d.usage_limit : '')"></td>
                            <td class="px-6 py-4">
                                <span :class="d.active ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500'" class="px-2.5 py-0.5 rounded-full text-xs font-medium" x-text="d.active ? 'Actif' : 'Inactif'"></span>
                            </td>
                            <td class="px-6 py-4">
                                <button @click="toggleActive(d)" class="text-xs text-orange-500 hover:text-orange-600 font-semibold" x-text="d.active ? 'Désactiver' : 'Activer'"></button>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="discounts.length === 0"><td colspan="6" class="px-6 py-12 text-center text-gray-400 text-sm">Aucun code promo</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div x-show="modalOpen" class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4" @click.self="modalOpen = false">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 space-y-4">
            <div class="flex items-center justify-between"><h2 class="text-lg font-bold text-gray-900">Nouveau code promo</h2><button @click="modalOpen=false" class="text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button></div>
            <form @submit.prevent="save" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2"><label class="block text-xs font-semibold text-gray-600 mb-1">Code *</label><input x-model="form.code" type="text" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400" placeholder="EX: PROMO20"></div>
                    <div><label class="block text-xs font-semibold text-gray-600 mb-1">Type *</label><select x-model="form.type" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"><option value="PERCENT">Pourcentage</option><option value="FIXED">Montant fixe</option></select></div>
                    <div><label class="block text-xs font-semibold text-gray-600 mb-1">Valeur *</label><input x-model="form.value" type="number" min="0" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"></div>
                    <div><label class="block text-xs font-semibold text-gray-600 mb-1">Limite d'utilisations</label><input x-model="form.usage_limit" type="number" min="1" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"></div>
                    <div><label class="block text-xs font-semibold text-gray-600 mb-1">Commande min. (FCFA)</label><input x-model="form.min_order_total" type="number" min="0" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"></div>
                </div>
                <div class="flex justify-end gap-3 pt-2"><button type="button" @click="modalOpen=false" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">Annuler</button><button type="submit" class="px-5 py-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm rounded-lg">Créer</button></div>
            </form>
        </div>
    </div>
</div>
<script>
function discountsPage() {
    return {
        discounts: [], modalOpen: false,
        form: { code: '', type: 'PERCENT', value: 0, usage_limit: '', min_order_total: '' },
        async load() {
            const res = await this.api('GET', '/api/admin/discounts');
            const data = await res.json();
            this.discounts = data.discounts ?? [];
        },
        openModal() { this.form = { code: '', type: 'PERCENT', value: 0, usage_limit: '', min_order_total: '' }; this.modalOpen = true; },
        async save() {
            const body = { ...this.form, value: parseInt(this.form.value) };
            if (body.usage_limit) body.usage_limit = parseInt(body.usage_limit); else delete body.usage_limit;
            if (body.min_order_total) body.min_order_total = parseInt(body.min_order_total); else delete body.min_order_total;
            await this.api('POST', '/api/admin/discounts', body);
            this.modalOpen = false;
            await this.load();
        },
        async toggleActive(d) {
            await this.api('PATCH', `/api/admin/discounts/${d.id}`, { active: !d.active });
            await this.load();
        },
        api(method, url, body = null) {
            const opts = { method, headers: { Accept: 'application/json', 'Content-Type': 'application/json', Authorization: `Bearer ${localStorage.getItem('admin_token') ?? ''}` } };
            if (body) opts.body = JSON.stringify(body);
            return fetch(url, opts);
        },
        init() { this.load(); }
    }
}
</script>
@endsection
