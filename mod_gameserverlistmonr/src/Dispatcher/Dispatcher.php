<?php

/**
 * @package     Game Server List MonR
 * @copyright   (C) 2026 Yamiru
 * @license     GNU General Public License version 3 or later
 */

namespace Yamiru\Module\GameServerListMonR\Site\Dispatcher;

use Joomla\CMS\Factory;
use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;
use Joomla\CMS\Helper\HelperFactoryAwareInterface;
use Joomla\CMS\Helper\HelperFactoryAwareTrait;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;

\defined('_JEXEC') or die;

class Dispatcher extends AbstractModuleDispatcher implements HelperFactoryAwareInterface
{
    use HelperFactoryAwareTrait;

    protected function getLayoutData(): array
    {
        $data   = parent::getLayoutData();
        $helper = $this->getHelperFactory()->getHelper('GameserverlistmonrHelper')->setParams($data['params']);

        $wa = Factory::getApplication()->getDocument()->getWebAssetManager();
        $wa->getRegistry()->addExtensionRegistryFile('mod_gameserverlistmonr');
        $wa->useStyle('mod_gameserverlistmonr.style')->useScript('mod_gameserverlistmonr.script');
        Factory::getApplication()->getDocument()->addScriptOptions('mod_gameserverlistmonr', [
            'copied' => Text::_('MOD_GSL_MONR_COPIED'),
            'error'  => Text::_('MOD_GSL_MONR_REFRESH_ERROR'),
            'url'    => Uri::root(true) . '/index.php?option=com_ajax&module=gameserverlistmonr&method=refresh&format=json&mid=',
        ]);

        return $data + $helper->getView() + ['helper' => $helper];
    }
}
