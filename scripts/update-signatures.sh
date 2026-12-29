#!/bin/bash

# Take the PDF generated with PHP 8.5 as the new reference:
# copy them into .results/stable/, and into .results/history/{date}/ to keep the last version of each day, then compute their signatures into reference/signatures.sha1,
# and the signatures and the times of the comparison cases into comparison/cases/.
# To launch on the host, after scripts/test-8.5.sh or scripts/test-all.sh.

set -e

cd "$( dirname "${BASH_SOURCE[0]}" )"

SOURCE_FOLDER="../.results/current/8.5"
STABLE_FOLDER="../.results/stable"
HISTORY_FOLDER="../.results/history/$(date +%Y-%m-%d)"
SIGNATURES="./reference/signatures.sha1"

NB_EXAMPLES=$(ls ../html2pdf/examples/*.php | wc -l)
NB_PDF=$(ls "$SOURCE_FOLDER"/*.pdf 2>/dev/null | wc -l)
if [[ "$NB_PDF" != "$NB_EXAMPLES" ]]; then
  echo "ERROR - $NB_PDF PDF in $SOURCE_FOLDER for $NB_EXAMPLES examples"
  exit 1
fi

for PDF_FILE in "$SOURCE_FOLDER"/*.pdf; do
  if ! head -c 8 "$PDF_FILE" | grep -q '^%PDF-1\.7'; then
    echo "ERROR - $PDF_FILE is not a PDF"
    exit 1
  fi
done

mkdir -p "$STABLE_FOLDER"
rm -f "$STABLE_FOLDER"/*.pdf
cp "$SOURCE_FOLDER"/*.pdf "$STABLE_FOLDER"/

mkdir -p "$HISTORY_FOLDER"
rm -f "$HISTORY_FOLDER"/*.pdf
cp "$SOURCE_FOLDER"/*.pdf "$HISTORY_FOLDER"/

php ./lib/signature.php "$STABLE_FOLDER"/*.pdf > "$SIGNATURES"

echo "$NB_PDF PDF copied into $STABLE_FOLDER and $HISTORY_FOLDER, signatures written into $SIGNATURES"

php ./comparison/check.php "$SOURCE_FOLDER/cases" --update
