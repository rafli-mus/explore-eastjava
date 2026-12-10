"""
Cari kandidat foto di Wikimedia Commons untuk daftar kebutuhan, lalu buat lembar kontak
(gambar kecil bernomor) supaya bisa dicek visual satu per satu sebelum dipakai.

Pemakaian: python -I tools/foto/cari_foto.py <root-projek> <kebutuhan.json> <folder-keluaran>
kebutuhan.json: [{"key": "paket/slug", "min": 1920, "q": ["kata kunci", "Category:Nama"]}, ...]
Hasil: <keluaran>/kandidat.json dan <keluaran>/lembar-NN.jpg
"""
import json
import sys
import urllib.parse
from pathlib import Path

sys.path.insert(0, str(Path(__file__).parent))
import commons  # noqa: E402
commons.JEDA = 6  # gambar kecil (500 px) untuk lembar kontak
from PIL import Image, ImageDraw, ImageFont  # noqa: E402

root, spec_file, out = Path(sys.argv[1]), Path(sys.argv[2]), Path(sys.argv[3])
out.mkdir(parents=True, exist_ok=True)
credits = json.loads((root / 'database/data/photo-credits.json').read_text(encoding='utf-8'))
dipakai = {urllib.parse.unquote(c['source'].split('/wiki/')[1]).replace('_', ' ') for c in credits.values() if '/wiki/' in c.get('source', '')}
spec = json.loads(spec_file.read_text(encoding='utf-8'))
PER_ITEM = 5

simpanan = out / 'kandidat.json'
kandidat = json.loads(simpanan.read_text(encoding='utf-8')) if simpanan.exists() else {}
for item in spec:
    if item['key'] in kandidat:  # sudah dicari sebelumnya (skrip bisa dilanjutkan)
        continue
    judul = []
    for q in item['q']:
        try:
            judul += commons.kategori(q[9:]) if q.startswith('Category:') else commons.cari(q, 40)
        except Exception as e:
            print('gagal cari', q, e)
    judul = [t for t in dict.fromkeys(judul) if t not in dipakai and t.lower().endswith(('.jpg', '.jpeg'))]
    info = commons.info(judul[:120], width=500) if judul else {}
    cocok = []
    for t in judul:
        i = info.get(t)
        if not i or not commons.LISENSI_BEBAS.match(i['license'] or ''):
            continue
        if i['w'] < item.get('min', 1600) or i['w'] < i['h'] * 1.15:  # HD dan lanskap
            continue
        cocok.append({'title': t, **i})
    kandidat[item['key']] = cocok[:PER_ITEM]
    simpanan.write_text(json.dumps(kandidat, ensure_ascii=False, indent=1), encoding='utf-8')
    print(item['key'], len(judul), 'hasil,', len(cocok), 'lolos', flush=True)

# Lembar kontak: 3 item per lembar, 8 gambar per baris.
font = ImageFont.load_default()
items = list(kandidat.items())
TW, TH = 330, 210
for n in range(0, len(items), 3):
    lembar = Image.new('RGB', (TW * PER_ITEM, (TH + 40) * 3), 'white')
    d = ImageDraw.Draw(lembar)
    for r, (key, daftar) in enumerate(items[n:n + 3]):
        y = r * (TH + 40)
        d.text((4, y + 2), key, fill='black', font=font)
        for c, k in enumerate(daftar):
            f = out / 'thumb' / f'{key.replace("/", "_")}-{c}.jpg'
            f.parent.mkdir(exist_ok=True)
            try:
                if not f.exists():
                    commons.unduh(k['thumb'], f)
                im = Image.open(f).convert('RGB')
                im.thumbnail((TW - 6, TH - 6))
                lembar.paste(im, (c * TW + 3, y + 20))
                d.rectangle([c * TW + 3, y + 20, c * TW + 30, y + 36], fill='yellow')
                d.text((c * TW + 6, y + 22), str(c), fill='black', font=font)
            except Exception as e:
                print('gagal thumb', key, c, e)
    lembar.save(out / f'lembar-{n // 3:02d}.jpg', quality=80)
print('selesai', len(items), 'item')
