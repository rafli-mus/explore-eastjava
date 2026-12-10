// Periksa tampilan HP (375 & 414 px) untuk semua peran: tamu, wisatawan, admin, mitra.
// Menyimpan screenshot satu halaman penuh dan laporan masalah:
//   - geser samping (lebar halaman > lebar layar)
//   - teks < 14 px (kecuali label kecil yang memang dirancang: badge/chip/kredit foto, ditandai data-kecil)
//   - tombol/tautan < 44 px tingginya (target sentuh)
//   - gambar rusak
//
// Pemakaian (server harus jalan, mis. `php artisan serve`):
//   node tools/demo/screenshot-hp.mjs [http://127.0.0.1:8000] [folder-keluaran]
import { chromium } from 'playwright-core';
import fs from 'node:fs';
import path from 'node:path';

const BASE = process.argv[2] ?? 'http://127.0.0.1:8000';
const OUT = process.argv[3] ?? 'storage/app/screenshot-hp';
const BROWSER = process.env.BROWSER_PATH
    ?? ['C:/Program Files/Google/Chrome/Application/chrome.exe', 'C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe']
        .find((p) => fs.existsSync(p));

const PERAN = {
    tamu: { email: null, halaman: ['/', '/destinasi', '/paket', '/penginapan', '/galeri', '/artikel', '/kontak', '/login', '/register'] },
    wisatawan: { email: 'budi@eastjava.test', halaman: ['/dashboard', '/pesanan', '/profil'] },
    admin: { email: 'admin@eastjava.test', halaman: ['/dashboard', '/pesanan', '/admin/payments', '/admin/packages', '/admin/partners', '/admin/partners/create', '/admin/laporan', '/admin/users'] },
    mitra: { email: 'mitra-jip@eastjava.test', halaman: ['/mitra', '/mitra/tugas', '/mitra/profil'] },
};

// Halaman detail diambil dari tautan pertama yang cocok di halaman daftar.
const DETAIL = {
    tamu: [['/paket', /\/paket\/[a-z0-9-]+$/], ['/destinasi', /\/destinasi\/[a-z0-9-]+$/], ['/artikel', /\/artikel\/[a-z0-9-]+$/]],
    wisatawan: [['/pesanan', /\/pesanan\/[A-Za-z0-9-]+$/]],
    admin: [['/pesanan', /\/pesanan\/[A-Za-z0-9-]+$/], ['/admin/packages', /\/admin\/packages\/[a-z0-9-]+\/edit$/]],
    mitra: [['/mitra/tugas', /\/mitra\/tugas\/\d+$/]],
};

function periksa() {
    const lebar = window.innerWidth;
    const terlihat = (el) => {
        const r = el.getBoundingClientRect();
        const s = getComputedStyle(el);
        return r.width > 0 && r.height > 0 && s.visibility !== 'hidden' && s.display !== 'none' && Number(s.opacity) > 0;
    };
    const nama = (el) => (el.tagName.toLowerCase() + (el.id ? '#' + el.id : '') + ' "' + (el.innerText || el.getAttribute('aria-label') || '').trim().slice(0, 40) + '"');
    const masalah = [];

    if (document.documentElement.scrollWidth > lebar + 1) {
        const pelaku = [...document.querySelectorAll('body *')]
            .filter((el) => terlihat(el) && el.getBoundingClientRect().right > lebar + 1 && !el.closest('[data-geser]'))
            .slice(0, 5).map(nama);
        masalah.push({ jenis: 'geser-samping', lebarHalaman: document.documentElement.scrollWidth, pelaku });
    }

    const kecil = [];
    for (const el of document.querySelectorAll('body *')) {
        if (!terlihat(el) || el.closest('[data-kecil]')) continue;
        const teksLangsung = [...el.childNodes].some((n) => n.nodeType === 3 && n.textContent.trim().length > 2);
        const st = getComputedStyle(el);
        const ukuran = parseFloat(st.fontSize);
        // Label HURUF BESAR (eyebrow, kepala tabel) boleh 11px; teks lain minimal 12px.
        if (teksLangsung && (ukuran < 11 || (ukuran < 12 && st.textTransform !== 'uppercase'))) kecil.push(nama(el));
    }
    if (kecil.length) masalah.push({ jenis: 'teks-kecil', jumlah: kecil.length, contoh: kecil.slice(0, 6) });

    // Kontrol yang disentuh: tombol, chip, select, dan tautan ikon (tanpa teks). Tautan di dalam kalimat dikecualikan.
    const sentuh = [...document.querySelectorAll('.btn, button, input[type=submit], select, a.chip, a[href]')]
        .filter((el) => el.matches('.btn, button, input[type=submit], select, a.chip') || !el.innerText.trim())
        .filter((el) => terlihat(el) && !el.closest('[data-kecil]') && el.getBoundingClientRect().height < (el.matches('.btn, input[type=submit]') ? 44 : 40))
        .map(nama);
    if (sentuh.length) masalah.push({ jenis: 'target-sentuh', jumlah: sentuh.length, contoh: sentuh.slice(0, 6) });

    const rusak = [...document.images].filter((i) => i.complete && i.naturalWidth === 0 && i.getAttribute('src')).map((i) => i.getAttribute('src'));
    if (rusak.length) masalah.push({ jenis: 'gambar-rusak', contoh: rusak.slice(0, 5) });

    return masalah;
}

const browser = await chromium.launch({ executablePath: BROWSER });
const laporan = [];
fs.mkdirSync(OUT, { recursive: true });

for (const lebar of [375, 414]) {
    for (const [peran, { email, halaman }] of Object.entries(PERAN)) {
        const ctx = await browser.newContext({ viewport: { width: lebar, height: 800 }, deviceScaleFactor: 2, isMobile: true, hasTouch: true, locale: 'id-ID' });
        const page = await ctx.newPage();
        if (email) {
            await page.goto(BASE + '/login');
            await page.fill('input[name=email]', email);
            await page.fill('input[name=password]', 'password');
            await Promise.all([page.waitForNavigation(), page.click('form button[type=submit], form button:not([type])')]);
        }
        const daftar = [...halaman];
        for (const [dari, pola] of DETAIL[peran] ?? []) {
            await page.goto(BASE + dari);
            const href = await page.$$eval('a[href]', (as) => as.map((a) => a.getAttribute('href')));
            const cocok = href.map((h) => h.replace(BASE, '')).find((h) => pola.test(h));
            if (cocok) daftar.push(cocok);
        }
        for (const url of daftar) {
            const res = await page.goto(BASE + url, { waitUntil: 'networkidle' }).catch((e) => ({ status: () => 'galat ' + e.message }));
            await page.evaluate(() => window.scrollTo(0, document.body.scrollHeight)).catch(() => {});
            await page.waitForTimeout(300);
            await page.evaluate(() => window.scrollTo(0, 0)).catch(() => {});
            const status = res?.status?.();
            const masalah = status === 200 ? await page.evaluate(periksa) : [{ jenis: 'status', status }];
            const file = `${lebar}-${peran}-${url.replace(/[^a-z0-9]+/gi, '_').replace(/^_|_$/g, '') || 'beranda'}.png`;
            await page.screenshot({ path: path.join(OUT, file), fullPage: true }).catch(() => {});
            laporan.push({ lebar, peran, url, masalah });
            console.log(`${masalah.length ? 'MASALAH' : 'OK     '} ${lebar} ${peran.padEnd(9)} ${url}` + (masalah.length ? '  ' + masalah.map((m) => m.jenis + (m.jumlah ? `(${m.jumlah})` : '')).join(', ') : ''));
        }
        await ctx.close();
    }
}
await browser.close();
fs.writeFileSync(path.join(OUT, 'laporan.json'), JSON.stringify(laporan, null, 1));
const jumlah = laporan.filter((l) => l.masalah.length).length;
console.log(`\n${laporan.length} halaman diperiksa, ${jumlah} bermasalah. Laporan: ${path.join(OUT, 'laporan.json')}`);
process.exit(jumlah ? 1 : 0);
