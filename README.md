# Usertick for Joomla

The Joomla system plugin `plg_system_usertick` ("System - Usertick", the name the Joomla Extensions Directory asks for: `{Type} - {Extension Name}`): with a site ID saved in its options (or the whole
install code, from which it reads the ID), it adds the site's Usertick file, `https://cdn.usertick.com/s/<site ID>.js`,
async to the head of every front-end page. Administrator pages never load it. Joomla 5 and 6.

The plugin as shipped is the `plg_system_usertick/` folder. It is listed in the Joomla Extensions Directory since
December 16, 2026: https://extensions.joomla.org/extension/contacts-and-feedback/surveys/usertick/ (the install steps:
https://docs.usertick.com/installation?platform=joomla).

## Test

```sh
# the site ID rule (PHPUnit 11 in Docker)
docker run --rm -v "$PWD:/app" -w /app php:8.3-cli sh -c 'curl -sSL -o /tmp/phpunit.phar https://phar.phpunit.de/phpunit-11.phar && php /tmp/phpunit.phar tests/SiteIdTest.php'

# in a real Joomla 6 (JOOMLA_IMAGE=5-php8.3-apache for Joomla 5)
node scripts/zipdir.mjs plg_system_usertick dist/plg_system_usertick-1.0.2.zip
docker compose -f scripts/docker-compose.test.yml up -d
bash scripts/e2e.sh
docker compose -f scripts/docker-compose.test.yml down -v
```

## Release

`dist/plg_system_usertick-<version>.zip` is what Joomla's installer and the Joomla Extensions Directory take. A release attaches it to the GitHub Release `v<version>` and adds the version at the top of `updates/plg_system_usertick.xml` (the update server the manifest names, which the Joomla Extensions Directory requires) with the zip's SHA-512, so Joomla offers the update.

## License

GPL-2.0-or-later, as the Joomla Extensions Directory requires.
