const akar = document.documentElement;
const tenang = matchMedia('(prefers-reduced-motion: reduce)');
const satu = (s, d = document) => d.querySelector(s);
const semua = (s, d = document) => [...d.querySelectorAll(s)];

// ukuran desain mengikuti lebar layar
function skala() {
  const w = akar.clientWidth;
  akar.style.setProperty('--z', w <= 860 ? w / 430 : Math.min(1.2, Math.max(0.72, w / 1780)));
}
skala();
addEventListener('resize', skala);

// menu HP
semua('[data-buka-menu]').forEach((t) => {
  const m = satu('[data-menu]', t.parentElement);
  const atur = (buka) => { m.hidden = !buka; t.setAttribute('aria-expanded', buka); };
  t.addEventListener('click', () => atur(m.hidden));
  m.addEventListener('click', (e) => { if (e.target.closest('a')) atur(false); });
  document.addEventListener('click', (e) => { if (!t.parentElement.contains(e.target)) atur(false); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !m.hidden) { atur(false); t.focus(); } });
});

// hentikan gerak hero dan penutup saat tidak terlihat
const mata = new IntersectionObserver((d) => d.forEach((e) => e.target.classList.toggle('diam', !e.isIntersecting)));
semua('header, footer').forEach((e) => mata.observe(e));

// pose lain diambil setelah halaman selesai
const muatPose = (d = document) => semua('img[data-src]', d).forEach((g) => { if (g.offsetParent) { g.src = g.dataset.src; g.removeAttribute('data-src'); } });
addEventListener('load', () => setTimeout(muatPose, 1500));

// ganti pose
const kata = ['Mari bekerja sama.', 'Siap jadi pemateri.', 'Siap membantu.'];
semua('[data-ganti]').forEach((t) => {
  const pose = semua('.pose', t.parentElement), k = satu('[data-kata]', t);
  let i = 0;
  t.addEventListener('pointerenter', () => muatPose());
  t.addEventListener('click', () => {
    muatPose();
    pose[i].classList.remove('aktif');
    i = (i + 1) % pose.length;
    pose[i].classList.add('aktif');
    k.textContent = kata[i];
    k.classList.remove('ganti'); void k.offsetWidth; k.classList.add('ganti');
  });
});

// hero mengikuti kursor
let antre = 0;
semua('[data-gerak]').forEach((h) => h.addEventListener('pointermove', (e) => {
  if (tenang.matches || e.pointerType === 'touch' || antre) return;
  antre = requestAnimationFrame(() => {
  antre = 0;
  const r = h.getBoundingClientRect();
  h.style.setProperty('--mx', ((e.clientX - r.left) / r.width * 2 - 1).toFixed(3));
  h.style.setProperty('--my', ((e.clientY - r.top) / r.height * 2 - 1).toFixed(3));
  });
}));

// sorot panel project
const redup = semua('.redup');
semua('[data-sorot]').forEach((a) => {
  const nyala = (y) => redup.forEach((r, i) => r.classList.toggle('nyala', y && i !== +a.dataset.sorot));
  a.addEventListener('pointerenter', () => nyala(true));
  a.addEventListener('pointerleave', () => nyala(false));
  a.addEventListener('focus', () => nyala(true));
  a.addEventListener('blur', () => nyala(false));
});

// saring journal
semua('[data-saring]').forEach((b) => b.addEventListener('click', () => {
  const t = b.dataset.saring;
  semua('[data-saring]').forEach((x) => x.setAttribute('aria-pressed', x.dataset.saring === t));
  semua('[data-topik]').forEach((x) => { x.hidden = t !== 'Semua' && x.dataset.topik !== t; });
}));

// galeri
semua('[data-lightbox]').forEach((l) => {
  const wadah = l.closest('.lebar, .sempit'), tombol = semua('[data-buka]', wadah);
  const foto = satu('[data-foto]', l), cap = satu('[data-cap]', l);
  let i = 0;
  const tampil = (n) => {
    i = (n + tombol.length) % tombol.length;
    const g = satu('img', tombol[i]);
    foto.src = g.getAttribute('src'); foto.alt = g.alt; cap.textContent = g.alt;
    foto.classList.remove('tukar'); void foto.offsetWidth; foto.classList.add('tukar');
  };
  const tutup = () => { l.hidden = true; document.body.style.overflow = ''; tombol[i].focus({ preventScroll: true }); };
  tombol.forEach((b, n) => b.addEventListener('click', () => {
    tampil(n); l.hidden = false; document.body.style.overflow = 'hidden'; satu('[data-tutup]', l).focus();
  }));
  satu('[data-maju]', l).addEventListener('click', () => tampil(i + 1));
  satu('[data-mundur]', l).addEventListener('click', () => tampil(i - 1));
  satu('[data-tutup]', l).addEventListener('click', tutup);
  l.addEventListener('click', (e) => { if (e.target === l) tutup(); });
  l.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') tutup();
    if (e.key === 'ArrowRight') tampil(i + 1);
    if (e.key === 'ArrowLeft') tampil(i - 1);
    if (e.key === 'Tab') {
      const b = semua('button', l), n = b.indexOf(document.activeElement);
      e.preventDefault(); b[(n + (e.shiftKey ? b.length - 1 : 1)) % b.length].focus();
    }
  });
  let x0 = null;
  l.addEventListener('pointerdown', (e) => { x0 = e.clientX; });
  l.addEventListener('pointerup', (e) => { if (x0 !== null && Math.abs(e.clientX - x0) > 60) tampil(i + (e.clientX < x0 ? 1 : -1)); x0 = null; });
});

// cadangan untuk browser tanpa animasi berbasis guliran
if (!CSS.supports('animation-timeline: view()') && !tenang.matches) {
  const io = new IntersectionObserver((d) => d.forEach((e) => { if (e.isIntersecting) { e.target.classList.add('naik'); io.unobserve(e.target); } }), { rootMargin: '0px 0px -8% 0px' });
  semua('.muncul').forEach((e) => io.observe(e));
}

// menu cepat muncul setelah halaman digulir
const bar = satu('.bar');
if (bar) { const atur = () => bar.classList.toggle('ada', scrollY > innerHeight * .7); addEventListener('scroll', atur, { passive: true }); atur(); }
// jangkar menuju susunan yang sedang tampil (laptop atau HP)
const keJangkar = () => { const h = location.hash; if (!h) return; const e = document.getElementById(h.slice(1)); if (e && e.offsetParent) return; const l = document.getElementById(h.endsWith('-hp') ? h.slice(1, -3) : h.slice(1) + '-hp'); if (l) l.scrollIntoView(); };
addEventListener('hashchange', keJangkar); addEventListener('load', keJangkar);
// salin email
semua('[data-salin]').forEach((b) => { const awal = b.textContent; b.addEventListener('click', async () => {
  try { await navigator.clipboard.writeText(b.dataset.salin); b.textContent = 'Alamat email tersalin'; } catch { b.textContent = b.dataset.salin; }
  b.classList.add('ok'); setTimeout(() => { b.textContent = awal; b.classList.remove('ok'); }, 2600);
}); });
// buka sisa foto di HP
semua('[data-lagi]').forEach((b) => b.addEventListener('click', () => { const d = b.previousElementSibling; d.hidden = false; b.remove(); satu('button', d).focus({ preventScroll: true }); }));
// tandai cerita yang sedang dibaca di galeri
semua('.bab').forEach((n) => {
  const t = semua('a', n);
  const lihat = new IntersectionObserver((d) => d.forEach((e) => {
    if (!e.isIntersecting) { if (scrollY < 200) { t.forEach((a) => { a.classList.remove('kini'); a.removeAttribute('aria-current'); }); n.scrollTo({ left: 0 }); } return; }
    t.forEach((a) => {
      const kini = a.hash === '#' + e.target.id;
      a.classList.toggle('kini', kini);
      if (kini) { a.setAttribute('aria-current', 'true'); n.scrollTo({ left: a.offsetLeft - 24, behavior: tenang.matches ? 'auto' : 'smooth' }); } else a.removeAttribute('aria-current');
    });
  }), { rootMargin: '-30% 0px -65% 0px' });
  t.forEach((a) => { const b = satu(a.hash); if (b) lihat.observe(b); });
});
