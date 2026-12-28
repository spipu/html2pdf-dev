# Tools

Tools to look at a display bug of Html2Pdf: draw it, measure it, and know what a fix changes.
They are launched on the host, with the code of `html2pdf/`. They need PHP, `pdftoppm` (poppler-utils) and Python 3 with Pillow.

The images are written in `.tmp.claude/comparison-review/` (ignored by git), always with the same names:
keep them opened in a viewer that reloads them.

In the HTML given to the tools, `LOGO` is replaced by the path of an image.

## measure.php: where is everything?

Position in mm of each text, image and rectangle. An alignment is checked with these numbers: 1 mm is hard to see on an image.

```bash
php scripts/tools/measure.php '<div style="width:70mm;background:#FF0000"><ul style="background:#00FF00"><li>a</li></ul></div>'
```

Only for the standard fonts (helvetica, times, courier).

## draw-html.py: one HTML content, two displays

Draws `example.png`:

```bash
# expected and current display, the expected one is given by another HTML content
scripts/tools/draw-html.py "<title>" "<html>" --expected "<other html>"

# expected and current display, the expected one is given by a fix tried on a copy of the library
scripts/tools/draw-html.py "<title>" "<html>" --library .tmp.claude/try

# before (last commit) and after (current code)
scripts/tools/draw-html.py "<title>" "<html>"
```

`--height 60` draws the first 60 mm of the page, `--pages 3` draws the first three pages.

## measure-impact.py: what does a fix change?

Lists the examples and the comparison cases changed by a fix that is tried on a copy of the library, without any change in `html2pdf/`:

```bash
cp -r html2pdf .tmp.claude/try              # then change .tmp.claude/try/src
scripts/tools/measure-impact.py .tmp.claude/try     # about one minute
```

`example09` is ignored, it needs the web server of the container.

## check-justified-lines.php: are the justified lines right?

Draws random justified texts, with inline tags, images and `&nbsp;`, and checks the end of each line and the spaces between the texts:

```bash
php scripts/tools/check-justified-lines.php                             # 1000 texts, a few seconds
php scripts/tools/check-justified-lines.php .tmp.claude/try 3000        # with a copy of the library
```

To launch after each change of the line breaks or of the alignments: it finds what the examples and the cases do not show.

## check-random-documents.php: is a text lost or out of the page?

Draws random documents, with paragraphs, blocks, lists, cells without width, floating images, inline tags, `nobreak` and `bookmark`,
and checks that each word is drawn once, inside the page:

```bash
php scripts/tools/check-random-documents.php                            # 500 documents, less than one minute
php scripts/tools/check-random-documents.php .tmp.claude/try 500 3      # with a copy of the library, and another seed
```

To launch after each change of the line breaks or of the spaces.
A few texts can be out of the page because of a known limit, a block or a table next to a floating image: compare with the last commit.

## draw-cases.py: the changed cases, before and after

Draws `before-after.png`, with the pages that changed since the last commit:

```bash
./scripts/compare.sh HEAD
scripts/tools/draw-cases.py --all
scripts/tools/draw-cases.py lists-nested lists-width
```
