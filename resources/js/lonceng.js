/*
 * Lonceng notifikasi situs.
 * - Menampilkan pengumuman terbaru + jumlah yang belum dibaca.
 * - Pop-up saat ada pengumuman baru (dicek tiap 2 menit selama halaman terbuka).
 * - Mengaktifkan notifikasi push perangkat (Service Worker + Web Push, isi terenkripsi ujung-ke-ujung).
 */
import Alpine from 'alpinejs';

const KUNCI_DIBACA = 'spmb_notif_dibaca';
const KUNCI_POPUP = 'spmb_notif_popup';

function keUint8(base64) {
    const pad = '='.repeat((4 - (base64.length % 4)) % 4);
    const raw = atob((base64 + pad).replace(/-/g, '+').replace(/_/g, '/'));
    return Uint8Array.from([...raw].map((c) => c.charCodeAt(0)));
}

const pushDidukung = () => 'serviceWorker' in navigator && 'PushManager' in window && 'Notification' in window;

Alpine.data('lonceng', (cfg) => ({
    cfg,
    items: [],
    vapid: null,
    terbuka: false,
    dibaca: Number(localStorage.getItem(KUNCI_DIBACA) || 0),
    status: 'memuat',
    sibuk: false,
    galat: '',
    toast: null,
    reg: null,

    get belumDibaca() { return this.items.filter((p) => p.id > this.dibaca).length; },

    async init() {
        await this.muat(true);
        setInterval(() => document.visibilityState === 'visible' && this.muat(false), 120000);
        this.siapkanPush();
    },

    async muat(pertama) {
        try {
            const { data } = await window.axios.get(this.cfg.data);
            this.items = data.items || [];
            this.vapid = data.vapid;
            const terbaru = this.items[0];
            const sudahPopup = Number(localStorage.getItem(KUNCI_POPUP) || 0);
            if (terbaru && terbaru.id > sudahPopup && terbaru.id > this.dibaca) {
                localStorage.setItem(KUNCI_POPUP, terbaru.id);
                setTimeout(() => { this.toast = terbaru; setTimeout(() => { if (this.toast?.id === terbaru.id) this.toast = null; }, 12000); }, pertama ? 1800 : 0);
            }
        } catch (e) { /* jaringan putus: abaikan */ }
    },

    async siapkanPush() {
        if (!window.isSecureContext) { this.status = 'tidak-https'; return; }
        if (!pushDidukung()) { this.status = 'tidak-didukung'; return; }
        try {
            this.reg = await navigator.serviceWorker.register('/sw.js', { scope: '/' });
        } catch (e) { this.status = 'tidak-didukung'; return; }
        if (!this.vapid) { this.status = 'tidak-siap'; return; }
        if (Notification.permission === 'denied') { this.status = 'ditolak'; return; }
        const sub = await this.reg.pushManager.getSubscription();
        this.status = sub && Notification.permission === 'granted' ? 'aktif' : 'belum';
        // Perbarui data langganan di server (mis. setelah database dipindah).
        if (sub && this.status === 'aktif') window.axios.post(this.cfg.langganan, sub.toJSON()).catch(() => {});
    },

    async aktifkan() {
        this.galat = '';
        if (this.status !== 'belum' || this.sibuk) return;
        this.sibuk = true;
        try {
            const izin = await Notification.requestPermission();
            if (izin !== 'granted') { this.status = izin === 'denied' ? 'ditolak' : 'belum'; return; }
            const reg = this.reg || await navigator.serviceWorker.ready;
            const sub = await reg.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: keUint8(this.vapid) });
            await window.axios.post(this.cfg.langganan, sub.toJSON());
            this.status = 'aktif';
            reg.showNotification('Notifikasi aktif ✓', { body: 'Anda akan menerima pengumuman kegiatan & libur PKBM MESRA di perangkat ini.', icon: '/images/favicon.png', tag: 'aktif' });
        } catch (e) {
            this.galat = 'Gagal mengaktifkan notifikasi. Pastikan internet tersambung, lalu coba lagi.';
        } finally { this.sibuk = false; }
    },

    async matikan() {
        const sub = await this.reg?.pushManager.getSubscription();
        if (sub) {
            await window.axios.post(this.cfg.berhenti, { endpoint: sub.endpoint }).catch(() => {});
            await sub.unsubscribe();
        }
        this.status = 'belum';
    },

    bukaTutup() {
        this.terbuka = !this.terbuka;
        if (this.terbuka) this.tandaiDibaca();
    },

    tandaiDibaca() {
        const max = this.items[0]?.id || 0;
        // Titik merah tetap terlihat selama dropdown terbuka, lalu dianggap dibaca.
        localStorage.setItem(KUNCI_DIBACA, max);
        setTimeout(() => { this.dibaca = max; }, 1500);
    },

    warna(kode) {
        return { kegiatan: 'bg-primary-100 text-primary', libur: 'bg-accent-100 text-[#8A6100]', info: 'bg-success-100 text-success-dark', penting: 'bg-danger-50 text-danger' }[kode] || 'bg-primary-100 text-primary';
    },
}));
