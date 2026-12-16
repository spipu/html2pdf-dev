# Compare two versions of the library

`scripts/compare.sh` generates more than 100 small PDF with two versions of Html2Pdf, and lists the ones that are different.
Use it before and after a refactoring, or a change of the PDF engine.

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

To see a difference, convert both PDF into images:

```bash
pdftoppm -r 100 -png results-comparison/old/tables-nested-tables-and-lists.pdf /tmp/old
pdftoppm -r 100 -png results-comparison/new/tables-nested-tables-and-lists.pdf /tmp/new
```

## Add a case

The cases are in `cases/`, one file per theme. Add a line with a name and a HTML content:

```php
'table-in-a-list' => '<page><ul><li><table><tr><td>cell</td></tr></table></li></ul></page>',
```

To call methods of Html2Pdf, use an array, with `before` (before `writeHTML`) or `after`:

```php
'missing-image' => ['html' => '<img src="/missing.gif">', 'before' => static fn ($pdf) => $pdf->setTestIsImage(false)],
```

The HTML contents used by several cases are in `fixtures.php`. Add a case for each bug that the comparison did not see.

## Expected differences with 36d9357

These bugs are fixed since this version:

* `forms-empty-option`, `forms-empty-textarea`, `forms-option-without-value`
* `forms-aligned-fields`, `forms-fields-*`, `forms-form-in-*`: the fields with `readonly="readonly"` are read only
* `forms-input-default-type`: the `multiple` attribute without value is used
* `lists-long-numbers`: `az` instead of `` b` ``
* `lists-image-bullets`: the fill color set before the image is not the same, but the display is identical
* `pages-end-last-page-after-aligned-text`: the last line is no longer stretched
* `svg-*`: a `draw` tag in a measured content, or that starts a new line, no longer raises an error

## With another PDF engine (tc-lib-pdf)

The files will all be different: the signatures are useless. The cases are still useful, to compare the images of the pages.
`build.php` generates the PDF of one version, and can be used alone:

```bash
php scripts/comparison/build.php <library folder> <existing output folder>
```
