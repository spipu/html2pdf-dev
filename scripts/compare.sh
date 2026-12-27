#!/bin/bash

# Compare the PDF of the comparison cases between a git version of the library and its current code.
# The container must be running (see prepare-lxd.sh).
# Usage: ./scripts/compare.sh <git version of html2pdf: tag, branch or commit>

set -e

cd "$( dirname "${BASH_SOURCE[0]}" )/.."

if [[ "$1" == "" ]]; then
    echo "ERROR - the git version to compare is missing, for example: ./scripts/compare.sh HEAD"
    exit 1
fi

COMMIT=$(git -C html2pdf rev-parse --verify --quiet "$1^{commit}") || {
    echo "ERROR - unknown git version: $1"
    exit 1
}

rm -rf ./.results/comparison
mkdir -p ./.results/comparison/library ./.results/comparison/old ./.results/comparison/new

git -C html2pdf archive "$COMMIT" | tar -x -C ./.results/comparison/library
cp -r ./html2pdf/vendor ./.results/comparison/library/vendor

ssh delivery@html2pdf-dev.lxd /var/www/html2pdf-dev/scripts/container/compare.sh
