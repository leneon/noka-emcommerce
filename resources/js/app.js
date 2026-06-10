import './bootstrap';

/**
 * app.js — Back office (chargé dans les Blade admin)
 * Alpine.js est chargé via CDN dans layouts/admin.blade.php
 * Ce fichier sert à initialiser les helpers globaux si nécessaire.
 */

// Axios CSRF automatique pour les requêtes admin
import axios from 'axios';
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Token Sanctum dans le localStorage pour les appels API admin
document.addEventListener('DOMContentLoaded', () => {
    // Synchronise le token Sanctum depuis la session Laravel si disponible
    const metaToken = document.querySelector('meta[name="sanctum-token"]');
    if (metaToken && metaToken.content) {
        localStorage.setItem('admin_token', metaToken.content);
    }
});
