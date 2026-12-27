#!/bin/bash

# Prepare the LXD container shared by all the PHP versions, kept from one run to the next:
# built when it does not exist, when its provisioning has changed or when it is more than one week old, started when it is stopped,
# and its packages and Composer upgraded when the last upgrade is more than 4 hours old.

set -e

cd "$( dirname "${BASH_SOURCE[0]}" )"

if [[ ! -d "../html2pdf" ]]; then
  git clone git@github.com:spipu/html2pdf.git ../html2pdf
fi

# a change of a file of lxd/ needs a new container
SIGNATURE=$(find ./lxd -type f | LC_ALL=C sort | xargs cat | sha1sum | cut -d' ' -f1)

STATUS=$(sudo lxc list "^html2pdf-dev\$" --format csv -c s)
# lxd-tools read the lxdfile of the current folder
if [[ "$STATUS" == "STOPPED" ]]; then
  (cd ./lxd && lxd-start)
  STATUS=$(sudo lxc list "^html2pdf-dev\$" --format csv -c s)
fi

CURRENT_SIGNATURE=""
BUILD_DATE=""
if [[ "$STATUS" == "RUNNING" ]]; then
  # just after a start, SSH can need a few seconds: an unreadable signature would build a new container
  for _ in $(seq 1 15); do
    if ssh -o ConnectTimeout=2 root@html2pdf-dev.lxd true 2> /dev/null; then
      break
    fi
    sleep 2
  done
  CURRENT_SIGNATURE=$(ssh root@html2pdf-dev.lxd cat /root/html2pdf-dev-provision.sha1 2> /dev/null) || true
  BUILD_DATE=$(ssh root@html2pdf-dev.lxd cat /root/html2pdf-dev-provision.date 2> /dev/null) || true
fi

# timestamp written by provision.sh: a container more than one week old is built again
BUILD_LIMIT=604800
if [[ "$CURRENT_SIGNATURE" != "$SIGNATURE" ]] \
  || [[ ! "$BUILD_DATE" =~ ^[0-9]+$ ]] \
  || (( $(date +%s) - BUILD_DATE > BUILD_LIMIT )); then
  echo "====[BUILD THE CONTAINER]========================"
  if [[ "$STATUS" != "" ]]; then
    (cd ./lxd && lxd-remove)
  fi
  (cd ./lxd && lxd-deploy)
  ssh root@html2pdf-dev.lxd /var/www/html2pdf-dev/scripts/lxd/provision.sh "$SIGNATURE"
fi

# timestamp written by upgrade.sh, absent in a new container
UPGRADE_LIMIT=14400
UPGRADE_DATE=$(ssh root@html2pdf-dev.lxd cat /root/html2pdf-dev-upgrade.date 2> /dev/null) || true
if [[ ! "$UPGRADE_DATE" =~ ^[0-9]+$ ]] || (( $(date +%s) - UPGRADE_DATE > UPGRADE_LIMIT )); then
  ssh root@html2pdf-dev.lxd /var/www/html2pdf-dev/scripts/lxd/upgrade.sh
fi
