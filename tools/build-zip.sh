#!/usr/bin/env bash
# Builds wmpc-website.zip with the CONTENTS of public_html at the root of the archive,
# so extracting it inside cPanel's public_html places index.php directly in public_html.
set -euo pipefail
cd "$(dirname "$0")/.."
rm -f wmpc-website.zip
(cd public_html && zip -r -X -9 ../wmpc-website.zip . -x '*.DS_Store' -x '*Thumbs.db')
unzip -l wmpc-website.zip
