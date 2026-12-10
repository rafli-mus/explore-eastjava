"""
Unduh ulang foto yang sudah ada (sesuai sumber di photo-credits.json) dalam resolusi tinggi (lebar <= 2400 px).
Gambar tetap sama, hanya resolusinya naik. Hasil ditulis ke folder sementara dulu, lalu disalin
hanya jika lebih lebar dari file lama.

Pemakaian: python -I tools/foto/unduh_ulang.py <root-projek> <folder-sementara>
"""
import json
import shutil
import sys
import urllib.parse
from pathlib import Path

sys.path.insert(0, str(Path(__file__).parent))
import commons  # noqa: E402
from PIL import Image  # noqa: E402

root, tmp = Path(sys.argv[1]), Path(sys.argv[2])
tmp.mkdir(parents=True, exist_ok=True)
data = root / 'database' / 'data'
credits = json.loads((data / 'photo-credits.json').read_text(encoding='utf-8'))
folder = {'': data / 'photos', 'paket/': data / 'photos-paket', 'artikel/': data / 'photos-artikel', 'galeri/': data / 'photos-galeri',
          'penginapan/': data / 'photos-penginapan', 'home/': root / 'public' / 'images' / 'home'}

tugas = {}
for key, c in credits.items():
    prefix = key.split('/')[0] + '/' if '/' in key else ''
    nama = key.split('/')[-1]
    if prefix not in folder:
        continue
    f = folder[prefix] / f'{nama}.jpg'
    if f.exists() and 'commons.wikimedia.org/wiki/' in c.get('source', ''):
        title = urllib.parse.unquote(c['source'].split('/wiki/')[1]).replace('_', ' ')
        tugas[title] = f

info = commons.info(list(tugas))
for title, f in tugas.items():
    i = info.get(title)
    lama = Image.open(f).size
    if lama[0] > 2400:  # terlalu besar untuk web: perkecil ke 2400 px
        print('PERKECIL', f.name, lama, '->', commons.simpan_jpg(f, f), flush=True)
        continue
    if not i:
        print('TIDAK ADA INFO', title, flush=True)
        continue
    if lama[0] >= min(i['w'], 1920):
        print('SUDAH MAKS', f.name, lama)
        continue
    sementara = tmp / f.name
    commons.unduh(i['thumb'], sementara)
    if Image.open(sementara).size[0] > lama[0]:
        ukuran = commons.simpan_jpg(sementara, sementara.with_suffix('.tmp.jpg'))
        shutil.move(str(sementara.with_suffix('.tmp.jpg')), f)
        print('NAIK', f.name, lama, '->', ukuran, flush=True)
    else:
        print('TETAP', f.name, lama, 'asli', (i['w'], i['h']))
