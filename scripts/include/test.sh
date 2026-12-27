#!/usr/bin/env bash

set -e

PHP_VERSION="$1"
PHP="php${PHP_VERSION}"

HOUR=$(date +%H:%M:%S)
echo "[${HOUR}]===[TEST][${PHP_VERSION}][CLEAN]==="

# fixed values (same as the PHPUnit tests), inserted in a copy of each example: the same PDF at each generation
GENERATION_DATE_TIME="2027-07-14 12:45:30"
RANDOM_SEED=42
FAKE_SCRIPT="./.test-fake.php"

# reference signatures of the PDF, written by scripts/update-signatures.sh
SIGNATURES="/var/www/html2pdf-dev/scripts/conf/signatures.sha1"

RESULTS_FOLDER="/var/www/html2pdf-dev/.results/current/$PHP_VERSION"
mkdir -p "$RESULTS_FOLDER"
rm -rf   "$RESULTS_FOLDER"/*

HOUR=$(date +%H:%M:%S)
echo "[${HOUR}]===[TEST][${PHP_VERSION}][PHPUNIT]==="

cd /var/www/html2pdf-dev/html2pdf/
$PHP ./vendor/bin/phpunit

HOUR=$(date +%H:%M:%S)
echo "[${HOUR}]===[TEST][${PHP_VERSION}][EXAMPLES]==="

cd /var/www/html2pdf-dev/html2pdf/examples
trap 'rm -f "$FAKE_SCRIPT"' EXIT
FAILED_EXAMPLES=""
for PHP_SCRIPT in $(ls ./*.php);
do
    PDF_FILE="$RESULTS_FOLDER/$(basename "$PHP_SCRIPT" .php).pdf"
    echo "Example $PHP_SCRIPT => $PDF_FILE"
    $PHP /var/www/html2pdf-dev/scripts/include/prepare-example.php "$PHP_SCRIPT" "$FAKE_SCRIPT" "$GENERATION_DATE_TIME" "$RANDOM_SEED"
    # a PHP failure is reported by the checks below, without stopping the other examples
    $PHP "$FAKE_SCRIPT" > "$PDF_FILE" || true
    rm -f "$FAKE_SCRIPT"

    if ! head -c 8 "$PDF_FILE" | grep -q '^%PDF-1\.7'; then
        echo " => ERROR - the result file is not a PDF"
        FAILED_EXAMPLES="$FAILED_EXAMPLES $PHP_SCRIPT"
        continue
    fi

    SIGNATURE=$($PHP /var/www/html2pdf-dev/scripts/include/signature.php "$PDF_FILE")
    if ! grep -qxF "$SIGNATURE" "$SIGNATURES"; then
        echo " => ERROR - the signature is not the reference one: $SIGNATURE"
        FAILED_EXAMPLES="$FAILED_EXAMPLES $PHP_SCRIPT"
    fi
done

HOUR=$(date +%H:%M:%S)
echo "[${HOUR}]===[TEST][${PHP_VERSION}][CASES]==="

CASES_FOLDER="$RESULTS_FOLDER/cases"
mkdir -p "$CASES_FOLDER"
$PHP /var/www/html2pdf-dev/scripts/comparison/build.php /var/www/html2pdf-dev/html2pdf "$CASES_FOLDER"

# the generation time depends a lot on the version of PHP: it is only measured with one
if [[ "$PHP_VERSION" == "8.5" ]]; then
    HOUR=$(date +%H:%M:%S)
    echo "[${HOUR}]===[TEST][${PHP_VERSION}][CASES TIMES]==="

    $PHP /var/www/html2pdf-dev/scripts/comparison/timing.php /var/www/html2pdf-dev/html2pdf "$CASES_FOLDER"
fi

FAILED_CASES=0
$PHP /var/www/html2pdf-dev/scripts/comparison/check.php "$CASES_FOLDER" || FAILED_CASES=1

if [[ -n "$FAILED_EXAMPLES" ]]; then
    echo "ERROR - examples in error:$FAILED_EXAMPLES"
fi
if [[ -n "$FAILED_EXAMPLES" || "$FAILED_CASES" == "1" ]]; then
    exit 1
fi

HOUR=$(date +%H:%M:%S)
echo "[${HOUR}]===[TEST][${PHP_VERSION}][FINISH]==="