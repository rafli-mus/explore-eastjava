"""
Pembantu Wikimedia Commons: info file (ukuran, lisensi, penulis) dan unduh versi resolusi tinggi.
Dipakai oleh unduh_ulang.py dan cari_foto.py. Tidak mengirim data pribadi apa pun.
"""
import json
import re
import time
import urllib.parse
import urllib.request

JEDA = 20
API = 'https://commons.wikimedia.org/w/api.php'
UA = {'User-Agent': 'ExploreEastJavaPhotoTool/1.0 (student demo project)'}


def _get(params):
    url = API + '?' + urllib.parse.urlencode({**params, 'format': 'json', 'formatversion': 2})
    for coba in range(6):
        try:
            time.sleep(1)
            with urllib.request.urlopen(urllib.request.Request(url, headers=UA), timeout=60) as r:
                return json.load(r)
        except Exception as e:
            print('  api coba ulang', coba + 1, type(e).__name__, getattr(e, 'code', ''), flush=True)
            time.sleep(15 + coba * 20)
    raise RuntimeError('gagal: ' + url)


def _bersih(html):
    return re.sub(r'\s+', ' ', re.sub(r'<[^>]+>', '', html or '')).strip()


def info(titles, width=1920):  # 1920 = ukuran thumbnail standar Wikimedia (ukuran lain sering ditolak 429)
    """titles: list 'File:...'. Hasil: dict title -> {w,h,url,thumb,author,license,mime}."""
    hasil = {}
    for i in range(0, len(titles), 40):
        d = _get({'action': 'query', 'titles': '|'.join(titles[i:i + 40]), 'prop': 'imageinfo',
                  'iiprop': 'url|size|extmetadata|mime', 'iiurlwidth': width})
        for p in d.get('query', {}).get('pages', []):
            ii = (p.get('imageinfo') or [None])[0]
            if not ii:
                continue
            m = ii.get('extmetadata', {})
            hasil[p['title']] = {
                'w': ii['width'], 'h': ii['height'], 'url': ii['url'], 'mime': ii.get('mime'),
                'thumb': ii.get('thumburl') if ii['width'] > width else ii['url'],
                'author': _bersih(m.get('Artist', {}).get('value')) or 'Tidak diketahui',
                'license': _bersih(m.get('LicenseShortName', {}).get('value')),
                'desc': _bersih(m.get('ImageDescription', {}).get('value'))[:200],
            }
    return hasil


def cari(query, limit=30):
    """Cari file foto di Commons (namespace File)."""
    d = _get({'action': 'query', 'list': 'search', 'srsearch': query + ' filetype:bitmap', 'srnamespace': 6, 'srlimit': limit})
    return [s['title'] for s in d.get('query', {}).get('search', [])]


def kategori(cat, limit=200):
    d = _get({'action': 'query', 'list': 'categorymembers', 'cmtitle': 'Category:' + cat, 'cmtype': 'file', 'cmlimit': limit})
    return [s['title'] for s in d.get('query', {}).get('categorymembers', [])]


def unduh(url, tujuan):
    url = url.split('?')[0]
    for coba in range(6):
        try:
            time.sleep(JEDA)  # sopan ke server Wikimedia (batas unduhan ketat)
            with urllib.request.urlopen(urllib.request.Request(url, headers=UA), timeout=120) as r:
                data = r.read()
            open(tujuan, 'wb').write(data)
            return
        except Exception as e:
            print('  coba ulang', coba + 1, type(e).__name__, getattr(e, 'code', ''), flush=True)
            time.sleep(60 + coba * 60)
    raise RuntimeError('gagal unduh: ' + url)


def simpan_jpg(sumber, tujuan, maks=2400):
    """Simpan sebagai JPEG kualitas 85, lebar maksimal `maks` px."""
    from PIL import Image
    im = Image.open(sumber).convert('RGB')
    if im.size[0] > maks:
        im = im.resize((maks, round(im.size[1] * maks / im.size[0])), Image.LANCZOS)
    im.save(tujuan, 'JPEG', quality=85, optimize=True, progressive=True)
    return im.size


LISENSI_BEBAS = re.compile(r'^(CC0|CC BY(-SA)? [0-9.]+|Public domain|PD.*|CC BY-SA [0-9.]+ .*)$', re.I)
