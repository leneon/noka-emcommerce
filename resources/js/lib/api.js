const BASE = '/api/public';

export const api = {
    async get(path) {
        const res = await fetch(BASE + path, { headers: { Accept: 'application/json' } });
        if (!res.ok) throw new Error(`API Error ${res.status}`);
        return res.json();
    },
    async post(path, body) {
        const res = await fetch(BASE + path, {
            method: 'POST',
            headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-XSRF-TOKEN': getCookie('XSRF-TOKEN') },
            body: JSON.stringify(body),
        });
        return res.json();
    },
};

function getCookie(name) {
    const match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
    return match ? decodeURIComponent(match[2]) : '';
}
