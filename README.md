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

When a change of the PDF is wanted, take the PHP 8.3 PDF as the new reference:

```bash
./scripts/test-8.3.sh
./scripts/update-signatures.sh   # copies results/8.3/ into results-stable/ and computes the signatures
```

## Structure

```
html2pdf/         clone of spipu/html2pdf (ignored by git)
results/          generated PDF, one folder per PHP version (ignored by git)
results-stable/   reference PDF (ignored by git)
scripts/          LXD definition, provisioning, install, test and signature scripts
```

## License

[OSL-3.0](LICENSE.md)
