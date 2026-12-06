<?php

/**
 * @package     Usertick
 * @copyright   Usertick Ltd
 * @license     GNU General Public License version 2 or later
 */

namespace Usertick\Plugin\System\Usertick;

\defined('_JEXEC') || \defined('PHPUNIT_COMPOSER_INSTALL') || \defined('__PHPUNIT_PHAR__') || die;

/**
 * A site ID is the UUID Usertick shows under Settings, Sites, Install code. The install code loads the site's own file,
 * https://cdn.usertick.com/s/<site ID>.js, so the ID can be read from the pasted code too (the rule of Usertick's
 * WordPress, Framer and Docusaurus plugins).
 */
final class SiteId
{
    private const ID = '[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}';

    /** The site ID in lower case from a bare ID or the install code, or '' for anything else. */
    public static function parse(string $input): string
    {
        $value = strtolower(trim($input));
        if (preg_match('/^' . self::ID . '$/D', $value)) {
            return $value;
        }

        return preg_match('#https://cdn\.usertick\.com/s/(' . self::ID . ')\.js#', $value, $match) ? $match[1] : '';
    }

    /** The address of the site's file on Usertick's CDN. */
    public static function scriptUrl(string $siteId): string
    {
        return 'https://cdn.usertick.com/s/' . $siteId . '.js';
    }
}
