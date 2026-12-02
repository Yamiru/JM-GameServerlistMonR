# Game Server List MonR

A Joomla module that shows whether your game servers and Discord invites are up. Each row has the server name, the player count, the map and an online or offline status. The bundled [GameQ](https://github.com/Austinb/GameQ) library covers over 140 games.

- Requires Joomla 5 or newer and PHP 8.1+
- License: GPLv3 or later. GameQ by Austin Bischoff is bundled under LGPL-3.0 (`lib/GameQ/LICENSE.lgpl`).
- Found a bug or have an idea? [Open an issue](https://github.com/Yamiru/JM-GameServerlistMonR/issues).

![Imgur Image](https://i.imgur.com/9Zi9ZOz.png)


## Features

- Show servers as a list or as cards. Visitors can click an address to copy it. Online rows get a Connect button for Steam games, a Join button for Discord, or a Copy IP button for everything else.
- Pick one of 13 color themes and your own accent color. The Transparent theme takes its colors from your template.
- Set the text size, corner radius, compact rows and how long server names may be.
- The layout follows the width of the list, so it fits narrow sidebars and phones.
- Keep the order you typed in, or put online or busiest servers first. You can also show only online or offline servers and limit how many appear.
- Turn each part on or off: offline servers, players, map, server version, the buttons, the "Updated" text and a summary line. Add your own footer text, and a credit link if you want one (off by default).
- Results are cached in the Joomla cache folder. Visitors can press Refresh, and the browser can refresh by itself.
- Minecraft Java is checked with Server List Ping, including SRV records, so you don't need `enable-query`.
- Give any server its own icon from the Media Manager.
- Create as many copies of the module as you like, each with its own servers and look.
- New versions arrive through the Joomla updater.

## Screenshot
![Imgur Image](https://i.imgur.com/2ZiMAON.png)
![Imgur Image](https://i.imgur.com/hkF09L7.png)
![Imgur Image](https://i.imgur.com/ECKrUSQ.png)


## Install

Download `mod_gameserverlistmonr.zip` from [Releases](https://github.com/Yamiru/JM-GameServerlistMonR/releases) and upload it under System > Install > Extensions. Create the module under Content > Site Modules, add your servers on the Servers tab and publish it in a template position.

New to Joomla? Follow the [step-by-step guide](INSTALL.md).

## Settings

| Tab | What you set there |
| --- | --- |
| Module | Which servers to show, their order and number, position, status |
| Servers | Game, name, host or IP, game port, query port, icon |
| Display | Layout, theme, sizes, visible parts, footer text, credit link |
| Advanced | Refresh interval, query timeout, browser auto-refresh |

You can leave the game port empty for Minecraft, Rust, Counter-Strike, Team Fortress 2, Garry's Mod, FiveM and TeamSpeak. For Discord, choose "Discord (invite)" and paste the invite link.

To put the module inside an article, write `{loadmoduleid 123}` with your module's ID.

## Server shows offline?

1. Check the game, address and port.
2. Many games answer on a separate query port, often the game port + 1 (Rust, ARK, Valheim). Fill in "Query port".
3. Your web host must allow outgoing TCP and UDP traffic.
4. Check that your Discord invite has not expired.

## Project layout

```
mod_gameserverlistmonr/
  mod_gameserverlistmonr.xml   manifest and module settings
  services/provider.php        dependency injection
  src/Dispatcher/              page rendering
  src/Helper/                  querying (GameQ, Minecraft SLP, Discord), cache, refresh
  src/Field/                   game list field
  src/protocols.php            game list generated from GameQ
  tmpl/                        layouts (you can override them in your template)
  media/                       CSS, JavaScript, asset file
  language/                    English strings
  lib/GameQ/                   GameQ 3.1.0, LGPL-3.0, see MODIFICATIONS.txt
updates.xml                    Joomla update server file
```

## Release

Set the new version in the manifest, `media/joomla.asset.json` and `updates.xml`. Push, then publish a GitHub Release tagged `v<version>`. The workflow attaches the zip.

## Credits

- [GameQ](https://github.com/Austinb/GameQ) by Austin Bischoff, LGPL-3.0
- Author: [Yamiru](https://yamiru.com)
