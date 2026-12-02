#!/usr/bin/env bash
# Remplace le domaine du site (balises canonical / Open Graph, sitemap.xml, robots.txt, .htaccess).
# Usage : ./changer-domaine.sh nouveau-domaine.fr
# (sans « www » ni « https:// » — le site est publié sur https://www.nouveau-domaine.fr)
set -euo pipefail
ANCIEN="avocat-abega.fr"
NOUVEAU="${1:-}"
if [[ ! "$NOUVEAU" =~ ^[a-z0-9.-]+\.[a-z]{2,}$ ]]; then
  echo "Usage : $0 nouveau-domaine.fr" >&2; exit 1
fi
cd "$(dirname "$0")"
FICHIERS=$(grep -rl --include='*.html' --include='*.xml' --include='*.txt' --include='.htaccess' "$ANCIEN" . || true)
[ -z "$FICHIERS" ] && { echo "Aucune occurrence de $ANCIEN trouvée (déjà remplacé ?)"; exit 0; }
ANCIEN_RE="${ANCIEN//./\\.}"          # avocat-abega\.fr  (motif sed)
ANCIEN_HT="${ANCIEN//./\\\\\\.}"      # avocat-abega\\\.fr (version échappée présente dans .htaccess)
NOUVEAU_HT="${NOUVEAU//./\\\\.}"      # nouveau\\.fr -> écrit nouveau\.fr
for f in $FICHIERS; do
  sed -i.bak -e "s/${ANCIEN_HT}/${NOUVEAU_HT}/g" -e "s/${ANCIEN_RE}/${NOUVEAU}/g" "$f" && rm -f "$f.bak"
done
sed -i.bak "s/^ANCIEN=\"${ANCIEN_RE}\"/ANCIEN=\"${NOUVEAU}\"/" "$0" && rm -f "$0.bak"
echo "Domaine remplacé par $NOUVEAU dans :"; echo "$FICHIERS"
