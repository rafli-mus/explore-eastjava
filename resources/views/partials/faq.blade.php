{{-- Daftar FAQ (dipakai di beranda & halaman kontak). @include('partials.faq', ['limit' => 5]) --}}
@php
    $faqs = [
        ['Apa bedanya open trip dan private trip?', 'Open trip berangkat bersama peserta lain dengan harga flat per orang dan jadwal tetap. Private trip khusus rombonganmu: jadwal fleksibel, dan harga per orang makin murah jika pesertanya makin banyak.'],
        ['Bagaimana cara memesan?', 'Pilih paket, klik "Pesan paket ini", isi tanggal, jumlah peserta, add-on, dan titik jemput. Setelah pesanan dibuat, transfer DP lalu upload bukti di halaman pesanan.'],
        ['Berapa DP yang harus dibayar?', 'Minimal '.config('wisata.dp_percent').'% dari total, atau boleh langsung lunas. Sisa pembayaran dilunasi sebelum hari keberangkatan.'],
        ['Kalau tidak bayar dalam '.config('wisata.payment_deadline_hours').' jam?', 'Pesanan tanpa bukti bayar akan dibatalkan otomatis oleh sistem. Kamu bisa memesan ulang kapan saja.'],
        ['Apakah bisa batal?', 'Bisa, gratis, selama belum ada pembayaran yang diverifikasi. Setelah DP diverifikasi, hubungi admin untuk pembatalan atau reschedule.'],
        ['Apakah pendakian Ijen aman untuk anak dan lansia?', 'Jalur Ijen ±3 km menanjak. Tersedia add-on troli Ijen. Pengelola mewajibkan surat keterangan sehat dan jalur bisa ditutup saat gas belerang tinggi.'],
        ['Bisa gabung Bromo dan Ijen sekaligus?', 'Bisa. Pilih paket overland (Bromo–Ijen atau Tumpak Sewu–Bromo–Ijen), atau minta trip custom lewat halaman kontak.'],
        ['Apakah ini agen perjalanan sungguhan?', 'Bukan. Explore EastJava adalah proyek demo (tugas kuliah). Foto destinasi asli dari Wikimedia Commons dengan kredit, harga adalah estimasi, sedangkan akun, pesanan, dan ulasan adalah data contoh.'],
        ['Apakah harga di website sudah pasti?', 'Harga adalah estimasi dan bisa berubah saat musim libur. Harga final tercatat di pesananmu saat dibuat dan tidak berubah setelahnya.'],
    ];
@endphp

@foreach (array_slice($faqs, 0, $limit ?? count($faqs)) as [$question, $answer])
    <details class="group card rounded-2xl p-5 open:border-brand-300" @if ($loop->first) open @endif>
        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-slate-900">
            {{ $question }}
            <span class="grid size-7 shrink-0 place-items-center rounded-full bg-brand-50 text-brand-700 transition group-open:rotate-45">+</span>
        </summary>
        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $answer }}</p>
    </details>
@endforeach
