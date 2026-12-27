"""Functions shared by the tools that draw images from PDF files."""

import os
import shutil
import subprocess

from PIL import Image, ImageChops, ImageDraw, ImageFont

ROOT = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
LIBRARY = os.path.join(ROOT, 'html2pdf')
OUTPUT = os.path.join(ROOT, '.tmp.claude', 'comparison-review')
FONT = '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf'
BACKGROUND = (200, 200, 200)


def run_php(*arguments, **options):
    environment = {**os.environ, 'XDEBUG_MODE': 'off'}
    return subprocess.run(['php', *arguments], env=environment, stdin=subprocess.DEVNULL, **options)


def read_pages(pdf, resolution, folder):
    """Convert each page of a PDF into an image."""
    prefix = os.path.join(folder, 'page')
    subprocess.run(['pdftoppm', '-r', str(resolution), '-png', pdf, prefix], check=True, stderr=subprocess.DEVNULL)

    pages = []
    for name in sorted(os.listdir(folder)):
        if not name.startswith('page-'):
            continue
        path = os.path.join(folder, name)
        with Image.open(path) as image:
            pages.append(image.convert('RGB'))
        os.remove(path)

    return pages


def is_same_image(first, second):
    return (first.size == second.size) and (ImageChops.difference(first, second).getbbox() is None)


def get_changed_pages(old, new):
    """Numbers of the pages that are not the same, or that are in only one of the documents."""
    changed = []
    for index in range(max(len(old), len(new))):
        if (index >= len(old)) or (index >= len(new)) or not is_same_image(old[index], new[index]):
            changed.append(index + 1)

    return changed


def write_text(image, position, text, size=18, color='black'):
    ImageDraw.Draw(image).text(position, text, fill=color, font=ImageFont.truetype(FONT, size))


def copy_version(version, target):
    """Copy a git version of the library, with the current vendor folder."""
    os.makedirs(target)
    archive = subprocess.run(['git', '-C', LIBRARY, 'archive', version], check=True, stdout=subprocess.PIPE)
    subprocess.run(['tar', '-x', '-C', target], input=archive.stdout, check=True)
    shutil.copytree(os.path.join(LIBRARY, 'vendor'), os.path.join(target, 'vendor'), symlinks=True)


def save(image, name):
    os.makedirs(OUTPUT, exist_ok=True)
    path = os.path.join(OUTPUT, name)
    image.save(path)
    print(path)
