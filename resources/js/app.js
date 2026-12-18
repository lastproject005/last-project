import './bootstrap';
import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import intersect from '@alpinejs/intersect';
import { kompresGambar, pasangKompresOtomatis } from './lib/kompres-gambar';
import './animasi';
import './lonceng';

Alpine.plugin(collapse);
Alpine.plugin(intersect);

/* Salin teks; navigator.clipboard hanya ada di HTTPS/localhost, jadi sediakan cadangan. */
function salin(teks) {
    if (navigator.clipboard) return navigator.clipboard.writeText(teks);
    const el = Object.assign(document.createElement('textarea'), { value: teks });
    el.style.position = 'fixed';
    document.body.append(el);
    el.select();
    const ok = document.execCommand('copy');
    el.remove();
    return ok ? Promise.resolve() : Promise.reject(new Error('Gagal menyalin'));
}

/* ---------- Carousel geser (testimoni, video) ---------- */
Alpine.data('carousel', () => ({
    atStart: true,
    atEnd: false,
    init() {
        this.update();
        this.$refs.track.addEventListener('scroll', () => this.update(), { passive: true });
        window.addEventListener('resize', () => this.update());
    },
    update() {
        const t = this.$refs.track;
        this.atStart = t.scrollLeft <= 4;
        this.atEnd = t.scrollLeft + t.clientWidth >= t.scrollWidth - 4;
    },
    step(dir) {
        const t = this.$refs.track;
        const card = t.querySelector('[data-slide]');
        const w = card ? card.getBoundingClientRect().width + 20 : t.clientWidth;
        t.scrollBy({ left: dir * w, behavior: 'smooth' });
    },
}));

/* ---------- Lightbox galeri (FR-G03) ---------- */
Alpine.data('lightbox', (items = []) => ({
    items,
    open: false,
    index: 0,
    touchX: null,
    get current() { return this.items[this.index] || {}; },
    show(i) { this.index = i; this.open = true; document.body.classList.add('overflow-hidden'); },
    close() { this.open = false; document.body.classList.remove('overflow-hidden'); },
    next() { this.index = (this.index + 1) % this.items.length; },
    prev() { this.index = (this.index - 1 + this.items.length) % this.items.length; },
    onKey(e) {
        if (!this.open) return;
        if (e.key === 'Escape') this.close();
        if (e.key === 'ArrowRight') this.next();
        if (e.key === 'ArrowLeft') this.prev();
    },
    touchStart(e) { this.touchX = e.changedTouches[0].clientX; },
    touchEnd(e) {
        if (this.touchX === null) return;
        const dx = e.changedTouches[0].clientX - this.touchX;
        if (Math.abs(dx) > 50) (dx < 0 ? this.next() : this.prev());
        this.touchX = null;
    },
}));

/* ---------- Modal video testimoni ---------- */
Alpine.store('video', {
    open: false,
    item: {},
    show(item) { this.item = item; this.open = true; document.body.classList.add('overflow-hidden'); },
    close() { this.open = false; this.item = {}; document.body.classList.remove('overflow-hidden'); },
});

/* ---------- Kuis rekomendasi paket (FR-P01) ---------- */
Alpine.data('kuisPaket', () => ({
    pilihan: 'smp',
    map: {
        belum_sd: { kode: 'A', nama: 'Paket A (Setara SD)', anchor: '#paket-a' },
        sd: { kode: 'B', nama: 'Paket B (Setara SMP)', anchor: '#paket-b' },
        smp: { kode: 'C', nama: 'Paket C (Setara SMA)', anchor: '#paket-c' },
    },
    get hasil() { return this.map[this.pilihan]; },
}));

/* ---------- Navigasi bagian formulir: sorot bagian aktif saat menggulir (FR-F03) ---------- */
Alpine.data('formSpy', () => ({
    active: null,
    drawer: false,
    init() {
        const sections = document.querySelectorAll('[data-form-section]');
        if (!sections.length) return;
        this.active = sections[0].id;
        const io = new IntersectionObserver((entries) => {
            entries.forEach((en) => { if (en.isIntersecting) this.active = en.target.id; });
        }, { rootMargin: '-35% 0px -60% 0px' });
        sections.forEach((s) => io.observe(s));
    },
    go(id) {
        this.drawer = false;
        document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    },
}));

/* ---------- Peringatan usia pada tanggal mulai belajar (PRD 14) ---------- */
Alpine.data('usiaPendaftar', (cfg) => ({
    usia: null,
    init() { this.hitung(document.querySelector('[name="birth_date"]')?.value); },
    hitung(tgl) {
        const lahir = /^\d{4}-\d{2}-\d{2}$/.test(tgl || '') ? tgl.split('-').map(Number) : null;
        if (!lahir || lahir[0] < 1900) { this.usia = null; return; }
        const mulai = cfg.mulai.split('-').map(Number);
        const belumUlangTahun = mulai[1] < lahir[1] || (mulai[1] === lahir[1] && mulai[2] < lahir[2]);
        this.usia = mulai[0] - lahir[0] - (belumUlangTahun ? 1 : 0);
    },
    get berbayar() { return this.usia !== null && this.usia >= cfg.gratis; },
    get terlaluMuda() { return this.usia !== null && this.usia < cfg.minimal; },
}));

/* ---------- Unggah dokumen AJAX (FR-U01–U04) ---------- */
Alpine.data('uploader', (cfg) => ({
    docs: cfg.docs,            // { akta: {name,size,url,uploaded}, ... }
    required: cfg.required,    // ['akta','kk','foto']
    uploadUrl: cfg.uploadUrl,  // template ...dokumen/__JENIS__
    progress: {},
    errors: {},
    dragging: null,
    get count() { return this.required.filter((k) => this.docs[k]?.uploaded).length; },
    get complete() { return this.count === this.required.length; },
    pick(jenis, camera = false) {
        const ref = this.$refs[(camera ? 'cam_' : 'file_') + jenis];
        ref && ref.click();
    },
    onChange(jenis, e) {
        const f = e.target.files[0];
        if (f) this.upload(jenis, f);
        e.target.value = '';
    },
    onDrop(jenis, e) {
        this.dragging = null;
        const f = e.dataTransfer.files[0];
        if (f) this.upload(jenis, f);
    },
    async upload(jenis, file) {
        this.errors[jenis] = null;
        const okType = ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'].includes(file.type);
        if (!okType) { this.errors[jenis] = 'Format harus JPG, PNG, atau PDF.'; return; }
        if (file.type === 'application/pdf') {
            if (file.size > 4 * 1024 * 1024) { this.errors[jenis] = 'Ukuran PDF maksimal 4 MB. Foto (JPG/PNG) boleh lebih besar karena dikecilkan otomatis.'; return; }
        } else {
            this.progress[jenis] = 1; // tampilkan proses selama foto dikecilkan
            file = await kompresGambar(file);
            if (file.size > 20 * 1024 * 1024) { this.progress[jenis] = null; this.errors[jenis] = 'Foto terlalu besar (maks. 20 MB).'; return; }
        }
        const fd = new FormData();
        fd.append('file', file);
        this.progress[jenis] = 1;
        window.axios.post(this.uploadUrl.replace('__JENIS__', jenis), fd, {
            onUploadProgress: (p) => { this.progress[jenis] = Math.max(1, Math.round((p.loaded / (p.total || 1)) * 100)); },
        }).then((r) => {
            this.docs[jenis] = r.data.document;
            this.progress[jenis] = null;
        }).catch((err) => {
            this.progress[jenis] = null;
            this.errors[jenis] = err.response?.data?.errors?.file?.[0] || err.response?.data?.message || 'Gagal mengunggah. Coba lagi.';
        });
    },
    remove(jenis) {
        if (!confirm('Hapus dokumen ini?')) return;
        window.axios.delete(this.uploadUrl.replace('__JENIS__', jenis)).then(() => {
            this.docs[jenis] = { uploaded: false };
        }).catch(() => { this.errors[jenis] = 'Dokumen gagal dihapus. Periksa koneksi lalu coba lagi.'; });
    },
}));

/* ---------- Bagikan artikel (FR-B04) ---------- */
Alpine.data('share', (title, url) => ({
    copied: false,
    menu: false,
    async go() {
        if (navigator.share) {
            try { await navigator.share({ title, url }); } catch (e) { /* dibatalkan */ }
            return;
        }
        this.menu = !this.menu;
    },
    copy() {
        salin(url).then(() => { this.copied = true; setTimeout(() => (this.copied = false), 2000); });
    },
}));

/* ---------- Salin teks (nomor pendaftaran) ---------- */
Alpine.data('copyText', (text) => ({
    copied: false,
    copy() { salin(text).then(() => { this.copied = true; setTimeout(() => (this.copied = false), 2000); }); },
}));

/* ---------- Format ribuan untuk input rupiah ---------- */
Alpine.data('rupiah', (initial = '') => ({
    display: initial ? Number(String(initial).replace(/\D/g, '')).toLocaleString('id-ID') : '',
    raw: initial ? String(initial).replace(/\D/g, '') : '',
    format(e) {
        this.raw = e.target.value.replace(/\D/g, '');
        this.display = this.raw ? Number(this.raw).toLocaleString('id-ID') : '';
    },
}));

window.Alpine = Alpine;

/* Mulai setelah semua modul dijalankan: hasil build mengeksekusi app.js lebih dulu daripada
   admin.js, sehingga komponen panel admin belum terdaftar bila Alpine dimulai di sini. */
document.addEventListener('DOMContentLoaded', () => Alpine.start());
pasangKompresOtomatis();

/* Gulir ke error pertama setelah validasi server (FR-F07) */
document.addEventListener('DOMContentLoaded', () => {
    const err = document.querySelector('[data-has-error]');
    if (err) {
        err.scrollIntoView({ behavior: 'smooth', block: 'center' });
        const input = err.querySelector('input,select,textarea');
        input && setTimeout(() => input.focus({ preventScroll: true }), 400);
    }
});
