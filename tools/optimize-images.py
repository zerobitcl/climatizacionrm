"""Optimiza las fotos originales del cliente -> assets/img. No se sube al hosting.
Uso: python tools/optimize-images.py
Salida: WebP sin metadatos EXIF (se elimina GPS y datos del dispositivo)."""
import glob, os
from PIL import Image, ImageDraw

SRC = r'C:\Users\Eduar\.cursor\projects\g-Mi-unidad-Cursor-Clima-capital\assets'
OUT = os.path.join(os.path.dirname(os.path.dirname(os.path.abspath(__file__))), 'assets', 'img')

def src(key):
    return Image.open(glob.glob(os.path.join(SRC, f'*at_{key}-*.jpg'))[0]).convert('RGB')

def crop(im, box, size):
    return im.crop(box).resize(size, Image.LANCZOS)

def save(im, name, q=78):
    im.save(os.path.join(OUT, name), 'WEBP', quality=q, method=6)
    print(name, os.path.getsize(os.path.join(OUT, name)) // 1024, 'KB')

# Hero 4:5. Se recorta el borde inferior: elimina la marca de fecha de la cámara.
save(crop(src('09.37.32__2_'), (0, 0, 768, 960), (640, 800)), 'instalacion-aire-acondicionado-tecnico-samsung.webp')

# Galería 4:3 (800x600). Para fotos verticales se elige la franja (top) que contiene el equipo.
G = [
    ('09.42.55__1_', (0, 100, 1024, 868),  'instalacion-split-clark-vacio-manometros.webp'),   # 1024x768 completa
    ('09.42.56',    (0, 0, 1024, 768),    'instalacion-split-clark-unidad-interior-condensadora.webp'),
    ('09.42.55',    (0, 0, 1024, 768),    'instalacion-condensadora-snw-soporte-metalico.webp'),
    ('09.37.31',    (0, 0, 1024, 768),    'instalacion-split-muro-clark-living.webp'),
    ('09.37.35',    (0, 0, 1024, 768),    'instalacion-condensadora-clark-balcon-departamento.webp'),
    ('09.42.54',     (0, 330, 768, 906),   'instalacion-split-piso-cielo-sala-amplia.webp'),
    ('09.37.30',    (0, 300, 768, 876),   'instalacion-condensadora-samsung-balcon-edificio.webp'),
    ('09.37.39',     (0, 430, 768, 1006),  'instalacion-condensadora-clark-fachada-casa.webp'),
    ('09.37.36',     (0, 190, 768, 766),   'instalacion-split-muro-samsung-departamento.webp'),
]
for key, box, name in G:
    im = src(key)
    if box[3] > im.height:               # foto horizontal: sin recorte vertical
        box = (0, 0, im.width, im.height)
    save(crop(im, box, (800, 600)), name)

# Logo: la imagen original trae fondo negro sin alfa -> máscara circular con transparencia.
lg = src('09.42.56__1_')
mask = Image.new('L', lg.size, 0)
ImageDraw.Draw(mask).ellipse((78, 78, 946, 946), fill=255)
lg = lg.convert('RGBA'); lg.putalpha(mask)
lg = lg.crop((78, 78, 946, 946)).resize((160, 160), Image.LANCZOS)
lg.save(os.path.join(OUT, 'boreal-integrales-spa-logo.png'), optimize=True)

# OG 1200x630
og = src('09.42.55__1_').crop((0, 100, 1024, 638)).resize((1200, 630), Image.LANCZOS)
og.save(os.path.join(OUT, 'climatizacion-rm-og-instalacion-split.jpg'), quality=80, optimize=True, progressive=True)
# --- Logo Climatización RM (original: JPG con fondo hueso) ---
import numpy as np, glob as _g
L = Image.open(_g.glob(os.path.join(SRC, 'Gemini*7db28h*.jpg'))[0]).convert('RGB')
BG = np.array(L.getpixel((5, 5)), dtype=float)

def to_alpha(im):
    """Quita el fondo claro conservando el antialias: alpha = máxima 'oscuridad' relativa al fondo."""
    a = np.asarray(im, dtype=float)
    alpha = np.clip(((BG - a) / BG).max(axis=2) * 1.04, 0, 1)
    alpha[alpha < 0.03] = 0
    safe = np.maximum(alpha, 1e-3)[..., None]
    rgb = np.clip((a - BG * (1 - alpha[..., None])) / safe, 0, 255)
    return Image.fromarray(np.dstack([rgb, alpha * 255]).astype('uint8'), 'RGBA')

mark = L.crop((280, 219, 744, 683))                    # solo el isotipo
mark_a = to_alpha(mark)
mark_a.resize((96, 96), Image.LANCZOS).save(os.path.join(OUT, 'climatizacion-rm-isotipo.webp'), 'WEBP', quality=90, method=6)
L.resize((512, 512), Image.LANCZOS).save(os.path.join(OUT, 'logo-climatizacion-rm.webp'), 'WEBP', quality=88, method=6)  # schema.org logo

# Favicons: isotipo sobre fondo hueso (el alfa se ve mal en pestañas oscuras)
def icon(px, pad):
    c = Image.new('RGB', (px, px), tuple(int(v) for v in BG))
    m = mark_a.resize((int(px * (1 - 2 * pad)),) * 2, Image.LANCZOS)
    c.paste(m, (int(px * pad),) * 2, m)
    return c
icon(180, .12).save(os.path.join(OUT, 'apple-touch-icon.png'), optimize=True)
icon(192, .10).save(os.path.join(OUT, 'icon-192.png'), optimize=True)
icon(512, .10).save(os.path.join(OUT, 'icon-512.png'), optimize=True)
icon(256, .04).save(os.path.join(OUT, '..', '..', 'favicon.ico'), sizes=[(16, 16), (32, 32), (48, 48)])
print('ok')
