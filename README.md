# html2pdf-dev

Test bench for [spipu/html2pdf](https://github.com/spipu/html2pdf): for each supported PHP version (8.3 to 8.6),
it creates a fresh LXD container (Ubuntu 24.04, PHP from packages.sury.org), installs the library,
generates the PDF of every example and runs the PHPUnit suite.

## Requirements

* LXD and [lxd-tools](https://github.com/spipu/lxd-tools) (`lxd-deploy`, `lxd-remove`)
* SSH access to `github.com` (the library is cloned into `html2pdf/` on the first run)

## Usage

```bash
./scripts/test-all.sh   # all PHP versions, one after the other
./scripts/test-8.5.sh   # a single PHP version
```

The generated PDF are saved in `results/{php-version}/`.

## Structure

```
html2pdf/   clone of spipu/html2pdf (ignored by git)
results/    generated PDF, one folder per PHP version (ignored by git)
scripts/    LXD definition, provisioning, install and test scripts
```

## License

[OSL-3.0](LICENSE.md)
