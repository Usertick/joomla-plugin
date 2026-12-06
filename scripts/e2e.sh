#!/usr/bin/env bash
# Tries the plugin for real in the throwaway Joomla of scripts/docker-compose.test.yml (JOOMLA_IMAGE picks the image,
# Joomla 6 by default): installs dist/plg_system_usertick-<version>.zip through Joomla's CLI, then checks that the
# disabled plugin adds nothing, that the enabled one adds the site's file to the head with the ID in lower case, that
# the administrator never loads it and that a wrong value adds nothing. Run node scripts/zipdir.mjs first (see README).
set -euo pipefail
cd "$(dirname "$0")"
export MSYS_NO_PATHCONV=1
C="docker compose -f docker-compose.test.yml"
ZIP=$(ls ../dist/plg_system_usertick-*.zip | tail -1)
ID=123e4567-e89b-42d3-a456-426614174000
fail=0
check() { if [ "$2" = "$3" ]; then echo "ok   $1"; else echo "FAIL $1 (got $2, expected $3)"; fail=1; fi; }
sql() { $C exec -T db mariadb -ujoomla -pjoomla joomla -N -e "$1"; }
count() { curl -s "http://localhost:8089$1?cb=$RANDOM" | grep -c "cdn.usertick.com/s/$ID.js" || true; }

for i in $(seq 1 60); do [ "$(curl -s -o /dev/null -w '%{http_code}' http://localhost:8089/)" = "200" ] && break; sleep 5; done
# The installer can't unpack a package from a read-only folder, so the zip goes to /tmp first.
$C exec -T joomla sh -c "cp /plugin/$(basename "$ZIP") /tmp/u.zip && chown www-data /tmp/u.zip && su -s /bin/sh www-data -c 'php cli/joomla.php extension:install --path=/tmp/u.zip'" | grep -q "installed successfully"
check "the zip installs through Joomla's installer" "$(sql "SELECT COUNT(*) FROM joom_extensions WHERE element='usertick' AND folder='system'")" 1
check "the install registers the update server" "$(sql "SELECT COUNT(*) FROM joom_update_sites WHERE location='https://raw.githubusercontent.com/Usertick/joomla-plugin/main/updates/plg_system_usertick.xml'")" 1
check "a new install is disabled and adds nothing" "$(count /)" 0
sql "UPDATE joom_extensions SET enabled=1, params='{\"site_id\":\"${ID^^}\"}' WHERE element='usertick' AND folder='system'"
check "enabled with the ID in capitals, the home page loads the site's file" "$(count /)" 1
check "the administrator doesn't load it" "$(count /administrator/)" 0
sql "UPDATE joom_extensions SET params='{\"site_id\":\"not an id\"}' WHERE element='usertick' AND folder='system'"
check "a value that isn't a site ID adds nothing" "$(count /)" 0
exit $fail
