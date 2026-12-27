#!/bin/bash

set -e

cd /tmp

HOUR=$(date +%H:%M:%S)
echo "[${HOUR}]===[PROVISION][START]==="

SIGNATURE="$1"
if [[ "$SIGNATURE" == "" ]]; then
  echo "ERROR - the signature of the provisioning is missing, use scripts/prepare-lxd.sh"
  exit 1
fi

PHP_VERSIONS="8.3 8.4 8.5 8.6"

# Apache only serves the image of example09, with the PHP version of the reference signatures
APACHE_PHP_VERSION="8.5"

export DEBIAN_FRONTEND=noninteractive

HOUR=$(date +%H:%M:%S)
echo "[${HOUR}]===[PROVISION][UPGRADE]==="

apt-get -qq update          > /dev/null
apt-get -qq -y dist-upgrade > /dev/null
apt-get -qq -y autoremove   > /dev/null

HOUR=$(date +%H:%M:%S)
echo "[${HOUR}]===[PROVISION][PACKAGES]==="

apt-get -qq -y install \
    sudo lsb-release inetutils-ping curl vim bash-completion \
    less lsof file unzip ntp acpid tar wget zip \
    apt-transport-https lsb-release ca-certificates software-properties-common > /dev/null

HOUR=$(date +%H:%M:%S)
echo "[${HOUR}]===[PROVISION][ADD SURY]==="

curl -sSLo /tmp/debsuryorg-archive-keyring.deb https://packages.sury.org/debsuryorg-archive-keyring.deb
dpkg -i /tmp/debsuryorg-archive-keyring.deb > /dev/null
rm -f /tmp/debsuryorg-archive-keyring.deb
echo "deb [signed-by=/usr/share/keyrings/deb.sury.org-php.gpg] https://packages.sury.org/php/ $(lsb_release -sc) main" > /etc/apt/sources.list.d/php.list
apt-get -qq update > /dev/null

for PHP_VERSION in $PHP_VERSIONS; do
    HOUR=$(date +%H:%M:%S)
    echo "[${HOUR}]===[PROVISION][PHP ${PHP_VERSION}]==="

    apt-get -qq -y install \
        php${PHP_VERSION}-cli \
        php${PHP_VERSION}-common \
        php${PHP_VERSION}-bcmath \
        php${PHP_VERSION}-curl \
        php${PHP_VERSION}-gd \
        php${PHP_VERSION}-iconv \
        php${PHP_VERSION}-imagick \
        php${PHP_VERSION}-intl \
        php${PHP_VERSION}-mbstring \
        php${PHP_VERSION}-readline \
        php${PHP_VERSION}-simplexml \
        php${PHP_VERSION}-soap \
        php${PHP_VERSION}-xml \
        php${PHP_VERSION}-xsl \
        php${PHP_VERSION}-zip \
        > /dev/null

    cp /var/www/html2pdf-dev/scripts/conf/php.ini /etc/php/${PHP_VERSION}/cli/conf.d/99-provision.ini
done

HOUR=$(date +%H:%M:%S)
echo "[${HOUR}]===[PROVISION][APACHE]==="

apt-get -qq -y install apache2 libapache2-mod-php${APACHE_PHP_VERSION} > /dev/null
cp /var/www/html2pdf-dev/scripts/conf/php.ini /etc/php/${APACHE_PHP_VERSION}/apache2/conf.d/99-provision.ini

rm -f /etc/apache2/sites-available/000-default.conf
cp /var/www/html2pdf-dev/scripts/conf/virtualhost.conf /etc/apache2/sites-available/000-default.conf
systemctl restart apache2

HOUR=$(date +%H:%M:%S)
echo "[${HOUR}]===[PROVISION][COMPOSER]==="

wget -q "https://getcomposer.org/download/latest-stable/composer.phar"
mv ./composer.phar /usr/local/bin/composer
chmod +x /usr/local/bin/composer

# written in last: a provisioning that fails leaves no signature, and the next run builds a new container
date +%s > /root/html2pdf-dev-provision.date
echo "$SIGNATURE" > /root/html2pdf-dev-provision.sha1

HOUR=$(date +%H:%M:%S)
echo "[${HOUR}]===[PROVISION][FINISH]==="

export DEBIAN_FRONTEND=dialog
