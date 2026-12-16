<?php
/**
 * The plugin's description in Joomla says where its one setting is: the edit screen shows Site ID on its "Plugin"
 * tab, and has no Options tab (1.0.2 said "under Options", seen in Joomla 6.2 on December 16, 2026).
 */

use PHPUnit\Framework\TestCase;

final class LanguageTest extends TestCase
{
    private const DIR = __DIR__ . '/../plg_system_usertick/language/en-GB/';

    public function testTheDescriptionNamesThePluginTabWhereTheSiteIdIs(): void
    {
        // The .ini is read on the plugin's screens, the .sys.ini by the installer and the plugin list.
        foreach (['plg_system_usertick.ini', 'plg_system_usertick.sys.ini'] as $file) {
            $description = parse_ini_file(self::DIR . $file, false, INI_SCANNER_RAW)['PLG_SYSTEM_USERTICK_XML_DESCRIPTION'];
            $this->assertStringContainsString('on the Plugin tab', $description, $file);
            $this->assertStringNotContainsString('Options', $description, $file);
        }
    }
}
