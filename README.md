# html2pdf-dev

Test bench for [spipu/html2pdf](https://github.com/spipu/html2pdf): for each supported PHP version (8.3 to 8.6),
it creates a fresh LXD container (Ubuntu 24.04, PHP from packages.sury.org), installs the library,
generates the PDF of every example, checks their signatures against the reference ones and runs the PHPUnit suite.

## Requirements

* LXD and [lxd-tools](https://github.com/spipu/lxd-tools) (`lxd-deploy`, `lxd-remove`)
* SSH access to `github.com` (the library is cloned into `html2pdf/` on the first run)

## Usage

```bash
./scripts/test-all.sh   # all PHP versions, one after the other
./scripts/test-8.5.sh   # a single PHP version
```

The generated PDF are saved in `results/{php-version}/`.
Each one must have the same signature as the reference PDF (`scripts/conf/signatures.sha1`).

The PDF of the comparison cases are saved in `results/{php-version}/cases/`: more than 100 small HTML contents,
with their description and their signature, see [scripts/comparison/README.md](scripts/comparison/README.md).

When a change of the PDF is wanted, take the PHP 8.5 PDF as the new reference:

```bash
./scripts/test-8.5.sh
./scripts/update-signatures.sh   # copies results/8.5/ into results-stable/, and writes the signatures of the examples and the signatures and times of the cases
```

## Compare two versions of the library

Before and after a refactoring, compare more than 100 small documents between a git version of the library and its current code,
in the container of the last test:

```bash
./scripts/compare.sh HEAD   # the changes of html2pdf/ that are not committed
```

See [scripts/comparison/README.md](scripts/comparison/README.md).

## Work on a display bug

Draw an HTML content before and after a fix, measure the position of each text, list what a fix changes:
see [tools/README.md](tools/README.md).

## Structure

```
html2pdf/             clone of spipu/html2pdf (ignored by git)
results/              generated PDF, one folder per PHP version (ignored by git)
results-stable/       reference PDF (ignored by git)
results-comparison/   PDF of the last comparison (ignored by git)
scripts/              LXD definition, provisioning, install, test, signature and comparison scripts
tools/                tools to draw and to measure a display bug
```

## License

[OSL-3.0](LICENSE.md)
