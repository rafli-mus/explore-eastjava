import './bootstrap';
import {
    Chart, BarController, BarElement, LineController, LineElement, PointElement,
    DoughnutController, ArcElement, CategoryScale, LinearScale, Tooltip, Legend, Filler,
} from 'chart.js';

Chart.register(BarController, BarElement, LineController, LineElement, PointElement,
    DoughnutController, ArcElement, CategoryScale, LinearScale, Tooltip, Legend, Filler);

const rupiah = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');

// ---------------------------------------------------------------------------
// Tombol buka/tutup: <button data-toggle="#idTarget">, target diberi class "hidden".
// ---------------------------------------------------------------------------
document.querySelectorAll('[data-toggle]').forEach((button) => {
    button.addEventListener('click', (event) => {
        event.stopPropagation();
        const target = document.querySelector(button.dataset.toggle);
        target?.classList.toggle('hidden');
        button.setAttribute('aria-expanded', target && !target.classList.contains('hidden') ? 'true' : 'false');
    });
});

// Dropdown (menu profil): tutup otomatis saat klik di luar.
document.addEventListener('click', (event) => {
    document.querySelectorAll('[data-dropdown]').forEach((menu) => {
        if (!menu.classList.contains('hidden') && !menu.contains(event.target)) {
            menu.classList.add('hidden');
        }
    });
});

// Konfirmasi sebelum submit form berbahaya: <form data-confirm="Yakin hapus?">
document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});

// Preview gambar sebelum upload: <input type="file" data-preview="#imgId">
document.querySelectorAll('input[type=file][data-preview]').forEach((input) => {
    input.addEventListener('change', () => {
        const img = document.querySelector(input.dataset.preview);
        const file = input.files?.[0];
        if (img && file) {
            img.src = URL.createObjectURL(file);
            img.classList.remove('hidden');
            img.parentElement?.querySelector('[data-preview-placeholder]')?.classList.add('hidden');
        }
    });
});

// Notifikasi (toast) hilang sendiri setelah 5 detik.
document.querySelectorAll('[data-toast]').forEach((toast) => {
    const close = () => {
        toast.style.transition = 'opacity .3s, transform .3s';
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(-6px)';
        setTimeout(() => toast.remove(), 300);
    };
    toast.querySelector('[data-toast-close]')?.addEventListener('click', close);
    setTimeout(close, 5000);
});

// Animasi muncul saat elemen masuk layar.
const revealItems = document.querySelectorAll('.reveal');
if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });
    revealItems.forEach((el) => observer.observe(el));
} else {
    revealItems.forEach((el) => el.classList.add('is-visible'));
}

// Angka yang menghitung naik: <span data-count="120">0</span>
document.querySelectorAll('[data-count]').forEach((el) => {
    const target = Number(el.dataset.count);
    const decimals = Number(el.dataset.decimals || 0);
    const start = performance.now();
    const step = (now) => {
        const progress = Math.min((now - start) / 1200, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = (target * eased).toLocaleString('id-ID', { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
        if (progress < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
});

// Input rating bintang: <div data-star-input> berisi radio name="rating" value 1..5
document.querySelectorAll('[data-star-input]').forEach((group) => {
    const labels = [...group.querySelectorAll('label')];
    const text = group.parentElement.querySelector('[data-star-text]');
    const words = ['', 'Buruk', 'Kurang', 'Cukup', 'Bagus', 'Luar biasa!'];
    const paint = (value) => labels.forEach((label, i) => {
        label.classList.toggle('text-amber-400', i < value);
        label.classList.toggle('text-slate-300', i >= value);
    });
    const checked = () => Number(group.querySelector('input:checked')?.value || 0);
    labels.forEach((label, i) => {
        label.addEventListener('mouseenter', () => paint(i + 1));
        label.addEventListener('click', () => { if (text) text.textContent = words[i + 1]; });
    });
    group.addEventListener('mouseleave', () => paint(checked()));
    paint(checked());
});

// ---------------------------------------------------------------------------
// Form pesanan: total harga dihitung langsung di browser (server tetap menghitung ulang).
// ---------------------------------------------------------------------------
const orderForm = document.querySelector('[data-order-form]');
if (orderForm) {
    const basePrice = Number(orderForm.dataset.price);
    // Harga bertingkat: pakai tier terbesar yang min_pax-nya <= jumlah peserta.
    const tiers = JSON.parse(orderForm.dataset.tiers || '[]');
    const priceFor = (people) => tiers.filter((t) => t.min_pax <= people).sort((a, b) => b.min_pax - a.min_pax)[0]?.price ?? basePrice;
    const dpPercent = Number(orderForm.dataset.dpPercent);
    const pax = orderForm.querySelector('[name=pax]');
    const date = orderForm.querySelector('[name=travel_date]');
    const addons = [...orderForm.querySelectorAll('[name="addons[]"]')];
    const out = (key) => orderForm.querySelector(`[data-out="${key}"]`);

    const update = () => {
        const people = Math.max(0, Number(pax.value || 0));
        const price = priceFor(people);
        let total = price * people;
        const rows = addons.filter((box) => box.checked).map((box) => {
            const qty = box.dataset.unit === 'orang' ? people : 1;
            const subtotal = Number(box.dataset.price) * qty;
            total += subtotal;
            return `<div class="flex justify-between gap-3"><span class="text-slate-500">${box.dataset.name} × ${qty}</span><span class="font-semibold">${rupiah(subtotal)}</span></div>`;
        });

        out('pax').textContent = people;
        out('per').textContent = rupiah(price);
        out('base').textContent = rupiah(price * people);
        out('addons').innerHTML = rows.join('');
        out('total').textContent = rupiah(total);
        out('dp').textContent = rupiah(Math.ceil(total * dpPercent / 100));
        out('date').textContent = date.value
            ? new Date(date.value + 'T00:00').toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })
            : 'Pilih tanggal berangkat';
    };

    [pax, date, ...addons].forEach((el) => {
        el.addEventListener('input', update);
        el.addEventListener('change', update);
    });
    update();
}

// Form paket (admin): sembunyikan baris itinerary yang melebihi durasi.
const packageForm = document.querySelector('[data-package-form]');
if (packageForm) {
    const duration = packageForm.querySelector('[data-duration]');
    const sync = () => packageForm.querySelectorAll('[data-day-row]').forEach((row) => {
        row.classList.toggle('hidden', Number(row.dataset.dayRow) > Number(duration.value || 1));
    });
    duration.addEventListener('input', sync);
    sync();

    // Tandai destinasi yang dipilih harinya.
    packageForm.querySelectorAll('select[name^="days["]').forEach((select) => {
        select.addEventListener('change', () => {
            const label = select.closest('label');
            label.classList.toggle('border-brand-400', !!select.value);
            label.classList.toggle('bg-brand-50/60', !!select.value);
            label.classList.toggle('border-slate-200', !select.value);
        });
    });
}

// Slideshow hero beranda: ganti foto tiap 6 detik, bisa diklik lewat titik.
const slideshow = document.querySelector('[data-slideshow]');
if (slideshow) {
    const slides = [...slideshow.querySelectorAll('[data-slide]')];
    const dots = [...document.querySelectorAll('[data-slide-dot]')];
    const label = document.querySelector('[data-slide-name]');
    let current = 0;
    let timer;
    const show = (index) => {
        slides[current].classList.replace('opacity-100', 'opacity-0');
        current = (index + slides.length) % slides.length;
        const slide = slides[current];
        slide.classList.replace('opacity-0', 'opacity-100');
        slide.classList.remove('animate-ken-burns');
        void slide.offsetWidth; // restart animasi zoom
        slide.classList.add('animate-ken-burns');
        dots.forEach((dot, i) => {
            dot.classList.toggle('w-8', i === current);
            dot.classList.toggle('bg-sun', i === current);
            dot.classList.toggle('w-3', i !== current);
            dot.classList.toggle('bg-white/40', i !== current);
        });
        if (label) label.textContent = slide.dataset.slide;
    };
    const start = () => { clearInterval(timer); timer = setInterval(() => show(current + 1), 6000); };
    dots.forEach((dot) => dot.addEventListener('click', () => { show(Number(dot.dataset.slideDot)); start(); }));
    if (slides.length > 1) start();
}

// Tombol kembali ke atas muncul setelah scroll.
const backToTop = document.querySelector('[data-back-to-top]');
if (backToTop) {
    const toggle = () => {
        const show = window.scrollY > 600;
        backToTop.classList.toggle('opacity-0', !show);
        backToTop.classList.toggle('translate-y-4', !show);
        backToTop.classList.toggle('pointer-events-none', !show);
    };
    window.addEventListener('scroll', toggle, { passive: true });
    backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    toggle();
}

// Saring daftar: <input data-filter-list="#list">, item diberi data-filter-item="teks".
document.querySelectorAll('[data-filter-list]').forEach((input) => {
    const items = document.querySelectorAll(`${input.dataset.filterList} [data-filter-item]`);
    input.addEventListener('input', () => {
        const q = input.value.trim().toLowerCase();
        items.forEach((item) => item.classList.toggle('hidden', q !== '' && !item.dataset.filterItem.includes(q)));
    });
});

// Navbar transparan di atas foto berubah solid setelah di-scroll.
const navbar = document.querySelector('header[data-navbar].fixed');
if (navbar) {
    const solid = () => {
        const on = window.scrollY > 40;
        navbar.classList.toggle('bg-brand-950/90', on);
        navbar.classList.toggle('backdrop-blur-xl', on);
        navbar.classList.toggle('shadow-lg', on);
    };
    window.addEventListener('scroll', solid, { passive: true });
    solid();
}

// ---------------------------------------------------------------------------
// Grafik dashboard: <canvas data-chart="bar|line|doughnut" data-values='{"labels":[],"data":[]}'>
// ---------------------------------------------------------------------------
Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
Chart.defaults.color = '#64748b';

document.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
    const type = canvas.dataset.chart;
    const { labels, data } = JSON.parse(canvas.dataset.values);
    const money = canvas.dataset.format === 'rupiah';
    const ctx = canvas.getContext('2d');

    let background = '#0b7d73';
    if (type === 'line') {
        const gradient = ctx.createLinearGradient(0, 0, 0, canvas.parentElement.clientHeight || 260);
        gradient.addColorStop(0, 'rgba(18, 156, 141, .35)');
        gradient.addColorStop(1, 'rgba(18, 156, 141, 0)');
        background = gradient;
    }
    if (type === 'doughnut') {
        background = ['#0b7d73', '#f6a63a', '#0ea5e9', '#e11d48', '#a855f7', '#64748b'];
    }

    new Chart(canvas, {
        type,
        data: {
            labels,
            datasets: [{
                data,
                backgroundColor: background,
                hoverBackgroundColor: type === 'bar' ? '#0d645d' : undefined,
                borderColor: type === 'line' ? '#0b7d73' : (type === 'doughnut' ? '#fff' : undefined),
                borderWidth: type === 'doughnut' ? 3 : 2,
                borderRadius: type === 'bar' ? 8 : 0,
                maxBarThickness: 42,
                fill: type === 'line',
                tension: 0.35,
                pointRadius: type === 'line' ? 0 : undefined,
                pointHoverRadius: 5,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: type === 'doughnut' ? '68%' : undefined,
            interaction: { intersect: false, mode: 'index' },
            plugins: {
                legend: { display: type === 'doughnut', position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 16 } },
                tooltip: {
                    backgroundColor: '#032625',
                    padding: 12,
                    cornerRadius: 10,
                    callbacks: { label: (c) => ' ' + (money ? rupiah(c.parsed.y ?? c.parsed) : (c.parsed.y ?? c.parsed) + ' pesanan') },
                },
            },
            scales: type === 'doughnut' ? {} : {
                x: { grid: { display: false }, ticks: { maxRotation: 0, autoSkipPadding: 12 } },
                y: {
                    beginAtZero: true,
                    border: { display: false },
                    grid: { color: '#f1f5f9' },
                    ticks: {
                        precision: 0,
                        callback: (v) => money ? (v >= 1e6 ? (v / 1e6).toLocaleString('id-ID') + ' jt' : (v / 1e3) + ' rb') : v,
                    },
                },
            },
        },
    });
});

// Tombol "Salin link" di halaman detail paket.
document.querySelectorAll('[data-copy-link]').forEach((button) => {
    button.addEventListener('click', async () => {
        await navigator.clipboard?.writeText(button.dataset.copyLink);
        const label = button.textContent;
        button.textContent = 'Tersalin ✓';
        setTimeout(() => (button.textContent = label), 1800);
    });
});

// Cuaca langsung (Open-Meteo, gratis tanpa API key) untuk widget di beranda.
const weather = document.querySelector('[data-weather]');
if (weather) {
    const spots = JSON.parse(weather.dataset.weather);
    const codes = [
        [[0], '☀️', 'Cerah'], [[1, 2], '🌤️', 'Cerah berawan'], [[3], '☁️', 'Berawan'],
        [[45, 48], '☁️', 'Berkabut'], [[51, 53, 55, 56, 57], '🌦️', 'Gerimis'],
        [[61, 63, 65, 66, 67, 80, 81, 82], '🌧️', 'Hujan'], [[95, 96, 99], '⛈️', 'Badai petir'],
    ];
    const describe = (code) => codes.find(([list]) => list.includes(code)) ?? [[], '🌡️', 'Tidak diketahui'];
    const url = 'https://api.open-meteo.com/v1/forecast?timezone=Asia%2FJakarta&current=temperature_2m,weather_code,wind_speed_10m'
        + '&latitude=' + spots.map((s) => s[1]).join(',') + '&longitude=' + spots.map((s) => s[2]).join(',');

    fetch(url)
        .then((r) => r.json())
        .then((data) => {
            [].concat(data).forEach((place, i) => {
                const row = weather.querySelector(`[data-weather-row="${i}"]`);
                const [, icon, label] = describe(place.current.weather_code);
                row.querySelector('[data-w="icon"]').textContent = icon;
                row.querySelector('[data-w="label"]').textContent = `${label} · angin ${Math.round(place.current.wind_speed_10m)} km/j`;
                row.querySelector('[data-w="temp"]').textContent = Math.round(place.current.temperature_2m) + '°';
            });
        })
        .catch(() => weather.querySelectorAll('[data-w="label"]').forEach((el) => (el.textContent = 'Cuaca tidak bisa dimuat')));
}

// ---------------------------------------------------------------------------
// Google Maps embed: klik destinasi di daftar -> iframe pindah ke lokasinya.
// ---------------------------------------------------------------------------
document.querySelectorAll('[data-gmap]').forEach((box) => {
    const frame = box.querySelector('[data-gmap-frame]');
    let current = { lat: null, lng: null };
    let type = 'k'; // k = satelit, m = peta jalan
    const src = () => `https://maps.google.com/maps?q=${current.lat},${current.lng}&t=${type}&z=13&hl=id&output=embed`;

    const items = box.querySelectorAll('[data-gmap-item]');
    const first = [...items].find((b) => b.classList.contains('ring-1')) || items[0];
    if (first) current = { lat: first.dataset.lat, lng: first.dataset.lng };

    items.forEach((button) => {
        button.addEventListener('click', () => {
            current = { lat: button.dataset.lat, lng: button.dataset.lng };
            frame.src = src();
            box.querySelector('[data-gmap-name]').textContent = button.dataset.name;
            box.querySelector('[data-gmap-meta]').textContent = button.dataset.meta;
            box.querySelector('[data-gmap-detail]').href = button.dataset.url;
            box.querySelector('[data-gmap-route]').href = `https://www.google.com/maps/dir/?api=1&destination=${current.lat},${current.lng}`;
            items.forEach((b) => b.classList.toggle('bg-white', b === button));
            items.forEach((b) => b.classList.toggle('shadow-sm', b === button));
            items.forEach((b) => b.classList.toggle('ring-1', b === button));
            items.forEach((b) => b.classList.toggle('ring-brand-200', b === button));
        });
    });

    box.querySelectorAll('[data-gmap-type]').forEach((button, _, all) => {
        button.addEventListener('click', () => {
            type = button.dataset.gmapType;
            frame.src = src();
            all.forEach((b) => {
                b.classList.toggle('bg-brand-700', b === button);
                b.classList.toggle('text-white', b === button);
                b.classList.toggle('text-slate-600', b !== button);
            });
        });
    });

    box.querySelectorAll('[data-gmap-filter]').forEach((button, _, all) => {
        button.addEventListener('click', () => {
            const wanted = button.dataset.gmapFilter;
            box.querySelectorAll('[data-gmap-row]').forEach((row) => {
                row.hidden = Boolean(wanted) && row.dataset.gmapRow !== wanted;
            });
            all.forEach((b) => {
                const active = b === button;
                b.classList.toggle('bg-brand-700', active);
                b.classList.toggle('text-white', active);
                b.classList.toggle('bg-white', !active);
                b.classList.toggle('text-slate-600', !active);
            });
        });
    });
});

// ===== Trip finder (beranda): hitung paket yang cocok secara langsung =====
// Aturan sama dengan filter di PackageController: kategori destinasi, durasi (4 = 4 hari ke atas), tipe trip.
document.querySelectorAll('[data-finder]').forEach((form) => {
    const packages = JSON.parse(form.dataset.packages || '[]');
    const count = form.querySelector('[data-finder-count]');
    const note = form.querySelector('[data-finder-note]');
    const submit = form.querySelector('[data-finder-submit]');

    const update = () => {
        const value = (name) => form.querySelector(`input[name="${name}"]:checked`)?.value;
        const kategori = value('kategori');
        const durasi = Number(value('durasi') || 0);
        const tipe = value('tipe');

        const match = packages.filter((p) =>
            (!kategori || p.c.includes(kategori)) &&
            (!durasi || (durasi >= 4 ? p.d >= 4 : p.d === durasi)) &&
            (!tipe || p.t === tipe));

        count.textContent = match.length;
        note.textContent = match.length
            ? 'Mulai ' + rupiah(Math.min(...match.map((p) => p.p)))
            : 'Belum ada, coba ubah pilihan atau minta trip custom';
        submit.disabled = match.length === 0;
        submit.classList.toggle('opacity-50', match.length === 0);
    };

    // Klik lagi pilihan yang sudah aktif = batalkan pilihan itu.
    form.querySelectorAll('input[type=radio]').forEach((input) => {
        input.closest('label').addEventListener('pointerdown', () => (input.dataset.was = input.checked ? '1' : ''));
        input.closest('label').addEventListener('click', (event) => {
            if (input.dataset.was === '1') {
                event.preventDefault();
                input.checked = false;
                input.dataset.was = '';
                update();
            }
        });
    });

    form.addEventListener('change', update);
    form.addEventListener('reset', () => setTimeout(update));
});
