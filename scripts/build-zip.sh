#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
THEME_SLUG="safaie-imperial"
OUT_DIR="${ROOT_DIR}/dist"
OUT_ZIP="${OUT_DIR}/${THEME_SLUG}.zip"
STAGE_DIR="$(mktemp -d)"

trap 'rm -rf "${STAGE_DIR}"' EXIT

mkdir -p "${OUT_DIR}" "${STAGE_DIR}/${THEME_SLUG}"

cp "${ROOT_DIR}/style.css" \
   "${ROOT_DIR}/theme.json" \
   "${ROOT_DIR}/functions.php" \
   "${ROOT_DIR}/readme.txt" \
   "${ROOT_DIR}/screenshot.png" \
   "${ROOT_DIR}/LICENSE" \
   "${STAGE_DIR}/${THEME_SLUG}/"

cp -R "${ROOT_DIR}/assets" "${ROOT_DIR}/parts" "${ROOT_DIR}/templates" "${STAGE_DIR}/${THEME_SLUG}/"

rm -f "${OUT_ZIP}"
(
  cd "${STAGE_DIR}"
  zip -rq "${OUT_ZIP}" "${THEME_SLUG}" -x "*/.DS_Store" "*/.*"
)

echo "Built ${OUT_ZIP} ($(wc -c < "${OUT_ZIP}" | tr -d ' ') bytes)"
