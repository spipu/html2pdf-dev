#!/usr/bin/env python3
"""Draw before-after.png: the pages that changed in some comparison cases, before and after.

Launch ./scripts/compare.sh first, then:
    scripts/tools/draw-cases.py <case> [<case>...]
    scripts/tools/draw-cases.py --all    # all the different cases
"""

import os
import sys
import tempfile

from PIL import Image, ImageChops

import common

RESULTS = common.ROOT + '/.results/comparison'
LABEL = 20


def get_different_cases():
    signatures = {}
    for version in ('old', 'new'):
        with open(f'{RESULTS}/{version}.sha1', encoding='utf-8') as file:
            signatures[version] = set(file.read().splitlines())

    lines = signatures['old'] ^ signatures['new']
    return sorted({os.path.splitext(line.split()[1])[0] for line in lines})


def read_case(version, name, folder):
    path = f'{RESULTS}/{version}/{name}.pdf'
    if not os.path.exists(path):
        return []

    return common.read_pages(path, 75, folder)


def remove_empty_bottom(page):
    box = ImageChops.difference(page, Image.new('RGB', page.size, 'white')).getbbox() or (0, 0, 10, 10)
    return page.crop((0, 0, page.size[0], min(page.size[1], box[3] + 8)))


def get_page(pages, number):
    if number > len(pages):
        return Image.new('RGB', (60, 40), 'pink')

    return remove_empty_bottom(pages[number - 1])


def main():
    names = sys.argv[1:]
    if not names:
        sys.exit(__doc__)
    if names == ['--all']:
        names = get_different_cases()

    rows = []
    with tempfile.TemporaryDirectory(dir=common.ROOT + '/.tmp.claude') as folder:
        for name in names:
            old = read_case('old', name, folder)
            new = read_case('new', name, folder)
            if not old and not new:
                sys.exit(f'ERROR - no PDF for the case {name} in .results/comparison/')

            changed = common.get_changed_pages(old, new)
            print(f'{name}: {changed or "same display"}')
            for number in changed:
                rows.append((f'{name}, page {number}: BEFORE | AFTER', get_page(old, number), get_page(new, number)))

    if not rows:
        return

    width = max(max(old.size[0], new.size[0]) for _, old, new in rows)
    height = sum(max(old.size[1], new.size[1]) + LABEL for _, old, new in rows)
    result = Image.new('RGB', (2 * width + 10, height), common.BACKGROUND)
    top = 0
    for label, old, new in rows:
        common.write_text(result, (4, top + 3), label, 12)
        result.paste(old, (0, top + LABEL))
        result.paste(new, (width + 10, top + LABEL))
        top += max(old.size[1], new.size[1]) + LABEL

    common.save(result, 'before-after.png')


main()
