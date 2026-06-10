@extends('layouts.admin')
@section('title', 'Utilisateurs')
@section('content')
<div class="px-5 py-6 lg:px-10 lg:py-8 space-y-6" x-data="usersPage()">
    <div class="flex items-center justify-between">
        <div><h1 class="text-2xl font-bold text-gray-900">Utilisateurs</h1></div>
        <button @click="openModal()" class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouvel utilisateur
        </button>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Nom</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Email</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Rôle</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Statut</th>
                        <th class="text-left px-6 py-3 font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="u in users" :key="u.id">
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4"><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 font-bold text-sm" x-text="u.full_name.charAt(0).toUpperCase()"></div><span class="font-medium text-gray-900" x-text="u.full_name"></span></div></td>
                            <td class="px-6 py-4 text-gray-500" x-text="u.email"></td>
                            <td class="px-6 py-4"><span class="bg-blue-50 text-blue-700 px-2.5 py-0.5 rounded-full text-xs font-medium" x-text="u.role?.name ?? '—'"></span></td>
                            <td class="px-6 py-4">
                                <span :class="u.worker_status === 'ACTIVE' ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500'" class="px-2.5 py-0.5 rounded-full text-xs font-medium" x-text="u.worker_status"></span>
                            </td>
                            <td class="px-6 py-4"><button @click="openModal(u)" class="text-orange-500 hover:text-orange-600 text-xs font-semibold">Modifier</button></td>
                        </tr>
                    </template>
                    <tr x-show="users.length === 0"><td colspan="5" class="px-6 py-12 text-center text-gray-400 text-sm">Aucun utilisateur</td></tr>
                </tbody>
            </table>
        </div>
    </div>
    <div x-show="modalOpen" class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4" @click.self="modalOpen = false">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 space-y-4">
            <div class="flex items-center justify-between"><h2 class="text-lg font-bold text-gray-900" x-text="editId ? 'Modifier' : 'Nouvel utilisateur'"></h2><button @click="modalOpen=false" class="text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button></div>
            <form @submit.prevent="save" class="space-y-4">
                <div><label class="block text-xs font-semibold text-gray-600 mb-1">Nom complet *</label><input x-model="form.full_name" type="text" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"></div>
                <div><label class="block text-xs font-semibold text-gray-600 mb-1">Email *</label><input x-model="form.email" type="email" :required="!editId" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"></div>
                <div x-show="!editId"><label class="block text-xs font-semibold text-gray-600 mb-1">Mot de passe *</label><input x-model="form.password" type="password" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"></div>
                <div><label class="block text-xs font-semibold text-gray-600 mb-1">Rôle</label><select x-model="form.role_id" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"><option value="">— Aucun —</option><template x-for="r in roles" :key="r.id"><option :value="r.id" x-text="r.name"></option></template></select></div>
                <div><label class="block text-xs font-semibold text-gray-600 mb-1">Statut</label><select x-model="form.worker_status" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"><option value="ACTIVE">ACTIVE</option><option value="PAUSE">PAUSE</option><option value="INACTIVE">INACTIVE</option><option value="TIME_OFF">TIME_OFF</option></select></div>
                <div class="flex justify-end gap-3 pt-2"><button type="button" @click="modalOpen=false" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">Annuler</button><button type="submit" class="px-5 py-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold text-sm rounded-lg" x-text="editId ? 'Sauvegarder' : 'Créer'"></button></div>
            </form>
        </div>
    </div>
</div>
<script>
function usersPage() {
    return {
        users: [], roles: [], modalOpen: false, editId: null,
        form: { full_name: '', email: '', password: '', role_id: '', worker_status: 'ACTIVE' },
        async load() {
            const [ur, rr] = await Promise.all([this.api('GET','/api/admin/users'), this.api('GET','/api/admin/roles')]);
            this.users = (await ur.json()).users ?? [];
            this.roles = (await rr.json()).roles ?? [];
        },
        openModal(u = null) {
            this.editId = u?.id ?? null;
            this.form = u ? { full_name: u.full_name, email: u.email, password: '', role_id: u.role_id ?? '', worker_status: u.worker_status } : { full_name: '', email: '', password: '', role_id: '', worker_status: 'ACTIVE' };
            this.modalOpen = true;
        },
        async save() {
            const body = { ...this.form };
            if (!body.password) delete body.password;
            if (!body.role_id) body.role_id = null;
            const url = this.editId ? `/api/admin/users/${this.editId}` : '/api/admin/users';
            await this.api(this.editId ? 'PATCH' : 'POST', url, body);
            this.modalOpen = false;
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
