#!/bin/bash

set -e

export DEBIAN_FRONTEND=noninteractive

HOUR=$(date +%H:%M:%S)
echo "[${HOUR}]===[UPGRADE][PACKAGES]==="

apt-get -qq update > /dev/null
apt-get -qq -y --with-new-pkgs upgrade > /dev/null

HOUR=$(date +%H:%M:%S)
echo "[${HOUR}]===[UPGRADE][COMPOSER]==="

COMPOSER_ALLOW_SUPERUSER=1 php8.5 /usr/local/bin/composer self-update

# written in last: a failed upgrade is done again at the next run
date +%s > /root/html2pdf-dev-upgrade.date

HOUR=$(date +%H:%M:%S)
echo "[${HOUR}]===[UPGRADE][FINISH]==="

export DEBIAN_FRONTEND=dialog
