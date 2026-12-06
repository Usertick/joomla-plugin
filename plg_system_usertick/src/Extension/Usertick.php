<?php

/**
 * @package     Usertick
 * @copyright   Usertick Ltd
 * @license     GNU General Public License version 2 or later
 */

namespace Usertick\Plugin\System\Usertick\Extension;

\defined('_JEXEC') or die;

use Joomla\CMS\Document\HtmlDocument;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\SubscriberInterface;
use Usertick\Plugin\System\Usertick\SiteId;

/**
 * Adds the site's Usertick file to the head of every front-end page once a site ID is saved in the plugin's options,
 * async, as the install code does. Administrator pages never load it.
 */
final class Usertick extends CMSPlugin implements SubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return ['onBeforeCompileHead' => 'addWidget'];
    }

    public function addWidget(): void
    {
        $app = $this->getApplication();
        if (!$app->isClient('site')) {
            return;
        }

        $document = $app->getDocument();
        if (!$document instanceof HtmlDocument) {
            return;
        }

        $siteId = SiteId::parse((string) $this->params->get('site_id', ''));
        if ($siteId === '') {
            return;
        }

        $document->getWebAssetManager()->registerAndUseScript(
            'plg_system_usertick.widget',
            SiteId::scriptUrl($siteId),
            [],
            ['async' => true]
        );
    }
}
