"""
Cek foto sumber di database/data dan public/images:
- lebar asli di bawah ambang (hero/sampul >= 1920 px, lainnya >= 1600 px)
- file kembar (isi sama, md5)
- foto tanpa kredit di photo-credits.json

Pemakaian: python -I tools/foto/cek_foto.py <root-projek>
"""
import hashlib
import json
import sys
from pathlib import Path

from PIL import Image

root = Path(sys.argv[1] if len(sys.argv) > 1 else '.')
data = root / 'database' / 'data'
credits = json.loads((data / 'photo-credits.json').read_text(encoding='utf-8'))

# folder sumber -> (awalan kunci kredit, lebar minimum)
folders = {
    'photos': ('', 1600),
    'photos-paket': ('paket/', 1920),
    'photos-penginapan': ('penginapan/', 1600),
    'photos-artikel': ('artikel/', 1920),
    'photos-galeri': ('galeri/', 1600),
}

hashes = {}
kecil, tanpa_kredit = [], []
for folder, (prefix, minimum) in folders.items():
    for f in sorted((data / folder).glob('*.jpg')) if (data / folder).exists() else []:
        w, h = Image.open(f).size
        if w < minimum:
            kecil.append(f'{folder}/{f.name} {w}x{h} (min {minimum})')
        key = prefix + f.stem
        if key not in credits:
            tanpa_kredit.append(f'{folder}/{f.name} (kunci {key})')
        hashes.setdefault(hashlib.md5(f.read_bytes()).hexdigest(), []).append(f'{folder}/{f.name}')

for f in sorted((root / 'public' / 'images' / 'home').glob('*.jpg')):
    hashes.setdefault(hashlib.md5(f.read_bytes()).hexdigest(), []).append(f'public/images/home/{f.name}')

kembar = [v for v in hashes.values() if len(v) > 1]
print(f'== {sum(len(v) for v in hashes.values())} file, {len(kecil)} kecil, {len(kembar)} kembar, {len(tanpa_kredit)} tanpa kredit')
for x in kecil:
    print('KECIL', x)
for v in kembar:
    print('KEMBAR', ' = '.join(v))
for x in tanpa_kredit:
    print('KREDIT', x)
