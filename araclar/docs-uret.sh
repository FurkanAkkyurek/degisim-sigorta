#!/usr/bin/env bash
# GitHub Pages önizlemesini (docs/) Blade şablonlarından yeniden üretir.
# Kullanım (proje kökünde): bash araclar/docs-uret.sh
set -euo pipefail
cd "$(dirname "$0")/.."
KOK_URL="https://furkanakkyurek.github.io/degisim-sigorta"

DOCS=1 php araclar/onizleme.php . docs > /dev/null
rm -rf docs/css docs/js docs/en
cp -r public/css public/js docs/
mkdir -p docs/img && cp -r public/img/. docs/img/

# GitHub Pages alt klasörü, hreflang ve noindex
for f in docs/*.html; do
  sed -i \
    -e 's#data-kok="/"#data-kok="/degisim-sigorta/"#' \
    -e "s#hreflang=\"tr\" href=\"/\"#hreflang=\"tr\" href=\"$KOK_URL/\"#" \
    -e "s#hreflang=\"en\" href=\"/en\"#hreflang=\"en\" href=\"$KOK_URL/en/\"#" \
    -e 's#\(<meta name="theme-color"\)#<meta name="robots" content="noindex">\n    \1#' \
    "$f"
done

php araclar/ingilizce.php . docs
echo "docs/ hazır"
