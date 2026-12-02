<?php

/**
 * @package     Game Server List MonR
 * @copyright   (C) 2026 Yamiru
 * @license     GNU General Public License version 3 or later
 */

namespace Yamiru\Module\GameServerListMonR\Site\Field;

use Joomla\CMS\Form\Field\ListField;
use Joomla\CMS\HTML\HTMLHelper;
use Yamiru\Module\GameServerListMonR\Site\Helper\GameserverlistmonrHelper;

\defined('_JEXEC') or die;

/** List of supported games (GameQ protocols, Discord invite and a few A2S games). */
class GamesField extends ListField
{
    protected $type = 'Games';

    protected function getOptions()
    {
        $options = parent::getOptions();

        foreach (GameserverlistmonrHelper::protocols() as $key => $label) {
            $options[] = HTMLHelper::_('select.option', $key, $label);
        }

        return $options;
    }
}
