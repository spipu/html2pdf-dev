#!/usr/bin/env python3
"""Draw example.png: an HTML content, before and after a change, or the expected display and the current one.

Before and after the changes that are not committed:
    scripts/tools/draw-html.py "<title>" "<html>"
Expected and current display, when another HTML content gives the expected one:
    scripts/tools/draw-html.py "<title>" "<html>" --expected "<other html>"
Expected and current display, when the fix is tried on a copy of the library:
    scripts/tools/draw-html.py "<title>" "<html>" --library <folder>

LOGO is replaced by the path of an image in the HTML.
"""

import argparse
import os
import tempfile

from PIL import Image

import common

HEADER = 40
LABEL = 30
MARGIN = 20


def draw_tops(panels, height):
    """The top of the first page of each document, one under the other."""
    resolution = 130
    height = int(height * resolution / 25.4)
    width = panels[0]['pages'](resolution)[0].size[0]
    result = Image.new('RGB', (width + 2 * MARGIN, HEADER + len(panels) * (LABEL + height + MARGIN)), common.BACKGROUND)

    top = HEADER
    for panel in panels:
        common.write_text(result, (MARGIN, top), panel['label'], color=panel['color'])
        result.paste(panel['pages'](resolution)[0].crop((0, 0, width, height)), (MARGIN, top + LABEL))
        top += LABEL + height + MARGIN

    return result


def draw_pages(panels, count):
    """The first pages of each document, side by side."""
    documents = [panel['pages'](38) for panel in panels]
    width, height = documents[0][0].size
    step = width + 10
    result = Image.new(
        'RGB',
        (2 * MARGIN + count * step, HEADER + len(panels) * (2 * LABEL + height + MARGIN)),
        common.BACKGROUND
    )

    top = HEADER
    for panel, pages in zip(panels, documents):
        common.write_text(result, (MARGIN, top), panel['label'], color=panel['color'])
        for index in range(count):
            left = MARGIN + index * step
            label = f'page {index + 1}'
            if index >= len(pages):
                label = f'(pas de page {index + 1})'
            common.write_text(result, (left, top + LABEL), label, 12)
            if index < len(pages):
                result.paste(pages[index], (left, top + 2 * LABEL))
        top += 2 * LABEL + height + MARGIN

    return result


def main():
    parser = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    parser.add_argument('title')
    parser.add_argument('html')
    parser.add_argument('--expected', help='HTML content that gives the expected display')
    parser.add_argument('--library', help='copy of the library that gives the expected display')
    parser.add_argument('--version', default='HEAD', help='git version to use as "before" (default: HEAD)')
    parser.add_argument('--height', type=float, default=40., help='height to draw, in mm (default: 40)')
    parser.add_argument('--pages', type=int, default=0, help='draw this number of whole pages instead')
    arguments = parser.parse_args()

    with tempfile.TemporaryDirectory(dir=common.ROOT + '/.tmp.claude') as folder:
        def document(label, color, library, html):
            pdf = os.path.join(folder, label + '.pdf')
            common.run_php(common.ROOT + '/scripts/tools/generate.php', os.path.abspath(library), html, pdf, check=True)
            return {'label': label, 'color': color, 'pages': lambda resolution: common.read_pages(pdf, resolution, folder)}

        if (arguments.expected is not None) or (arguments.library is not None):
            panels = [
                document('EXPECTED', 'green', arguments.library or common.LIBRARY, arguments.expected or arguments.html),
                document('CURRENT', 'red', common.LIBRARY, arguments.html),
            ]
        else:
            old = os.path.join(folder, 'library')
            common.copy_version(arguments.version, old)
            panels = [
                document('BEFORE', 'red', old, arguments.html),
                document('AFTER', 'green', common.LIBRARY, arguments.html),
            ]

        if arguments.pages > 0:
            image = draw_pages(panels, arguments.pages)
        else:
            image = draw_tops(panels, arguments.height)

    common.write_text(image, (MARGIN, 8), arguments.title, 20)
    common.save(image, 'example.png')


main()
