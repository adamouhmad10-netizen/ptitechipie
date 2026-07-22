#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Traitement local des images P'tite Chipie (aucun service externe).

- Logo : conversion JPG fond blanc -> PNG transparent (alpha par luminance,
  ce qui préserve les contre-formes des lettres et évite tout halo blanc).
- Savons : détourage local (remplissage par diffusion depuis les bords sur
  les pixels quasi blancs / ombres neutres claires, avec hystérésis), lissage
  du masque, recadrage, export PNG + WebP.
- Bannières : redimensionnement responsive + export WebP/JPEG optimisés.
- Vignettes catégories : copie + WebP.

Usage : python3 tools/process_images.py
"""
import os
import sys
from collections import deque

from PIL import Image, ImageFilter, ImageOps

SRC = "/Users/adamouhmad/Documents/freelnacer/ptitechipie"
EXPORT = os.path.join(SRC, "ptitechipie.ch-1784733327446", "images")
ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
IMG = os.path.join(ROOT, "theme", "ptite-chipie-premium", "assets", "img")


def ensure_dirs():
    for d in ("logo", "soaps", "banners", "categories"):
        os.makedirs(os.path.join(IMG, d), exist_ok=True)


# ---------------------------------------------------------------- logo
def process_logo():
    """JPG noir sur blanc -> PNG transparent : alpha = 255 - luminance.

    Les lettres noires deviennent opaques, le fond blanc devient transparent,
    l'anticrénelage est conservé sans halo. Le rendu est ensuite re-teinté
    en noir #111111 uniforme (couleur d'origine préservée)."""
    src = Image.open(os.path.join(SRC, "logo_01 (1).jpg")).convert("L")
    # Légère normalisation : le "blanc" du scan n'est pas toujours 255.
    src = ImageOps.autocontrast(src, cutoff=0)
    alpha = ImageOps.invert(src)
    out = Image.new("RGBA", src.size, (17, 17, 17, 0))
    out.putalpha(alpha)
    # Recadrage sur le contenu + petite marge
    bbox = alpha.getbbox()
    if bbox:
        pad = 8
        bbox = (max(0, bbox[0] - pad), max(0, bbox[1] - pad),
                min(src.width, bbox[2] + pad), min(src.height, bbox[3] + pad))
        out = out.crop(bbox)
    d = os.path.join(IMG, "logo")
    out.save(os.path.join(d, "logo-ptite-chipie-black@2x.png"), optimize=True)
    half = out.resize((out.width // 2, out.height // 2), Image.LANCZOS)
    half.save(os.path.join(d, "logo-ptite-chipie-black.png"), optimize=True)
    out.save(os.path.join(d, "logo-ptite-chipie-black.webp"), lossless=True, quality=90)
    # Variante blanche pour le pied de page noir (mêmes formes, teinte inversée)
    white = Image.new("RGBA", out.size, (247, 246, 242, 0))
    white.putalpha(out.getchannel("A"))
    white.save(os.path.join(d, "logo-ptite-chipie-white.png"), optimize=True)
    print("logo ok", out.size)


# ---------------------------------------------------------------- soaps
def remove_background(im, strict=242, loose_val=205, loose_chroma=16):
    """Détourage par hystérésis : graines = pixels de bord quasi blancs,
    croissance sur les pixels clairs et peu saturés (ombres portées).
    Ne touche jamais aux zones claires internes non connectées au fond."""
    im = im.convert("RGBA")
    w, h = im.size
    px = im.load()
    seen = bytearray(w * h)
    q = deque()

    def is_loose(r, g, b):
        mx, mn = max(r, g, b), min(r, g, b)
        return mx >= loose_val and (mx - mn) <= loose_chroma

    def is_strict(r, g, b):
        return min(r, g, b) >= strict

    for x in range(w):
        for y in (0, h - 1):
            r, g, b, a = px[x, y]
            if is_strict(r, g, b) or is_loose(r, g, b):
                q.append((x, y))
    for y in range(h):
        for x in (0, w - 1):
            r, g, b, a = px[x, y]
            if is_strict(r, g, b) or is_loose(r, g, b):
                q.append((x, y))

    while q:
        x, y = q.popleft()
        i = y * w + x
        if seen[i]:
            continue
        seen[i] = 1
        r, g, b, a = px[x, y]
        if not (is_strict(r, g, b) or is_loose(r, g, b)):
            continue
        if x > 0:
            q.append((x - 1, y))
        if x < w - 1:
            q.append((x + 1, y))
        if y > 0:
            q.append((x, y - 1))
        if y < h - 1:
            q.append((x, y + 1))

    mask = Image.new("L", (w, h), 255)
    mpx = mask.load()
    for y in range(h):
        base = y * w
        for x in range(w):
            i = base + x
            if seen[i]:
                r, g, b, a = px[x, y]
                if is_strict(r, g, b) or is_loose(r, g, b):
                    mpx[x, y] = 0
    # Lissage doux du masque : 1 px d'érosion + flou léger => bords nets sans halo
    mask = mask.filter(ImageFilter.MinFilter(3))
    mask = mask.filter(ImageFilter.GaussianBlur(1.1))
    im.putalpha(mask)
    return im


def trim_alpha(im, pad_ratio=0.03):
    bbox = im.getchannel("A").getbbox()
    if not bbox:
        return im
    pad = int(max(im.size) * pad_ratio)
    bbox = (max(0, bbox[0] - pad), max(0, bbox[1] - pad),
            min(im.width, bbox[2] + pad), min(im.height, bbox[3] + pad))
    return im.crop(bbox)


SOAPS = {
    # slug: fichier source local
    "savon-alep-dici-40": "Savon-Alep-dici-40-1.png",
    "savon-lune-de-miel": "Savon-Lune-de-Miel-600x600.png",
    "savon-lavande": "Savon-surgras-Lavande-600x600.png",
    "savon-sel-rose-himalaya": "Savon-artisanal-au-sel-de-lHimalaya-1.png",
    "savon-tea-tree": "Savon-surgras-Tea-Tree-600x600.png",
    "savon-the-seventies": "Savon-The-Seventies-au-patchouli-600x600.png",
}


def process_soaps():
    d = os.path.join(IMG, "soaps")
    for slug, fn in SOAPS.items():
        im = Image.open(os.path.join(SRC, fn)).convert("RGBA")
        cut = trim_alpha(remove_background(im))
        # master PNG (max 900px)
        master = cut.copy()
        if max(master.size) > 900:
            master.thumbnail((900, 900), Image.LANCZOS)
        master.save(os.path.join(d, f"{slug}-cutout.png"), optimize=True)
        master.save(os.path.join(d, f"{slug}-cutout.webp"), quality=88, method=6)
        small = cut.copy()
        small.thumbnail((520, 520), Image.LANCZOS)
        small.save(os.path.join(d, f"{slug}-cutout-520.webp"), quality=86, method=6)
        small.save(os.path.join(d, f"{slug}-cutout-520.png"), optimize=True)
        print("soap ok", slug, master.size)


# ---------------------------------------------------------------- product page image
def process_product_images():
    """Image produit page Alep : original conservé (fond studio), optimisé."""
    d = os.path.join(IMG, "soaps")
    im = Image.open(os.path.join(SRC, "Savon-Alep-dici-40-1.png")).convert("RGB")
    for wpx in (1080, 600):
        r = im.copy()
        r.thumbnail((wpx, wpx), Image.LANCZOS)
        r.save(os.path.join(d, f"savon-alep-dici-40-original-{wpx}.webp"), quality=86, method=6)
        r.save(os.path.join(d, f"savon-alep-dici-40-original-{wpx}.jpg"), quality=86, optimize=True, progressive=True)
    print("product images ok")


# ---------------------------------------------------------------- banners
BANNERS = {
    "hero-lavage-mains": os.path.join(EXPORT, "banner03.jpg"),
    "hero-savons-coeur": os.path.join(EXPORT, "PtiteChipie_-34-scaled.jpeg"),
    "hero-atelier-flatlay": os.path.join(EXPORT, "PtiteChipie_-87-scaled.jpeg"),
}


def process_banners():
    d = os.path.join(IMG, "banners")
    for slug, path in BANNERS.items():
        im = Image.open(path).convert("RGB")
        for wpx in (2000, 1280, 768):
            if im.width < wpx and wpx != 768:
                continue
            r = im.copy()
            r.thumbnail((wpx, 10000), Image.LANCZOS)
            r.save(os.path.join(d, f"{slug}-{wpx}.webp"), quality=82, method=6)
            r.save(os.path.join(d, f"{slug}-{wpx}.jpg"), quality=82, optimize=True, progressive=True)
        print("banner ok", slug, im.size)


# ---------------------------------------------------------------- categories
CATEGORIES = {
    "cat-les-savons": "Picture3.png",
    "cat-porte-savons": "Design-sans-titre20.png",
    "cat-accessoires": "Design-sans-titre18.png",
    "cat-coffrets": "Design-sans-titre11.png",
    "cat-naturmel": "Design-sans-titre17.png",
    "cat-promotions": "Design-sans-titre19.png",
}


def process_categories():
    d = os.path.join(IMG, "categories")
    for slug, fn in CATEGORIES.items():
        im = Image.open(os.path.join(EXPORT, fn)).convert("RGB")
        r = im.copy()
        r.thumbnail((900, 900), Image.LANCZOS)
        r.save(os.path.join(d, f"{slug}-900.webp"), quality=84, method=6)
        r.save(os.path.join(d, f"{slug}-900.jpg"), quality=84, optimize=True, progressive=True)
        print("category ok", slug, r.size)


if __name__ == "__main__":
    ensure_dirs()
    process_logo()
    process_soaps()
    process_product_images()
    process_banners()
    process_categories()
    print("done")
