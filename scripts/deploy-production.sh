#!/usr/bin/env bash

# Deploy the committed main branch to the Lightsail production server.
# Run this script as the ubuntu user from any directory:
#   /var/www/olqp-parish-portal/scripts/deploy-production.sh

set -Eeuo pipefail

APP_DIR="${APP_DIR:-/var/www/olqp-parish-portal}"
BRANCH="${DEPLOY_BRANCH:-main}"

fail() {
    echo "Deployment stopped: $*" >&2
    exit 1
}

cd "$APP_DIR" || fail "Cannot find $APP_DIR."

[[ -f artisan ]] || fail "This does not appear to be the Laravel application directory."
[[ -d .git ]] || fail "Git has not been connected on this server yet."

# A production server must not contain uncommitted code changes. This protects
# manual hotfixes from being silently overwritten by git pull.
if [[ -n "$(git status --porcelain --untracked-files=no)" ]]; then
    fail "Production has uncommitted code changes. Review them before deploying."
fi

git fetch --prune origin "$BRANCH"

CURRENT_COMMIT="$(git rev-parse HEAD)"
TARGET_COMMIT="$(git rev-parse "origin/$BRANCH")"

if [[ "$CURRENT_COMMIT" == "$TARGET_COMMIT" ]]; then
    echo "Production is already running the latest commit."
    exit 0
fi

BASE_COMMIT="$(git merge-base HEAD "origin/$BRANCH")"
[[ "$CURRENT_COMMIT" == "$BASE_COMMIT" ]] || fail "Production has diverged from origin/$BRANCH; refusing a non-fast-forward deployment."

echo "Deploying $(git log -1 --format='%h %s' "origin/$BRANCH")"
git pull --ff-only origin "$BRANCH"

composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction

# Browser assets are built locally and committed in public/build, so the
# production server does not need Node.js or npm during a deployment.

php artisan migrate --force --no-interaction
php artisan optimize:clear
php artisan optimize

sudo systemctl reload php8.4-fpm
sudo supervisorctl restart 'olqp-parish-queue:*'

echo "Deployment completed successfully."
