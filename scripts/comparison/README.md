# Comparison cases

More than 100 small HTML contents, used in two ways:

* **check the signatures**: `scripts/include/test.sh`, launched by each `test-x.x.sh`, generates the PDF of each case
  and compares its signature with the one saved in the case. It lists the cases that changed, with their description
* **compare two versions**: `scripts/compare.sh` generates the PDF with two versions of Html2Pdf, and lists the ones that are different.
  Use it to see what changed, or before and after a change of the PDF engine

## After a fix

1. Launch the tests: the cases that changed are listed.
2. Launch `./scripts/compare.sh HEAD`, and look at each changed PDF, before and after.
3. If all the changes are wanted, launch `./scripts/update-signatures.sh`: `git diff` shows the signatures that changed.
   Remove the `(known bug: ...)` of the fixed cases.

The signatures are the ones of the container: the PDF generated on another computer can be different.
They do not depend on the version of TCPDF, as long as the content of the PDF is the same.

## What it checks, and what it does not

* It answers one question: **is the result still the same?** It does not know if the result is right.
* A case that fails in the same way with both versions is "identical": look at the `.txt` files (see below).
* A difference is not always a bug: it can be the fix that you want. Each one must be explained.

It completes the other tests:

* the PHPUnit tests of the library check that a precise result is right
* the 29 examples (`test-x.x.sh`) are compared with reference signatures, on each PHP version
* these cases cover what the examples do not: page breaks at bad places, nested tables, very long texts, wrong HTML...

They are not PHPUnit tests because two versions of the same classes can not be loaded in one PHP process,
and because the content of a PDF depends on the environment (PHP, zlib, GD): both versions must run on the same one.

## Usage

1. Start a container, with the PHP version to use: `./scripts/test-8.5.sh`. The one of the last test can be used.
2. Compare the current code of `html2pdf/` with a git version:

```bash
./scripts/compare.sh HEAD      # the changes that are not committed
./scripts/compare.sh HEAD~1    # the last commit too
./scripts/compare.sh 36d9357   # the code before the extraction of the tags into extensions
```

The git version must have the `setGenerationDateTime` and `getTcpdf` methods of `Html2Pdf` (not the case of v5.4.0).
Both versions use the current `html2pdf/vendor/` folder: the comparison is only about the code of Html2Pdf.

The exit code is 0 if all the cases are identical, else 1.

## Read the result

```
Different cases, see results-comparison/old and results-comparison/new:
 - forms-empty-textarea
 - svg-draw-in-table
ERROR - 2 different cases / 114
```

The name is `<theme>-<case>`. In `results-comparison/` (ignored by git, deleted at each comparison):

* `old/` and `new/`: the PDF of each version, not compressed, so `diff -a` can be used on them
* a `.txt` file instead of the PDF when the case raises an error, with its message
* `old.sha1` and `new.sha1`: the signatures, without the random ids of the PDF
* `library/`: the code of the old version

To see the differences, draw the pages that changed, see [tools/README.md](../../tools/README.md):

```bash
tools/draw-cases.py --all
```

## Add a case

The cases are in `cases/`, one file per theme. Each case is an array, with one key per line:

```php
'table-in-a-list' => [
    'desc' => 'table in an item of a list',
    'html' => '<page><ul><li><table><tr><td>cell</td></tr></table></li></ul></page>',
    'hash' => '',
],
```

* `desc`: what the case tests. If the result is wrong because of a bug that is not fixed yet, add `(known bug: ...)`
* `html`: the HTML content, cut on several lines if it is long
* `before` and `after` (optional): functions that call methods of Html2Pdf, before or after `writeHTML`
* `hash`: the signature of the right result. Leave it empty, look at the PDF, then launch `scripts/update-signatures.sh`

```php
'missing-image' => [
    'desc' => 'image that does not exist, without the test of the images',
    'html' => '<img src="/missing.gif">',
    'before' => static fn ($pdf) => $pdf->setTestIsImage(false),
    'hash' => '',
],
```

The HTML contents used by several cases are in `fixtures.php`. Add a case for each bug that the comparison did not see.

## Expected differences with 36d9357

These bugs are fixed since this version:

* `blocks-blocks-in-cells`, `blocks-borders-and-rotations`, `blocks-centered-absolute`, `blocks-fieldset-*`, `blocks-legend-*`,
  `blocks-positions-*`, `blocks-pre-and-code`, `images-float-and-table`, `images-in-text`, `pages-formats-*`, `pages-hidden-*`,
  `pages-page-groups`, `texts-alignments-*`, `texts-on-several-pages`, `texts-tags-*`: a block starts a new line, at the left of its parent
* `blocks-background-image`, `blocks-border-radius-types`, `blocks-double-border-radius`: the double borders with rounded corners
* `blocks-overflow-hidden`: the content of a block with a rotation of 90 degrees has the width of the block
* `blocks-borders-and-rotations`, `blocks-content-in-percent`, `blocks-fieldset-*`, `blocks-legend-after-content`, `blocks-positions-*`, `lists-width`,
  `paragraphs-paragraphs`, `texts-alignments-*`, `texts-tags-*`: the content of a block with a padding or a border does not enlarge it
* `blocks-higher-than-the-page`: a block that does not fit on one page is refused
* `forms-empty-option`, `forms-empty-textarea`, `forms-option-without-value`
* `forms-aligned-fields`, `forms-fields-*`, `forms-form-in-*`: the fields with `readonly="readonly"` are read only
* `forms-input-default-type`: the `multiple` attribute without value is used
* `images-aligned-texts-around-floats`, `images-in-text`, `texts-in-cells`: the position of the floating images, and the alignment of the texts next to them
* `images-justified-lines-with-images`, `links-links-and-anchors`: the spaces of a justified line have all the same width
* `images-justified-lines-with-images`: the justified lines before, with and after an image, a `draw` or an inline `div`
* `images-at-the-start-of-a-line`, `images-sizes`: the position and the height of a line that starts with an image
* `links-links-and-anchors`: the link to an anchor that contains a `#` is right
* `texts-justified-unicode-fonts`, `links-links-and-anchors`: the texts with a Unicode font are justified, and the underline has the width of the text
* all the other cases with a justified text: the spacing of the words is written by TCPDF, with more decimals, but the display is identical
* `texts-lines-cut-next-to-inline-tags`: the lines that are cut before or after an inline tag, or that contain a `&nbsp;`, are aligned
* `lists-in-centered-text`, `lists-nested`, `lists-width`, `paragraphs-paragraphs`, `tables-nested-tables-and-lists`,
  `texts-containers-on-several-pages`, `texts-tags-that-end-a-line`: a list has the width of its parent
* `lists-long-numbers`: `az` instead of `` b` ``
* `lists-image-bullets`: the fill color set before the image is not the same, but the display is identical
* `pages-end-last-page-after-aligned-text`: the last line is no longer stretched
* `paragraphs-horizontal-lines`, `paragraphs-horizontal-lines-on-several-pages`: the width of a `hr` tag is used, and it stays in its parent
* `paragraphs-table-in-centered-paragraph`, `texts-justified-with-table`: the text after a table is aligned
* `barcodes-barcodes`, `links-links-and-anchors`, `lists-width`, `paragraphs-horizontal-lines`, `tables-border-collapse`, `tables-cells-size`,
  `texts-in-cells`: the padding and the borders of a cell are added once to its size
* `tables-col-without-width`, `tables-without-row`: the header and the footer of a table without row are displayed
* `tables-table-in-thead`, `tables-table-in-tfoot`: the nested header and footer are complete
* `svg-*`: a `draw` tag in a measured content, or that starts a new line, no longer raises an error

## With another PDF engine (tc-lib-pdf)

The files will all be different: the signatures are useless. The cases are still useful, to compare the images of the pages.
`build.php` generates the PDF of one version, and can be used alone:

```bash
php scripts/comparison/build.php <library folder> <existing output folder>
```
