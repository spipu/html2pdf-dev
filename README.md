# html2pdf-dev

Test bench for [spipu/html2pdf](https://github.com/spipu/html2pdf): for each supported PHP version (8.3 to 8.6),
it installs the library, runs the PHPUnit suite, generates the PDF of every example
and checks their signatures against the reference ones.

All the PHP versions are installed in a single LXD container (Ubuntu 24.04, PHP from packages.sury.org), kept from one run to the next:
it is built again when its provisioning changes or when it is more than one week old, and its packages and Composer are upgraded when the last upgrade is more than 4 hours old.

## Requirements

* LXD and [lxd-tools](https://github.com/spipu/lxd-tools) (`lxd-deploy`, `lxd-remove`, `lxd-start`)
* SSH access to `github.com`

## Installation

```bash
./scripts/init.sh
```

It clones the library into `html2pdf/` and its fonts into `html2pdf-fonts/` if they are missing, checks that the LXD tools are installed, then proposes to launch all the tests.

## Usage

```bash
./scripts/test-all.sh   # all PHP versions, one after the other
./scripts/test-8.5.sh   # a single PHP version
./scripts/prepare-lxd.sh   # only prepare the container (build, start, upgrade every 4 hours)
```

The output is shown and written in `.results/test-all.log` and `.results/test-{php-version}.log`,
with the total execution time of each PHP version and the exit code at the end.

The generated PDF are saved in `.results/current/{php-version}/`.
Each one must have the same signature as the reference PDF (`scripts/reference/signatures.sha1`).

The PDF of the comparison cases are saved in `.results/current/{php-version}/cases/`: more than 100 small HTML contents,
with their description and their signature, see [scripts/comparison/README.md](scripts/comparison/README.md).

When a change of the PDF is wanted, take the PHP 8.5 PDF as the new reference:

```bash
./scripts/test-8.5.sh
./scripts/update-signatures.sh   # copies .results/current/8.5/ into .results/stable/, and writes the signatures of the examples and the signatures and times of the cases
```

The last update of each day is also kept in `.results/history/{yyyy-mm-dd}/`, to compare the PDF between two dates.

## Compare two versions of the library

Before and after a refactoring, compare more than 100 small documents between a git version of the library and its current code,
in the container (started and up to date, see `prepare-lxd.sh`), with PHP 8.5:

```bash
./scripts/compare.sh HEAD   # the changes of html2pdf/ that are not committed
```

See [scripts/comparison/README.md](scripts/comparison/README.md).

## Work on a display bug

Draw an HTML content before and after a fix, measure the position of each text, list what a fix changes:
see [scripts/tools/README.md](scripts/tools/README.md).

## Structure

```
.results/             generated files (ignored by git)
  current/            generated PDF, one folder per PHP version
  stable/             reference PDF
  history/            reference PDF of each day, one folder per date
  comparison/         PDF of the last comparison
  test-*.log          log of the last run of each script
html2pdf/             clone of spipu/html2pdf (ignored by git)
html2pdf-fonts/       clone of spipu/html2pdf-fonts (ignored by git)
scripts/              commands launched on the host (init, test, compare, update the signatures, prepare the container)
  comparison/         comparison cases and their scripts
  container/          scripts launched in the container: install, test, compare
  lib/                PHP code shared by the container, the host and the tools
  lxd/                definition of the container: lxdfile, provisioning, upgrade, PHP and Apache configuration
  reference/          reference signatures of the examples
  tools/              tools to draw and to measure a display bug
```

## License

[OSL-3.0](LICENSE.md)
