/*
 * Kompres foto di browser sebelum diunggah.
 * Foto HP sering 5–15 MB; di sini diperkecil (sisi terpanjang maks. 2000 px, JPEG) sampai
 * di bawah batas (bawaan 4 MB), jadi unggahan cepat dan tidak ditolak server.
 * Server tetap mengompres lagi, jadi bila browser lama gagal, file asli tetap diproses.
 */
const BISA = typeof window !== 'undefined' && 'createImageBitmap' in window && 'DataTransfer' in window;

function muatGambar(file) {
    return createImageBitmap(file, { imageOrientation: 'from-image' }).catch(() => createImageBitmap(file));
}

export async function kompresGambar(file, { maxSisi = 2000, batas = 4 * 1024 * 1024, ambang = 1024 * 1024 } = {}) {
    if (!BISA || !file || !/^image\/(jpeg|png|webp)$/.test(file.type) || file.size <= ambang) return file;
    try {
        const bmp = await muatGambar(file);
        let skala = Math.min(1, maxSisi / Math.max(bmp.width, bmp.height));
        let kualitas = 0.85;
        let blob = null;
        for (let i = 0; i < 6; i++) {
            const canvas = document.createElement('canvas');
            canvas.width = Math.round(bmp.width * skala);
            canvas.height = Math.round(bmp.height * skala);
            const ctx = canvas.getContext('2d');
            ctx.fillStyle = '#fff'; // PNG transparan jadi latar putih saat diubah ke JPEG
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            ctx.drawImage(bmp, 0, 0, canvas.width, canvas.height);
            blob = await new Promise((r) => canvas.toBlob(r, 'image/jpeg', kualitas));
            if (blob && blob.size <= batas) break;
            kualitas = Math.max(0.5, kualitas - 0.1);
            skala *= 0.85;
        }
        bmp.close?.();
        if (!blob || blob.size >= file.size) return file;
        const nama = file.name.replace(/\.(png|webp|jpe?g)$/i, '') + '.jpg';
        return new File([blob], nama, { type: 'image/jpeg', lastModified: Date.now() });
    } catch (e) {
        return file;
    }
}

/* Untuk <input type="file"> biasa di formulir (panel admin, perbaikan berkas):
   file diganti versi terkompres, dan formulir menunggu sampai kompres selesai. */
export function pasangKompresOtomatis() {
    if (!BISA) return;
    const proses = new Set();

    document.addEventListener('change', async (e) => {
        const input = e.target;
        if (!(input instanceof HTMLInputElement) || input.type !== 'file' || input.dataset.kompres === 'tidak' || input.closest('[data-kompres="tidak"]')) return;
        if (input.dataset.kompresSelesai === '1') { delete input.dataset.kompresSelesai; return; }
        const files = [...(input.files || [])];
        if (!files.some((f) => f.type.startsWith('image/') && f.size > 1024 * 1024)) return;

        const tugas = (async () => {
            const hasil = await Promise.all(files.map((f) => kompresGambar(f)));
            const dt = new DataTransfer();
            hasil.forEach((f) => dt.items.add(f));
            input.files = dt.files;
            input.dataset.kompresSelesai = '1';
            input.dispatchEvent(new Event('change', { bubbles: true })); // perbarui pratinjau & nama file
        })();
        proses.add(tugas);
        tugas.finally(() => proses.delete(tugas));
    }, true);

    document.addEventListener('submit', async (e) => {
        if (!proses.size) return;
        e.preventDefault();
        const form = e.target;
        const tombol = e.submitter;
        await Promise.allSettled([...proses]);
        tombol && tombol.name ? form.requestSubmit(tombol) : form.requestSubmit();
    }, true);
}
