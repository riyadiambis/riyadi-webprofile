const akar = document.documentElement;
const tenang = matchMedia('(prefers-reduced-motion: reduce)');
const satu = (s, d = document) => d.querySelector(s);
const semua = (s, d = document) => [...d.querySelectorAll(s)];

akar.classList.add('js');

// Menu HP
const tombolMenu = satu('[data-buka-menu]');
if (tombolMenu) {
    const daftar = document.getElementById(tombolMenu.getAttribute('aria-controls'));
    const atur = (buka) => {
        daftar.classList.toggle('buka', buka);
        tombolMenu.setAttribute('aria-expanded', buka);
        tombolMenu.setAttribute('aria-label', buka ? 'Tutup menu' : 'Buka menu');
    };
    const terbuka = () => daftar.classList.contains('buka');
    tombolMenu.addEventListener('click', () => atur(!terbuka()));
    document.addEventListener('click', (e) => { if (terbuka() && !tombolMenu.contains(e.target)) atur(false); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && terbuka()) { atur(false); tombolMenu.focus(); } });
}

// Menu cepat muncul setelah layar pertama terlewati, sembunyi lagi di bagian kontak
const cepat = satu('[data-cepat]'), kontak = document.getElementById('kontak');
if (cepat) {
    const atur = () => cepat.classList.toggle('ada', scrollY > innerHeight * .7 && kontak.getBoundingClientRect().top > innerHeight * .4);
    addEventListener('scroll', atur, { passive: true });
    atur();
}

// Hiasan berhenti bergerak saat tidak terlihat
const mata = new IntersectionObserver((d) => d.forEach((e) => e.target.classList.toggle('diam', !e.isIntersecting)));
semua('.hero, .kaki').forEach((e) => mata.observe(e));

// Foto hero mengikuti kursor
semua('[data-gerak]').forEach((h) => {
    let antre = 0;
    h.addEventListener('pointermove', (e) => {
        if (tenang.matches || e.pointerType === 'touch' || antre) return;
        antre = requestAnimationFrame(() => {
            antre = 0;
            const r = h.getBoundingClientRect();
            h.style.setProperty('--mx', ((e.clientX - r.left) / r.width * 2 - 1).toFixed(3));
            h.style.setProperty('--my', ((e.clientY - r.top) / r.height * 2 - 1).toFixed(3));
        });
    });
});

// Saringan journal
semua('[data-saring]').forEach((b) => b.addEventListener('click', () => {
    semua('[data-saring]').forEach((x) => x.setAttribute('aria-pressed', x === b));
    semua('[data-topik]').forEach((x) => { x.hidden = b.dataset.saring !== '' && x.dataset.topik !== b.dataset.saring; });
}));

// Buka sisa foto
semua('[data-lagi]').forEach((b) => b.addEventListener('click', () => {
    const kisi = b.previousElementSibling;
    kisi.classList.add('semua');
    b.remove();
    satu('.sisa', kisi)?.focus({ preventScroll: true });
}));

// Pembesar foto. Isinya mengikuti kelompok foto yang diklik.
const pembesar = satu('[data-pembesar]');
if (pembesar) {
    const gambar = satu('img', pembesar), ket = satu('p', pembesar);
    let grup = [], i = 0, x0 = null;
    const tampil = (n) => {
        i = (n + grup.length) % grup.length;
        gambar.src = grup[i].dataset.perbesar;
        gambar.alt = ket.textContent = grup[i].dataset.keterangan ?? '';
    };
    semua('[data-perbesar]').forEach((b) => b.addEventListener('click', () => {
        grup = semua('[data-perbesar]', b.closest('[data-foto-kisi], .prosa'));
        semua('[data-geser]', pembesar).forEach((t) => { t.hidden = grup.length < 2; });
        tampil(grup.indexOf(b));
        pembesar.showModal();
        document.body.style.overflow = 'hidden';
    }));
    semua('[data-geser]', pembesar).forEach((t) => t.addEventListener('click', () => tampil(i + Number(t.dataset.geser))));
    satu('[data-tutup]', pembesar).addEventListener('click', () => pembesar.close());
    pembesar.addEventListener('click', (e) => { if (e.target === pembesar) pembesar.close(); });
    pembesar.addEventListener('close', () => {
        document.body.style.overflow = '';
        (grup[i]?.offsetParent ? grup[i] : grup[0])?.focus({ preventScroll: true });
    });
    pembesar.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight') tampil(i + 1);
        if (e.key === 'ArrowLeft') tampil(i - 1);
    });
    pembesar.addEventListener('pointerdown', (e) => { x0 = e.clientX; });
    pembesar.addEventListener('pointerup', (e) => {
        if (x0 !== null && grup.length > 1 && Math.abs(e.clientX - x0) > 60) tampil(i + (e.clientX < x0 ? 1 : -1));
        x0 = null;
    });
}

// Salin email
semua('[data-salin]').forEach((b) => {
    const awal = b.textContent;
    b.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(b.dataset.salin);
            b.textContent = 'Alamat email tersalin';
        } catch {
            b.textContent = b.dataset.salin;
        }
        b.classList.add('ok');
        setTimeout(() => { b.textContent = awal; b.classList.remove('ok'); }, 2600);
    });
});

// Tandai cerita yang sedang dibaca di galeri
semua('[data-bab]').forEach((n) => {
    const wadah = n.firstElementChild, tautan = semua('a', n);
    const lihat = new IntersectionObserver((d) => d.forEach((e) => {
        if (!e.isIntersecting) return;
        tautan.forEach((a) => {
            if (a.hash !== `#${e.target.id}`) return a.removeAttribute('aria-current');
            a.setAttribute('aria-current', 'true');
            wadah.scrollTo({ left: a.offsetLeft - 24, behavior: tenang.matches ? 'auto' : 'smooth' });
        });
    }), { rootMargin: '-30% 0px -65% 0px' });
    addEventListener('scroll', () => { if (scrollY < 80) tautan.forEach((a) => a.removeAttribute('aria-current')); }, { passive: true });
    tautan.forEach((a) => { const b = document.getElementById(a.hash.slice(1)); if (b) lihat.observe(b); });
});
