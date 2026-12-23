#!/bin/bash

set -e

cd "$( dirname "${BASH_SOURCE[0]}" )"

if [[ -d "../results" ]]; then
  rm -rf ../results
fi
mkdir -p ../results

./test-8.3.sh
./test-8.4.sh

# PHP 8.6 fails on the QR codes of TCPDF: the last version is tested anyway, and the error is kept
status=0
./test-8.6.sh || status=$?

# the version of the reference signatures in last: the LXD stays on it for the next tests
./test-8.5.sh

exit $status
