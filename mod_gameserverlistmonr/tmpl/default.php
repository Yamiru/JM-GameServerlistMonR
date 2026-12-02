<?php

/**
 * @package     Game Server List MonR
 * @copyright   (C) 2026 Yamiru
 * @license     GNU General Public License version 3 or later
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/** @var \Joomla\Registry\Registry $params @var object $module @var \Yamiru\Module\GameServerListMonR\Site\Helper\GameserverlistmonrHelper $helper */
$e      = static fn ($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
$footer = trim((string) $params->get('footer_text', ''));
$auto   = (int) $params->get('auto_refresh', 0);
$credit = (bool) $params->get('show_credit', 0);
?>
<div class="gsl-list gsl-theme-<?php echo $e($params->get('theme', 'dark')); ?> gsl-<?php echo 'compact' === $params->get('density') ? 'compact' : 'normal'; ?>"
    style="<?php echo $e($helper->themeStyle()); ?>"
    data-mid="<?php echo (int) $module->id; ?>"
    data-refresh="<?php echo $auto ? min(3600, max(30, $auto)) : 0; ?>">
    <div class="gsl-body"><?php echo $helper->render('default_rows', compact('servers', 'params')); ?></div>
    <div class="gsl-footer">
        <span>
            <span class="gsl-updated"<?php echo $params->get('show_updated', 1) ? '' : ' hidden'; ?>><?php echo $e($updated); ?></span>
            <?php if ($params->get('show_refresh', 1)) : ?>
                <button type="button" class="gsl-refresh"><?php echo Text::_('MOD_GSL_MONR_REFRESH'); ?></button>
            <?php endif; ?>
        </span>
        <?php if ('' !== $footer || $credit) : ?>
            <span class="gsl-copyright">
                <?php echo $e($footer); ?>
                <?php if ($credit) : ?>
                    <?php echo '' !== $footer ? '&middot;' : ''; ?>
                    <?php echo Text::_('MOD_GSL_MONR_POWERED_BY'); ?> <a href="https://github.com/Yamiru/JM-GameServerlistMonR" target="_blank" rel="noopener noreferrer">MonR</a>, <?php echo Text::_('MOD_GSL_MONR_PROJECT_BY'); ?> Yamiru
                <?php endif; ?>
            </span>
        <?php endif; ?>
    </div>
</div>
