#!/bin/bash

set -e

cd "$( dirname "${BASH_SOURCE[0]}" )"

if [[ "$1" == "" ]]; then
  echo "ERROR - you must not use this script directly"
  exit 1
fi

PHP_VERSION="$1"
START_TIME=$(date +%s%N)

# the output is shown and written in the log
mkdir -p ../.results
exec > >(tee "../.results/test-${PHP_VERSION}.log") 2>&1
LOG_PID=$!

# written at the exit, also when a step fails; in UTC, like the markers written in the container
showTotalTime() {
  local STATUS=$?
  local DURATION=$(( ($(date +%s%N) - START_TIME) / 1000000 ))
  local TIME=$(printf "%02d:%02d.%03d" $(( DURATION / 60000 )) $(( DURATION / 1000 % 60 )) $(( DURATION % 1000 )))
  echo "[$(date -u +%H:%M:%S)]===[TEST][${PHP_VERSION}][Total execution time : ${TIME}]==="
  echo "exit code: ${STATUS}"
  # the log is complete before the script ends
  exec >&- 2>&-
  wait "$LOG_PID"
}
trap showTotalTime EXIT

./prepare-lxd.sh

mkdir -p ../.results/current
if [[ -d "../.results/current/$PHP_VERSION" ]]; then
  rm -rf ../.results/current/$PHP_VERSION
fi

echo "====[PHP $PHP_VERSION]========================"

ssh delivery@html2pdf-dev.lxd /var/www/html2pdf-dev/scripts/container/install.sh "$PHP_VERSION"
ssh delivery@html2pdf-dev.lxd /var/www/html2pdf-dev/scripts/container/test.sh    "$PHP_VERSION"
