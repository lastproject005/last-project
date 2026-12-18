/* Editor foto di panel admin: potong (crop), putar, dan hapus latar otomatis.
   Semua diproses di browser (tidak ada foto yang dikirim ke layanan luar).
   Cropper.js dan MediaPipe baru dimuat saat editor dibuka agar halaman lain tetap ringan. */

let segmenterJanji = null;

/* Model pemisah orang (MediaPipe selfie multiclass), file wasm & model disajikan dari /vendor/mediapipe. */
function muatSegmenter(dasar) {
    if (!segmenterJanji) {
        segmenterJanji = (async () => {
            const { FilesetResolver, ImageSegmenter } = await import('@mediapipe/tasks-vision');
            const fileset = await FilesetResolver.forVisionTasks(dasar);
            return ImageSegmenter.createFromOptions(fileset, {
                baseOptions: { modelAssetPath: `${dasar}/selfie_multiclass_256x256.tflite`, delegate: 'CPU' },
                runningMode: 'IMAGE',
                outputCategoryMask: false,
                outputConfidenceMasks: true,
            });
        })().catch((e) => { segmenterJanji = null; throw e; });
    }
    return segmenterJanji;
}

function muatGambar(src) {
    return new Promise((ok, gagal) => {
        const img = new Image();
        img.crossOrigin = 'anonymous';
        img.onload = () => ok(img);
        img.onerror = () => gagal(new Error('Gambar tidak bisa dibuka.'));
        img.src = src;
    });
}

const kanvas = (w, h) => Object.assign(document.createElement('canvas'), { width: w, height: h });

/* Hapus latar: hasilnya PNG transparan, dipangkas rapat ke badan orang. */
export async function hapusLatar(src, dasar, kehalusan = 0.5) {
    const segmenter = await muatSegmenter(dasar);
    const img = await muatGambar(src);
    const skala = Math.min(1, 1600 / Math.max(img.naturalWidth, img.naturalHeight));
    const w = Math.round(img.naturalWidth * skala);
    const h = Math.round(img.naturalHeight * skala);

    // Model bekerja pada gambar persegi: beri bingkai agar proporsi tubuh tidak gepeng.
    const s = Math.max(w, h);
    const ox = (s - w) / 2;
    const oy = (s - h) / 2;
    const persegi = kanvas(s, s);
    const cp = persegi.getContext('2d');
    cp.fillStyle = '#808080';
    cp.fillRect(0, 0, s, s);
    cp.drawImage(img, ox, oy, w, h);

    const hasil = segmenter.segment(persegi);
    const masker = hasil.confidenceMasks[0]; // kelas 0 = latar
    const mw = masker.width;
    const mh = masker.height;
    const data = masker.getAsFloat32Array();
    const km = kanvas(mw, mh);
    const ckm = km.getContext('2d');
    const id = ckm.createImageData(mw, mh);
    const bawah = 0.5 - kehalusan * 0.35;
    const atas = 0.5 + kehalusan * 0.35;
    for (let i = 0; i < data.length; i++) {
        let a = (1 - data[i] - bawah) / (atas - bawah);
        a = a < 0 ? 0 : a > 1 ? 1 : a;
        a = a * a * (3 - 2 * a); // smoothstep: tepi lembut
        id.data[i * 4 + 3] = Math.round(a * 255);
    }
    ckm.putImageData(id, 0, 0);
    hasil.close?.();

    // Masker diperbesar ke ukuran asli (tepi otomatis halus), lalu dipakai memotong foto.
    const out = kanvas(w, h);
    const co = out.getContext('2d');
    co.imageSmoothingQuality = 'high';
    co.drawImage(img, 0, 0, w, h);
    co.globalCompositeOperation = 'destination-in';
    co.drawImage(km, -ox, -oy, s, s);
    co.globalCompositeOperation = 'source-over';

    // Pangkas area kosong di sekeliling orang.
    const px = co.getImageData(0, 0, w, h).data;
    let x0 = w, y0 = h, x1 = -1, y1 = -1;
    for (let y = 0; y < h; y++) {
        for (let x = 0; x < w; x++) {
            if (px[(y * w + x) * 4 + 3] > 24) {
                if (x < x0) x0 = x;
                if (x > x1) x1 = x;
                if (y < y0) y0 = y;
                if (y > y1) y1 = y;
            }
        }
    }
    if (x1 < 0) throw new Error('Orang pada foto tidak terdeteksi. Coba foto lain yang badannya terlihat jelas.');
    const m = Math.round(Math.max(w, h) * 0.01);
    x0 = Math.max(0, x0 - m); y0 = Math.max(0, y0 - m);
    x1 = Math.min(w - 1, x1 + m); y1 = Math.min(h - 1, y1 + m);
    const pangkas = kanvas(x1 - x0 + 1, y1 - y0 + 1);
    pangkas.getContext('2d').drawImage(out, -x0, -y0);
    const blob = await new Promise((ok) => pangkas.toBlob(ok, 'image/png'));
    return URL.createObjectURL(blob);
}

export default function editorFoto(cfg) {
    return {
        src: cfg.src,
        asli: cfg.src,      // foto sebelum dihapus latarnya
        buka: false,
        sibuk: false,
        pesan: '',
        galat: '',
        siap: false,
        latarDihapus: false,
        kehalusan: 50,
        rasio: cfg.rasio ?? NaN,
        hapusLatarAktif: !!cfg.hapusLatar,
        cropper: null,
        rasioPilihan: cfg.hapusLatar
            ? [['Bebas', NaN], ['3:4', 3 / 4], ['1:1', 1], ['2:3', 2 / 3]]
            : [['Bebas', NaN], ['16:9', 16 / 9], ['21:9', 21 / 9], ['4:3', 4 / 3]],

        pilih(e) {
            const f = e.target.files[0];
            e.target.value = '';
            if (!f) return;
            if (!/^image\/(png|jpe?g|webp)$/.test(f.type)) { this.galat = 'Format harus JPG, PNG, atau WebP.'; return; }
            this.galat = '';
            this.asli = URL.createObjectURL(f);
            this.latarDihapus = false;
            this.mulai(this.asli);
        },
        editSekarang() {
            this.asli = this.src;
            this.latarDihapus = false;
            this.mulai(this.src);
        },
        async mulai(src) {
            this.buka = true;
            this.galat = '';
            document.body.classList.add('overflow-hidden');
            this.sibuk = true;
            this.pesan = 'Menyiapkan editor…';
            const [{ default: Cropper }] = await Promise.all([import('cropperjs'), import('cropperjs/dist/cropper.css')]);
            this.sibuk = false;
            await this.$nextTick();
            const el = this.$refs.kanvas;
            this.cropper?.destroy();
            el.src = src;
            this.cropper = new Cropper(el, {
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 1,
                aspectRatio: this.rasio,
                background: true,
                responsive: true,
                checkOrientation: true,
            });
        },
        aturRasio(r) {
            this.rasio = r;
            this.cropper?.setAspectRatio(r);
        },
        putar(d) { this.cropper?.rotate(d); },
        balik() {
            const c = this.cropper;
            if (c) c.scaleX(-(c.getData().scaleX || 1));
        },
        ulang() { this.cropper?.reset(); },
        async hapusLatar() {
            this.sibuk = true;
            this.galat = '';
            this.pesan = 'Memuat AI penghapus latar… (pertama kali agak lama, ±30 MB)';
            try {
                const t = setTimeout(() => { this.pesan = 'Memisahkan orang dari latar…'; }, 1500);
                const url = await hapusLatar(this.asli, cfg.model, this.kehalusan / 100);
                clearTimeout(t);
                this.latarDihapus = true;
                this.cropper.replace(url);
            } catch (e) {
                this.galat = e.message || 'Latar gagal dihapus.';
            }
            this.sibuk = false;
        },
        async kembalikanLatar() {
            this.latarDihapus = false;
            this.cropper.replace(this.asli);
        },
        async pakai() {
            if (!this.cropper) return;
            this.sibuk = true;
            this.pesan = 'Menyimpan hasil edit…';
            const png = this.latarDihapus || this.hapusLatarAktif;
            const c = this.cropper.getCroppedCanvas({ maxWidth: 1800, maxHeight: 1800, imageSmoothingQuality: 'high' });
            const blob = await new Promise((ok) => c.toBlob(ok, png ? 'image/png' : 'image/jpeg', 0.92));
            const file = new File([blob], `foto-edit.${png ? 'png' : 'jpg'}`, { type: blob.type });
            const dt = new DataTransfer();
            dt.items.add(file);
            this.$refs.hasil.files = dt.files;
            this.src = URL.createObjectURL(blob);
            this.siap = true;
            this.sibuk = false;
            this.tutup();
        },
        tutup() {
            this.buka = false;
            document.body.classList.remove('overflow-hidden');
        },
    };
}
