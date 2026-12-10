#!/usr/bin/env python3
"""Tukar setiap halaman PDF eBook kepada imej WebP untuk pembaca selak di laman.

Guna: python3 alatan/ebook/halaman.py [slug ...]   (tanpa slug = semua PDF)
Perlukan pdftoppm (poppler) dan Pillow. Hasil: public/img/ebook/halaman/<slug>/<n>.webp
"""
import shutil
import subprocess
import sys
import tempfile
from pathlib import Path

from PIL import Image

AKAR = Path(__file__).resolve().parents[2]
PDF = AKAR / "public" / "ebook"
KELUAR = AKAR / "public" / "img" / "ebook" / "halaman"
LEBAR = 900  # piksel; cukup tajam untuk dua muka surat di desktop dan skrin telefon retina

slug = sys.argv[1:] or sorted(p.stem for p in PDF.glob("*.pdf"))
for s in slug:
    dest = KELUAR / s
    shutil.rmtree(dest, ignore_errors=True)
    dest.mkdir(parents=True)
    with tempfile.TemporaryDirectory() as tmp:
        subprocess.run(["pdftoppm", "-png", "-scale-to-x", str(LEBAR), "-scale-to-y", "-1",
                        str(PDF / f"{s}.pdf"), f"{tmp}/h"], check=True)
        fail = sorted(Path(tmp).glob("h-*.png"), key=lambda p: int(p.stem.split("-")[-1]))
        for n, f in enumerate(fail, 1):
            Image.open(f).convert("RGB").save(dest / f"{n}.webp", "WEBP", quality=80, method=6)
    print(f"{s}: {len(fail)} halaman")
