#!/bin/bash

# Take the PDF generated with PHP 8.3 as the new reference:
# copy them into results-stable/, then compute their signatures into conf/signatures.sha1,
# and the ones of the comparison cases into comparison/cases/.
# The times of the comparison cases are the ones measured with PHP 8.5.
# To launch on the host, after scripts/test-all.sh, or after scripts/test-8.3.sh and scripts/test-8.5.sh.

set -e

cd "$( dirname "${BASH_SOURCE[0]}" )"

SOURCE_FOLDER="../results/8.3"
STABLE_FOLDER="../results-stable"
SIGNATURES="./conf/signatures.sha1"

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

php ./include/signature.php "$STABLE_FOLDER"/*.pdf > "$SIGNATURES"

echo "$NB_PDF PDF copied into $STABLE_FOLDER, signatures written into $SIGNATURES"

php ./comparison/check.php "$SOURCE_FOLDER/cases" --update

TIMES_FOLDER="../results/8.5/cases"
if [[ ! -f "$TIMES_FOLDER.times" ]]; then
  echo "WARNING - the times of the comparison cases are not updated: launch scripts/test-8.5.sh first"
  exit 0
fi
php ./comparison/check.php "$TIMES_FOLDER" --update-times
