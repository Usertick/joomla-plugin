<?php
/**
 * The site ID rule shared with the WordPress, Framer and Docusaurus plugins.
 */

use PHPUnit\Framework\TestCase;
use Usertick\Plugin\System\Usertick\SiteId;

require __DIR__ . '/../plg_system_usertick/src/SiteId.php';

final class SiteIdTest extends TestCase
{
    private const ID = '123e4567-e89b-42d3-a456-426614174000';

    public function testABareSiteIdIsKeptInLowerCase(): void
    {
        $this->assertSame(self::ID, SiteId::parse('  ' . strtoupper(self::ID) . "\n"));
    }

    public function testTheInstallCodeGivesItsSiteId(): void
    {
        $this->assertSame(self::ID, SiteId::parse('<script async src="https://cdn.usertick.com/s/' . self::ID . '.js"></script>'));
    }

    public function testAnythingElseGivesNothing(): void
    {
        foreach (['', 'usertick', self::ID . 'x', 'https://cdn.example.com/s/' . self::ID . '.js', 'https://cdn-staging.usertick.com/s/' . self::ID . '.js'] as $input) {
            $this->assertSame('', SiteId::parse($input), $input);
        }
    }

    public function testTheScriptAddressIsTheSitesFileOnTheCdn(): void
    {
        $this->assertSame('https://cdn.usertick.com/s/' . self::ID . '.js', SiteId::scriptUrl(self::ID));
    }
}
