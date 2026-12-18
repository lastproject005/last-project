import editorFoto from './editor-foto';
/* Komponen Alpine khusus panel admin. Didaftarkan sebelum Alpine.start(). */
document.addEventListener('alpine:init', () => {
    const Alpine = window.Alpine;

    /* Urutan seret-lepas (FR-A11) */
    Alpine.data('sortable', (url) => ({
        dragId: null,
        saving: false,
        saved: false,
        start(e, id) { this.dragId = id; e.dataTransfer.effectAllowed = 'move'; },
        over(e) { e.preventDefault(); },
        drop(e, id) {
            e.preventDefault();
            if (this.dragId === null || this.dragId === id) return;
            const list = this.$refs.list;
            const from = list.querySelector(`[data-id="${this.dragId}"]`);
            const to = list.querySelector(`[data-id="${id}"]`);
            const items = [...list.children];
            if (items.indexOf(from) < items.indexOf(to)) to.after(from); else to.before(from);
            this.dragId = null;
            this.persist();
        },
        geser(id, arah) {
            const el = this.$refs.list.querySelector(`[data-id="${id}"]`);
            const lain = arah < 0 ? el.previousElementSibling : el.nextElementSibling;
            if (!lain) return;
            if (arah < 0) lain.before(el); else lain.after(el);
            this.persist();
        },
        persist() {
            const ids = [...this.$refs.list.children].map((el) => el.dataset.id);
            this.saving = true;
            window.axios.post(url, { ids }).then(() => {
                this.saving = false; this.saved = true; setTimeout(() => (this.saved = false), 1800);
                this.$refs.list.querySelectorAll('[data-order]').forEach((el, i) => (el.textContent = String(i + 1).padStart(2, '0')));
            }).catch(() => { this.saving = false; alert('Urutan gagal disimpan. Muat ulang halaman lalu coba lagi.'); });
        },
    }));

    /* Editor foto: crop, putar, hapus latar otomatis (Talent & Banner) */
    Alpine.data('editorFoto', editorFoto);

    /* Pratinjau gambar sebelum unggah */
    Alpine.data('imagePreview', (initial = null) => ({
        src: initial,
        pick(e) {
            const f = e.target.files[0];
            if (f && f.type.startsWith('image/')) this.src = URL.createObjectURL(f);
        },
    }));

    /* Pilih banyak baris untuk pengumuman massal (FR-A05) */
    Alpine.data('bulkSelect', () => ({
        selected: [],
        toggleAll(e, ids) { this.selected = e.target.checked ? ids : []; },
    }));
});
