@extends('layouts.admin')
@section('title', 'Produits')

@section('content')
<div class="px-5 py-6 lg:px-10 lg:py-8 space-y-6" x-data="productsPage()">

    {{-- En-tête --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Produits</h1>
            <p class="text-sm text-gray-500 mt-0.5"><span x-text="products.length"></span> produits</p>
        </div>
        <button @click="openModal()" class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouveau produit
        </button>
    </div>

    {{-- Filtres --}}
    <div class="flex flex-wrap gap-3">
        <input type="search" x-model="search" placeholder="Rechercher…" class="px-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 w-64">
        <select x-model="filterStatus" class="px-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
            <option value="">Tous les statuts</option>
            <option value="ACTIVE">Actif</option>
            <option value="DRAFT">Brouillon</option>
        </select>
    </div>

    {{-- Tableau --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Produit</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">SKU</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Prix</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Stock</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Statut</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="p in filtered" :key="p.id">
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-gray-100 flex-shrink-0 overflow-hidden">
                                        <img :src="p.images?.[0]?.url" :alt="p.title" class="w-full h-full object-cover" x-show="p.images?.[0]">
                                        <div class="w-full h-full flex items-center justify-center text-gray-300 text-lg" x-show="!p.images?.[0]">📦</div>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900" x-text="p.title"></p>
                                        <p class="text-xs text-gray-400" x-text="p.category?.name ?? '—'"></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-500 font-mono text-xs" x-text="p.sku ?? '—'"></td>
                            <td class="px-6 py-4 font-semibold text-gray-900" x-text="p.price.toLocaleString() + ' FCFA'"></td>
                            <td class="px-6 py-4">
                                <span :class="p.stock_qty < 5 ? 'text-red-600 font-semibold' : 'text-gray-700'" x-text="p.stock_qty"></span>
                            </td>
                            <td class="px-6 py-4">
                                <span :class="p.status === 'ACTIVE' ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500'"
                                      class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                                      x-text="p.status === 'ACTIVE' ? 'Actif' : 'Brouillon'"></span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <button @click="openModal(p)" class="text-gray-400 hover:text-orange-500 transition-colors p-1" title="Modifier">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    <button @click="deleteProduct(p.id)" class="text-gray-400 hover:text-red-500 transition-colors p-1" title="Supprimer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="filtered.length === 0">
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400 text-sm">Aucun produit trouvé</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Produit --}}
    <div x-show="modalOpen" class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4" @click.self="modalOpen = false">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-gray-900" x-text="editId ? 'Modifier le produit' : 'Nouveau produit'"></h2>
                <button @click="modalOpen = false" class="text-gray-400 hover:text-gray-600 p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form @submit.prevent="saveProduct" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Titre *</label>
                        <input x-model="form.title" type="text" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Prix (FCFA) *</label>
                        <input x-model="form.price" type="number" min="0" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Prix barré</label>
                        <input x-model="form.compare_at" type="number" min="0" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">SKU</label>
                        <input x-model="form.sku" type="text" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Stock</label>
                        <input x-model="form.stock_qty" type="number" min="0" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Statut</label>
                        <select x-model="form.status" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                            <option value="DRAFT">Brouillon</option>
                            <option value="ACTIVE">Actif</option>
                        </select>
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Description</label>
                        <textarea x-model="form.description" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 resize-none"></textarea>
                    </div>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="modalOpen = false" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">Annuler</button>
                    <button type="submit" class="px-5 py-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm rounded-lg transition-colors" :disabled="saving" x-text="saving ? 'Enregistrement…' : 'Enregistrer'"></button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function productsPage() {
    return {
        products: [], search: '', filterStatus: '',
        modalOpen: false, editId: null, saving: false,
        form: { title: '', price: 0, compare_at: '', sku: '', stock_qty: 0, status: 'DRAFT', description: '' },

        get filtered() {
            return this.products.filter(p => {
                const matchSearch = !this.search || p.title.toLowerCase().includes(this.search.toLowerCase());
                const matchStatus = !this.filterStatus || p.status === this.filterStatus;
                return matchSearch && matchStatus;
            });
        },

        async load() {
            const res = await this.api('GET', '/api/admin/products');
            const data = await res.json();
            this.products = data.products ?? [];
        },

        openModal(p = null) {
            this.editId = p?.id ?? null;
            this.form = p
                ? { title: p.title, price: p.price, compare_at: p.compare_at ?? '', sku: p.sku ?? '', stock_qty: p.stock_qty, status: p.status, description: p.description ?? '' }
                : { title: '', price: 0, compare_at: '', sku: '', stock_qty: 0, status: 'DRAFT', description: '' };
            this.modalOpen = true;
        },

        async saveProduct() {
            this.saving = true;
            const body = { ...this.form, price: parseInt(this.form.price), stock_qty: parseInt(this.form.stock_qty) };
            if (body.compare_at !== '') body.compare_at = parseInt(body.compare_at); else delete body.compare_at;
            if (!body.sku) delete body.sku;

            const url = this.editId ? `/api/admin/products/${this.editId}` : '/api/admin/products';
            const method = this.editId ? 'PATCH' : 'POST';

            await this.api(method, url, body);
            this.modalOpen = false;
            this.saving = false;
            await this.load();
        },

        async deleteProduct(id) {
            if (!confirm('Supprimer ce produit ?')) return;
            await this.api('DELETE', `/api/admin/products/${id}`);
            this.products = this.products.filter(p => p.id !== id);
        },

        api(method, url, body = null) {
            const opts = {
                method,
                headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'Authorization': `Bearer ${localStorage.getItem('admin_token') ?? ''}` }
            };
            if (body) opts.body = JSON.stringify(body);
            return fetch(url, opts);
        },

        init() { this.load(); }
    }
}
</script>
@endsection
