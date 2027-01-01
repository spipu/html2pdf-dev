#!/bin/bash

# Prepare the bench on a new computer: clone the missing repositories, check the LXD tools, then propose to launch all the tests

set -e

cd "$( dirname "${BASH_SOURCE[0]}" )"

REPOSITORIES="html2pdf html2pdf-fonts"
TOOLS="lxc lxd-deploy lxd-remove lxd-start"

for REPOSITORY in $REPOSITORIES; do
  if [[ -d "../$REPOSITORY/.git" ]]; then
    echo "$REPOSITORY: already cloned"
  else
    git clone "git@github.com:spipu/$REPOSITORY.git" "../$REPOSITORY"
  fi
done

MISSING_TOOLS=""
for TOOL in $TOOLS; do
  if ! command -v "$TOOL" > /dev/null; then
    MISSING_TOOLS="$MISSING_TOOLS $TOOL"
  fi
done

if [[ "$MISSING_TOOLS" != "" ]]; then
  echo "ERROR - missing tools:$MISSING_TOOLS"
  echo "Install LXD and lxd-tools (https://github.com/spipu/lxd-tools), then launch this script again"
  exit 1
fi
echo "LXD tools: installed"

ANSWER=""
read -r -p "Launch all the tests now (test-all.sh)? [y/N] " ANSWER || true
if [[ "$ANSWER" =~ ^[yY]$ ]]; then
  ./test-all.sh
fi
