<?php

/**
 * @package     Game Server List MonR
 * @copyright   (C) 2026 Yamiru
 * @license     GNU General Public License version 3 or later
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;

/** @var array $servers @var \Joomla\Registry\Registry $params */
$e    = static fn ($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
$max  = (int) $params->get('name_max', 0);
$cut  = static fn (string $t) => $max > 0 && mb_strlen($t) > $max ? rtrim(mb_substr($t, 0, $max)) . "\u{2026}" : $t;
$view = 'cards' === $params->get('default_view') ? 'cards' : 'rows';

if (!$servers) {
    echo '<p class="gsl-empty">' . Text::_('MOD_GSL_MONR_EMPTY') . '</p>';

    return;
}

if ($params->get('show_summary') && \count($servers) > 1) {
    $games  = array_filter($servers, static fn ($s) => 'discord' !== $s['protocol']);
    $online = array_filter($games, static fn ($s) => 'online' === $s['status']);
    echo '<p class="gsl-summary">' . $e(Text::sprintf('MOD_GSL_MONR_SUMMARY', array_sum(array_column($online, 'players')), \count($online), \count($games))) . '</p>';
}
?>
<div class="gsl-<?php echo $view; ?>">
<?php foreach ($servers as $server) :
    $online  = 'online' === $server['status'];
    $discord = 'discord' === $server['protocol'];
    $icon    = preg_replace('/#.*$/', '', (string) ($server['icon'] ?? ''));
    $icon    = $icon && !preg_match('#^(https?:)?//#i', $icon) ? Uri::root(true) . '/' . ltrim($icon, '/') : $icon;
    $pct     = $server['max_players'] > 0 ? $server['players'] / $server['max_players'] * 100 : 0;
    $pill    = $pct > 90 ? 'gsl-pill-full' : ($pct > 70 ? 'gsl-pill-busy' : 'gsl-pill-ok');
    ?>
    <div class="gsl-row gsl-<?php echo $e($server['status']); ?><?php echo $discord ? ' gsl-no-info' : ''; ?>">
        <span class="gsl-title-cell">
            <?php if ($icon) : ?><img src="<?php echo $e($icon); ?>" class="gsl-icon" alt="" width="32" height="32" loading="lazy"><?php endif; ?>
            <span class="gsl-dot" aria-hidden="true"></span>
            <span class="gsl-name" title="<?php echo $e($server['hostname']); ?>"><?php echo $e($cut($server['hostname'])); ?></span>
        </span>
        <span class="gsl-info">
            <?php if (!$discord) : ?>
                <span class="gsl-meta"><span class="gsl-label"><?php echo Text::_('MOD_GSL_MONR_TYPE'); ?></span> <?php echo $e($server['game']); ?></span>
            <?php endif; ?>
            <?php if ($params->get('show_map', 1) && $online && '' !== $server['map']) : ?>
                <span class="gsl-meta"><span class="gsl-label"><?php echo Text::_('MOD_GSL_MONR_MAP'); ?></span> <?php echo $e($server['map']); ?></span>
            <?php endif; ?>
            <?php if ($params->get('show_version') && $online && '' !== $server['version']) : ?>
                <span class="gsl-meta"><span class="gsl-label"><?php echo Text::_('MOD_GSL_MONR_VERSION'); ?></span> <?php echo $e($server['version']); ?></span>
            <?php endif; ?>
        </span>
        <span class="gsl-players">
            <?php if (!$online) : ?>
                <span class="gsl-pill gsl-pill-off"><?php echo Text::_('MOD_GSL_MONR_OFFLINE'); ?></span>
            <?php elseif ($params->get('show_players', 1)) : ?>
                <span class="gsl-pill <?php echo $pill; ?>"><?php echo $e(Text::sprintf($discord ? 'MOD_GSL_MONR_MEMBERS' : 'MOD_GSL_MONR_PLAYERS', $server['players'], $server['max_players'])); ?></span>
            <?php endif; ?>
        </span>
        <span class="gsl-addr-cell">
            <?php if ($params->get('show_copy', 1) && !$discord) : ?>
                <button type="button" class="gsl-addr" data-copy="<?php echo $e($server['address']); ?>" title="<?php echo $e(Text::_('MOD_GSL_MONR_CLICK_TO_COPY')); ?>"><?php echo $e($server['address']); ?></button>
            <?php else : ?>
                <span class="gsl-addr"><?php echo $e($server['address']); ?></span>
            <?php endif; ?>
        </span>
        <span class="gsl-action">
            <?php if ($online && $params->get('show_connect', 1)) : ?>
                <?php if ($server['connect']) : ?>
                    <a class="gsl-btn" href="<?php echo $e($server['connect']); ?>"<?php echo $discord ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo Text::_($discord ? 'MOD_GSL_MONR_JOIN' : 'MOD_GSL_MONR_CONNECT'); ?></a>
                <?php else : ?>
                    <button type="button" class="gsl-btn" data-copy="<?php echo $e($server['address']); ?>"><?php echo Text::_('MOD_GSL_MONR_COPY_IP'); ?></button>
                <?php endif; ?>
            <?php endif; ?>
        </span>
    </div>
<?php endforeach; ?>
</div>
