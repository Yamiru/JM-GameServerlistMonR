<?php

/**
 * @package     Game Server List MonR
 * @copyright   (C) 2026 Yamiru
 * @license     GNU General Public License version 3 or later
 * Uses the GameQ PHP library (LGPL-3.0), see lib/GameQ/LICENSE.lgpl.
 */

namespace Yamiru\Module\GameServerListMonR\Site\Helper;

use Joomla\CMS\Helper\ModuleHelper;
use Joomla\CMS\Language\Text;
use Joomla\Registry\Registry;

\defined('_JEXEC') or die;

class GameserverlistmonrHelper
{
    public const MODULE = 'mod_gameserverlistmonr';

    private Registry $params;

    // Background, row and text color of each preset; hover, border and muted text are derived from these.
    private const PRESETS = [
        'steam'    => ['#171a21', '#1b2838', '#c7d5e0'],
        'emerald'  => ['#022c22', '#064e3b', '#d1fae5'],
        'crimson'  => ['#1a0a0e', '#2b1117', '#fde2e7'],
        'ocean'    => ['#062033', '#0b3049', '#d6efff'],
        'amethyst' => ['#1a1030', '#2a1a4a', '#efe4ff'],
        'sunset'   => ['#24130b', '#3a1f12', '#ffe8d6'],
        'graphite' => ['#18181b', '#27272a', '#e4e4e7'],
        'grass'    => ['#132410', '#1f3a19', '#e3f5d8'],
        'neon'     => ['#05010f', '#120a26', '#f0f5ff'],
    ];

    // Games that answer the standard Steam (A2S) query that GameQ calls "source".
    private const A2S = ['cs2', 'abioticfactor', 'enshrouded', 'icarus', 'palworld', 'sonsoftheforest', 'soulmask'];

    // Games whose connect button can use the steam:// handler.
    private const STEAM = ['source', 'csgo', 'css', 'cs16', 'cs2', 'tf2', 'gmod', 'l4d', 'l4d2', 'insurgency', 'dods', 'hl2dm', 'nmrih', 'blackmesa', 'contagion', 'fof', 'sco'];

    // Used when "Game port" is left empty.
    private const PORTS = [
        'minecraft' => 25565, 'minecraftbe' => 19132, 'minecraftpe' => 19132, 'rust' => 28015, 'gta5m' => 30120, 'teamspeak3' => 9987,
        'source' => 27015, 'cs16' => 27015, 'css' => 27015, 'csgo' => 27015, 'cs2' => 27015, 'tf2' => 27015, 'gmod' => 27015,
    ];

    public function setParams(Registry $params): self
    {
        $this->params = $params;

        return $this;
    }

    /** Called by com_ajax (index.php?option=com_ajax&module=gameserverlistmonr&method=refresh&format=json&mid=ID). */
    public function refreshAjax(): array
    {
        $app = \Joomla\CMS\Factory::getApplication();
        $mod = ModuleHelper::getModuleById((string) $app->getInput()->getInt('mid'));

        if (self::MODULE !== ($mod->module ?? '')) {
            throw new \RuntimeException('Module not found', 404);
        }

        // com_ajax leaves the texts untranslated; load them the way the module dispatcher does.
        $lang = $app->getLanguage();
        $lang->load(self::MODULE, JPATH_BASE) || $lang->load(self::MODULE, \dirname(__DIR__, 2));

        $this->setParams(new Registry($mod->params));
        $view = $this->getView();

        return ['html' => $this->render('default_rows', $view + ['params' => $this->params]), 'updated' => $view['updated']];
    }

    public static function protocols(): array
    {
        static $protocols = null;

        return $protocols ??= require __DIR__ . '/../protocols.php';
    }

    /** Servers to show, plus data for the layouts. */
    public function getView(): array
    {
        $data    = $this->getData();
        $status  = $this->params->get('status', 'all');
        $limit   = (int) $this->params->get('limit', 0);
        $sort    = $this->params->get('sort', 'manual');
        $servers = array_values(array_filter(
            $data['servers'],
            static fn ($s) => 'all' === $status || $s['status'] === $status
        ));

        if ('manual' !== $sort) {
            $order = array_flip(array_keys($servers));
            uksort($servers, static function ($a, $b) use ($servers, $sort, $order) {
                $diff = ('online' === $servers[$b]['status']) <=> ('online' === $servers[$a]['status']);
                if (0 === $diff && 'players' === $sort) {
                    // Discord member counts are not players; keep invites below the game servers.
                    $pa   = 'discord' === $servers[$a]['protocol'] ? -1 : $servers[$a]['players'];
                    $pb   = 'discord' === $servers[$b]['protocol'] ? -1 : $servers[$b]['players'];
                    $diff = $pb <=> $pa;
                }

                return 0 !== $diff ? $diff : $order[$a] <=> $order[$b];
            });
            $servers = array_values($servers);
        }

        return [
            'servers' => $limit ? \array_slice($servers, 0, $limit) : $servers,
            'updated' => Text::sprintf('MOD_GSL_MONR_UPDATED_AGO', $this->ago($data['time'])),
        ];
    }

    public function render(string $layout, array $vars): string
    {
        $helper = $this;
        extract($vars);
        ob_start();
        include ModuleHelper::getLayoutPath(self::MODULE, $layout);

        return ob_get_clean();
    }

    private function ago(int $time): string
    {
        $d = max(0, time() - $time);
        if ($d < 90) {
            return Text::plural('MOD_GSL_MONR_SECONDS', $d);
        }

        return $d < 5400 ? Text::plural('MOD_GSL_MONR_MINUTES', (int) round($d / 60)) : Text::plural('MOD_GSL_MONR_HOURS', (int) round($d / 3600));
    }

    /** Inline CSS variables for accent, corner radius and the color presets. */
    public function themeStyle(): string
    {
        $theme  = $this->params->get('theme', 'dark');
        $accent = preg_match('/^#[0-9a-f]{6}$/i', (string) $this->params->get('accent_color', '')) ? $this->params->get('accent_color') : '#0ea5e9';
        $vars   = [
            'accent'     => $accent,
            'accent-rgb' => implode(',', sscanf($accent, '#%02x%02x%02x')),
            'radius'     => min(24, (int) $this->params->get('radius', 10)) . 'px',
            'font-size'  => min(22, max(11, (int) $this->params->get('font_size', 14))) . 'px',
        ];

        if (isset(self::PRESETS[$theme])) {
            [$bg, $row, $text] = self::PRESETS[$theme];
            $vars += [
                'bg'        => $bg,
                'row'       => $row,
                'text'      => $text,
                'row-hover' => "color-mix(in srgb,$row 88%,$text)",
                'muted'     => "color-mix(in srgb,$text 60%,$bg)",
                'border'    => "color-mix(in srgb,$text 14%,transparent)",
            ];
        } elseif ('transparent' === $theme) {
            // currentColor follows the text color of the Joomla template around the list.
            $vars += [
                'bg'        => 'transparent',
                'row'       => 'color-mix(in srgb,currentColor 6%,transparent)',
                'row-hover' => 'color-mix(in srgb,currentColor 11%,transparent)',
                'border'    => 'color-mix(in srgb,currentColor 16%,transparent)',
                'text'      => 'currentColor',
                'muted'     => 'color-mix(in srgb,currentColor 62%,transparent)',
            ];
        }

        $style = '';
        foreach ($vars as $k => $v) {
            $style .= "--gsl-$k:$v;";
        }

        return $style;
    }

    // ---- data & cache ------------------------------------------------------

    /** Valid servers from the module parameters. */
    public function getServers(): array
    {
        $protocols = self::protocols();
        $servers   = [];

        foreach ((array) $this->params->get('servers', []) as $s) {
            $s    = (array) $s;
            $game = preg_replace('/[^a-z0-9_]/', '', strtolower((string) ($s['game'] ?? '')));
            $ip   = trim((string) ($s['ip'] ?? ''));
            $port = (int) ($s['port'] ?? 0);

            if (!isset($protocols[$game])) {
                continue;
            }

            // "host:25565" typed into one field.
            if (!$port && preg_match('/^([A-Za-z0-9.\-]+):(\d{1,5})$/', $ip, $m)) {
                [, $ip, $port] = $m;
                $port = (int) $port;
            }
            $auto = !$port;
            $port = $port ?: (self::PORTS[$game] ?? 0);

            if ('discord' === $game) {
                // "discord.gg/abc", "https://discord.com/invite/abc" or "abc" => "abc".
                $ip   = preg_replace('#^(https?://)?(www\.)?(discord\.gg|discord(app)?\.com/invite)/#i', '', $ip);
                $port = 0;
                if (!preg_match('/^[A-Za-z0-9\-]{2,32}$/', $ip)) {
                    continue;
                }
            } elseif ($port < 1 || $port > 65535 || !preg_match('/^[A-Za-z0-9.\-:]+$/', $ip)) {
                continue; // Hostnames, IPv4 and bracket-less IPv6 only.
            }

            $qp        = (int) ($s['query_port'] ?? 0);
            $servers[] = [
                'game'       => $game,
                'name'       => trim(strip_tags((string) ($s['name'] ?? ''))),
                'ip'         => $ip,
                'port'       => $port,
                'auto'       => $auto,
                'query_port' => ($qp >= 1 && $qp <= 65535) ? $qp : 0,
                'icon'       => trim((string) ($s['icon'] ?? '')),
            ];
        }

        return $servers;
    }

    private function cacheFile(array $servers): string
    {
        $key = md5(json_encode([$servers, (bool) $this->params->get('show_offline', 1)]));

        return JPATH_CACHE . '/' . self::MODULE . '/' . $key . '.json';
    }

    /** Cached result, refreshed from the game servers when older than "cache_duration". */
    public function getData(): array
    {
        $servers = $this->getServers();
        $file    = $this->cacheFile($servers);
        $max     = min(3600, max(30, (int) $this->params->get('cache_duration', 300)));
        $old     = is_readable($file) ? json_decode((string) file_get_contents($file), true) : null;
        $old     = \is_array($old) && isset($old['servers'], $old['time']) ? $old : null;

        if ($old && time() - (int) filemtime($file) <= $max) {
            return $old;
        }

        if (!$servers) {
            return ['time' => time(), 'servers' => []];
        }

        if ($old) {
            @touch($file); // Concurrent visitors keep getting the old data while this request queries.
        }

        $data = $this->query($servers);

        if (null === $data) {
            // Whole query failed (e.g. sockets blocked): keep showing the last good data.
            return $old ?? ['time' => time(), 'servers' => []];
        }

        if (is_dir(\dirname($file)) || @mkdir(\dirname($file), 0755, true)) {
            @file_put_contents($file, json_encode($data), LOCK_EX);
        }

        return $data;
    }

    /** Returns null if the GameQ run failed as a whole. */
    private function query(array $servers): ?array
    {
        $timeout = min(10, max(1, (int) $this->params->get('query_timeout', 3)));
        $results = [];
        $ids     = [];

        foreach ($servers as $i => $server) {
            if ('discord' === $server['game']) {
                $results['s' . $i] = $this->queryDiscord($server['ip'], $timeout);
                continue;
            }
            if ('minecraft' === $server['game']) {
                if ($server['auto']) {
                    $server = $this->resolveSrv($server);
                }
                $results['s' . $i] = $this->queryMinecraft($server['ip'], $server['port'], $timeout);
                if ($this->isOnline($results['s' . $i])) {
                    continue;
                }
            }
            $ids['s' . $i] = $server;
        }

        if ($ids) {
            try {
                $results = array_merge($results, $this->queryGameq($ids, $timeout));
            } catch (\Throwable $e) {
                return null;
            }
        }

        $labels = self::protocols();
        $data   = ['time' => time(), 'servers' => []];

        foreach ($servers as $i => $server) {
            $r      = $results['s' . $i] ?? [];
            $online = $this->isOnline($r);

            if (!$online && !$this->params->get('show_offline', 1)) {
                continue;
            }

            $discord  = 'discord' === $server['game'];
            $address  = $discord ? 'discord.gg/' . $server['ip'] : $server['ip'] . ($server['auto'] ? '' : ':' . $server['port']);
            $hostname = $this->clean((string) ($r['gq_hostname'] ?? ''));

            if ($discord) {
                $connect = 'https://discord.gg/' . rawurlencode($server['ip']);
            } else {
                // Steam's connect handler is unreliable with hostnames, so use the IP GameQ resolved.
                $ip      = filter_var($r['gq_address'] ?? '', FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) ? $r['gq_address'] : $server['ip'];
                $connect = ($online && \in_array($this->gameqType($server['game']), self::STEAM, true)) ? 'steam://connect/' . $ip . ':' . $server['port'] : '';
            }

            $data['servers'][] = [
                'game'        => $labels[$server['game']] ?? $server['game'],
                'protocol'    => $server['game'],
                // Offline servers report no name; the game title reads better than repeating the address.
                'hostname'    => '' !== $server['name'] ? $server['name'] : ('' !== $hostname ? $hostname : ($labels[$server['game']] ?? $address)),
                'address'     => $address,
                'players'     => (int) ($r['gq_numplayers'] ?? 0),
                'max_players' => (int) ($r['gq_maxplayers'] ?? 0),
                'map'         => $this->clean((string) ($r['gq_mapname'] ?? '')),
                'status'      => $online ? 'online' : 'offline',
                'connect'     => $connect,
                'version'     => $online ? $this->clean((string) ($r['version'] ?? '')) : '',
                'icon'        => $server['icon'],
            ];
        }

        return $data;
    }

    // Like the game client: a Minecraft address without a port may point elsewhere through a DNS SRV record.
    private function resolveSrv(array $server): array
    {
        $srv = \function_exists('dns_get_record') ? @dns_get_record('_minecraft._tcp.' . $server['ip'], DNS_SRV) : false;

        if (!empty($srv[0]['target']) && !empty($srv[0]['port'])) {
            $server['ip']   = $srv[0]['target'];
            $server['port'] = (int) $srv[0]['port'];
        }

        return $server;
    }

    private function gameqType(string $type): string
    {
        return \in_array($type, self::A2S, true) ? 'source' : $type;
    }

    // GameQ counts any non-empty parse as online, even an empty skeleton; require real data.
    private function isOnline(array $r): bool
    {
        return !empty($r['gq_online']) && ('' !== trim((string) ($r['gq_hostname'] ?? '')) || !empty($r['gq_maxplayers']) || !empty($r['gq_numplayers']));
    }

    private function clean(string $text): string
    {
        // Minecraft (section sign) and Quake (^digit) color codes; multi-line MOTDs become one line.
        $text = preg_replace('/\x{00A7}.|\^[0-9]/u', '', $text);

        return trim(preg_replace('/\s+/u', ' ', strip_tags($text)));
    }

    // Public invite endpoint: https://discord.com/developers/docs/resources/invite#get-invite
    private function queryDiscord(string $code, int $timeout): array
    {
        $ctx  = stream_context_create(['http' => ['timeout' => max(2, $timeout), 'ignore_errors' => true]]);
        $body = json_decode((string) @file_get_contents('https://discord.com/api/v10/invites/' . rawurlencode($code) . '?with_counts=true', false, $ctx), true);

        if (!isset($body['guild'])) {
            return [];
        }

        return [
            'gq_online'     => true,
            'gq_hostname'   => $body['guild']['name'] ?? '',
            'gq_numplayers' => $body['approximate_presence_count'] ?? 0,
            'gq_maxplayers' => $body['approximate_member_count'] ?? 0,
        ];
    }

    // Minecraft chat component (string, object with text/extra, or list) to plain text.
    private function minecraftText($node): string
    {
        if (\is_string($node)) {
            return $node;
        }
        if (!\is_array($node)) {
            return '';
        }

        $text = '';
        if (isset($node[0])) {
            foreach ($node as $child) {
                $text .= $this->minecraftText($child);
            }

            return $text;
        }

        $text = (string) ($node['text'] ?? '');
        foreach ((array) ($node['extra'] ?? []) as $child) {
            $text .= $this->minecraftText($child);
        }

        return $text;
    }

    // Minecraft Java "Server List Ping" over TCP, what the game client uses; needs no enable-query.
    private function queryMinecraft(string $host, int $port, int $timeout): array
    {
        $socket = @stream_socket_client('tcp://' . (str_contains($host, ':') ? "[$host]" : $host) . ':' . $port, $errno, $errstr, $timeout);
        if (!$socket) {
            return [];
        }
        stream_set_timeout($socket, $timeout);

        $varint = static function (int $v): string {
            $out = '';
            do {
                $byte = $v & 0x7F;
                $v  >>= 7;
                $out .= \chr($v ? $byte | 0x80 : $byte);
            } while ($v);

            return $out;
        };
        $read = static function () use ($socket): int {
            $v = 0;
            for ($i = 0; $i < 5; $i++) {
                $c = fgetc($socket);
                if (false === $c) {
                    return -1;
                }
                $b  = \ord($c);
                $v |= ($b & 0x7F) << (7 * $i);
                if (!($b & 0x80)) {
                    return $v;
                }
            }

            return -1;
        };

        $hs = "\x00" . $varint(767) . $varint(\strlen($host)) . $host . pack('n', $port) . "\x01";
        fwrite($socket, $varint(\strlen($hs)) . $hs . "\x01\x00");

        $length = $read();
        $id     = $read();
        $len    = $read();
        $json   = '';

        if ($length > 0 && 0 === $id && $len > 0 && $len < 1048576) {
            while (\strlen($json) < $len && !feof($socket)) {
                $chunk = fread($socket, $len - \strlen($json));
                if (false === $chunk || '' === $chunk) {
                    break;
                }
                $json .= $chunk;
            }
        }
        fclose($socket);

        $s = json_decode($json, true);
        if (!\is_array($s)) {
            return [];
        }

        return [
            'gq_online'     => true,
            'gq_hostname'   => $this->minecraftText($s['description'] ?? ''),
            'gq_numplayers' => (int) ($s['players']['online'] ?? 0),
            'gq_maxplayers' => (int) ($s['players']['max'] ?? 0),
            'gq_mapname'    => '',
            'version'       => (string) ($s['version']['name'] ?? ''),
        ];
    }

    /** One GameQ run for several servers (id => server). Throws if the whole run fails. */
    private function queryGameq(array $list, int $timeout): array
    {
        require_once __DIR__ . '/../../lib/GameQ/Autoloader.php';

        $gameq = new \GameQ\GameQ();
        $gameq->setOption('timeout', $timeout);

        foreach ($list as $id => $server) {
            try {
                // One unknown protocol must not break the whole list.
                $gameq->addServer([
                    'id'      => $id,
                    'type'    => $this->gameqType($server['game']),
                    'host'    => (str_contains($server['ip'], ':') ? '[' . $server['ip'] . ']' : $server['ip']) . ':' . $server['port'],
                    'options' => empty($server['query_port']) ? [] : ['query_port' => (int) $server['query_port']],
                ]);
            } catch (\Exception $e) {
                // skipped
            }
        }

        // GameQ emits notices for refused sockets; keep them out of the page output.
        set_error_handler(static fn () => true, E_NOTICE | E_WARNING);
        try {
            return (array) $gameq->process();
        } finally {
            restore_error_handler();
        }
    }
}
