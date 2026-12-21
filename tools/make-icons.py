"""Make the site icon from brand/emblem-full.jpg: cut out the pink circle (drops the
black corners and outer flowers) onto a transparent 512x512 PNG, plus a preview sheet.
Run: python3 tools/make-icons.py"""
from PIL import Image, ImageDraw, ImageFont
import os
SRC, OUT = 'brand/emblem-full.jpg', 'brand/out'
CX = CY = 255.5; R = 243.0                      # measured: pink circle spans x/y 12..499
os.makedirs(OUT, exist_ok=True)
src = Image.open(SRC).convert('RGB')
S = 4                                           # supersampled mask for a smooth edge
mask = Image.new('L', (512 * S, 512 * S), 0)
ImageDraw.Draw(mask).ellipse([(CX - R) * S, (CY - R) * S, (CX + R) * S, (CY + R) * S], fill=255)
mask = mask.resize((512, 512), Image.LANCZOS)
cut = src.copy(); cut.putalpha(mask)
box = (int(CX - R) - 1, int(CY - R) - 1, int(CX + R) + 2, int(CY + R) + 2)
icon = cut.crop(box).resize((512, 512), Image.LANCZOS)
icon.save(f'{OUT}/site-icon-512.png', optimize=True)
for s in (16, 32, 48, 180, 192):
    icon.resize((s, s), Image.LANCZOS).save(f'{OUT}/site-icon-{s}.png', optimize=True)

# Preview: fake browser tabs in light and dark, actual pixel sizes, plus 3x zoom.
def tab(bg, fg, ico, title):
    t = Image.new('RGBA', (260, 36), bg); d = ImageDraw.Draw(t)
    t.alpha_composite(ico.resize((16, 16), Image.LANCZOS), (12, 10))
    try: f = ImageFont.truetype('/System/Library/Fonts/SFNS.ttf', 13)
    except Exception: f = ImageFont.load_default()
    d.text((36, 10), title, fill=fg, font=f); return t
full = src.convert('RGBA')
rows = []
for name, ico in (('Cut-out (recommended)', icon), ('Full emblem as-is', full)):
    r = Image.new('RGBA', (900, 60), (255, 255, 255, 255))
    r.alpha_composite(tab((222, 225, 230, 255), (30, 30, 30, 255), ico, 'Donate – PanRelief'), (0, 12))
    r.alpha_composite(tab((40, 40, 44, 255), (235, 235, 235, 255), ico, 'Donate – PanRelief'), (270, 12))
    for i, s in enumerate((16, 32, 48)):
        z = ico.resize((s, s), Image.LANCZOS).resize((s * 3 if s < 48 else 48, s * 3 if s < 48 else 48), Image.NEAREST) if s < 48 else ico.resize((48, 48), Image.LANCZOS)
        r.alpha_composite(z, (560 + i * 110, 6))
    ImageDraw.Draw(r).text((560, 0), '', fill=(0, 0, 0)); rows.append((name, r))
sheet = Image.new('RGBA', (900, 40 + 90 * len(rows)), (255, 255, 255, 255)); d = ImageDraw.Draw(sheet)
try: f = ImageFont.truetype('/System/Library/Fonts/SFNS.ttf', 15)
except Exception: f = ImageFont.load_default()
d.text((10, 8), 'Light tab · Dark tab · 16px ×3 · 32px ×3 · 48px', fill=(90, 90, 90), font=f)
for i, (n, r) in enumerate(rows):
    d.text((10, 34 + i * 90), n, fill=(0, 0, 0), font=f); sheet.alpha_composite(r, (0, 52 + i * 90))
sheet.save(f'{OUT}/preview.png')
print('ok')
