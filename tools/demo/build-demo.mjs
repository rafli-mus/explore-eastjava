// Bangun demo statis Explore EastJava untuk GitHub Pages (rafli-mus.github.io/demo/eastjava).
//
// Empat "pohon" halaman rekaman, satu per peran:
//   g = tamu, u = wisatawan (budi@), a = admin, m = mitra (mitra-jip@)
// Setiap halaman diambil dari server Laravel yang sedang jalan, tautannya diubah ke alamat demo,
// lalu disimpan sebagai {pohon}/{path}/index.html (query: {path}/q/{kunci}/index.html).
// Form & tombol disimulasikan oleh demo-shim.js (DEMO_CONF disisipkan di awal file).
//
// Pemakaian (server harus jalan, mis. `php artisan serve`):
//   node tools/demo/build-demo.mjs <folder-demo> [http://127.0.0.1:8000]
//   contoh: node tools/demo/build-demo.mjs "../rafli-mus.github.io/demo/eastjava"
import fs from 'node:fs';
import path from 'node:path';

const OUT = process.argv[2];
const BASE = (process.argv[3] ?? 'http://127.0.0.1:8000').replace(/\/$/, '');
const PREFIX = '/demo/eastjava';
const ROOT = path.resolve(path.dirname(new URL(import.meta.url).pathname.replace(/^\/([A-Z]:)/, '$1')), '../..');
const MAX = 450; // batas halaman per pohon
if (!OUT) {
    console.error('Pemakaian: node tools/demo/build-demo.mjs <folder-demo> [base-url]');
    process.exit(1);
}

// Halaman publik selalu diarahkan ke pohon tamu (g), kecuali di pohon wisatawan (u) yang navbarnya berbeda.
const PUBLIK = /^\/($|paket|destinasi|penginapan|galeri|artikel|kontak|login|register)/;
const POHON = {
    g: { email: null, awal: ['/', '/paket', '/destinasi', '/penginapan', '/galeri', '/artikel', '/kontak', '/login', '/register'], boleh: (p) => PUBLIK.test(p) },
    u: { email: 'budi@eastjava.test', awal: ['/dashboard', '/pesanan', '/profil', '/', '/paket'], boleh: (p) => !/^\/(admin|mitra|login|register)/.test(p) },
    a: { email: 'admin@eastjava.test', awal: ['/dashboard', '/pesanan', '/profil'], boleh: (p) => /^\/(dashboard|pesanan|profil|admin)/.test(p) },
    m: { email: 'mitra-jip@eastjava.test', awal: ['/mitra', '/mitra/tugas', '/mitra/profil', '/profil'], boleh: (p) => /^\/(mitra|profil)/.test(p) },
};
// Tidak direkam: aksi, unduhan, dan halaman yang tidak masuk akal di demo statis.
const LEWATI = /^\/(logout|storage|build|images|admin\/laporan\/export)|\/(invoice\/pdf|export|cetak-pdf)$|\.(pdf|csv|xlsx|jpg|png|webp)$/;

// ---- sama persis dengan demo-shim.js ----
function normQuery(pairs) {
    const it = pairs.filter(([k, v]) => v !== '' && !(k === 'page' && v === '1') && k !== '_token');
    it.sort((a, b) => (a[0] < b[0] ? -1 : a[0] > b[0] ? 1 : a[1] < b[1] ? -1 : a[1] > b[1] ? 1 : 0));
    const u = new URLSearchParams();
    it.forEach(([k, v]) => u.append(k, v));
    return u.toString();
}
const qkey = (q) => encodeURIComponent(q).replace(/[!'()*]/g, (c) => '%' + c.charCodeAt(0).toString(16).toUpperCase()).replace(/%/g, '~');
const lpath = (p) => {
    p = p.replace(/\/+/g, '/');
    if (p.length > 1 && p.endsWith('/')) p = p.slice(0, -1);
    return p || '/';
};
const urlOf = (tree, p, q, frag = '') => {
    p = lpath(p).replace(/^\//, '');
    return `${PREFIX}/${tree}/${p ? p + '/' : ''}${q ? 'q/' + qkey(q) + '/' : ''}${frag}`;
};

// URL apa pun -> {path, q, hash} bila milik aplikasi
function bagi(href) {
    let u;
    try {
        u = new URL(href.replace(/&amp;/g, '&'), BASE + '/');
    } catch {
        return null;
    }
    if (!['127.0.0.1:8000', 'localhost', new URL(BASE).host].includes(u.host)) return null;
    return { path: lpath(decodeURIComponent(u.pathname)), q: normQuery([...u.searchParams.entries()]), hash: u.hash };
}

// ---- sesi login sederhana dengan cookie ----
async function sesi(email) {
    const jar = new Map();
    const simpan = (res) => {
        for (const c of res.headers.getSetCookie?.() ?? []) {
            const [kv] = c.split(';');
            const i = kv.indexOf('=');
            jar.set(kv.slice(0, i), kv.slice(i + 1));
        }
    };
    const cookie = () => [...jar].map(([k, v]) => `${k}=${v}`).join('; ');
    const ambil = async (url, opt = {}) => {
        const res = await fetch(BASE + url, { redirect: 'manual', ...opt, headers: { cookie: cookie(), ...(opt.headers ?? {}) } });
        simpan(res);
        return res;
    };
    if (email) {
        const html = await (await ambil('/login')).text();
        const token = html.match(/name="_token" value="([^"]+)"/)[1];
        const res = await ambil('/login', {
            method: 'POST',
            headers: { 'content-type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({ _token: token, email, password: 'password' }),
        });
        if (res.status !== 302 || (res.headers.get('location') ?? '').includes('/login')) throw new Error('login gagal: ' + email);
    }
    return ambil;
}

// ---- rekam ----
const rekaman = {}; // tree -> Map(kunci "path?q" -> html)
for (const [tree, conf] of Object.entries(POHON)) {
    const ambil = await sesi(conf.email);
    const antre = conf.awal.map((p) => ({ path: p, q: '' }));
    const dilihat = new Set();
    const hasil = new Map();
    while (antre.length && hasil.size < MAX) {
        const { path: p, q } = antre.shift();
        const kunci = p + (q ? '?' + q : '');
        if (dilihat.has(kunci)) continue;
        dilihat.add(kunci);
        if (!conf.boleh(p) || LEWATI.test(p)) continue;
        const res = await ambil(p + (q ? '?' + q : ''));
        if (res.status !== 200 || !(res.headers.get('content-type') ?? '').includes('text/html')) continue;
        const html = await res.text();
        hasil.set(kunci, html);
        for (const m of html.matchAll(/href="([^"#][^"]*)"/g)) {
            const t = bagi(m[1]);
            if (!t || LEWATI.test(t.path)) continue;
            // filter dengan banyak parameter tidak direkam (kombinasinya meledak); shim memilih yang terdekat
            if (t.q && [...new URLSearchParams(t.q).keys()].length > 2) continue;
            if (new URLSearchParams(t.q).get('page') > 4) continue;
            antre.push(t);
        }
    }
    rekaman[tree] = hasil;
    console.log(`${tree}: ${hasil.size} halaman`);
}

// ---- tulis ----
const set = Object.fromEntries(Object.entries(rekaman).map(([t, m]) => [t, new Set(m.keys())]));
function tujuan(tree, t) {
    const kunci = t.path + (t.q ? '?' + t.q : '');
    if (set[tree].has(kunci) || (t.q && set[tree].has(t.path))) return tree; // filter tak terekam: shim yang menangani
    if (set.g.has(kunci) || set.g.has(t.path)) return 'g';
    return tree;
}
function ubah(tree, html) {
    // 1) URL absolut aplikasi (juga yang di-escape di JSON: http:\/\/127.0.0.1:8000\/...)
    html = html.replace(/https?:(\\?\/\\?\/)(?:127\.0\.0\.1:8000|localhost)((?:\\?\/[^"'\s<>)\\,]*)*)/g, (all, sl, rest) => {
        const esc = sl.includes('\\');
        let p = (rest || '/').replace(/\\\//g, '/');
        let out;
        if (/^\/(build|storage|images|favicon|apple-touch-icon)/.test(p)) out = PREFIX + p;
        else {
            const t = bagi(p);
            out = t ? urlOf(tujuan(tree, t), t.path, t.q, t.hash) : PREFIX + p;
        }
        return esc ? out.replace(/\//g, '\\/') : out;
    });
    // 2) aset relatif akar (/storage/..., juga di srcset)
    html = html.replace(/(["'\s,(])\/(storage|build|images)\//g, `$1${PREFIX}/$2/`);
    // 3) ikon tab & skrip demo
    html = html.replace(/<link rel="icon"[^>]*>/, `<link rel="icon" type="image/png" href="${PREFIX}/favicon.png">`);
    html = html.replace(/<link rel="apple-touch-icon"[^>]*>/, `<link rel="apple-touch-icon" href="${PREFIX}/apple-touch-icon.png">`);
    return html.replace('</head>', `<script>window.DEMO={prefix:"${PREFIX}",tree:"${tree}"}</script><script src="${PREFIX}/demo-shim.js?v=3"></script></head>`);
}

for (const d of ['g', 'u', 'a', 'm', 'build', 'storage', 'images']) fs.rmSync(path.join(OUT, d), { recursive: true, force: true });
for (const [tree, peta] of Object.entries(rekaman)) {
    for (const [kunci, html] of peta) {
        const [p, q] = kunci.split('?');
        const dir = path.join(OUT, urlOf(tree, p, q ?? '').slice(PREFIX.length));
        fs.mkdirSync(dir, { recursive: true });
        fs.writeFileSync(path.join(dir, 'index.html'), ubah(tree, html));
    }
}
fs.cpSync(path.join(ROOT, 'public/build'), path.join(OUT, 'build'), { recursive: true });
fs.cpSync(path.join(ROOT, 'public/images'), path.join(OUT, 'images'), { recursive: true });
fs.cpSync(path.join(ROOT, 'storage/app/public'), path.join(OUT, 'storage'), { recursive: true, filter: (f) => !path.basename(f).startsWith('.') });

// ---- demo-shim.js: konfigurasi baru + skrip shim lama (bagian setelah DEMO_CONF) ----
const shimFile = path.join(OUT, 'demo-shim.js');
const lama = fs.readFileSync(shimFile, 'utf8');
const skrip = lama.slice(lama.indexOf('/* Demo statis'));
const conf = {
    prefix: PREFIX,
    pages: Object.fromEntries(Object.entries(set).map(([t, s]) => [t, [...s].sort()])),
    login: {
        path: '^/login$',
        field: 'email',
        routes: [
            { match: 'admin', tree: 'a', to: '/dashboard' },
            { match: 'raflimusthofa9@', tree: 'a', to: '/dashboard' },
            { match: 'mitra', tree: 'm', to: '/mitra' },
            { tree: 'u', to: '/dashboard' },
        ],
        prefill: { fields: { email: 'budi@eastjava.test', password: 'password' }, msg: 'Akun demo · admin: admin@eastjava.test · client: budi@eastjava.test · mitra: mitra@eastjava.test' },
    },
    posts: [
        { path: '^/register$', tree: 'u', to: '/dashboard', msg: 'Akun demo dibuat (tidak disimpan). Kamu masuk sebagai wisatawan contoh.' },
        { path: '^/logout$', tree: 'g', to: '/', msg: '' },
        { path: '^/pesanan$', to: '/pesanan', msg: 'Pesanan dibuat (versi demo, tidak disimpan).' },
        { path: '^/mitra/tugas/\\d+/(terima|tolak|selesai)$', msg: 'Tanggapan tercatat (versi demo, tidak disimpan). Admin akan melihat status ini.' },
    ],
};
fs.writeFileSync(shimFile, `window.DEMO_CONF=${JSON.stringify(conf)};\n${skrip}`);
console.log(`Selesai: ${Object.values(set).reduce((n, s) => n + s.size, 0)} halaman ditulis ke ${OUT}`);
