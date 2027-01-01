# Comparison cases

More than 100 small HTML contents, used in two ways:

* **check the signatures**: `scripts/container/test.sh`, launched by each `test-x.x.sh`, generates the PDF of each case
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

## Add a case

The limits of each text must be visible, or nobody can see on the PDF if an alignment or a line break is right:
give a width and a border to each block (`$border`), and use `<hr>`, or `$ruler` for several pages, to show the width of a page.

## What it checks, and what it does not

* It answers one question: **is the result still the same?** It does not know if the result is right.
* A case that fails in the same way with both versions is "identical": look at the `.txt` files (see below).
* A difference is not always a bug: it can be the fix that you want. Each one must be explained.

It completes the other tests:

* the PHPUnit tests of the library check that a precise result is right
* the examples (`test-x.x.sh`) are compared with reference signatures, on each PHP version
* these cases cover what the examples do not: page breaks at bad places, nested tables, very long texts, wrong HTML...

They are not PHPUnit tests because two versions of the same classes can not be loaded in one PHP process,
and because the content of a PDF depends on the environment (PHP, zlib, GD): both versions must run on the same one.

## Usage

1. Prepare the container: `./scripts/prepare-lxd.sh` (it is kept from one test to the next). The comparison uses PHP 8.5.
2. Compare the current code of `html2pdf/` with a git version:

```bash
./scripts/compare.sh HEAD      # the changes that are not committed
./scripts/compare.sh HEAD~1    # the last commit too
```

The git version must have `Html2PdfFactory`, or the `setGenerationDateTime` and `getTcpdf` methods of `Html2Pdf` (not the case of v5.4.0).
Both versions use the current `html2pdf/vendor/` folder: the comparison is only about the code of Html2Pdf.

The exit code is 0 if all the cases are identical, else 1.

## Read the result

```
Different cases, see .results/comparison/old and .results/comparison/new:
 - forms-empty-textarea
 - svg-draw-in-table
ERROR - 2 different cases / 114
```

The name is `<theme>-<case>`. In `.results/comparison/` (ignored by git, deleted at each comparison):

* `old/` and `new/`: the PDF of each version, not compressed, so `diff -a` can be used on them
* a `.txt` file instead of the PDF when the case raises an error, with its message. A PHP warning is an error too
* `old.sha1` and `new.sha1`: the signatures, without the random ids of the PDF
* `library/`: the code of the old version

To see the differences, draw the pages that changed, see [tools/README.md](../tools/README.md):

```bash
scripts/tools/draw-cases.py --all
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
* `settings` (optional): settings of the document, the value of each method of `Model\Config`
* `before` and `after` (optional): functions that call methods of Html2Pdf, before or after `writeHTML`
* `hash`: the signature of the right result. Leave it empty, look at the PDF, then launch `scripts/update-signatures.sh`
* `time` (optional): the average generation time, in seconds, with PHP 8.5. With this version only, after `build.php`,
  `timing.php` generates each case with a time 10 times, and averages them without the fastest and the slowest one.
  `check.php` then displays an alert when this average differs by more than 25 %.
  Put `0.0`, then launch `scripts/update-signatures.sh`: it updates the time of the cases that have one, with the
  times of the last `scripts/test-8.5.sh`. The time depends on the version of PHP, on the computer and on its load:
  compare it on the same computer, when it does nothing else

```php
'missing-image' => [
    'desc' => 'image that does not exist, without the test of the images',
    'html' => '<img src="/missing.gif">',
    'settings' => ['setImageRequired' => false],
    'hash' => '',
],
```

The HTML contents used by several cases are in `fixtures.php`. Add a case for each bug that the comparison did not see.

## With another PDF engine (tc-lib-pdf)

The files will all be different: the signatures are useless. The cases are still useful, to compare the images of the pages.
`build.php` generates the PDF of one version, and can be used alone:

```bash
php scripts/comparison/build.php <library folder> <existing output folder>
```
