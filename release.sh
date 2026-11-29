#!/bin/bash
#
# Release script for PraisonAI Diagram WordPress Plugin
# Auto-detects version from praisonai-diagram.php, syncs readme.txt, builds assets, tags, and pushes.
#
# Usage:
#   ./release.sh           # Release current version
#   ./release.sh --dry-run # Preview without pushing
#

set -euo pipefail

cd "$(dirname "$0")"

DRY_RUN=false
if [[ "${1:-}" == "--dry-run" ]]; then
  DRY_RUN=true
  echo "DRY RUN MODE - No git changes will be pushed"
fi

VERSION=$(grep -m1 "Version:" praisonai-diagram.php | sed 's/.*Version:[[:space:]]*//' | tr -d '[:space:]')
if [[ -z "$VERSION" ]]; then
  echo "Could not detect version from praisonai-diagram.php"
  exit 1
fi

TAG="v$VERSION"
echo "Releasing PraisonAI Diagram $TAG"

npm run build
sed -i '' "s/^Stable tag:.*/Stable tag: $VERSION/" readme.txt

if [[ "$DRY_RUN" == "true" ]]; then
  echo "Would commit, tag $TAG, and push to origin main"
  exit 0
fi

git add -A && git commit -m "Release $TAG" || true
git tag -f -a "$TAG" -m "Release $TAG"
git push origin main --tags
gh release create "$TAG" --title "PraisonAI Diagram $TAG" --notes "Release $TAG" --latest 2>/dev/null || true
echo "Released $TAG"
