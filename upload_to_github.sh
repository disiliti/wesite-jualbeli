#!/bin/sh
# Script upload langsung ke GitHub.
# Persiapan:
#   export GITHUB_USERNAME=namauser
#   export GITHUB_TOKEN=ghp_XXXXXXXXXXXXXXXXXXXXX  (scopes: repo)
#   ./upload_to_github.sh nama-repo-anda
set -e

REPO_NAME="$1"
[ -z "$REPO_NAME" ] && { echo "Usage: $0 <repo-name>"; exit 1; }
[ -z "$GITHUB_USERNAME" ] && { echo "Set env GITHUB_USERNAME"; exit 1; }
[ -z "$GITHUB_TOKEN" ] && { echo "Set env GITHUB_TOKEN"; exit 1; }

# Buat repo via API (abaikan error jika sudah ada)
curl -s -H "Authorization: token $GITHUB_TOKEN" -d "{"name":"$REPO_NAME","private":false}" https://api.github.com/user/repos >/dev/null 2>&1 || true

# Init dan push
git init
git config user.name "$GITHUB_USERNAME"
git config user.email "$GITHUB_USERNAME@users.noreply.github.com"
git add .
git commit -m "Init toko digital site"
git branch -M main
git remote remove origin 2>/dev/null || true
git remote add origin https://$GITHUB_USERNAME:$GITHUB_TOKEN@github.com/$GITHUB_USERNAME/$REPO_NAME.git
git push -u origin main
echo "Selesai. Repo: https://github.com/$GITHUB_USERNAME/$REPO_NAME"
