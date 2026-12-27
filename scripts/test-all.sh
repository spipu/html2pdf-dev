#!/bin/bash

set -e

cd "$( dirname "${BASH_SOURCE[0]}" )"

# the output is shown and written in the log; the logs of the previous runs are deleted before it is opened
mkdir -p ../.results
rm -f ../.results/test-*.log
exec > >(tee ../.results/test-all.log) 2>&1
LOG_PID=$!

closeLog() {
  local STATUS=$?
  echo "exit code: ${STATUS}"
  # the log is complete before the script ends
  exec >&- 2>&-
  wait "$LOG_PID"
}
trap closeLog EXIT

if [[ -d "../.results/current" ]]; then
  rm -rf ../.results/current
fi
mkdir -p ../.results/current

./test-8.3.sh
./test-8.4.sh

# PHP 8.6 fails on the QR codes of TCPDF: the last version is tested anyway, and the error is kept
status=0
./test-8.6.sh || status=$?

# the version of the reference signatures in last: the vendor/ folder left at the end is installed with it
./test-8.5.sh

exit $status
