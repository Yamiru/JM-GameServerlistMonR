<?php

/**
 * @package     Game Server List MonR
 * @copyright   (C) 2026 Yamiru
 * @license     GNU General Public License version 3 or later
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Installer\InstallerScript;

/**
 * Stops the installation on unsupported Joomla or PHP versions.
 */
class mod_gameserverlistmonrInstallerScript extends InstallerScript
{
    protected $minimumJoomla = '5.0.0';

    protected $minimumPhp = '8.1.0';
}
