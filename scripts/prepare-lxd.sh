#!/bin/bash

# Prepare the LXD container shared by all the PHP versions, kept from one run to the next:
# built when it does not exist or when its provisioning has changed, started when it is stopped,
# and its packages and Composer upgraded when the last upgrade is more than 4 hours old.

set -e

cd "$( dirname "${BASH_SOURCE[0]}" )"

if [[ ! -d "../html2pdf" ]]; then
  git clone git@github.com:spipu/html2pdf.git ../html2pdf
fi

# a change of one of these files needs a new container
SIGNATURE=$(cat ./lxdfile ./include/provision.sh ./conf/php.ini ./conf/virtualhost.conf | sha1sum | cut -d' ' -f1)

STATUS=$(sudo lxc list "^html2pdf-dev\$" --format csv -c s)
if [[ "$STATUS" == "STOPPED" ]]; then
  lxd-start
  STATUS=$(sudo lxc list "^html2pdf-dev\$" --format csv -c s)
fi

CURRENT_SIGNATURE=""
if [[ "$STATUS" == "RUNNING" ]]; then
  # just after a start, SSH can need a few seconds: an unreadable signature would build a new container
  for _ in $(seq 1 15); do
    if ssh -o ConnectTimeout=2 root@html2pdf-dev.lxd true 2> /dev/null; then
      break
    fi
    sleep 2
  done
  CURRENT_SIGNATURE=$(ssh root@html2pdf-dev.lxd cat /root/html2pdf-dev-provision.sha1 2> /dev/null) || true
fi

if [[ "$CURRENT_SIGNATURE" != "$SIGNATURE" ]]; then
  echo "====[BUILD THE CONTAINER]========================"
  if [[ "$STATUS" != "" ]]; then
    lxd-remove
  fi
  lxd-deploy
  ssh root@html2pdf-dev.lxd /var/www/html2pdf-dev/scripts/include/provision.sh "$SIGNATURE"
fi

# timestamp written by upgrade.sh, absent in a new container
UPGRADE_LIMIT=14400
UPGRADE_DATE=$(ssh root@html2pdf-dev.lxd cat /root/html2pdf-dev-upgrade.date 2> /dev/null) || true
if [[ ! "$UPGRADE_DATE" =~ ^[0-9]+$ ]] || (( $(date +%s) - UPGRADE_DATE > UPGRADE_LIMIT )); then
  ssh root@html2pdf-dev.lxd /var/www/html2pdf-dev/scripts/include/upgrade.sh
fi
