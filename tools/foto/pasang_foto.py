"""
Pasang foto yang sudah dipilih (setelah dicek visual di lembar kontak) ke database/data
dan tulis kreditnya ke photo-credits.json.

Pemakaian: python -I tools/foto/pasang_foto.py <root-projek> <kandidat.json> <pilihan.json>
pilihan.json: {"paket/slug": ["kunci-di-kandidat", indeks, "tempat (opsional, untuk penginapan)"], ...}
Foto disimpan JPEG kualitas 85, lebar 1920 px (thumbnail standar Wikimedia) atau ukuran asli bila lebih kecil.
Berhenti dengan galat bila satu file Commons dipilih untuk dua item.
"""
import json
import sys
import urllib.parse
from pathlib import Path

sys.path.insert(0, str(Path(__file__).parent))
import commons  # noqa: E402

root, kandidat_file, pilihan_file = Path(sys.argv[1]), Path(sys.argv[2]), Path(sys.argv[3])
data = root / 'database' / 'data'
credits_file = data / 'photo-credits.json'
credits = json.loads(credits_file.read_text(encoding='utf-8'))
kandidat = json.loads(kandidat_file.read_text(encoding='utf-8'))
pilihan = json.loads(pilihan_file.read_text(encoding='utf-8'))
folder = {'paket': 'photos-paket', 'penginapan': 'photos-penginapan', 'artikel': 'photos-artikel', 'galeri': 'photos-galeri'}

# satu file Commons hanya boleh dipakai sekali (termasuk foto yang sudah ada)
dipakai = {urllib.parse.unquote(c['source'].split('/wiki/')[1]).replace('_', ' '): k
           for k, c in credits.items() if '/wiki/' in c.get('source', '') and k not in pilihan}
judul = {}
for key, (dari, i, *tempat) in pilihan.items():
    t = kandidat[dari][i]['title']
    if t in dipakai or t in judul.values():
        sys.exit(f'GANDA: {t} untuk {key} (sudah dipakai {dipakai.get(t) or [k for k, v in judul.items() if v == t]})')
    judul[key] = t

info = commons.info(list(judul.values()), width=1920)
for key, t in judul.items():
    jenis, slug = key.split('/') if '/' in key else ('', key)  # tanpa awalan = foto utama destinasi
    tujuan = data / (folder[jenis] if jenis else 'photos') / f'{slug}.jpg'
    tujuan.parent.mkdir(exist_ok=True)
    if tujuan.exists() and credits.get(key, {}).get('source', '').endswith(urllib.parse.quote(t.replace(' ', '_'))):
        print('ADA', key)
        continue
    i = info[t]
    sementara = tujuan.with_suffix('.unduh')
    commons.unduh(i['thumb'], sementara)
    ukuran = commons.simpan_jpg(sementara, tujuan, maks=1920)
    sementara.unlink()
    credits[key] = {
        'title': t.removeprefix('File:').rsplit('.', 1)[0],
        'author': i['author'],
        'license': i['license'],
        'source': 'https://commons.wikimedia.org/wiki/' + urllib.parse.quote(t.replace(' ', '_')),
    }
    if len(pilihan[key]) > 2:
        credits[key]['tempat'] = pilihan[key][2]
    credits_file.write_text(json.dumps(credits, ensure_ascii=False, indent=4) + '\n', encoding='utf-8')
    print('PASANG', key, ukuran, i['license'], flush=True)
print('selesai')
