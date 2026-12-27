#!/bin/bash

set -e

cd /var/www/html2pdf-dev

# the PHP version of the reference signatures
PHP="php8.5"

$PHP ./scripts/comparison/build.php ./.results/comparison/library ./.results/comparison/old
$PHP ./scripts/comparison/build.php ./html2pdf ./.results/comparison/new

sign() {
    (
        cd "./.results/comparison/$1"
        $PHP /var/www/html2pdf-dev/scripts/include/signature.php *
    ) | sort -k2 > "./.results/comparison/$1.sha1"
}
sign old
sign new

NB_CASES=$(wc -l < ./.results/comparison/new.sha1)
DIFFERENCES=$(diff ./.results/comparison/old.sha1 ./.results/comparison/new.sha1 | grep '^[<>]' | awk '{ print $3 }' | sed 's/\.[a-z]*$//' | sort -u) || true

if [[ "$DIFFERENCES" == "" ]]; then
    echo "OK - the $NB_CASES cases are identical"
    exit 0
fi

echo "Different cases, see .results/comparison/old and .results/comparison/new:"
echo "$DIFFERENCES" | sed 's/^/ - /'
echo "ERROR - $(echo "$DIFFERENCES" | wc -l) different cases / $NB_CASES"
exit 1
