/*
 * Animasi situs: muncul saat digulir, efek riak saat diklik, bilah progres gulir,
 * tombol kembali ke atas, dan efek miring kartu saat kursor lewat.
 * Semua dimatikan otomatis bila pengguna memilih "kurangi gerakan" di perangkatnya.
 */
const kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* ---------- Efek riak (ripple) saat tombol/tautan diklik: berlaku di seluruh situs & admin ---------- */
document.addEventListener('pointerdown', (e) => {
    if (kurangiGerak) return;
    const el = e.target.closest('.btn, button, .pill, [data-riak]');
    if (!el || el.disabled || el.closest('[data-riak="tidak"]')) return;
    const r = el.getBoundingClientRect();
    const d = Math.max(r.width, r.height) * 2.2;
    const riak = document.createElement('span');
    riak.className = 'riak';
    riak.style.cssText = `width:${d}px;height:${d}px;left:${e.clientX - r.left - d / 2}px;top:${e.clientY - r.top - d / 2}px`;
    if (getComputedStyle(el).position === 'static') el.style.position = 'relative';
    el.classList.add('riak-wadah');
    el.append(riak);
    riak.addEventListener('animationend', () => riak.remove());
});

/* ---------- Garis bawah menu navbar langsung pindah saat diklik ---------- */
document.addEventListener('click', (e) => {
    const a = e.target.closest('.tautan-nav');
    if (!a) return;
    document.querySelectorAll('.tautan-nav').forEach((n) => n.classList.remove('diklik', 'aktif'));
    a.classList.add('diklik');
});

/* ---------- Ledakan bintang warna-warni saat tombol kuning diklik ---------- */
document.addEventListener('click', (e) => {
    if (kurangiGerak || !document.body.hasAttribute('data-animasi')) return;
    const btn = e.target.closest('.btn-accent, [data-percikan]');
    if (!btn) return;
    const warna = ['#FFC107', '#1D4ED8', '#22C55E', '#F43F5E', '#ffffff', '#38BDF8'];
    for (let i = 0; i < 22; i++) {
        const p = document.createElement('span');
        const sudut = (Math.PI * 2 * i) / 22 + Math.random() * 0.4;
        const jarak = 60 + Math.random() * 90;
        p.className = 'percikan';
        p.style.cssText = `left:${e.clientX}px;top:${e.clientY}px;background:${warna[i % warna.length]};`
            + `--dx:${Math.cos(sudut) * jarak}px;--dy:${Math.sin(sudut) * jarak}px;--r:${Math.random() * 540}deg;`
            + (i % 3 === 0 ? 'border-radius:9999px;' : '');
        document.body.append(p);
        p.addEventListener('animationend', () => p.remove());
    }
});

/* Pecah judul hero menjadi kata-kata agar bisa masuk satu per satu. */
function pecahKata(el) {
    let i = 0;
    const jalan = (node) => {
        [...node.childNodes].forEach((n) => {
            if (n.nodeType === 3) {
                const frag = document.createDocumentFragment();
                n.textContent.split(/(\s+)/).forEach((bagian) => {
                    if (!bagian) return;
                    if (/^\s+$/.test(bagian)) { frag.append(bagian); return; }
                    const span = document.createElement('span');
                    span.className = 'kata-hero';
                    span.style.setProperty('--i', i++);
                    span.textContent = bagian;
                    frag.append(span);
                });
                n.replaceWith(frag);
            } else if (n.nodeType === 1 && n.tagName !== 'BR') {
                if (n.classList.contains('teks-kilau')) {
                    // Teks berkilau dibungkus utuh agar efek kilaunya tetap jalan.
                    const bungkus = document.createElement('span');
                    bungkus.className = 'kata-hero';
                    bungkus.style.setProperty('--i', i++);
                    n.replaceWith(bungkus);
                    bungkus.append(n);
                } else jalan(n);
            }
        });
    };
    jalan(el);
}

/* Efek khusus hero Beranda: kata per kata, partikel, parallax kursor & gulir, lampu sorot. */
function efekHero() {
    const hero = document.querySelector('[data-hero]');
    if (!hero) return;
    const h1 = hero.querySelector('h1');
    if (h1) {
        h1.parentElement.classList.add('hero-masuk-judul');
        pecahKata(h1);
    }

    // Partikel cahaya yang naik pelan
    const jumlah = innerWidth < 768 ? 10 : 22;
    for (let i = 0; i < jumlah; i++) {
        const p = document.createElement('span');
        const ukuran = 3 + Math.random() * 7;
        p.className = 'partikel';
        p.setAttribute('aria-hidden', 'true');
        p.style.cssText = `left:${Math.random() * 100}%;width:${ukuran}px;height:${ukuran}px;`
            + `animation-duration:${7 + Math.random() * 9}s;animation-delay:${-Math.random() * 12}s;`
            + `--t:${300 + Math.random() * 500}px;--x:${(Math.random() - 0.5) * 120}px;--o:${0.25 + Math.random() * 0.5};`
            + (i % 4 === 0 ? 'background:#FFC107;' : '');
        hero.prepend(p);
    }

    const sorot = hero.querySelector('.sorotan-kursor');
    const lapisan = [...hero.querySelectorAll('.talent-hero, [aria-hidden="true"].rounded-full')];
    const banner = hero.querySelector('[data-paralaks]');
    let mx = 0, my = 0, gulir = 0, antri = false;
    const gambar = () => {
        antri = false;
        lapisan.forEach((el, i) => {
            const k = el.classList.contains('talent-hero') ? -14 : (i % 2 ? 26 : -20);
            el.style.translate = `${(mx * k).toFixed(1)}px ${(my * k * 0.6 + (el.classList.contains('talent-hero') ? 0 : gulir * 0.15)).toFixed(1)}px`;
        });
        if (banner) banner.style.translate = `${(mx * -10).toFixed(1)}px ${(gulir * parseFloat(banner.dataset.paralaks)).toFixed(1)}px`;
    };
    const minta = () => { if (!antri) { antri = true; requestAnimationFrame(gambar); } };
    if (matchMedia('(hover: hover) and (pointer: fine)').matches) {
        hero.addEventListener('pointermove', (e) => {
            const r = hero.getBoundingClientRect();
            mx = (e.clientX - r.left) / r.width - 0.5;
            my = (e.clientY - r.top) / r.height - 0.5;
            sorot?.style.setProperty('--mx', `${e.clientX - r.left}px`);
            sorot?.style.setProperty('--my', `${e.clientY - r.top}px`);
            minta();
        });
        hero.addEventListener('pointerleave', () => { mx = 0; my = 0; minta(); });
    }
    addEventListener('scroll', () => {
        const t = Math.min(scrollY, hero.offsetHeight);
        if (t === gulir) return;
        gulir = t;
        minta();
    }, { passive: true });
}

/* Tombol yang "menempel" ke kursor saat didekati */
function tombolMagnet() {
    if (!matchMedia('(hover: hover) and (pointer: fine)').matches) return;
    document.querySelectorAll('main .btn-accent, main [data-magnet], main [data-hero] .btn').forEach((el) => {
        el.setAttribute('data-magnet', '');
        el.addEventListener('pointermove', (e) => {
            const r = el.getBoundingClientRect();
            el.style.setProperty('--gx', `${((e.clientX - r.left) / r.width - 0.5) * 14}px`);
            el.style.setProperty('--gy', `${((e.clientY - r.top) / r.height - 0.5) * 12}px`);
        });
        el.addEventListener('pointerleave', () => { el.style.setProperty('--gx', '0px'); el.style.setProperty('--gy', '0px'); });
    });
}

/* Bagian berikut hanya untuk halaman publik (body[data-animasi]) */
function mulai() {
    if (!document.body.hasAttribute('data-animasi')) return;

    /* ---------- Bilah progres gulir di atas layar ---------- */
    const bilah = Object.assign(document.createElement('div'), { className: 'bilah-gulir' });
    document.body.append(bilah);
    const keAtas = document.createElement('button');
    keAtas.type = 'button';
    keAtas.className = 'tombol-ke-atas';
    keAtas.setAttribute('aria-label', 'Kembali ke atas');
    keAtas.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><path d="m18 15-6-6-6 6"/></svg>';
    keAtas.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    document.body.append(keAtas);
    let tunggu = false;
    const perbarui = () => {
        const max = document.documentElement.scrollHeight - innerHeight;
        bilah.style.transform = `scaleX(${max > 0 ? scrollY / max : 0})`;
        keAtas.classList.toggle('tampil', scrollY > 600);
        tunggu = false;
    };
    addEventListener('scroll', () => { if (!tunggu) { tunggu = true; requestAnimationFrame(perbarui); } }, { passive: true });
    perbarui();

    if (kurangiGerak) return;

    efekHero();
    tombolMagnet();

    /* Variasi gerakan: badge melompat, judul bagian disapu, kartu berputar 3D. */
    document.querySelectorAll('main section .section-badge').forEach((el) => { if (!el.closest('[data-muncul-lewati]')) el.setAttribute('data-muncul', 'lompat'); });
    document.querySelectorAll('main section h2').forEach((el) => {
        if (el.closest('[data-muncul-lewati]') || el.closest('[data-muncul]')) return;
        el.setAttribute('data-muncul', 'sapu');
    });
    document.querySelectorAll('main section article, main section [data-slide]').forEach((el, i) => {
        if (!el.hasAttribute('data-muncul') && !el.closest('[data-muncul-lewati]')) el.setAttribute('data-muncul', i % 2 ? 'zoom' : 'putar');
    });

    /* ---------- Muncul saat digulir ----------
       Otomatis untuk judul, badge, kartu, dan butir di dalam setiap <section>.
       Bisa juga manual: data-muncul="naik|kiri|kanan|zoom", data-jeda="150" (ms). */
    const otomatis = [
        'main section .section-badge', 'main section h1', 'main section h2', 'main section > div > p',
        'main section article', 'main section [data-slide]', 'main section .card', 'main section fieldset',
        'main section dl > div', 'main section ul > li', 'main section .grid > a', 'main section details',
    ].join(',');
    document.querySelectorAll(otomatis).forEach((el) => {
        if (!el.hasAttribute('data-muncul') && !el.closest('[data-muncul-lewati], [x-cloak], nav, form')) el.setAttribute('data-muncul', '');
    });

    // Jangan animasikan elemen yang induknya sudah dianimasikan (hindari gerak ganda).
    document.querySelectorAll('[data-muncul] [data-muncul]').forEach((el) => el.removeAttribute('data-muncul'));
    const target = [...document.querySelectorAll('[data-muncul]')];
    // Beri jeda bertingkat untuk saudara-saudara dalam satu wadah agar muncul berurutan.
    const urutan = new Map();
    target.forEach((el) => {
        if (el.dataset.jeda) return;
        const n = urutan.get(el.parentElement) ?? 0;
        urutan.set(el.parentElement, n + 1);
        el.style.setProperty('--jeda', `${Math.min(n, 6) * 90}ms`);
    });

    const io = new IntersectionObserver((entries) => {
        entries.forEach((en) => {
            if (!en.isIntersecting) return;
            const el = en.target;
            if (el.dataset.jeda) el.style.setProperty('--jeda', `${el.dataset.jeda}ms`);
            el.classList.add('muncul-aktif');
            el.addEventListener('animationend', () => { el.removeAttribute('data-muncul'); el.classList.remove('muncul-aktif'); }, { once: true });
            io.unobserve(el);
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    target.forEach((el) => {
        // Yang sudah terlihat saat halaman dibuka langsung dianimasikan.
        io.observe(el);
    });
    document.documentElement.classList.add('animasi-siap');

    /* ---------- Kartu miring mengikuti kursor (desktop) ---------- */
    if (matchMedia('(hover: hover) and (pointer: fine)').matches) {
        document.querySelectorAll('[data-miring], main section article, main section [data-slide]').forEach((el) => {
            el.classList.add('kartu-miring');
            el.addEventListener('pointermove', (e) => {
                const r = el.getBoundingClientRect();
                const x = (e.clientX - r.left) / r.width - 0.5;
                const y = (e.clientY - r.top) / r.height - 0.5;
                el.style.setProperty('--rx', `${(-y * 5).toFixed(2)}deg`);
                el.style.setProperty('--ry', `${(x * 6).toFixed(2)}deg`);
            });
            el.addEventListener('pointerleave', () => { el.style.setProperty('--rx', '0deg'); el.style.setProperty('--ry', '0deg'); });
        });
    }

    /* ---------- Angka berhitung naik (data-hitung="06") ---------- */
    const ioAngka = new IntersectionObserver((entries) => {
        entries.forEach((en) => {
            if (!en.isIntersecting) return;
            const el = en.target;
            const akhir = parseInt(el.dataset.hitung, 10) || 0;
            const lebar = el.dataset.hitung.length;
            const t0 = performance.now();
            const langkah = (t) => {
                const p = Math.min(1, (t - t0) / 900);
                el.textContent = String(Math.round(akhir * (1 - Math.pow(1 - p, 3)))).padStart(lebar, '0');
                if (p < 1) requestAnimationFrame(langkah);
            };
            requestAnimationFrame(langkah);
            ioAngka.unobserve(el);
        });
    }, { threshold: 0.6 });
    document.querySelectorAll('[data-hitung]').forEach((el) => ioAngka.observe(el));
}

if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', mulai);
else mulai();
