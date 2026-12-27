#!/bin/bash

set -e

cd "$( dirname "${BASH_SOURCE[0]}" )"

PHP_VERSION="$1"
PHP="php${PHP_VERSION}"
COMPOSER="$PHP /usr/local/bin/composer"

HOUR=$(date +%H:%M:%S)
echo "[${HOUR}]===[INSTALL][${PHP_VERSION}][CHECK VERSION]==="

$PHP -v
$COMPOSER --version

if [[ ! -e ~/dev ]]; then
  ln -s /var/www/html2pdf-dev ~/dev
fi

HOUR=$(date +%H:%M:%S)
echo "[${HOUR}]===[INSTALL][${PHP_VERSION}][START]==="

cd /var/www/html2pdf-dev/html2pdf
rm -rf ./composer.lock
rm -rf ./vendor
$COMPOSER update

HOUR=$(date +%H:%M:%S)
echo "[${HOUR}]===[INSTALL][${PHP_VERSION}][FINISH]==="
