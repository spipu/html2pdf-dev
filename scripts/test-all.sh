#!/bin/bash

set -e

cd "$( dirname "${BASH_SOURCE[0]}" )"

if [[ -d "../results" ]]; then
  rm -rf ../results
fi
mkdir -p ../results

./test-8.3.sh
./test-8.4.sh
./test-8.5.sh
./test-8.6.sh